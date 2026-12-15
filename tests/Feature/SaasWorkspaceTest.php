<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\LinkClick;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Stevebauman\Location\Facades\Location;
use Tests\TestCase;

class SaasWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    private function account(string $plan = 'free'): User
    {
        $user = User::factory()->create();
        if ($plan !== 'free') {
            Subscription::create(['user_id' => $user->id, 'plan' => $plan, 'status' => 'active', 'current_period_ends_at' => now()->addMonth()]);
        }
        return $user;
    }

    private function link(User $user, array $extra = []): Link
    {
        return Link::create(array_merge(['user_id' => $user->id, 'url' => 'https://example.com/article', 'shortened_url' => 'link-' . bin2hex(random_bytes(4))], $extra));
    }

    public function test_public_pages_render_and_billing_never_has_ads(): void
    {
        foreach (['/', '/about', '/contact', '/pricing', '/privacy-policy', '/legal/terms', '/legal/refunds', '/login', '/register', '/forgot-password', '/tools/qr-code', '/celebration'] as $path) {
            $response = $this->get($path)->assertOk();
            if (in_array($path, ['/pricing', '/login', '/register', '/privacy-policy', '/legal/terms', '/legal/refunds'])) {
                $response->assertDontSee('data-ad-placement', false)->assertDontSee('adsbygoogle.js', false);
            }
        }
    }

    public function test_pricing_shows_free_monthly_and_lifetime_as_three_cards(): void
    {
        $response = $this->get('/pricing')->assertOk()
            ->assertSee('Free', false)
            ->assertSee('Pro Monthly', false)
            ->assertSee('Pro Lifetime', false)
            ->assertSee('$2 <small>/ month</small>', false)
            ->assertSee('$10 <small>one time</small>', false);

        $this->assertSame(3, substr_count($response->getContent(), 'class="plan-card'));
    }

    public function test_free_home_has_one_contextual_promotion_and_paid_home_has_none(): void
    {
        $response = $this->get('/')->assertOk();
        $this->assertSame(1, substr_count($response->getContent(), 'data-ad-placement='));
        $response->assertDontSee('data-ad-placement="top"', false)->assertDontSee('data-ad-placement="bottom"', false);
        $this->assertLessThan(strpos($response->getContent(), 'data-ad-placement='), strpos($response->getContent(), 'id="link-possibilities"'));
        $this->actingAs($this->account('pro'))->get('/')->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk()->assertDontSee('data-ad-placement', false)->assertDontSee('adsbygoogle.js', false);
    }

    public function test_ad_provider_is_gated_by_plan_and_sensitive_route(): void
    {
        config(['ads.enabled' => true, 'ads.slots.bottom' => '1234567890']);
        $this->get('/tools/qr-code')->assertOk()->assertSee('adsbygoogle.js', false)->assertSee('data-ad-slot="1234567890"', false);
        $this->get('/about')->assertOk()->assertDontSee('data-ad-placement', false)->assertDontSee('adsbygoogle.js', false);
        $this->get('/contact')->assertOk()->assertDontSee('data-ad-placement', false)->assertDontSee('adsbygoogle.js', false);
        $this->get('/login')->assertDontSee('adsbygoogle.js', false);
        $this->actingAs($this->account('pro'))->get('/tools/qr-code')->assertDontSee('adsbygoogle.js', false)->assertDontSee('data-ad-placement', false);
    }

    public function test_adsense_auto_ads_can_run_without_fixed_ad_slots(): void
    {
        config([
            'ads.enabled' => true,
            'ads.slots.inline' => null,
            'ads.slots.bottom' => null,
        ]);

        // The homepage stays clear of Google ads until an administrator turns them on there.
        $this->get('/')->assertOk()->assertDontSee('adsbygoogle.js', false);

        $this->get('/tools/qr-code')
            ->assertOk()
            ->assertSee('adsbygoogle.js?client=ca-pub-2098203324258204', false)
            ->assertSee('data-overlays="bottom"', false)
            ->assertDontSee('data-ad-slot=', false);

        $this->get('/pricing')
            ->assertOk()
            ->assertDontSee('adsbygoogle.js', false);

        $this->actingAs($this->account('pro'))->get('/dashboard')
            ->assertOk()
            ->assertDontSee('adsbygoogle.js', false);
    }

    public function test_destination_preview_is_required_private_and_never_loads_ads(): void
    {
        config(['ads.enabled' => true]);
        $link = $this->link($this->account());

        $this->get(route('link.preview', $link->shortened_url))
            ->assertOk()
            ->assertSee('example.com')
            ->assertSee('https://example.com/article')
            ->assertSee(route('link.continue', $link->shortened_url), false)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertDontSee('adsbygoogle.js', false)
            ->assertDontSee('data-ad-placement', false);

        $this->assertSame(1, (int) $link->fresh()->click_count);
        $this->assertDatabaseCount('link_clicks', 1);

        $link->update(['password_hash' => Hash::make('only-for-test')]);
        $this->get(route('link.preview', $link->shortened_url))
            ->assertOk()
            ->assertSee('This link is password protected')
            ->assertDontSee('https://example.com/article');

        $link->update(['expires_at' => now()->subMinute()]);
        $this->get(route('link.preview', $link->shortened_url))->assertStatus(410)->assertDontSee('https://example.com/article');
        $this->get(route('link.preview', 'missing-preview-link'))->assertNotFound();
    }

    public function test_plan_entitlements_expiry_and_legacy_subscriptions(): void
    {
        $user = $this->account('pro');
        $this->assertTrue($user->hasFeature('csv_export'));
        $this->assertTrue($user->hasFeature('api_access'));
        $this->assertSame(730, $user->analyticsRetentionDays());
        $subscription = $user->subscriptions()->first();
        $subscription->update(['status' => 'cancelled']);
        $this->assertTrue($user->isPro());
        $subscription->update(['current_period_ends_at' => now()->subMinute()]);
        $this->assertSame('free', $user->plan());
        $subscription->update(['status' => 'active', 'plan' => 'annual', 'current_period_ends_at' => now()->addYear()]);
        $this->assertSame('pro', $user->plan());
        $subscription->update(['plan' => 'growth']);
        $this->assertSame('pro', $user->plan());
        $subscription->update(['plan' => 'unrecognized']);
        $this->assertSame('free', $user->plan());
    }

    public function test_signed_in_pages_render_for_each_plan(): void
    {
        foreach (['free', 'pro'] as $plan) {
            $user = $this->account($plan);
            $link = $this->link($user);
            foreach (['/dashboard', '/dashboard?tab=qr', '/dashboard/analytics', '/dashboard/links/' . $link->id . '/analytics', '/dashboard/link/' . $link->id . '/edit', '/dashboard/api', '/billing/manage', '/billing/success'] as $path) {
                $response = $this->actingAs($user)->get($path)->assertOk();
                if ($plan !== 'free') {
                    $response->assertDontSee('data-ad-placement', false)->assertDontSee('adsbygoogle.js', false);
                }
            }
        }
        $this->get('/dashboard/bulk')->assertOk();
    }

    public function test_free_shortening_preserves_existing_links_and_disallows_paid_controls(): void
    {
        $user = $this->account();
        $existing = $this->link($user);
        $this->actingAs($user)->postJson('/shorten', ['url' => 'https://example.com/new', 'customLink' => 'fresh-link', 'password' => 'secret-password'])->assertOk();
        $this->assertDatabaseHas('links', ['id' => $existing->id, 'url' => $existing->url]);
        $this->assertDatabaseHas('links', ['shortened_url' => 'fresh-link', 'password_hash' => null, 'user_id' => $user->id]);
        $this->postJson('/shorten', ['url' => 'https://example.com', 'customLink' => 'pricing'])->assertStatus(422);
        $this->postJson('/shorten', ['url' => 'javascript:alert(1)'])->assertStatus(422);
    }

    public function test_referrer_breakdown_normalizes_direct_traffic_and_preserves_scope(): void
    {
        $owner = $this->account('pro');
        $link = $this->link($owner);
        $other = $this->link($this->account());
        foreach ([null, '', 'Direct', 'https://example.com', 'https://example.com'] as $referrer) {
            DB::table('link_clicks')->insert(['link_id' => $link->id, 'created_at' => now(), 'referrer' => $referrer]);
        }
        DB::table('link_clicks')->insert(['link_id' => $other->id, 'created_at' => now(), 'referrer' => 'other-account']);
        DB::table('link_clicks')->insert(['link_id' => $link->id, 'created_at' => now()->subDays(40), 'referrer' => 'outside-window']);
        foreach (['/dashboard/analytics', '/dashboard/links/'.$link->id.'/analytics'] as $path) {
            $this->actingAs($owner)->get($path)->assertOk()->assertViewHas('data', function ($data) {
                return $data['totalClicks'] === 5
                    && $data['referrers']->pluck('count', 'referrer')->map(fn ($count) => (int) $count)->all()
                        === ['Direct' => 3, 'https://example.com' => 2];
            });
        }
    }

    public function test_link_edits_are_owner_scoped_and_keep_alias(): void
    {
        $owner = $this->account('pro');
        $link = $this->link($owner);
        $this->actingAs($owner)->put('/dashboard/link/' . $link->id, ['url' => 'https://example.com/new?keep=1#section', 'utm_source' => 'email', 'password' => 'new-secret-pass'])->assertRedirect('/dashboard');
        $link->refresh();
        $this->assertSame('https://example.com/new?keep=1&utm_source=email#section', $link->url);
        $this->assertTrue(Hash::check('new-secret-pass', $link->password_hash));
        $this->actingAs($this->account('pro'))->putJson('/dashboard/link/' . $link->id, ['url' => 'https://example.com/stolen'])->assertNotFound();
        $this->get('/dashboard/links/' . $link->id . '/analytics')->assertNotFound();
        $this->delete('/dashboard/link/' . $link->id)->assertNotFound();
    }

    public function test_downgrade_keeps_links_and_allows_removing_restrictions_only(): void
    {
        $user = $this->account();
        $link = $this->link($user, ['password_hash' => Hash::make('secret-password'), 'expires_at' => now()->subDay()]);
        $this->actingAs($user)->putJson('/dashboard/link/' . $link->id, ['url' => 'https://example.com/no'])->assertForbidden();
        $this->put('/dashboard/link/' . $link->id, ['remove_password' => 1, 'remove_expiry' => 1, 'url' => 'https://example.com/ignored'])->assertRedirect('/dashboard');
        $this->assertDatabaseHas('links', ['id' => $link->id, 'url' => 'https://example.com/article', 'password_hash' => null, 'expires_at' => null]);
    }

    public function test_unlock_expiry_and_changed_password_invalidation(): void
    {
        Location::shouldReceive('get')->andReturn(false);
        $link = $this->link($this->account(), ['password_hash' => Hash::make('secret-password')]);
        $this->get('/' . $link->shortened_url)->assertOk()->assertSee('password protected')->assertDontSee($link->url, false)->assertDontSee('data-ad-placement', false);
        $this->post('/' . $link->shortened_url . '/unlock', ['password' => 'wrong-password'])->assertSessionHasErrors('password');
        $this->post('/' . $link->shortened_url . '/unlock', ['password' => 'secret-password'])->assertRedirect('/' . $link->shortened_url);
        $this->get('/' . $link->shortened_url)->assertOk()->assertSee('Continue to website')->assertHeader('Cache-Control', 'max-age=0, no-store, private');
        $link->update(['password_hash' => Hash::make('replacement-password')]);
        $this->get('/' . $link->shortened_url)->assertOk()->assertSee('password protected');
        $link->update(['expires_at' => now()->subMinute()]);
        $this->get('/' . $link->shortened_url)->assertStatus(410)->assertDontSee('adsbygoogle.js', false);
    }

    public function test_analytics_are_scoped_filtered_and_export_is_formula_safe(): void
    {
        $user = $this->account('pro');
        $link = $this->link($user, ['campaign' => 'Launch']);
        $other = $this->link($this->account());
        foreach ([[$link, 1, '=HYPERLINK("bad")'], [$link, 100, 'old'], [$other, 1, 'other-account']] as [$record, $days, $referrer]) {
            DB::table('link_clicks')->insert(['link_id' => $record->id, 'created_at' => now()->subDays($days), 'referrer' => $referrer, 'country' => 'India']);
        }
        $this->actingAs($user)->get('/dashboard/analytics?days=30&campaign=Launch')->assertOk()->assertViewHas('data', function ($data) { return $data['totalClicks'] === 1; });
        $export = $this->get('/dashboard/analytics/export?days=30&campaign=Launch')->assertOk();
        $csv = $export->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringNotContainsString('other-account', $csv);
        $this->assertStringNotContainsString('old', $csv);
        $this->get('/dashboard/analytics?days=365')->assertViewHas('data', function ($data) { return $data['totalClicks'] === 2; });
        $this->actingAs($this->account())->getJson('/dashboard/analytics?days=365')->assertStatus(422);
        $this->getJson('/dashboard/analytics/export')->assertForbidden();
    }

    public function test_analytics_explorer_includes_every_country_without_duplicate_filters(): void
    {
        $user = $this->account('pro');
        $link = $this->link($user);
        for ($index = 1; $index <= 18; $index++) {
            DB::table('link_clicks')->insert([
                'link_id' => $link->id,
                'country' => sprintf('Country %02d', $index),
                'created_at' => now(),
            ]);
        }

        $this->actingAs($user)->get('/dashboard/analytics')
            ->assertOk()
            ->assertSee('Explore all 18 countries')
            ->assertSee('Country 18')
            ->assertDontSee('class="analytics-filter-panel"', false);

        $user->forceFill(['is_admin' => true])->save();
        $this->actingAs($user)->get('/admin/analytics')
            ->assertOk()
            ->assertSee('Explore all 18 countries')
            ->assertSee('Country 18')
            ->assertSee('class="analytics-filter-panel', false);
    }

    public function test_bulk_reports_individual_failures_without_discarding_successes(): void
    {
        $this->actingAs($this->account('pro'))->post('/dashboard/bulk', ['urls' => "https://example.com/one\nnot-a-url\nhttps://example.com/two", 'campaign' => 'Batch'])->assertRedirect('/dashboard/bulk')->assertSessionHas('bulk_results', function ($rows) { return count($rows) === 3 && isset($rows[0]['short_url'], $rows[1]['error'], $rows[2]['short_url']); });
        $this->assertDatabaseCount('links', 2);
        $this->actingAs($this->account())->postJson('/dashboard/bulk', ['urls' => 'https://example.com'])->assertForbidden();
    }

    public function test_api_is_scoped_quota_limited_and_revocable(): void
    {
        $user = $this->account('pro');
        $token = $user->createToken('links:automation', ['links:read', 'links:write']);
        $headers = ['Authorization' => 'Bearer ' . $token->plainTextToken];
        $other = $this->link($this->account());
        $this->getJson('/api/v1/links/' . $other->id, $headers)->assertNotFound();
        $created = $this->postJson('/api/v1/links', ['url' => 'https://example.com/api', 'password' => 'secret-password'], $headers)->assertCreated()->assertJsonPath('data.password_protected', true);
        $this->assertArrayNotHasKey('password_hash', $created->json('data'));
        $this->assertDatabaseHas('api_link_usage', ['user_id' => $user->id, 'created_count' => 1]);
        config(['plans.tiers.pro.api_monthly_limit' => 1]);
        $user->links()->delete();
        $this->postJson('/api/v1/links', ['url' => 'https://example.com/second'], $headers)->assertStatus(429);
        $user->subscriptions()->update(['status' => 'expired']);
        $this->getJson('/api/v1/links', $headers)->assertForbidden();
        $token->accessToken->delete();
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/v1/links', $headers)->assertUnauthorized();
    }

    public function test_read_only_api_key_cannot_create(): void
    {
        $user = $this->account('pro');
        $key = $user->createToken('links:readonly', ['links:read']);
        $this->postJson('/api/v1/links', ['url' => 'https://example.com'], ['Authorization' => 'Bearer ' . $key->plainTextToken])->assertForbidden();
        $this->assertDatabaseCount('links', 0);
    }
}
