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
                ->assertSee('class="dashboard-date-actions"', false)
                ->assertSee('@media(max-width:600px)', false)
                ->assertSee('grid-template-columns:minmax(0,1fr)', false)
                ->assertSee('min-width:0; max-width:100%', false);
        }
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
            ->assertSee('table-layout:fixed', false)->assertSee('white-space:normal; overflow-wrap:anywhere', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertViewHas('events', fn ($events) => $events->total() === 27 && $events->count() === 25 && str_contains($events->nextPageUrl(), 'event=link.created'));
    }
}
