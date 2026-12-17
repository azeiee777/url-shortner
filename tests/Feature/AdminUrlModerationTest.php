<?php

namespace Tests\Feature;

use App\Helpers\SafeUrl;
use App\Models\UnsafeUrl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminUrlModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_http_urls_but_unsafe_schemes_remain_plain_text(): void
    {
        foreach (['https://example.xyz/review?one=1&two=2', 'http://example.com/review', 'javascript:alert(1)', 'data:text/html,test'] as $url) {
            UnsafeUrl::create(['url' => $url, 'status' => 'blocked']);
        }
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.unsafe-urls'))->assertOk()
            ->assertSee('href="https://example.xyz/review?one=1&amp;two=2"', false)
            ->assertSee('href="http://example.com/review"', false)
            ->assertSee('target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer"', false)
            ->assertDontSee('href="javascript:', false)->assertDontSee('href="data:', false);
        $this->assertSame(4, UnsafeUrl::where('status', 'blocked')->count());
    }

    public function test_admin_can_unblock_repeated_attempts_shorten_url_and_revoke_approval(): void
    {
        config(['services.google.safe_browsing_key' => null]);
        $url = 'https://paypal-login.example.com/Article';
        $this->assertFalse(SafeUrl::check($url)['safe']);
        $this->assertFalse(SafeUrl::check($url)['safe']);
        $attempt = UnsafeUrl::firstOrFail();
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get(route('admin.unsafe-urls'))->assertOk()->assertSee('Approve this address?');
        $this->from(route('admin.unsafe-urls'))->patch(route('admin.unsafe-urls.status', $attempt), ['status' => 'unblocked'])
            ->assertRedirect(route('admin.unsafe-urls'))->assertSessionHas('success');
        $this->assertSame(2, UnsafeUrl::where('status', 'unblocked')->count());
        $this->assertTrue(SafeUrl::check($url)['safe']);
        $this->assertFalse(SafeUrl::check('https://paypal-login.example.com/article')['safe']);
        $this->assertFalse(SafeUrl::check($url . '?other=1')['safe']);
        $this->actingAs(User::factory()->create())->post('/shorten', ['url' => $url])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('links', ['url' => $url]);
        $this->actingAs($admin)->get(route('admin.unsafe-urls'))->assertOk()->assertViewHas('unsafeUrls', fn ($rows) => !$rows->contains(fn ($row) => $row->url === $url));
        $this->get(route('admin.unsafe-urls', ['status' => 'unblocked']))->assertOk()->assertSee('Revoke approval');
        $this->patch(route('admin.unsafe-urls.status', $attempt), ['status' => 'blocked'])->assertSessionHas('success');
        $this->assertSame(0, UnsafeUrl::where('status', 'unblocked')->count());
        $this->assertFalse(SafeUrl::check($url)['safe']);
    }

    public function test_approval_overrides_google_flag_for_only_the_reviewed_url(): void
    {
        config(['services.google.safe_browsing_key' => 'test-key']);
        Http::fake(['*' => Http::response(['matches' => [['threatType' => 'MALWARE']]])]);
        $url = 'https://example.com/reviewed';
        $this->assertFalse(SafeUrl::check($url)['safe']);
        $attempt = UnsafeUrl::firstOrFail();
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->patch(route('admin.unsafe-urls.status', $attempt), ['status' => 'unblocked'])->assertSessionHas('success');
        $this->assertTrue(SafeUrl::check($url)['safe']);
        Http::assertSentCount(1);
        $this->assertFalse(SafeUrl::check('https://example.com/other')['safe']);
    }

    public function test_valid_destinations_do_not_trigger_broad_keyword_tld_or_google_rules(): void
    {
        config(['services.google.safe_browsing_key' => null]);
        foreach (['https://share.google/abc', 'https://photos.app.goo.gl/abc', 'https://maps.app.goo.gl/abc', 'https://blogger.googleusercontent.com/image.jpg', 'https://example.xyz/design', 'https://hackeye.ridoway.com/article', 'https://webmail.example.com/login', 'https://example.com/security/malware-research'] as $url) {
            $this->assertTrue(SafeUrl::check($url)['safe'], $url);
        }
        $this->assertSame(0, UnsafeUrl::count());
        config(['services.google.safe_browsing_key' => 'test-key']);
        Http::fake(['*' => Http::response(['matches' => [['threatType' => 'MALWARE']]])]);
        $this->assertFalse(SafeUrl::check('https://share.google/flagged')['safe']);
    }

    public function test_approval_restores_distinct_original_owners_and_guest_without_duplicates(): void
    {
        config(['services.google.safe_browsing_key' => null]);
        $owner = User::factory()->create();
        $url = 'https://paypal-login.example.com/review';
        foreach ([$owner->id, $owner->id, null] as $id) UnsafeUrl::create(['url' => $url, 'user_id' => $id, 'status' => 'blocked']);
        $attempt = UnsafeUrl::firstOrFail();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        for ($i = 0; $i < 2; $i++) $this->patch(route('admin.unsafe-urls.status', $attempt), ['status' => 'unblocked'])->assertSessionHas('success');
        $this->assertDatabaseHas('links', ['url' => $url, 'user_id' => $owner->id]);
        $this->assertDatabaseHas('links', ['url' => $url, 'user_id' => null]);
        $this->assertSame(2, \App\Models\Link::where('url', $url)->count());
        $this->assertSame(0, UnsafeUrl::where('status', 'blocked')->count());
    }

    public function test_guests_and_regular_users_cannot_unblock_urls(): void
    {
        $attempt = UnsafeUrl::create(['url' => 'https://example.xyz/', 'status' => 'blocked']);
        $route = route('admin.unsafe-urls.status', $attempt);
        $this->patch($route, ['status' => 'unblocked'])->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->patch($route, ['status' => 'unblocked'])->assertRedirect('/dashboard');
        $this->assertSame('blocked', $attempt->fresh()->status);
    }

    public function test_structure_restrictions_and_status_validation_cannot_be_bypassed(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach (['http://localhost/', 'javascript:alert(1)', 'http://127.0.0.1/', 'https://user:pass@example.com/'] as $url) {
            $attempt = UnsafeUrl::create(['url' => $url, 'status' => 'blocked']);
            $this->patch(route('admin.unsafe-urls.status', $attempt), ['status' => 'unblocked'])->assertSessionHas('error');
            $this->assertSame('blocked', $attempt->fresh()->status);
            $attempt->update(['status' => 'unblocked']);
            $this->assertFalse(SafeUrl::check($url)['safe']);
        }
        $this->patch(route('admin.unsafe-urls.status', $attempt), ['status' => 'unknown'])->assertSessionHasErrors('status');
        $this->patch(route('admin.unsafe-urls.status', 999999), ['status' => 'unblocked'])->assertNotFound();
    }
}
