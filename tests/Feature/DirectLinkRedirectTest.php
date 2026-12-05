<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\Subscription;
use App\Models\User;
use App\Services\LinkSafety;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DirectLinkRedirectTest extends TestCase
{
    use RefreshDatabase;

    private function proHeaders(?User &$user = null): array
    {
        $user = User::factory()->create();
        Subscription::create(['user_id' => $user->id, 'plan' => 'pro', 'status' => 'active', 'current_period_ends_at' => now()->addMonth()]);

        return ['Authorization' => 'Bearer ' . $user->createToken('links', ['links:read', 'links:write'])->plainTextToken];
    }

    private function createViaApi(array $body, array $headers): Link
    {
        $id = $this->postJson('/api/v1/links', $body, $headers)->assertCreated()->json('data.id');
        $this->app['auth']->forgetGuards();

        return Link::findOrFail($id);
    }

    private function assertPrivate($response): void
    {
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $response->headers->get('Cache-Control'));
        $response->assertHeader('Referrer-Policy', 'no-referrer')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_api_direct_link_redirects_straight_to_https_destination_and_records_click(): void
    {
        $headers = $this->proHeaders();
        $response = $this->postJson('/api/v1/links', ['url' => 'https://example.com/statement.pdf', 'alias' => 'direct-pdf', 'direct' => true, 'campaign' => 'Statements'], $headers)
            ->assertCreated()->assertJsonPath('data.direct', true);
        $this->app['auth']->forgetGuards();
        $link = Link::findOrFail($response->json('data.id'));

        $redirect = $this->get('/direct-pdf')->assertStatus(302)->assertRedirect('https://example.com/statement.pdf');
        $this->assertPrivate($redirect);
        $this->assertSame(1, (int) $link->fresh()->click_count);
        $this->assertDatabaseHas('link_clicks', ['link_id' => $link->id]);
        $this->assertDatabaseHas('security_events', ['event' => 'link.continued', 'link_id' => $link->id]);
    }

    public function test_links_without_the_flag_still_preview(): void
    {
        $headers = $this->proHeaders();
        $created = $this->postJson('/api/v1/links', ['url' => 'https://example.com/plain', 'alias' => 'plain-link'], $headers)->assertCreated()->assertJsonPath('data.direct', false);
        $this->app['auth']->forgetGuards();
        $this->get('/plain-link')->assertOk()->assertSee('Continue to website');
        $this->assertDatabaseMissing('security_events', ['event' => 'link.continued', 'link_id' => $created->json('data.id')]);

        $legacy = Link::create(['url' => 'https://example.com/legacy', 'shortened_url' => 'legacy-link']);
        $this->assertFalse($legacy->fresh()->direct);
        $this->get('/legacy-link')->assertOk()->assertSee('Continue to website');
    }

    public function test_flag_can_be_toggled_on_update_and_is_preserved_when_omitted(): void
    {
        $headers = $this->proHeaders();
        $link = $this->createViaApi(['url' => 'https://example.com/toggle', 'alias' => 'toggle-link'], $headers);
        $this->patchJson('/api/v1/links/' . $link->id, ['url' => 'https://example.com/toggle', 'direct' => true], $headers)->assertOk()->assertJsonPath('data.direct', true);
        $this->patchJson('/api/v1/links/' . $link->id, ['url' => 'https://example.com/toggle', 'campaign' => 'Kept'], $headers)->assertOk()->assertJsonPath('data.direct', true);
        $this->patchJson('/api/v1/links/' . $link->id, ['url' => 'https://example.com/toggle', 'direct' => 'not-a-bool'], $headers)->assertStatus(422);
        $this->patchJson('/api/v1/links/' . $link->id, ['url' => 'https://example.com/toggle', 'direct' => false], $headers)->assertOk()->assertJsonPath('data.direct', false);
        $this->app['auth']->forgetGuards();
        $this->get('/toggle-link')->assertOk()->assertSee('Continue to website');
    }

    public function test_expired_direct_link_shows_expired_page(): void
    {
        $link = $this->createViaApi(['url' => 'https://example.com/old', 'alias' => 'direct-expired', 'direct' => true, 'expires_at' => now()->addDay()->toIso8601String()], $this->proHeaders());
        $link->update(['expires_at' => now()->subMinute()]);
        $this->assertPrivate($this->get('/direct-expired')->assertStatus(410));
        $this->assertDatabaseHas('link_clicks', ['link_id' => $link->id]);
    }

    public function test_mandatory_policy_block_still_applies_to_direct_links(): void
    {
        $link = $this->createViaApi(['url' => 'https://example.com/fine', 'alias' => 'direct-fraud', 'direct' => true], $this->proHeaders());
        DB::table('links')->where('id', $link->id)->update(['url' => 'https://example.com/GeneralApp_v3.apk']);
        $this->get('/direct-fraud')->assertForbidden()->assertSee('This destination is blocked.')->assertDontSee('Continue to website');
        $this->assertDatabaseHas('link_clicks', ['link_id' => $link->id]);
    }

    public function test_assessed_unsafe_direct_link_is_blocked(): void
    {
        $link = $this->createViaApi(['url' => 'https://example.com/flagged', 'alias' => 'direct-unsafe', 'direct' => true], $this->proHeaders());
        $this->partialMock(LinkSafety::class, fn ($mock) => $mock->shouldReceive('assess')->andReturn(['safe' => false, 'reason' => 'Flagged by reputation check.']));
        $this->get('/direct-unsafe')->assertForbidden()->assertSee('Flagged by reputation check.')->assertDontSee('Continue to website');
        $this->assertDatabaseHas('link_clicks', ['link_id' => $link->id]);
    }

    public function test_password_protected_direct_link_requires_unlock_then_previews(): void
    {
        $link = $this->createViaApi(['url' => 'https://example.com/secret', 'alias' => 'direct-locked', 'direct' => true, 'password' => 'secret-password'], $this->proHeaders());
        $this->get('/direct-locked')->assertOk()->assertDontSee('https://example.com/secret');
        $this->post('/direct-locked/unlock', ['password' => 'secret-password'])->assertRedirect(url('direct-locked'));
        $this->get('/direct-locked')->assertOk()->assertSee('Continue to website');
        $this->assertSame(2, (int) $link->fresh()->click_count);
    }

    public function test_http_direct_link_still_shows_warning_preview(): void
    {
        $link = $this->createViaApi(['url' => 'http://example.com/insecure', 'alias' => 'direct-http', 'direct' => true], $this->proHeaders());
        $this->get('/direct-http')->assertOk()->assertSee('unencrypted HTTP')->assertSee('Continue to website');
        $this->assertDatabaseHas('link_clicks', ['link_id' => $link->id]);
    }

    public function test_direct_requires_pro_and_lapses_with_the_plan(): void
    {
        $free = User::factory()->create();
        try {
            app(\App\Services\LinkManagementService::class)->create(['url' => 'https://example.com/free', 'direct' => true], $free, true);
            $this->fail('A free account must not be able to set direct.');
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $exception) {
            $this->assertSame(403, $exception->getStatusCode());
        }
        $this->assertDatabaseCount('links', 0);

        $link = $this->createViaApi(['url' => 'https://example.com/pro', 'alias' => 'direct-lapsed', 'direct' => true], $this->proHeaders($owner));
        $this->get('/direct-lapsed')->assertRedirect('https://example.com/pro');
        $owner->subscriptions()->update(['status' => 'expired']);
        $this->get('/direct-lapsed')->assertOk()->assertSee('Continue to website');
    }
}
