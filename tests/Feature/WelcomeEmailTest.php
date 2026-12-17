<?php

namespace Tests\Feature;

use App\Mail\WelcomeEmail;
use App\Models\Link;
use App\Models\Subscription;
use App\Models\User;
use App\Services\EmailVerificationCode;
use App\Services\Welcome;
use App\Support\Settings;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class WelcomeEmailTest extends TestCase
{
    use RefreshDatabase;

    private function sellable(): void
    {
        config(['services.dodo.api_key' => 'test', 'services.dodo.webhook_key' => 'test', 'services.dodo.base_url' => 'https://test.dodopayments.com',
            'services.dodo.pro_monthly_product_id' => 'monthly', 'services.dodo.pro_lifetime_product_id' => 'lifetime']);
    }

    private function confirmWithCode(User $user): void
    {
        DB::table('email_verification_codes')->updateOrInsert(['user_id' => $user->id], ['email' => \App\Support\Pii::email($user->email),
            'code_hash' => \Illuminate\Support\Facades\Hash::make('123456'), 'attempts' => 0, 'expires_at' => now()->addMinutes(10)]);
        $this->actingAs($user)->post('/email/verify-code', ['code' => '123456'])->assertRedirect(route('dashboard'));
    }

    public function test_new_member_is_welcomed_once_after_confirming_their_address(): void
    {
        Mail::fake();
        config(['account_security.enforce_verified' => true, 'account_security.otp_enabled' => true, 'services.email_verification.enabled' => true]);
        $this->post('/register', ['name' => 'Rohan Mehta', 'email' => 'rohan@example.test', 'password' => 'secure-password', 'password_confirmation' => 'secure-password'])
            ->assertRedirect(route('verification.notice'));
        Mail::assertNotSent(WelcomeEmail::class);

        $user = User::whereEmailIs('rohan@example.test')->firstOrFail();
        $this->confirmWithCode($user);
        Mail::assertSent(WelcomeEmail::class, fn ($mail) => $mail->hasTo('rohan@example.test') && $mail->name === 'Rohan');
        $this->assertNotNull($user->fresh()->welcomed_at);

        // Changing the address later means confirming again, but not a second welcome.
        $user->forceFill(['email_verified_at' => null])->save();
        $this->confirmWithCode($user->fresh());
        Mail::assertSent(WelcomeEmail::class, 1);
    }

    public function test_sites_without_confirmation_welcome_people_when_they_register(): void
    {
        Mail::fake();
        config(['services.email_verification.enabled' => false]);
        $this->post('/register', ['name' => 'Asha', 'email' => 'asha@example.test', 'password' => 'secure-password', 'password_confirmation' => 'secure-password'])
            ->assertRedirect(route('dashboard'));
        Mail::assertSent(WelcomeEmail::class, 1);
    }

    public function test_it_is_not_sent_when_it_should_not_be(): void
    {
        Mail::fake();
        $welcome = app(Welcome::class);
        $banned = User::factory()->create();
        $banned->forceFill(['is_banned' => true])->save();
        $pro = User::factory()->create();
        Subscription::create(['user_id' => $pro->id, 'provider_subscription_id' => 'p', 'plan' => 'pro', 'status' => 'active', 'billing_interval' => 'monthly', 'current_period_ends_at' => now()->addMonth()]);
        foreach ([$banned, $pro] as $user) {
            $this->assertFalse($welcome->send($user->id));
        }

        $user = User::factory()->create();
        Settings::put('welcome', ['enabled' => false]);
        $this->assertFalse($welcome->send($user->id));
        Settings::put('welcome', ['enabled' => true]);
        // Sign-up codes share the mailbox, so the welcome email gives way on a very busy day.
        for ($sent = 0; $sent < 200; $sent++) {
            RateLimiter::hit('welcome-mail:site', 86400);
        }
        $this->assertFalse($welcome->send($user->id));
        $this->assertNull($user->fresh()->welcomed_at);
        Mail::assertNothingSent();

        RateLimiter::clear('welcome-mail:site');
        $this->assertTrue($welcome->send($user->id));
    }

    public function test_a_mail_failure_never_reaches_the_member_or_the_log(): void
    {
        config(['mail.default' => 'broken', 'mail.mailers.broken' => ['transport' => 'smtp', 'host' => '127.0.0.1', 'port' => 1, 'timeout' => 1]]);
        $user = User::factory()->unverified()->create(['email' => 'private@example.test']);
        \Illuminate\Support\Facades\Log::spy();
        $this->confirmWithCodeAllowed($user);
        \Illuminate\Support\Facades\Log::shouldHaveReceived('error')->withArgs(fn ($message, $context) => $message === 'Welcome email failed'
            && !str_contains(json_encode($context), 'private@example.test'))->atLeast()->once(); // Test requests share one app, so work left for after the page runs again.
        $this->assertNull($user->fresh()->welcomed_at);
    }

    private function confirmWithCodeAllowed(User $user): void
    {
        config(['account_security.otp_enabled' => true]);
        $this->confirmWithCode($user);
        $this->get('/dashboard')->assertOk();
    }

    public function test_the_offer_uses_real_places_and_follows_what_is_on_sale(): void
    {
        config(['app.url' => 'https://tinyurls.example']);
        (new WelcomeEmail())->assertSeeInHtml('Compare Free and Pro')->assertDontSeeInHtml('customers only');

        $this->sellable();
        $mail = new WelcomeEmail('Rohan');
        $mail->assertHasSubject("You're in, Rohan. One thing before you share a link");
        $mail->assertSeeInHtml('First 10 customers only')->assertSeeInHtml('Get lifetime Pro for $10')->assertSeeInHtml('pays for itself in 5 months')
            ->assertDontSeeInHtml('left when we sent this')->assertSeeInHtml('https://tinyurls.example/pricing?utm_source=welcome&amp;utm_medium=email#lifetime', false)
            ->assertSeeInText('Get lifetime Pro for $10')->assertSeeInText('https://tinyurls.example/pricing?utm_source=welcome&utm_medium=email#lifetime');

        for ($number = 1; $number <= 7; $number++) {
            DB::table('founding_offer_purchases')->insert(['billing_interval' => 'lifetime', 'provider_customer_id' => "c$number", 'provider_transaction_id' => "t$number", 'purchased_at' => now()]);
        }
        (new WelcomeEmail())->assertSeeInHtml('3 places were left when we sent this.');
        DB::table('founding_offers')->where('billing_interval', 'lifetime')->update(['capacity' => 7]);
        (new WelcomeEmail())->assertSeeInHtml('Get Pro for $2 a month')->assertDontSeeInHtml('customers only')->assertDontSeeInHtml('#lifetime');
    }

    public function test_names_cannot_carry_links_and_saved_links_are_mentioned(): void
    {
        foreach (['win-a-prize.example now' => '', 'http://bad.example' => '', '<b>x</b>' => '', "D'Souza Rao" => "D'Souza", 'आशा वर्मा' => 'आशा', '' => ''] as $typed => $greeting) {
            $this->assertSame($greeting, WelcomeEmail::for(User::factory()->create(['name' => $typed]))->name);
        }
        $user = User::factory()->create(['name' => 'Rohan']);
        WelcomeEmail::for($user)->assertSeeInHtml('Make my first link');
        Link::create(['url' => 'https://example.com', 'shortened_url' => 'kept', 'user_id' => $user->id]);
        WelcomeEmail::for($user)->assertSeeInHtml('The link you made earlier is saved')->assertSeeInHtml('Make another link');
    }

    public function test_pictures_travel_inside_the_message_sent_through_google(): void
    {
        $directory = sys_get_temp_dir() . '/tinyurls-welcome-' . bin2hex(random_bytes(4));
        mkdir($directory);
        file_put_contents($directory . '/client.json', '{}');
        config(['gmail.enabled' => true, 'gmail.client_file' => $directory . '/client.json', 'gmail.token_file' => $directory . '/token.enc', 'mail.default' => 'gmail',
            'gmail.sender' => config('account_security.sender')]);
        file_put_contents($directory . '/token.enc', \Illuminate\Support\Facades\Crypt::encryptString(json_encode(['sender' => config('gmail.sender'), 'refresh_token' => 'r', 'access_token' => 'a', 'expires_at' => time() + 3600])));
        Http::fake(['https://gmail.googleapis.com/*' => Http::response(['id' => 'sent'])]);

        $user = User::factory()->create(['email' => 'member@example.test']);
        $this->assertTrue(app(Welcome::class)->send($user->id));
        Http::assertSent(function ($request) {
            $message = base64_decode(strtr($request['raw'], '-_', '+/'));
            preg_match_all('/Content-ID: <([^>]+)>/', $message, $attached);
            preg_match('/Content-Type: text\/html.*?\r\n\r\n(.*?)\r\n--/s', $message, $html);
            preg_match_all('/src="cid:([^"]+)"/', quoted_printable_decode($html[1]), $used);

            return count($attached[1]) === 7 && array_diff($used[1], $attached[1]) === [] && strlen($message) < 800 * 1024
                && strlen($html[1]) < 100 * 1024 && str_contains($message, 'Content-Type: text/plain');
        });
        array_map('unlink', glob($directory . '/*'));
        rmdir($directory);
    }

    public function test_only_administrators_manage_it(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->create())->get('/admin/offers/welcome/preview')->assertRedirect('/dashboard');
        $admin = User::factory()->create(['name' => 'Owner', 'email' => 'owner@example.test']);
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin)->get('/admin/offers')->assertOk()->assertSee('Welcome email')->assertSee('Turn it off');
        $this->get('/admin/offers/welcome/preview')->assertOk()->assertSee('Meet your crew')->assertSee('data:image/gif;base64', false);
        $this->post('/admin/offers/welcome/test')->assertSessionHas('success');
        Mail::assertSent(WelcomeEmail::class, fn ($mail) => $mail->hasTo('owner@example.test'));
        $this->assertNull($admin->fresh()->welcomed_at);
        $this->put('/admin/offers/welcome', ['enabled' => 0])->assertSessionHas('success');
        $this->get('/admin/offers')->assertSee('Turn it on');
        $this->assertFalse(app(Welcome::class)->send(User::factory()->create()->id));
    }

    public function test_visits_from_the_email_are_counted_separately(): void
    {
        $this->get('/pricing?utm_source=welcome&utm_medium=email', ['User-Agent' => 'Mozilla/5.0'])->assertOk()->assertSee('id="lifetime"', false);
        $this->assertDatabaseHas('site_traffic_daily', ['source' => 'email', 'pageviews' => 1]);
    }
}
