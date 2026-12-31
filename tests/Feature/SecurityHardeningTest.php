<?php

namespace Tests\Feature;

use App\Helpers\SafeUrl;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_recovery_does_not_disclose_registered_or_throttled_emails(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $registered = $this->from('/forgot-password')->post('/forgot-password', ['email' => $user->email]);
        $registered->assertRedirect('/forgot-password')->assertSessionHasNoErrors();
        $message = session('status');
        $this->from('/forgot-password')->post('/forgot-password', ['email' => 'unknown@example.com'])
            ->assertRedirect('/forgot-password')->assertSessionHasNoErrors()->assertSessionHas('status', $message);
        $this->from('/forgot-password')->post('/forgot-password', ['email' => $user->email])
            ->assertRedirect('/forgot-password')->assertSessionHasNoErrors()->assertSessionHas('status', $message);
        Notification::assertSentToTimes($user, ResetPassword::class, 1);
    }

    public function test_password_reset_notifications_use_configured_origin(): void
    {
        config(['app.url' => 'https://tinyurls.in']);
        $this->app['url']->forceRootUrl('https://untrusted.example');
        $user = User::factory()->create();
        $url = (new ResetPassword('test-token'))->toMail($user)->actionUrl;
        $this->assertStringStartsWith('https://tinyurls.in/reset-password/test-token?', $url);
        $this->assertStringNotContainsString('untrusted.example', $url);
        // The address must not be readable in logs or browser history, yet still prefill the form.
        $this->assertStringNotContainsString(urlencode($user->email), $url);
        $this->assertStringNotContainsString($user->email, $url);
        $this->get(substr($url, strlen('https://tinyurls.in')))->assertOk()->assertSee('value="' . $user->email . '"', false);
    }

    public function test_login_seeds_a_session_fingerprint_and_password_changes_reject_it(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'))->assertSessionHas('password_hash_web');
        $fingerprint = session('password_hash_web');
        $user->forceFill(['password' => Hash::make('changed-password')])->save();
        $this->actingAs($user->fresh())->withSession(['password_hash_web' => $fingerprint])
            ->get('/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_existing_sessions_without_fingerprint_are_preserved_on_upgrade(): void
    {
        $this->actingAs(User::factory()->create())->get('/dashboard')
            ->assertOk()->assertSessionHas('password_hash_web');
    }

    public function test_password_reset_rotates_remember_token_and_rejects_prior_session(): void
    {
        $user = User::factory()->create(['remember_token' => 'old-remember-token']);
        $oldFingerprint = Auth::guard()->hashPasswordForCookie($user->getAuthPassword());
        $token = Password::createToken($user);
        $this->post('/reset-password', [
            'email' => $user->email, 'token' => $token,
            'password' => 'my-new-password', 'password_confirmation' => 'my-new-password',
        ])->assertRedirect(route('login'))->assertSessionHasNoErrors();
        $this->assertNotSame('old-remember-token', $user->fresh()->getRememberToken());
        $this->actingAs($user->fresh())->withSession(['password_hash_web' => $oldFingerprint])
            ->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_admin_password_change_rotates_remember_token(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create(['remember_token' => 'old-remember-token']);
        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => $user->name, 'email' => $user->email,
            'password' => 'admin-reset-password', 'password_confirmation' => 'admin-reset-password',
        ])->assertRedirect(route('admin.users'))->assertSessionHasNoErrors();
        $this->assertNotSame('old-remember-token', $user->fresh()->getRememberToken());
        $this->assertTrue(Hash::check('admin-reset-password', $user->fresh()->password));
    }

    public function test_banned_users_cannot_sign_in_or_read_api_profile(): void
    {
        $user = User::factory()->create(['is_banned' => true]);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $token = $user->createToken('existing-token', ['*'])->plainTextToken;
        $this->withToken($token)->getJson('/api/user')->assertForbidden();
    }

    public function test_sensitive_pages_are_uncacheable_and_reset_tokens_do_not_leak_referrers(): void
    {
        foreach (['/login', '/register', '/forgot-password', '/reset-password/test-token?email=someone@example.com'] as $path) {
            $response = $this->get($path)->assertOk();
            $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
            $policy = $response->headers->get('Content-Security-Policy');
            foreach (["base-uri 'self'", "object-src 'none'", "frame-ancestors 'none'", "default-src 'self'", "form-action 'self'"] as $rule) {
                $this->assertStringContainsString($rule, $policy);
            }
            $this->assertMatchesRegularExpression("/script-src 'self' 'nonce-[A-Za-z0-9+\/=]{24}'(;|$)/", $policy);
        }
        $this->get('/reset-password/test-token')->assertHeader('Referrer-Policy', 'no-referrer');
    }

    public function test_link_safety_rejects_credentials_internal_hosts_and_blocklist_bypasses(): void
    {
        config(['services.google.safe_browsing_key' => null]);
        foreach (['https://trusted.com@evil.example/path', 'http://localhost/path', 'http://printer.local/path',
            'http://[::1]/', 'http://2130706433/', 'http://0x7f.1/', 'http://0177.0.0.1/',
            'https://bit.ly./example', 'https://paypal-login.example.com./'] as $url) {
            $this->assertFalse(SafeUrl::check($url)['safe'], $url);
        }
        $this->assertTrue(SafeUrl::check('https://example.com/articles?topic=design')['safe']);
        $this->assertTrue(SafeUrl::check('https://example.com./articles')['safe']);
        $this->actingAs(User::factory()->create())->post('/shorten', ['url' => 'https://tinyurls.in./existing'])->assertSessionHasErrors('url');
    }

    public function test_safety_api_errors_do_not_log_secrets_or_destination_query_strings(): void
    {
        config(['services.google.safe_browsing_key' => 'test-secret']);
        Log::spy();
        Http::fake(fn () => throw new ConnectionException('Request failed: ?key=test-secret'));
        SafeUrl::check('https://example.com/?private=value');
        Log::shouldHaveReceived('error')->once()->with('Safe URL Check Exception', ['exception' => ConnectionException::class]);
    }

    public function test_every_icon_used_in_a_template_exists_and_no_third_party_assets_are_loaded(): void
    {
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views')));
        foreach ($files as $file) {
            if (!$file->isFile() || !str_ends_with($file->getFilename(), '.blade.php')) continue;
            $source = file_get_contents($file->getPathname());
            preg_match_all('/<x-(?:icon name|sticker icon)="([a-z0-9-]+)"/', $source, $matches);
            foreach (array_unique($matches[1]) as $icon) {
                $this->assertFileExists(resource_path("icons/$icon.svg"), $file->getFilename());
            }
            // Inline handlers are blocked by the content policy, so they would silently do nothing.
            $this->assertDoesNotMatchRegularExpression('/\son(click|submit|change|input|load)=/', $source, $file->getFilename());
        }
        foreach (['/', '/register', '/tools/qr-code'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            preg_match_all('/<(?:script|link)[^>]+(?:src|href)="(https?:\/\/[^"]+)"/', $html, $assets);
            foreach ($assets[1] as $asset) {
                $this->assertStringStartsWith(config('app.url'), $asset, $path);
            }
        }
        $this->actingAs(User::factory()->create(['is_admin' => true]))->get('/admin')
            ->assertOk()->assertSee('aria-controls="adminSidebar"', false);
    }

    public function test_untrusted_host_is_rejected_outside_local_and_test_environments(): void
    {
        config(['app.url' => 'https://tinyurls.in']);
        $this->app['env'] = 'production';
        try {
            $this->get('https://untrusted.example/')->assertStatus(400);
            $this->get('https://tinyurls.in/')->assertOk();
        } finally {
            $this->app['env'] = 'testing';
            \Illuminate\Http\Request::setTrustedHosts([]);
        }
    }

    public function test_legacy_link_aliases_are_not_interpolated_into_executable_admin_handlers(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $alias = "legacy');alert(1);//";
        \App\Models\Link::create(['user_id' => $admin->id, 'url' => 'https://example.com', 'shortened_url' => $alias]);
        foreach (['/admin/links', route('admin.user.links', $admin)] as $path) {
            $this->actingAs($admin)->get($path)->assertOk()
                ->assertSee('data-confirm-title="Delete /' . e($alias) . '?"', false)
                ->assertDontSee('onclick=', false)->assertDontSee('onsubmit=', false)
                ->assertSee('aria-labelledby="confirm-title"', false);
        }
    }
}
