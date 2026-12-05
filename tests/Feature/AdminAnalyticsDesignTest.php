<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\User;
use App\Support\CountryFlags;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminAnalyticsDesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_technology_icons_cover_all_lists_and_untrusted_labels_have_safe_fallbacks(): void
    {
        $icons = \App\Support\TechnologyIcons::class;
        foreach (['mobile' => 'fas fa-mobile-screen-button', 'Tablet' => 'fas fa-tablet-screen-button', ' BOT ' => 'fas fa-robot', 'desktop' => 'fas fa-desktop'] as $label => $icon) {
            $this->assertSame($icon, $icons::for('devices', $label));
        }
        $this->assertSame('fab fa-chrome', $icons::for('browsers', 'Chrome'));
        $this->assertSame('fab fa-apple', $icons::for('os', 'iOS'));
        $this->assertSame('fas fa-globe', $icons::for('browsers', '<script>'));
        $this->assertSame('fas fa-microchip', $icons::for('os', null));
        $css = file_get_contents(public_path('vendor/fontawesome/css/all.min.css'));
        foreach (['devices' => ['mobile', 'tablet', 'desktop', 'bot', 'unknown'], 'browsers' => ['Chrome', 'Safari', 'Firefox', 'Edge', 'Opera', 'IE', 'unknown'], 'os' => ['Android', 'Windows', 'iOS', 'Linux', 'Ubuntu', 'unknown']] as $kind => $labels) {
            foreach ($labels as $label) {
                $class = explode(' ', $icons::for($kind, $label))[1];
                $this->assertStringContainsString('.'.$class.':before', $css);
            }
        }
        $admin = User::factory()->create(['is_admin' => true]);
        $link = Link::create(['user_id' => $admin->id, 'url' => 'https://example.com', 'shortened_url' => 'technology-icons']);
        DB::table('link_clicks')->insert(['link_id' => $link->id, 'device' => 'mobile', 'browser' => 'Chrome', 'os' => 'Android', 'created_at' => now()]);
        foreach (['/admin/analytics', '/admin/user/'.$admin->id.'/analytics'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk()
                ->assertSee('class="aa-tech-label"', false)->assertSee('class="aa-tech-icon" aria-hidden="true"', false)
                ->assertSee('fas fa-mobile-screen-button')->assertSee('fab fa-chrome')->assertSee('fab fa-android');
        }
    }

    public function test_local_flags_support_names_codes_aliases_and_safe_fallbacks(): void
    {
        foreach (['India' => 'in', 'Japan' => 'jp', 'Nigeria' => 'ng', 'South Africa' => 'za', 'US' => 'us', 'United States' => 'us', 'South Korea' => 'kr'] as $country => $code) {
            $this->assertSame($code, CountryFlags::code($country));
        }
        $this->assertNull(CountryFlags::code('../../secret'));
        $this->assertNull(CountryFlags::code(null));
        $this->assertNull(CountryFlags::code('Unknown'));
    }

    public function test_calendar_totals_direct_sources_and_personal_scope_are_consistent(): void
    {
        $this->travelTo(now()->setDate(2026, 9, 29)->setTime(12, 0));
        $admin = User::factory()->create(['is_admin' => true]);
        $other = User::factory()->create();
        $link = Link::create(['user_id' => $admin->id, 'url' => 'https://example.com', 'shortened_url' => 'admin-report']);
        $otherLink = Link::create(['user_id' => $other->id, 'url' => 'https://example.com', 'shortened_url' => 'other-report']);
        foreach ([now()->startOfDay()->subDays(6), now(), now()->startOfDay()->subDays(6)->subSecond(), now()->addDay()] as $index => $date) {
            DB::table('link_clicks')->insert(['link_id' => $link->id, 'country' => 'India', 'referrer' => $index === 0 ? null : '', 'created_at' => $date]);
        }
        DB::table('link_clicks')->insert(['link_id' => $otherLink->id, 'country' => 'Japan', 'referrer' => 'https://example.com', 'created_at' => now()]);
        $response = $this->actingAs($admin)->get('/admin/analytics?days=7')->assertOk();
        $data = $response->viewData('data');
        $this->assertSame(3, $data['totalClicks']);
        $this->assertEquals(3, $data['chartClicks']->sum());
        $this->assertSame(2, $data['activeLinks']);
        $this->assertEquals(2, $data['referrers']->firstWhere('referrer', '')->count);
        $this->actingAs($admin)->get('/admin/analytics?days=7&referrer=__direct__')->assertOk()->assertViewHas('data', fn ($data) => $data['totalClicks'] === 2);
        $this->actingAs($admin)->get('/admin/user/'.$admin->id.'/analytics?days=7')->assertOk()->assertViewHas('data', fn ($data) => $data['totalClicks'] === 2 && $data['countries']->count() === 1);
        $response->assertSee('vendor/flag-icons/flags/4x3/in.svg', false)->assertSee('Search countries')->assertSee('Next countries');
    }

    public function test_empty_view_and_untrusted_labels_are_safe(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin/analytics')->assertOk()->assertSee('No clicks in this view yet');
        $link = Link::create(['user_id' => $admin->id, 'url' => 'https://example.com', 'shortened_url' => 'safe-report']);
        DB::table('link_clicks')->insert(['link_id' => $link->id, 'country' => '<script>alert(1)</script>', 'referrer' => '<img src=x onerror=alert(1)>', 'created_at' => now()]);
        $this->get('/admin/analytics')->assertOk()->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('<img src=x onerror=alert(1)>', false)->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
        $this->actingAs(User::factory()->create())->get('/admin/analytics')->assertRedirect();
    }
}
