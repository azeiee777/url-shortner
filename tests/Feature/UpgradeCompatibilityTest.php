<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class UpgradeCompatibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_existing_bcrypt_account_can_log_in_and_logout_without_losing_links(): void
    {
        $user = User::factory()->create(['password' => password_hash('existing-password', PASSWORD_BCRYPT)]);
        $link = Link::create(['user_id' => $user->id, 'url' => 'https://example.com/old', 'shortened_url' => 'old-customer-link']);
        $this->post('/login', ['email' => $user->email, 'password' => 'existing-password'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->get('/dashboard')->assertOk()->assertHeader('Cache-Control', 'max-age=0, no-store, private');
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->assertDatabaseHas('links', ['id' => $link->id, 'shortened_url' => 'old-customer-link']);
        $this->assertSame('php', config('session.serialization'));
    }

    public function test_password_reset_notification_and_existing_token_table_work(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');
        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use (&$token) {
            $token = $notification->token;
            return true;
        });
        $this->get('/reset-password/' . $token . '?email=' . urlencode($user->email))->assertOk();
        $this->post('/reset-password', ['email' => $user->email, 'token' => $token, 'password' => 'new-test-password', 'password_confirmation' => 'new-test-password'])->assertRedirect('/login');
        $this->assertTrue(Hash::check('new-test-password', $user->fresh()->password));
    }

    public function test_admin_pages_remain_available_only_to_admins(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user)->get('/admin')->assertRedirect('/dashboard');
        $user->forceFill(['is_admin' => true])->save();
        foreach (['/admin', '/admin/users', '/admin/links', '/admin/analytics', '/admin/unsafe-urls', '/admin/user/' . $user->id . '/analytics'] as $path) {
            $this->actingAs($user)->get($path)->assertOk()->assertDontSee('adsbygoogle.js', false);
        }
    }

    public function test_admin_user_pagination_has_compact_controls_and_preserves_filters(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        User::factory()->count(24)->create();

        $this->actingAs($admin)->get('/admin/users?sort=name&direction=asc')
            ->assertOk()
            ->assertSee('class="tiny-pager"', false)
            ->assertSee('Next', false)
            ->assertSee('Showing', false)
            ->assertSee('sort=name', false);
    }

    public function test_admin_can_manage_users_without_destroying_existing_links(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Support Admin',
            'email' => 'support-admin@example.test',
            'password' => 'secure-admin-pass',
            'password_confirmation' => 'secure-admin-pass',
            'is_admin' => '1',
        ])->assertRedirect('/admin/users');

        $managedUser = User::where('email', 'support-admin@example.test')->firstOrFail();
        $this->assertTrue($managedUser->is_admin);

        $this->actingAs($admin)->put('/admin/users/' . $managedUser->id, [
            'name' => 'Support Agent',
            'email' => 'support-agent@example.test',
            'is_banned' => '1',
        ])->assertRedirect('/admin/users');

        $managedUser->refresh();
        $this->assertSame('Support Agent', $managedUser->name);
        $this->assertFalse($managedUser->is_admin);
        $this->assertTrue($managedUser->is_banned);

        $link = Link::create([
            'user_id' => $managedUser->id,
            'url' => 'https://example.com/customer-link',
            'shortened_url' => 'customer-safe-link',
        ]);

        $this->actingAs($admin)->delete('/admin/users/' . $managedUser->id)->assertSessionHas('success');

        $this->assertSoftDeleted('users', ['id' => $managedUser->id]);
        $this->assertDatabaseHas('links', [
            'id' => $link->id,
            'shortened_url' => 'customer-safe-link',
            'user_id' => $managedUser->id,
        ]);
    }

    public function test_forgery_protection_still_blocks_posts_except_signed_webhook_endpoint(): void
    {
        // Laravel deliberately bypasses CSRF in unit tests. Temporarily use a
        // non-test environment without changing the isolated database config.
        $this->app['env'] = 'local';
        try {
            $this->post('/shorten', ['url' => 'https://example.com'])->assertStatus(419);
            $this->post('/billing/checkout', ['plan' => 'creator'])->assertStatus(419);
            $this->post('/billing/webhook/dodo', [])->assertUnauthorized();
        } finally {
            $this->app['env'] = 'testing';
        }
    }

    public function test_readiness_check_is_read_only_and_fails_for_a_nonproduction_environment(): void
    {
        $user = User::factory()->create();
        $this->artisan('saas:check')->assertExitCode(1);
        $this->assertDatabaseHas('users', ['id' => $user->id]);
        $this->assertDatabaseCount('subscriptions', 0);
        $this->assertFalse(config('location.testing.enabled'));
        $this->assertSame([], config('location.fallbacks'));
    }
}
