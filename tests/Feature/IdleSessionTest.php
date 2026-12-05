<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IdleSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_existing_active_sessions_get_a_grace_period_and_survive_code_cache_refresh(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->withSession(['deployment_marker' => 'retained'])->get('/dashboard')
            ->assertOk()->assertSessionHas('deployment_marker', 'retained')->assertSessionHas('idle_last_activity');
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('route:clear');
        $this->get('/dashboard')->assertOk()->assertSessionHas('deployment_marker', 'retained');
        $this->assertAuthenticatedAs($user);
        $this->assertNotEmpty(session('idle_channel'));
    }

    public function test_regular_user_expires_at_thirty_minutes_and_mutations_are_not_executed(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->withSession(['idle_last_activity' => now()->subMinutes(30)->timestamp, 'private_marker' => 'secret'])
            ->post('/dashboard/onboarding/complete')->assertRedirect(route('login', ['session_expired' => 1]));
        $this->assertGuest();
        $this->assertNull($user->fresh()->onboarding_completed_at);
        $this->assertFalse(session()->has('private_marker'));
    }

    public function test_admin_has_fifteen_minutes_and_json_requests_fail_with_401(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->withSession(['idle_last_activity' => now()->subMinutes(15)->timestamp])
            ->getJson('/admin/stats/json')->assertUnauthorized()->assertJson(['session_expired' => true]);
        $this->assertGuest();
    }

    public function test_activity_renews_on_server_and_status_checks_do_not_extend_idle_deadline(): void
    {
        $user = User::factory()->create();
        $last = now()->subMinutes(29)->timestamp;
        $this->actingAs($user)->withSession(['idle_last_activity' => $last])
            ->getJson('/session/status')->assertOk()->assertJson(['expires_at' => $last + 1800]);
        $this->assertSame($last, session('idle_last_activity'));
        $this->postJson('/session/activity', ['idle_last_activity' => now()->addYear()->timestamp])
            ->assertOk()->assertJson(['expires_at' => now()->timestamp + 1800]);
        $this->assertSame(now()->timestamp, session('idle_last_activity'));
        $fresh = session('idle_last_activity');
        $this->postJson('/session/expire')->assertStatus(409);
        $this->assertSame($fresh, session('idle_last_activity'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_expired_heartbeat_cannot_resurrect_session_or_accept_forged_clock(): void
    {
        $this->actingAs(User::factory()->create())->withSession(['idle_last_activity' => now()->subMinutes(31)->timestamp])
            ->postJson('/session/activity', ['server_time' => now()->timestamp])->assertUnauthorized();
        $this->assertGuest();
    }

    public function test_login_initializes_idle_clock_and_no_long_lived_remember_cookie_is_issued(): void
    {
        $user = User::factory()->create(['password' => bcrypt('session-test-password'), 'remember_token' => null]);
        $this->post('/login', ['email' => $user->email, 'password' => 'session-test-password', 'remember' => '1'])
            ->assertRedirect('/dashboard')->assertSessionHas('idle_last_activity');
        $this->assertAuthenticatedAs($user);
        $this->assertNull($user->fresh()->remember_token);
        $this->get('/dashboard')->assertOk()->assertSee('data-activity=', false)->assertSee('Stay signed in');
    }

    public function test_anonymous_requests_and_api_tokens_are_not_treated_as_idle_web_sessions(): void
    {
        $this->get('/')->assertOk()->assertDontSee('id="session-idle-warning"', false);
        $this->getJson('/session/status')->assertUnauthorized();
        $this->postJson('/session/activity')->assertUnauthorized();
    }

    public function test_active_heartbeat_is_csrf_protected_outside_testing_and_unverified_users_cannot_use_application(): void
    {
        $user = User::factory()->create(['email_verified_at' => null]);
        config(['account_security.enforce_verified' => true]);
        $this->actingAs($user)->get('/dashboard')->assertRedirect(route('verification.notice'));
        $this->getJson('/session/status')->assertOk();
        $this->app['env'] = 'local';
        try { $this->postJson('/session/activity')->assertStatus(419); }
        finally { $this->app['env'] = 'testing'; }
    }

    public function test_remember_reauthentication_is_rejected_without_preserving_authentication(): void
    {
        $user = User::factory()->create();
        $guard = \Mockery::mock(\Illuminate\Auth\SessionGuard::class);
        $guard->shouldReceive('check')->once()->andReturn(true);
        $guard->shouldReceive('user')->once()->andReturn($user);
        $guard->shouldReceive('viaRemember')->once()->andReturn(true);
        $guard->shouldReceive('logout')->once();
        \Illuminate\Support\Facades\Auth::shouldReceive('guard')->with('web')->andReturn($guard);
        $request = \Illuminate\Http\Request::create('/session/status', 'GET', [], [], [], ['HTTP_ACCEPT' => 'application/json']);
        $store = new \Illuminate\Session\Store('test', new \Illuminate\Session\ArraySessionHandler(120));
        $store->start(); $request->setLaravelSession($store);
        $response = (new \App\Http\Middleware\EnforceIdleSession)->handle($request, fn () => throw new \RuntimeException('Must not continue'));
        $this->assertSame(401, $response->getStatusCode());
    }
}
