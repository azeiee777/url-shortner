<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\QrCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardDateFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_both_dashboards_filter_calendar_periods_and_inclusive_custom_dates(): void
    {
        $this->travelTo(now()->setDate(2026, 9, 29)->setTime(12, 0));
        $user = User::factory()->create(['is_admin' => true]);
        foreach (['2026-08-31 23:59:59', '2026-09-01 00:00:00', '2026-09-27 23:59:59', '2026-09-28 00:00:00', '2026-09-29 00:00:00', '2026-09-29 23:59:59', '2026-09-30 00:00:00'] as $i => $date) {
            Link::create(['user_id' => $user->id, 'url' => 'https://example.com/' . $i, 'shortened_url' => 'dated-' . $i])
                ->forceFill(['created_at' => $date])->save();
            QrCode::create(['user_id' => $user->id, 'url' => 'https://example.com/' . $i, 'preset' => 'default'])
                ->forceFill(['created_at' => $date])->save();
        }
        $this->actingAs($user);
        foreach (['all' => 7, 'today' => 2, 'week' => 3, 'month' => 5, 'custom' => 3] as $period => $count) {
            $query = ['period' => $period];
            if ($period === 'custom') $query += ['start_date' => '2026-09-28', 'end_date' => '2026-09-29'];
            $this->get(route('dashboard', $query))->assertOk()
                ->assertViewHas('links', fn ($links) => $links->total() === $count)
                ->assertViewHas('qrCodes', fn ($codes) => $codes->total() === $count)
                ->assertViewHas('dashboardStats', fn ($stats) => $stats['links'] === $count && $stats['qr'] === $count)
                ->assertSee('Presets update automatically.')
                ->assertDontSee('>Custom Date</option>', false);
            $this->get(route('admin.dashboard', $query))->assertOk()
                ->assertViewHas('stats', fn ($stats) => $stats['total_links'] === $count)
                ->assertViewHas('recentLinks', fn ($links) => $links->count() === $count)
                ->assertViewHas('chartData', fn ($chart) => (int) $chart->sum('count') === $count);
        }
        $this->travelBack();
    }

    public function test_invalid_ranges_are_rejected_on_both_dashboards(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach (['dashboard', 'admin.dashboard'] as $route) {
            foreach ([
                ['period' => 'invalid'],
                ['period' => 'custom'],
                ['period' => 'custom', 'start_date' => '2026-09-30', 'end_date' => '2026-09-01'],
                ['period' => 'custom', 'start_date' => '2026-02-30', 'end_date' => '2026-03-01'],
            ] as $query) {
                $this->from(route($route))->get(route($route, $query))->assertRedirect(route($route))->assertSessionHasErrors();
            }
        }
    }

    public function test_rolling_presets_and_chart_zero_days_match_the_selected_range(): void
    {
        $this->travelTo(now()->setDate(2026, 10, 3)->setTime(12, 0));
        $user = User::factory()->create(['is_admin' => true]);
        foreach (['2026-09-03 23:59:59', '2026-09-04 00:00:00', '2026-09-26 23:59:59', '2026-09-27 00:00:00', '2026-10-03 23:59:59', '2026-10-04 00:00:00'] as $i => $date) {
            Link::create(['user_id' => $user->id, 'url' => 'https://example.com/'.$i, 'shortened_url' => 'rolling-'.$i])->forceFill(['created_at' => $date])->save();
        }
        $this->actingAs($user);
        foreach (['last7' => [7, 2], 'last30' => [30, 4]] as $period => [$days, $count]) {
            $this->get('/dashboard?period='.$period)->assertOk()->assertViewHas('links', fn ($links) => $links->total() === $count);
            $this->get('/admin?period='.$period)->assertOk()
                ->assertViewHas('chartData', fn ($points) => $points->count() === $days && $points->sum('count') === $count && $points->where('count', 0)->count() === $days - $count)
                ->assertViewHas('stats', fn ($stats) => $stats['total_links'] === $count);
        }
        $this->get('/admin?period=custom&start_date=2026-09-28&end_date=2026-09-29')->assertOk()
            ->assertSee('No links were created in this date range.')->assertViewHas('chartData', fn ($points) => $points->count() === 2 && $points->sum('count') === 0);
        $this->travelBack();
    }

    public function test_long_chart_is_bounded_and_preserves_exact_totals(): void
    {
        $daily = collect([(object) ['date' => '2025-01-01', 'count' => 2], (object) ['date' => '2026-10-03', 'count' => 5]]);
        $range = ['start' => \Carbon\Carbon::parse('2025-01-01'), 'end' => \Carbon\Carbon::parse('2026-10-04')];
        $chart = \App\Support\LinkCreationChart::build($daily, $range);
        $this->assertLessThanOrEqual(90, $chart['points']->count());
        $this->assertSame(7, $chart['points']->sum('count'));
        $this->assertGreaterThan(1, $chart['intervalDays']);
    }

    public function test_user_filters_preserve_search_tab_and_pagination_without_exposing_other_users(): void
    {
        $user = User::factory()->create();
        for ($i = 0; $i < 17; $i++) {
            Link::create(['user_id' => $user->id, 'url' => 'https://example.com/match', 'shortened_url' => 'match-' . $i]);
        }
        Link::create(['user_id' => User::factory()->create()->id, 'url' => 'https://example.com/match', 'shortened_url' => 'private-link']);
        $this->actingAs($user)->get(route('dashboard', ['period' => 'today', 'q' => 'match']))->assertOk()
            ->assertViewHas('links', fn ($links) => $links->total() === 17 && str_contains($links->nextPageUrl(), 'period=today'))
            ->assertDontSee('private-link')->assertSee('period=today&amp;q=match&amp;tab=qr', false);
    }
}
