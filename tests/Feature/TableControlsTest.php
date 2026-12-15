<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TableControlsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_tables_have_independent_pages_and_preserve_filters(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        for ($i = 0; $i < 23; $i++) {
            Link::create(['user_id' => $admin->id, 'url' => 'https://example.com/'.$i, 'shortened_url' => 'paging-'.$i, 'click_count' => $i]);
        }
        $this->actingAs($admin)->get(route('admin.dashboard', ['period' => 'today', 'recent_page' => 2, 'top_page' => 3]))
            ->assertOk()
            ->assertViewHas('recentLinks', fn ($links) => $links->currentPage() === 2 && $links->count() === 10 && $links->total() === 23 && str_contains($links->nextPageUrl(), 'period=today'))
            ->assertViewHas('topLinks', fn ($links) => $links->currentPage() === 3 && $links->count() === 5 && $links->total() === 23)
            ->assertSee('aria-label="Pagination"', false);
    }

    public function test_single_page_lists_retain_pagination_and_icon_delete_has_no_visible_label(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Link::create(['user_id' => $admin->id, 'url' => 'https://example.com', 'shortened_url' => 'single-link']);
        $response = $this->actingAs($admin)->get(route('admin.links'));
        $response->assertOk()->assertSee('aria-label="Pagination"', false)->assertSee('title="Delete link"', false)->assertSee('js/workspace.js', false);
        $this->assertMatchesRegularExpression('/aria-label="Delete link \/single-link"><svg[^>]+>.*?<\/svg><\/button>/s', $response->getContent());
        $this->get(route('admin.users'))->assertOk()->assertSee('aria-label="Pagination"', false);
        $this->get(route('dashboard'))->assertOk()->assertSee('aria-label="Pagination"', false);
    }
}
