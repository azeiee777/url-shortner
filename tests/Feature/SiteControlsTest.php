<?php

namespace Tests\Feature;

use App\Models\BillingCheckout;
use App\Models\Celebration;
use App\Models\Link;
use App\Models\QrCode;
use App\Models\User;
use App\Support\LaunchOffer;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SiteControlsTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_carries_the_scroll_journey_and_works_without_it(): void
    {
        $page = $this->get('/')->assertOk()->getContent();
        foreach (['link', 'shield', 'qr', 'share', 'chart'] as $who) {
            // Each character needs all three resting places, or it would vanish part of the way down.
            $this->assertStringContainsString("data-dock=\"$who\"", $page);
            $this->assertStringContainsString("data-slot=\"$who\"", $page);
            $this->assertStringContainsString("data-arrive=\"$who\"", $page);
            $this->assertFileExists(public_path("images/crew/$who.webp"));
        }
        $this->assertStringContainsString('check it for scams', strip_tags($page));
    }

    public function test_phone_tab_bar_never_shares_the_screen_with_google_ads(): void
    {
        $user = User::factory()->create();
        config(['ads.enabled' => true, 'ads.client' => 'ca-pub-1234567890123456']);
        $withAds = $this->actingAs($user)->get('/dashboard')->assertOk()->getContent();
        $this->assertSame(str_contains($withAds, 'adsbygoogle.js'), !str_contains($withAds, 'class="tabbar"'));

        config(['ads.enabled' => false]);
        $this->get('/dashboard')->assertOk()->assertSee('class="tabbar"', false)->assertDontSee('adsbygoogle.js', false);
    }

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function sellable(): void
    {
        config(['services.dodo.api_key' => 'test', 'services.dodo.webhook_key' => 'test', 'services.dodo.base_url' => 'https://test.dodopayments.com',
            'services.dodo.pro_monthly_product_id' => 'monthly', 'services.dodo.pro_lifetime_product_id' => 'lifetime']);
    }

    private function sell(int $count): void
    {
        for ($number = 1; $number <= $count; $number++) {
            DB::table('founding_offer_purchases')->insert(['billing_interval' => 'lifetime', 'provider_customer_id' => "c$number", 'provider_transaction_id' => "t$number", 'purchased_at' => now()]);
        }
    }

    public function test_admin_turns_google_ads_on_and_off_for_the_whole_site(): void
    {
        config(['ads.enabled' => true]);
        $this->get('/tools/qr-code')->assertSee('adsbygoogle.js', false);
        $this->get('/guides')->assertSee('adsbygoogle.js', false);
        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/ads')->assertOk()->assertSee('name="enabled" value="1" checked', false);
        $this->put('/admin/ads', ['auto' => 1, 'pages' => ['tools' => 1]])->assertSessionHas('success');
        auth()->logout();
        foreach (['/', '/tools/qr-code', '/guides'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('adsbygoogle', false);
        }

        config(['ads.enabled' => false]);
        $this->actingAs($admin)->put('/admin/ads', ['enabled' => 1, 'pages' => ['home' => 1, 'tools' => 1], 'slots' => ['inline' => '1234567890']])->assertSessionHasNoErrors();
        auth()->logout();
        $home = $this->get('/')->assertOk()->assertSee('data-ad-slot="1234567890"', false)->assertSee('Advertisement');
        $this->assertStringContainsString("'strict-dynamic'", $home->headers->get('Content-Security-Policy'));
        $this->get('/guides')->assertDontSee('adsbygoogle', false);
        $this->get('/pricing')->assertDontSee('adsbygoogle', false);

        $this->actingAs($admin)->put('/admin/ads', ['slots' => ['inline' => '"><script>']])->assertSessionHasErrors('slots.inline');
        $this->actingAs(User::factory()->create())->put('/admin/ads', ['enabled' => 1])->assertRedirect('/dashboard');
    }

    /** With ads on, browsers run only scripts that carry the nonce, whatever site they come from. */
    public function test_our_own_scripts_carry_the_nonce_wherever_ads_run(): void
    {
        config(['ads.enabled' => true]);
        $check = function (string $path) {
            $page = $this->get($path)->assertOk();
            preg_match("/'nonce-([^']+)'/", $page->headers->get('Content-Security-Policy'), $policy);
            preg_match_all('/<script(?![^>]*application\/)[^>]*>/', $page->getContent(), $scripts);
            $this->assertNotEmpty($scripts[0], $path);
            foreach ($scripts[0] as $script) {
                $this->assertStringContainsString('nonce="' . $policy[1] . '"', $script, $path);
            }
        };
        foreach (['home', 'cards.index', 'tools.index', 'tools.qr-code', 'tools.utm-builder', 'tools.whatsapp-qr', 'guides.index', 'celebration.index', 'pricing', 'login'] as $name) {
            $check(route($name));
        }
        $this->actingAs(User::factory()->create(['email_verified_at' => now()]));
        foreach (['/dashboard', '/cards'] as $path) {
            $check($path);
        }
    }

    public function test_launch_offer_shows_only_real_numbers_and_closes_itself(): void
    {
        $this->get('/')->assertDontSee('data-offer', false);
        $this->sellable();
        $this->get('/')->assertOk()->assertSee('10 places left')->assertSee('Be the first of 10')->assertDontSee('data-countdown', false);

        $this->sell(6);
        BillingCheckout::create(['user_id' => User::factory()->create()->id, 'token' => 'x', 'plan' => 'pro', 'billing_interval' => 'lifetime',
            'provider_product_id' => 'lifetime', 'checkout_url' => 'https://test.checkout.dodopayments.com/x', 'expires_at' => now()->addDay()]);
        $this->get('/')->assertSee('Only 3 places left')->assertSee('6 of 10 sold')->assertSee('1 in checkout now');

        $this->travel(26)->hours();
        $this->sellMore(4);
        $this->assertNull(LaunchOffer::current());
        $this->get('/')->assertDontSee('data-offer', false);
        $this->get('/pricing')->assertSee('Founding offer filled');
    }

    private function sellMore(int $count): void
    {
        for ($number = 1; $number <= $count; $number++) {
            DB::table('founding_offer_purchases')->insert(['billing_interval' => 'lifetime', 'provider_customer_id' => "m$number", 'provider_transaction_id' => "n$number", 'purchased_at' => now()]);
        }
    }

    public function test_admin_offer_limits_and_deadline_are_enforced(): void
    {
        $this->sellable();
        $admin = $this->admin();
        $this->actingAs($admin)->put('/admin/offers', ['enabled' => 1, 'lifetime_places' => 3, 'monthly_places' => 100, 'ends_at' => now()->addHours(5)->format('Y-m-d\TH:i')])->assertSessionHas('success');
        auth()->logout();
        $this->get('/')->assertSee('Only 3 places left')->assertSee('data-countdown', false);
        $this->travel(6)->hours();
        $this->get('/')->assertDontSee('data-offer', false);
        $this->actingAs(User::factory()->create())->post('/billing/checkout', ['plan' => 'pro', 'interval' => 'lifetime'])->assertSessionHas('error');

        $this->sell(2);
        $this->actingAs($admin)->put('/admin/offers', ['lifetime_places' => 1, 'monthly_places' => 100])->assertSessionHasErrors('lifetime_places');
        $this->put('/admin/offers', ['lifetime_places' => 5, 'monthly_places' => 100])->assertSessionHas('success');
        auth()->logout();
        $this->assertNull(LaunchOffer::current());
    }

    public function test_qr_codes_are_saved_once_and_reuse_the_same_short_link(): void
    {
        $user = User::factory()->create();
        foreach ([1, 2] as $attempt) {
            $response = $this->actingAs($user)->postJson('/tools/qr-code/generate', ['url' => 'https://example.com/menu', 'trackable' => true, 'preset' => 'lg'])->assertOk()->assertJsonPath('trackable', true);
        }
        $link = Link::sole();
        $this->assertSame(url($link->shortened_url), $response->json('text'));
        $this->assertSame([$link->id, 'lg'], [QrCode::sole()->link_id, QrCode::sole()->preset]);

        $this->postJson('/tools/qr-code/generate', ['url' => 'https://example.com/menu'])->assertOk()->assertJsonPath('text', 'https://example.com/menu');
        $this->postJson('/tools/qr-code/generate', ['url' => 'https://bit.ly/x'])->assertJsonValidationErrors('url');
        $this->get('/dashboard?tab=qr')->assertOk()->assertSee('data-qr="' . url($link->shortened_url) . '"', false);
        $this->get('/tools/qr-code?link=' . $link->shortened_url)->assertSee('data-text="' . url($link->shortened_url) . '"', false);

        $stranger = User::factory()->create();
        $this->actingAs($stranger)->get('/tools/qr-code?link=' . $link->shortened_url)->assertDontSee('data-text="' . url($link->shortened_url) . '"', false);
    }

    public function test_long_addresses_are_accepted(): void
    {
        $url = 'https://example.com/?q=' . str_repeat('a', 1900);
        $this->actingAs(User::factory()->create())->post('/shorten', ['url' => $url])->assertSessionHasNoErrors();
        $this->assertSame($url, Link::sole()->url);
        $this->post('/shorten', ['url' => $url . str_repeat('b', 300)])->assertSessionHasErrors('url');
    }

    public function test_account_owner_can_change_their_password_and_close_the_account(): void
    {
        $user = User::factory()->create(['password' => Hash::make('current-password')]);
        $this->actingAs($user)->get('/account')->assertOk()->assertSee($user->email);
        $this->put('/account/password', ['current_password' => 'wrong', 'password' => 'brand-new-password', 'password_confirmation' => 'brand-new-password'])->assertSessionHasErrors('current_password');
        $this->put('/account/password', ['current_password' => 'current-password', 'password' => 'brand-new-password', 'password_confirmation' => 'brand-new-password'])->assertSessionHas('success');
        $this->assertTrue(Hash::check('brand-new-password', $user->fresh()->password));
        $this->get('/account')->assertOk();
        $this->put('/account', ['name' => 'New Name'])->assertSessionHas('success');
        $this->assertSame('New Name', $user->fresh()->name);
        $this->delete('/account', ['password' => 'brand-new-password'])->assertRedirect('/');
        $this->assertGuest();
        $this->assertSoftDeleted('users', ['id' => $user->id]);
        $this->actingAs($this->admin())->delete('/account', ['password' => 'password'])->assertSessionHas('error');
    }

    public function test_celebration_photos_lose_hidden_data_and_only_the_owner_can_remove_the_page(): void
    {
        if (!extension_loaded('gd')) {
            $this->markTestSkipped('Photo uploads need the GD extension.');
        }
        $owner = User::factory()->create();
        $file = UploadedFile::fake()->image('result.png', 300, 200);
        file_put_contents($file->getRealPath(), '<?php echo "smuggled"; ?> GPS-LOCATION', FILE_APPEND);
        $this->actingAs($owner)->post('/celebration', ['name' => 'Priya', 'class_name' => '12th', 'score' => 94.5, 'photo' => $file])->assertSessionHasNoErrors();
        $page = Celebration::sole();
        $saved = public_path($page->photo_path);
        try {
            $this->assertStringEndsWith('.jpg', $saved);
            $this->assertStringNotContainsString('GPS-LOCATION', file_get_contents($saved));
        } finally {
            @unlink($saved);
        }
        auth()->logout();
        $this->get('/celebration/' . $page->slug)->assertOk()->assertSee('Priya')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->actingAs(User::factory()->create())->delete('/celebration/' . $page->slug)->assertNotFound();
        $this->actingAs($owner)->delete('/celebration/' . $page->slug)->assertSessionHas('success');
        $this->get('/celebration/' . $page->slug)->assertNotFound();
    }

    public function test_www_visitors_reach_the_canonical_address_and_settings_survive_a_missing_table(): void
    {
        config(['app.url' => 'https://tinyurls.in']);
        $this->get('https://www.tinyurls.in/guides?utm_source=x')->assertStatus(301)->assertRedirect('https://tinyurls.in/guides?utm_source=x');
        $this->post('https://www.tinyurls.in/start', ['url' => 'nope'])->assertStatus(302);

        \Illuminate\Support\Facades\Schema::drop('site_settings');
        Settings::forget();
        $this->get('https://tinyurls.in/')->assertOk();
    }

    public function test_every_admin_page_and_guide_renders(): void
    {
        $this->actingAs($this->admin());
        foreach (app('router')->getRoutes() as $route) {
            if (str_starts_with($route->uri(), 'admin') && in_array('GET', $route->methods(), true) && !str_contains($route->uri(), '{') && !str_contains($route->uri(), 'mail')) {
                $this->get('/' . $route->uri())->assertOk();
            }
        }
        foreach (\App\Support\Guides::all() as $guide) {
            $html = $this->get('/guides/' . $guide['slug'])->assertOk()->assertSee($guide['title'])->getContent();
            preg_match_all('~<article class="prose">.*?</article>~s', $html, $body);
            preg_match_all('~href="(/[^"#]*)~', $body[0][0], $links);
            foreach (array_unique($links[1]) as $path) {
                $this->assertContains($this->get($path)->status(), [200, 302], "{$guide['slug']} links to $path");
            }
        }
        $this->get('/guides/not-a-guide')->assertNotFound();
        $this->get('/guides/..%2f..%2fREADME')->assertNotFound();
    }
}
