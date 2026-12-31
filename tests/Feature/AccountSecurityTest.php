<?php

namespace Tests\Feature;

use App\Mail\VerificationCode;
use App\Models\User;
use App\Services\EmailVerificationCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AccountSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['account_security.enforce_verified' => true, 'account_security.otp_enabled' => true, 'account_security.audit_enabled' => true]);
        Mail::fake();
    }

    public function test_guest_cannot_create_and_unverified_cannot_use_account_or_tools(): void
    {
        $this->postJson('/shorten', ['url' => 'https://example.com'])->assertUnauthorized();
        $user = User::factory()->unverified()->create();
        $this->actingAs($user)->postJson('/shorten', ['url' => 'https://example.com'])->assertForbidden();
        foreach (['/dashboard', '/account', '/billing/manage', '/admin'] as $path) {
            $this->get($path)->assertRedirect(route('verification.notice'));
        }
        // Tool pages are readable by everyone, including search engines; creating is what needs verification.
        foreach (['/tools/qr-code', '/tools/whatsapp-qr-code', '/celebration'] as $path) {
            $this->get($path)->assertOk();
        }
        $this->get('/tools/qr-code')->assertSee('data-can-save="false"', false)->assertSee('data-open="false"', false);
        $this->postJson('/tools/qr-code/generate', ['url' => 'https://example.com'])->assertForbidden();
        $this->post('/start', ['url' => 'https://example.com'])->assertRedirect(route('dashboard'));
        $this->get('/email/verify')->assertOk()->assertSee('Verification code')->assertDontSee('Continue to workspace');
        $this->assertDatabaseCount('links', 0);
    }

    public function test_email_change_invalidates_old_challenge_and_signed_links_cannot_bypass_otp(): void
    {
        config(['services.email_verification.enabled' => true]);
        $user = User::factory()->unverified()->create(['password' => \Illuminate\Support\Facades\Hash::make('secret-password')]);
        app(EmailVerificationCode::class)->send($user);
        $old = null;
        Mail::assertSent(VerificationCode::class, function ($mail) use (&$old) { $old = $mail->code; return true; });
        $signed = \Illuminate\Support\Facades\URL::temporarySignedRoute('verification.verify', now()->addHour(), ['id' => $user->id, 'hash' => sha1($user->email)]);
        $this->actingAs($user)->get($signed)->assertRedirect(route('verification.notice'));
        $this->assertNull($user->fresh()->email_verified_at);
        $this->put('/email', ['email' => 'correct@example.test', 'password' => 'secret-password'])->assertRedirect(route('verification.notice'));
        $this->assertFalse(app(EmailVerificationCode::class)->confirm($user->fresh(), $old));
        $this->assertDatabaseHas('email_verification_codes', ['user_id' => $user->id, 'email' => \App\Support\Pii::email('correct@example.test')]);
    }

    public function test_expiry_and_resend_revoke_previous_code(): void
    {
        $user = User::factory()->unverified()->create();
        $codes = app(EmailVerificationCode::class);
        $codes->send($user);
        $firstHash = DB::table('email_verification_codes')->value('code_hash');
        $codes->send($user);
        $this->assertNotSame($firstHash, DB::table('email_verification_codes')->value('code_hash'));
        $latest = Mail::sent(VerificationCode::class)->last()->code;
        $this->travel(10)->minutes();
        $this->assertFalse($codes->confirm($user, $latest));
    }

    public function test_smtp_failure_leaves_previous_challenge_intact_and_no_user_verified(): void
    {
        $user = User::factory()->unverified()->create();
        $codes = app(EmailVerificationCode::class);
        $codes->send($user);
        $oldHash = DB::table('email_verification_codes')->value('code_hash');
        Mail::shouldReceive('mailer')->once()->andThrow(new \RuntimeException('Simulated SMTP outage'));
        try {
            $codes->send($user);
            $this->fail('Expected delivery failure.');
        } catch (\RuntimeException $exception) {
            $this->assertSame('Simulated SMTP outage', $exception->getMessage());
        }
        $this->assertSame($oldHash, DB::table('email_verification_codes')->value('code_hash'));
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_otp_is_hashed_email_bound_expiring_and_single_use(): void
    {
        $this->freezeTime();
        $user = User::factory()->unverified()->create();
        $codes = app(EmailVerificationCode::class);
        $codes->send($user);
        $code = null;
        Mail::assertSent(VerificationCode::class, function ($mail) use (&$code, $user) {
            $code = $mail->code;
            return $mail->hasTo($user->email);
        });
        $this->assertMatchesRegularExpression('/^[0-9]{6}$/', $code);
        $this->assertNotSame($code, DB::table('email_verification_codes')->value('code_hash'));
        $this->assertTrue($codes->confirm($user, $code));
        $this->assertFalse($codes->confirm($user, $code));
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_five_failed_attempts_prevent_correct_code_and_expired_code_fails(): void
    {
        $user = User::factory()->unverified()->create();
        $codes = app(EmailVerificationCode::class);
        $codes->send($user);
        $code = null;
        Mail::assertSent(VerificationCode::class, function ($mail) use (&$code) { $code = $mail->code; return true; });
        $wrong = $code === '111111' ? '222222' : '111111';
        for ($i = 0; $i < 5; $i++) { $this->assertFalse($codes->confirm($user, $wrong)); }
        $this->assertFalse($codes->confirm($user, $code));
        $codes->send($user);
        $this->travel(11)->minutes();
        $this->assertFalse($codes->confirm($user, $code));
    }

    public function test_verified_creation_records_creator_and_spoofed_forwarding_ip_is_not_evidence(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])->withHeader('X-Forwarded-For', '8.8.8.8')
            ->postJson('/shorten', ['url' => 'https://example.com', 'password' => 'do-not-record'])
            ->assertSuccessful();
        $link = DB::table('links')->first();
        $this->assertDatabaseHas('security_events', ['event' => 'link.created', 'user_id' => $user->id, 'link_id' => $link->id, 'ip_index' => \App\Support\Pii::ip('127.0.0.1')]);
        $this->assertStringNotContainsString('do-not-record', json_encode(DB::table('security_events')->get()));
    }

    public function test_security_records_are_admin_only(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/security-events')->assertRedirect(route('dashboard'));
        $this->actingAs(User::factory()->create(['is_admin' => true]))->get('/admin/security-events')->assertOk()->assertHeader('Cache-Control', 'max-age=0, no-store, private');
    }
}
