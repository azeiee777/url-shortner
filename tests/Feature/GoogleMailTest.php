<?php

namespace Tests\Feature;

use App\Mail\GmailApiTransport;
use App\Models\User;
use App\Services\GmailConnection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class GoogleMailTest extends TestCase
{
    use RefreshDatabase;

    private string $tokenDirectory;
    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->tokenDirectory = sys_get_temp_dir().'/tinyurls-gmail-test-'.bin2hex(random_bytes(8));
        $this->owner = User::factory()->create(['password' => Hash::make('test-password')]);
        $this->owner->forceFill(['is_admin' => true])->save();
        config([
            'gmail.enabled' => true, 'gmail.owner_id' => $this->owner->id,
            'gmail.sender' => 'sender@example.test',
            'gmail.client_file' => base_path('tests/Fixtures/gmail-client.json'),
            'gmail.token_file' => $this->tokenDirectory.'/token.enc',
            'gmail.redirect_uri' => 'https://tinyurls.test/admin/mail/google/callback',
            'services.email_verification.enabled' => false,
        ]);
    }

    protected function tearDown(): void
    {
        foreach ([$this->tokenDirectory.'/token.enc', $this->tokenDirectory.'/token.enc.lock'] as $file) {
            if (is_file($file)) { unlink($file); }
        }
        if (is_dir($this->tokenDirectory)) { rmdir($this->tokenDirectory); }
        parent::tearDown();
    }

    private function fakeGoogle(array $overrides = [], string $sender = 'sender@example.test'): void
    {
        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::preventStrayRequests();
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(array_merge([
                'access_token' => 'test-access-token', 'refresh_token' => 'test-refresh-token',
                'expires_in' => 3600, 'scope' => 'openid email '.GmailConnection::SEND_SCOPE,
            ], $overrides)),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response(['email' => $sender, 'email_verified' => true]),
            'https://gmail.googleapis.com/gmail/v1/users/me/messages/send' => Http::response(['id' => 'test-message-id']),
        ]);
    }

    public function test_only_configured_owner_can_access_setup_even_other_admin_cannot(): void
    {
        $this->get('/admin/mail/google')->assertRedirect('/login');
        $other = User::factory()->create();
        $other->forceFill(['is_admin' => true])->save();
        $this->actingAs($other)->get('/admin/mail/google')->assertForbidden();
        $this->flushSession();
        $this->actingAs($this->owner)->get('/admin/mail/google')->assertOk()->assertDontSee('test-secret-not-real');
        config(['gmail.enabled' => false]);
        $this->get('/admin/mail/google')->assertForbidden();
    }

    public function test_start_requires_current_password_and_uses_pkce_and_send_only_scope(): void
    {
        $this->actingAs($this->owner)->post('/admin/mail/google/connect', ['current_password' => 'wrong'])
            ->assertSessionHasErrors('current_password');
        $response = $this->post('/admin/mail/google/connect', ['current_password' => 'test-password']);
        $response->assertRedirect();
        parse_str(parse_url($response->headers->get('Location'), PHP_URL_QUERY), $query);
        $this->assertSame('S256', $query['code_challenge_method']);
        $this->assertSame('openid email '.GmailConnection::SEND_SCOPE, $query['scope']);
        $this->assertSame('offline', $query['access_type']);
        $this->assertSame('sender@example.test', $query['login_hint']);
        $this->assertStringNotContainsString('test-secret', $response->headers->get('Location'));
        $this->assertSame('no-referrer', $response->headers->get('Referrer-Policy'));
    }

    public function test_callback_rejects_missing_wrong_expired_and_replayed_state_without_contacting_google(): void
    {
        $this->actingAs($this->owner)->get('/admin/mail/google/callback?code=abc&state=wrong')->assertForbidden();
        $oauth = ['owner'=>$this->owner->id,'state'=>'correct','verifier'=>'v','started'=>time()];
        $this->withSession(['gmail.oauth'=>$oauth])->get('/admin/mail/google/callback?code=abc&state=wrong')->assertForbidden();
        $oauth['started'] = time()-601;
        $this->withSession(['gmail.oauth'=>$oauth])->get('/admin/mail/google/callback?code=abc&state=correct')->assertForbidden();
        $this->get('/admin/mail/google/callback?code=abc&state=correct')->assertForbidden();
        Http::assertNothingSent();
    }

    public function test_successful_callback_encrypts_tokens_and_redirects_without_sensitive_query(): void
    {
        $this->fakeGoogle();
        $oauth = ['owner'=>$this->owner->id,'state'=>'correct','verifier'=>'v','started'=>time()];
        $this->actingAs($this->owner)->withSession(['gmail.oauth'=>$oauth])
            ->get('/admin/mail/google/callback?code=test-code&state=correct')->assertRedirect(route('admin.mail.google'));
        $encrypted = file_get_contents(config('gmail.token_file'));
        $this->assertStringNotContainsString('test-refresh-token', $encrypted);
        $token = json_decode(Crypt::decryptString($encrypted), true);
        $this->assertSame('sender@example.test', $token['sender']);
        $this->assertTrue(app(GmailConnection::class)->connected());
        $this->get('/admin/mail/google/callback?code=test-code&state=correct')->assertForbidden();
    }

    public function test_wrong_google_sender_does_not_save_a_token(): void
    {
        $this->fakeGoogle([], 'wrong@example.test');
        try { app(GmailConnection::class)->connect('code','verifier'); $this->fail('Wrong sender accepted'); }
        catch (\RuntimeException $e) { $this->assertStringNotContainsString('test-access-token', $e->getMessage()); }
        $this->assertFileDoesNotExist(config('gmail.token_file'));
    }

    public function test_connect_callback_and_delivery_have_independent_rate_limits(): void
    {
        $this->fakeGoogle();
        $this->actingAs($this->owner)->post('/admin/mail/google/connect', ['current_password' => 'test-password'])
            ->assertRedirect();
        $state = session('gmail.oauth.state');
        $this->get('/admin/mail/google/callback?'.http_build_query(['code' => 'test-code', 'state' => $state]))
            ->assertRedirect(route('admin.mail.google'));
        $this->from('/admin/mail/google')->post('/admin/mail/google/test')
            ->assertRedirect('/admin/mail/google')->assertSessionHas('success');
        $this->post('/admin/mail/google/test')->assertStatus(429);
        // A throttled test must not consume the connection counter.
        $this->post('/admin/mail/google/connect', ['current_password' => 'test-password'])->assertRedirect();
    }

    public function test_missing_refresh_or_send_scope_cannot_connect(): void
    {
        foreach ([['refresh_token'=>null], ['scope'=>'openid email'], ['scope'=>'openid email '.GmailConnection::SEND_SCOPE.' https://www.googleapis.com/auth/gmail.readonly']] as $override) {
            $this->fakeGoogle($override);
            try { app(GmailConnection::class)->connect('code','verifier'); $this->fail('Invalid grant accepted'); }
            catch (\RuntimeException) { $this->assertFileDoesNotExist(config('gmail.token_file')); }
        }
    }

    public function test_access_token_refresh_is_persisted_encrypted(): void
    {
        $this->fakeGoogle(['expires_in'=>-1]);
        $gmail = app(GmailConnection::class);
        $gmail->connect('code','verifier');
        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::preventStrayRequests();
        Http::fake(['https://oauth2.googleapis.com/token'=>Http::response(['access_token'=>'fresh-access','expires_in'=>3600])]);
        $this->assertSame('fresh-access', $gmail->accessToken());
        $encrypted = file_get_contents(config('gmail.token_file'));
        $this->assertStringNotContainsString('fresh-access', $encrypted);
        $this->assertSame('test-refresh-token', json_decode(Crypt::decryptString($encrypted),true)['refresh_token']);
        $this->assertSame('fresh-access', $gmail->accessToken());
    }

    public function test_gmail_transport_encodes_mime_and_preserves_envelope_bcc(): void
    {
        $this->fakeGoogle();
        $gmail = app(GmailConnection::class);
        $gmail->connect('code','verifier');
        $mail = (new Email())->from('sender@example.test')->to('visible@example.test')->subject('Verification')->text('Signed link');
        $envelope = new Envelope(new Address('sender@example.test'), [new Address('visible@example.test'),new Address('hidden@example.test')]);
        $this->assertNotNull((new GmailApiTransport($gmail))->send($mail,$envelope));
        Http::assertSent(function ($request) {
            if (!str_contains($request->url(), '/messages/send')) { return false; }
            $mime = base64_decode(strtr($request['raw'],'-_','+/'));
            return str_contains($mime,'Bcc: hidden@example.test') && str_contains($mime,'Signed link');
        });
    }

    public function test_free_non_admin_verification_is_addressed_to_the_customer_not_the_sender(): void
    {
        $this->fakeGoogle();
        app(GmailConnection::class)->connect('code', 'verifier');
        config(['services.email_verification.enabled' => true, 'mail.default' => 'gmail', 'mail.from.address' => 'sender@example.test']);
        $customer = User::factory()->create(['email' => 'customer@example.test', 'email_verified_at' => null, 'is_admin' => false]);
        $this->assertFalse($customer->isPro());
        $this->assertTrue(app(\App\Services\AccountVerification::class)->send($customer));
        Http::assertSent(function ($request) {
            if (!str_contains($request->url(), '/messages/send')) return false;
            $mime = base64_decode(strtr($request['raw'], '-_', '+/'));
            return str_contains($mime, 'To: customer@example.test')
                && !str_contains($mime, 'To: sender@example.test')
                && str_contains($mime, 'Verify your email for TinyUrls');
        });
    }

    public function test_transport_rejects_wrong_sender_and_sanitizes_provider_errors(): void
    {
        $this->fakeGoogle();
        $gmail = app(GmailConnection::class);
        $gmail->connect('code','verifier');
        $transport = new GmailApiTransport($gmail);
        try { $transport->send((new Email())->from('wrong@example.test')->to('recipient@example.test')->text('x')); $this->fail('Wrong sender allowed'); }
        catch (TransportException) { $this->assertTrue(true); }
        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::preventStrayRequests();
        Http::fake(['https://gmail.googleapis.com/gmail/v1/users/me/messages/send'=>Http::response(['error'=>'sensitive-provider-token'],401)]);
        try { $transport->send((new Email())->from('sender@example.test')->to('recipient@example.test')->text('x')); $this->fail('Rejected mail accepted'); }
        catch (TransportException $e) {
            $this->assertStringNotContainsString('sensitive-provider-token', $e->getMessage());
            $this->assertNull($e->getPrevious());
        }
    }

    public function test_otp_gmail_delivery_and_confirmation_work_for_free_non_admin_customer(): void
    {
        $this->fakeGoogle();
        app(GmailConnection::class)->connect('code', 'verifier');
        config(['services.email_verification.enabled' => true, 'account_security.otp_enabled' => true,
            'account_security.otp_mailer' => 'gmail', 'account_security.sender' => 'sender@example.test']);
        $customer = User::factory()->unverified()->create(['email' => 'otp-customer@example.test', 'is_admin' => false]);
        $this->assertTrue(app(\App\Services\AccountVerification::class)->send($customer));
        $code = null;
        Http::assertSent(function ($request) use (&$code) {
            if (!str_contains($request->url(), '/messages/send')) { return false; }
            $mime = base64_decode(strtr($request['raw'], '-_', '+/'));
            preg_match('/verification code is: ([0-9]{6})/', $mime, $matches);
            $code = $matches[1] ?? null;
            return str_contains($mime, 'To: otp-customer@example.test') && str_contains($mime, 'Your TinyUrls verification code') && $code !== null;
        });
        $this->assertFalse($customer->isPro());
        $this->assertTrue(app(\App\Services\EmailVerificationCode::class)->confirm($customer, $code));
        $this->assertNotNull($customer->fresh()->email_verified_at);
    }

    public function test_test_button_only_sends_to_configured_mailbox_and_does_not_activate_verification(): void
    {
        $this->fakeGoogle();
        app(GmailConnection::class)->connect('code','verifier');
        $this->actingAs($this->owner)->from('/admin/mail/google')->post('/admin/mail/google/test', ['recipient'=>'unwanted@example.test'])
            ->assertRedirect('/admin/mail/google')->assertSessionHas('success');
        Http::assertSent(function ($request) {
            if (!str_contains($request->url(), '/messages/send')) { return false; }
            $mime = base64_decode(strtr($request['raw'],'-_','+/'));
            return str_contains($mime, 'To: sender@example.test') && !str_contains($mime, 'unwanted@example.test');
        });
        $this->assertFalse(config('services.email_verification.enabled'));
    }
}
