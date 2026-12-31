<?php

namespace Tests\Feature;

use App\Mail\SecurityAlertDigest;
use App\Models\Link;
use App\Models\SecurityAlert;
use App\Models\UnsafeUrl;
use App\Models\User;
use App\Services\LinkRisk;
use App\Services\SecurityAlerts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LinkProtectionTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function suspicious(?User $owner = null): Link
    {
        $link = Link::create(['user_id' => ($owner ?? User::factory()->create())->id, 'url' => 'https://sbi-kyc-update.web.app/verify/otp', 'shortened_url' => 'bank-offer']);
        app(SecurityAlerts::class)->inspect($link);

        return $link;
    }

    public function test_scoring_separates_common_scams_from_ordinary_links(): void
    {
        $risk = new LinkRisk();
        foreach (['https://sbi-kyc-update.web.app/verify', 'https://paypa1-account.top/login', 'http://hdfc-rewards.xyz/claim/gift',
            'https://docs.google.com/forms/d/x/claim-prize-kyc', 'https://xn--pypal-4ve.com/login', 'https://example.com/update/app.exe'] as $url) {
            $this->assertGreaterThanOrEqual(LinkRisk::REVIEW, $risk->analyze($url)['score'], $url);
        }
        foreach (['https://www.amazon.in/dp/B0C7X?ref=login', 'https://sbi.bank.in/personal/login', 'https://accounts.google.com/signin', 'https://uidai.gov.in/kyc',
            'https://github.com/laravel/framework', 'https://my-portfolio.vercel.app/', 'https://example.com/blog/how-to-verify-a-website',
            'https://maps.app.goo.gl/abc', 'https://www.youtube.com/watch?v=abc', 'https://pineapple.com/recipes'] as $url) {
            $this->assertLessThan(LinkRisk::REVIEW, $risk->analyze($url)['score'], $url);
        }
        $this->assertGreaterThanOrEqual(LinkRisk::REVIEW, $risk->analyze('https://example.com/a', 'sbi-offer')['score']);
    }

    public function test_google_country_sites_are_not_called_imitations(): void
    {
        $risk = app(LinkRisk::class);
        foreach (['https://www.google.co.il/maps', 'https://www.google.ml/', 'https://maps.google.com.tw/', 'https://telegra.ph/Our-menu-12-01'] as $url) {
            $this->assertNull($risk->analyze($url)['severity'], $url);
        }

        $hidden = $risk->analyze('http://maps.google.tn/url?q=http://spam.example/page');
        $this->assertSame('medium', $hidden['severity']);
        $this->assertContains('Uses a Google country site to hide the real address', $hidden['reasons']);

        foreach (['https://google.co.il.example.com/', 'https://google.locationviewlive.com/google/44', 'https://notgoogle.ml/', 'https://meet-googlc.com/a'] as $url) {
            $this->assertStringContainsString('imitates', implode(' ', $risk->analyze($url)['reasons']), $url);
        }
    }

    public function test_creating_a_suspicious_link_alerts_the_admin_without_blocking_it(): void
    {
        $this->actingAs(User::factory()->create())->post('/shorten', ['url' => 'https://sbi-kyc-update.web.app/verify/otp', 'customLink' => 'bank-offer'])->assertSessionHasNoErrors();
        $alert = SecurityAlert::sole();
        $this->assertSame(['risky_link', 'high', 'open'], [$alert->type, $alert->severity, $alert->status]);
        $this->assertNotEmpty($alert->reasons);

        // The same link raises one alert, however often it is checked.
        app(SecurityAlerts::class)->inspect(Link::first());
        $this->assertSame(2, SecurityAlert::sole()->occurrences);

        $this->actingAs($this->admin())->get('/admin/alerts')->assertOk()->assertSee('sbi-kyc-update.web.app')->assertSee('imitates');
        $this->get('/admin')->assertOk()->assertSee('1 alert to review');
        $this->actingAs(User::factory()->create())->get('/admin/alerts')->assertRedirect('/dashboard');
    }

    public function test_every_admin_list_offers_a_visit_and_asks_first_when_a_link_is_risky(): void
    {
        $risky = $this->suspicious();
        $normal = Link::create(['url' => 'https://example.com/menu', 'shortened_url' => 'menu-card']);
        $this->actingAs($this->admin());

        foreach (['/admin/alerts', '/admin', '/admin/links', route('admin.link.analytics', $risky->id)] as $page) {
            $this->assertMatchesRegularExpression('~<a[^>]+href="https://sbi-kyc-update\.web\.app/verify/otp"[^>]+rel="noopener noreferrer"[^>]+data-confirm=~', $this->get($page)->assertOk()->getContent(), $page);
        }
        $page = $this->get('/admin/links')->getContent();
        $this->assertSame(1, preg_match('~<a[^>]+href="https://example\.com/menu"[^>]*>~', $page, $link));
        $this->assertStringNotContainsString('data-confirm', $link[0]);

        $risky->delete();
        $this->get('/admin/deleted-records?type=links')->assertOk()->assertSee('title="Visit sbi-kyc-update.web.app"', false);

        // Stored text that is not a web address must never become clickable.
        $normal->forceFill(['url' => 'javascript:alert(1)'])->saveQuietly();
        $this->get('/admin/links')->assertOk()->assertDontSee('href="javascript:', false);
    }

    public function test_people_can_visit_their_own_links_from_the_dashboard(): void
    {
        $user = User::factory()->create();
        $link = Link::create(['user_id' => $user->id, 'url' => 'https://example.com/menu', 'shortened_url' => 'menu-card']);
        $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('aria-label="Visit menu-card"', false);
        $this->get(route('dashboard.link.analytics', $link->id))->assertOk()->assertSee('href="' . url('menu-card') . '" target="_blank"', false);
    }

    public function test_visitors_are_warned_while_a_link_is_under_review_and_direct_redirects_pause(): void
    {
        $owner = User::factory()->create();
        \App\Models\Subscription::create(['user_id' => $owner->id, 'plan' => 'pro', 'status' => 'active', 'current_period_ends_at' => now()->addMonth()]);
        $link = $this->suspicious($owner);
        $link->update(['direct' => true]);
        $this->get('/bank-offer')->assertOk()->assertSee('Take care with this link')->assertSee('Never enter an OTP')->assertSee('Continue to website');

        $this->actingAs($this->admin())->post(route('admin.alerts.resolve', SecurityAlert::sole()), ['action' => 'safe'])->assertSessionHas('success');
        $this->get('/bank-offer')->assertRedirect($link->url);
    }

    public function test_admin_can_block_a_link_and_undo_it(): void
    {
        $link = $this->suspicious();
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.alerts.resolve', SecurityAlert::sole()), ['action' => 'block'])->assertSessionHas('success');
        $this->get('/bank-offer')->assertForbidden()->assertSee('This destination is blocked.')->assertDontSee('Continue to website');
        $this->assertSame($admin->id, SecurityAlert::sole()->resolved_by);

        $owner = $link->user;
        $this->actingAs($owner)->put(route('dashboard.link.update', $link->id), ['remove_password' => 1])->assertForbidden();

        $this->actingAs($admin)->post(route('admin.link.unblock', $link->id))->assertSessionHas('success');
        $this->get('/bank-offer')->assertOk();
    }

    public function test_suspending_an_owner_disables_every_link_they_made(): void
    {
        $owner = User::factory()->create();
        $this->suspicious($owner);
        Link::create(['user_id' => $owner->id, 'url' => 'https://example.com/ok', 'shortened_url' => 'their-other-link']);
        $owner->createToken('links:key');
        $this->actingAs($this->admin())->post(route('admin.alerts.resolve', SecurityAlert::sole()), ['action' => 'ban'])->assertSessionHas('success');
        $this->assertTrue($owner->fresh()->is_banned);
        $this->assertSame(0, $owner->tokens()->count());
        $this->get('/their-other-link')->assertForbidden();

        // An administrator can never be suspended through an alert.
        $admin = $this->admin();
        $link = Link::create(['user_id' => $admin->id, 'url' => 'https://example.com', 'shortened_url' => 'admin-own']);
        $alert = app(SecurityAlerts::class)->raise('risky_link', 'high', 'test', ['test'], $link);
        $this->actingAs($admin)->post(route('admin.alerts.resolve', $alert), ['action' => 'ban'])->assertSessionHas('error');
        $this->assertFalse($admin->fresh()->is_banned);
    }

    public function test_visitor_reports_are_counted_once_per_network_and_do_not_reveal_links(): void
    {
        $link = Link::create(['url' => 'https://example.com', 'shortened_url' => 'reported']);
        $answer = null;
        foreach (['198.51.100.1', '198.51.100.1', '198.51.100.2', '198.51.100.3'] as $ip) {
            $this->withServerVariables(['REMOTE_ADDR' => $ip])->post('/report', ['link' => 'https://tinyurls.in/reported', 'reason' => 'scam', 'details' => 'Came by SMS'])->assertRedirect('/report');
            $answer = session('success');
        }
        $this->assertSame(3, DB::table('link_reports')->where('link_id', $link->id)->count());
        $this->assertSame('high', SecurityAlert::sole()->severity);
        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.9'])->post('/report', ['link' => 'no-such-link', 'reason' => 'scam'])->assertSessionHas('success', $answer);
        $this->assertSame(1, SecurityAlert::count());
    }

    public function test_scan_covers_older_links_and_spots_click_spikes(): void
    {
        $old = Link::create(['url' => 'https://paypa1-account.top/login', 'shortened_url' => 'old-scam']);
        $busy = Link::create(['url' => 'https://example.com/viral', 'shortened_url' => 'busy']);
        DB::table('link_clicks')->insert(array_fill(0, 5, ['link_id' => $busy->id, 'created_at' => now()]));
        $this->artisan('links:scan --spike=5')->assertSuccessful();
        $this->assertTrue(SecurityAlert::where('link_id', $old->id)->where('type', 'risky_link')->exists());
        $this->assertTrue(SecurityAlert::where('link_id', $busy->id)->where('type', 'click_spike')->exists());
        $this->assertNotNull($old->fresh()->risk_scanned_at);
    }

    public function test_alert_emails_are_off_until_enabled_and_sent_once(): void
    {
        Mail::fake();
        $this->suspicious();
        $this->artisan('alerts:notify');
        Mail::assertNothingSent();
        $this->actingAs($this->admin())->put(route('admin.alerts.notifications'), ['email_enabled' => 1, 'email' => 'owner@example.com'])->assertSessionHas('success');
        $this->artisan('alerts:notify');
        $this->artisan('alerts:notify');
        Mail::assertSent(SecurityAlertDigest::class, 1);
        Mail::assertSent(SecurityAlertDigest::class, fn ($mail) => $mail->hasTo('owner@example.com') && str_contains($mail->render(), '/admin/alerts'));
    }

    public function test_a_visitor_is_never_recorded_as_the_submitter_of_an_unsafe_link(): void
    {
        config(['services.google.safe_browsing_key' => 'test']);
        $link = Link::create(['url' => 'https://example.com/turned-bad', 'shortened_url' => 'turned-bad']);
        Http::fake(['safebrowsing.googleapis.com/*' => Http::response(['matches' => [['threatType' => 'MALWARE']]])]);
        $this->actingAs(User::factory()->create())->get('/turned-bad')->assertForbidden();
        $this->assertSame(0, UnsafeUrl::count());
        $this->assertSame(['unsafe_destination', 'high', $link->id], [SecurityAlert::sole()->type, SecurityAlert::sole()->severity, SecurityAlert::sole()->link_id]);
    }

    public function test_guessing_short_links_and_passwords_is_limited(): void
    {
        for ($try = 0; $try < 60; $try++) {
            \Illuminate\Support\Facades\RateLimiter::hit('alias-miss:' . \App\Support\Pii::ip('127.0.0.1'), 600);
        }
        $this->get('/random-guess')->assertStatus(429);

        $admin = $this->admin();
        for ($try = 1; $try <= 20; $try++) {
            $this->withServerVariables(['REMOTE_ADDR' => "203.0.113.$try"])->post('/login', ['email' => $admin->email, 'password' => 'wrong']);
        }
        $this->assertSame(['login_attack', 'high', $admin->id], [SecurityAlert::sole()->type, SecurityAlert::sole()->severity, SecurityAlert::sole()->user_id]);
        $this->actingAs($admin)->get('/admin/alerts')->assertOk()->assertSee('administrator account');
    }
}
