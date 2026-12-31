<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ResponsiveSecurityLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_both_dashboards_share_stacked_mobile_date_fields_and_grouped_actions(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach (['dashboard', 'admin.dashboard'] as $route) {
            $this->get(route($route))->assertOk()
                ->assertSee('class="dashboard-date-filter"', false)->assertSee('class="dashboard-date-actions"', false)
                ->assertSee('css/workspace.css', false);
        }
        // One flexible grid: fields share a row when they fit and stack when they do not.
        $css = file_get_contents(public_path('css/workspace.css'));
        $this->assertMatchesRegularExpression('/\.dashboard-date-filter \{[^}]*repeat\(auto-fit, minmax\(min\(100%/', $css);
    }

    public function test_security_table_wraps_long_records_escapes_content_and_preserves_filtered_pagination(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        for ($i = 0; $i < 27; $i++) {
            DB::table('security_events')->insert([
                'user_id' => $admin->id, 'link_id' => 123,
                'event' => 'link.created', 'ip_address' => '2001:db8:1234:5678:abcd:ef01:2345:6789',
                'country' => 'Test country', 'city' => 'Test city',
                'route' => 'links.store', 'user_agent' => '<script>alert(1)</script>'.str_repeat('long-signature', 30),
                'destination_url' => 'https://example.com/'.str_repeat('long-path', 40),
                'created_at' => now(),
            ]);
        }
        $this->actingAs($admin)->get(route('admin.security-events', ['event' => 'link.created']))
            ->assertOk()->assertSee('Activity timeline')->assertSee('Browser signature')
            ->assertSee('class="table security-table"', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertViewHas('events', fn ($events) => $events->total() === 27 && $events->count() === 25 && str_contains($events->nextPageUrl(), 'event=link.created'));
    }
}
