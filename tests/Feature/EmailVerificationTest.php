<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Link;
use App\Models\Subscription;
use App\Notifications\VerifyAccountEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.email_verification.enabled' => true, 'services.email_verification.cleanup_enabled' => true]);
        Notification::fake();
    }

    private function signed(User $user, ?string $hash = null, int $minutes = 60): string
    {
        return URL::temporarySignedRoute('verification.verify', now()->addMinutes($minutes), ['id' => $user->id, 'hash' => $hash ?? sha1($user->email)]);
    }

    public function test_signup_is_unverified_but_can_use_workspace_and_create_links_with_reminder(): void
    {
        $this->freezeTime();
        $this->post('/register', ['name'=>'Pending', 'email'=>'pending@example.test', 'password'=>'secure-password', 'password_confirmation'=>'secure-password'])
            ->assertRedirect(route('dashboard'));
        $user = User::whereEmailIs('pending@example.test')->firstOrFail();
        $this->assertNull($user->email_verified_at);
        $this->assertTrue($user->verification_due_at->equalTo(now()->addMonthNoOverflow()->startOfSecond()));
        Notification::assertSentTo($user, VerifyAccountEmail::class);
        foreach (['/dashboard','/dashboard/analytics','/dashboard/api','/billing/manage'] as $path) {
            $this->get($path)->assertOk();
        }
        $this->get('/admin')->assertRedirect();
        $this->get('/dashboard')->assertSee('Please verify your email')->assertSee('verification-reminder');
        $this->postJson('/shorten',['url'=>'https://example.com'])->assertSuccessful();
        $this->assertDatabaseCount('links',1);
        $this->get(route('verification.notice'))->assertOk()->assertSee('Use another address')->assertSee('one month');
    }

    public function test_login_allows_unverified_users_to_reach_intended_dashboard(): void
    {
        $user = User::factory()->unverified()->create(['password'=>Hash::make('test-password')]);
        $this->withSession(['url.intended'=>route('dashboard')])->post('/login',['email'=>$user->email,'password'=>'test-password'])
            ->assertRedirect(route('dashboard'));
    }

    public function test_valid_link_verifies_only_the_logged_in_owner_and_clears_deadline(): void
    {
        $user = User::factory()->unverified()->create();
        $this->actingAs($user)->get($this->signed($user))->assertRedirect(route('dashboard'));
        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertNull($user->fresh()->verification_due_at);
        $this->get(route('dashboard'))->assertOk()->assertDontSee('Please verify your email');
    }

    public function test_email_link_opened_while_signed_out_continues_after_login(): void
    {
        $user = User::factory()->unverified()->create(['password' => Hash::make('test-password')]);
        $link = $this->signed($user);
        $this->get($link)->assertRedirect(route('login'));
        $this->post('/login', ['email' => $user->email, 'password' => 'test-password'])->assertRedirect($link);
        $this->get($link)->assertRedirect(route('dashboard'));
        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->get(route('dashboard'))->assertOk()->assertDontSee('Please verify your email');
    }

    public function test_tampered_expired_and_other_account_links_are_rejected(): void
    {
        $user=User::factory()->unverified()->create();
        $other=User::factory()->unverified()->create();
        $this->actingAs($user)->get($this->signed($user).'tampered')->assertRedirect(route('verification.notice'))->assertSessionHas('error');
        $this->get($this->signed($user, null, -1))->assertRedirect(route('verification.notice'))->assertSessionHas('error');
        $this->get($this->signed($other))->assertRedirect(route('verification.notice'))->assertSessionHas('error');
        $this->get(route('verification.notice'))->assertSee('Request a fresh email');
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_email_change_requires_password_invalidates_old_link_and_preserves_unverified_deadline(): void
    {
        $user=User::factory()->unverified()->create(['password'=>Hash::make('test-password')]);
        $deadline=$user->verification_due_at;
        $oldLink=$this->signed($user);
        $user->createToken('old-token');
        $this->actingAs($user)->put(route('verification.email'), ['email'=>'new@example.test','password'=>'wrong'])
            ->assertSessionHasErrors('password');
        $this->put(route('verification.email'), ['email'=>'new@example.test','password'=>'test-password'])->assertRedirect(route('verification.notice'));
        $this->assertSame('new@example.test',$user->fresh()->email);
        $this->assertTrue($deadline->equalTo($user->fresh()->verification_due_at));
        $this->assertSame(0,$user->tokens()->count());
        Notification::assertSentTo($user, VerifyAccountEmail::class);
        $this->get($oldLink)->assertRedirect(route('verification.notice'))->assertSessionHas('error');
        $this->get($this->signed($user->fresh()))->assertRedirect(route('dashboard'));
    }

    public function test_email_change_cannot_take_an_existing_or_removed_account_address(): void
    {
        $user=User::factory()->unverified()->create(['password'=>Hash::make('test-password')]);
        $other=User::factory()->create(); $other->delete();
        $this->actingAs($user)->put(route('verification.email'),['email'=>$other->email,'password'=>'test-password'])->assertSessionHasErrors('email');
        $this->assertNotSame($other->email,$user->fresh()->email);
    }

    public function test_resending_is_limited_at_account_level(): void
    {
        $user=User::factory()->unverified()->create();
        $this->actingAs($user)->post(route('verification.send'))->assertSessionHas('status');
        $this->post(route('verification.send'))->assertSessionHas('error');
        Notification::assertSentToTimes($user,VerifyAccountEmail::class,1);
    }

    public function test_unverified_api_tokens_keep_normal_access_and_paid_feature_checks(): void
    {
        $user=User::factory()->unverified()->create();
        $token=$user->createToken('test')->plainTextToken;
        $this->withToken($token)->getJson('/api/user')->assertOk();
        $this->withToken($token)->postJson('/api/v1/links',['url'=>'https://example.com'])->assertForbidden();
    }

    public function test_resend_throttle_does_not_block_signed_link_or_email_correction(): void
    {
        $user = User::factory()->unverified()->create(['password' => Hash::make('test-password')]);
        $this->actingAs($user);
        for ($i = 0; $i < 3; $i++) {
            $this->post(route('verification.send'))->assertRedirect();
        }
        $this->post(route('verification.send'))->assertStatus(429);
        $this->put(route('verification.email'), ['email' => 'corrected@example.test', 'password' => 'test-password'])
            ->assertRedirect(route('verification.notice'));
        $this->get($this->signed($user->fresh()))->assertRedirect(route('dashboard'));
    }

    public function test_cleanup_is_recoverable_preserves_links_and_protects_verified_admin_and_billing_users(): void
    {
        $due=now()->subMinute();
        $expired=User::factory()->unverified()->create(['verification_due_at'=>$due]);
        $link=Link::create(['url'=>'https://example.com','shortened_url'=>'preserved-test','user_id'=>$expired->id]);
        $expired->createToken('test');
        $verified=User::factory()->create(['verification_due_at'=>$due]);
        $admin=User::factory()->unverified()->create(['is_admin'=>true,'verification_due_at'=>$due]);
        $paid=User::factory()->unverified()->create(['verification_due_at'=>$due]);
        Subscription::create(['user_id'=>$paid->id,'provider'=>'manual','plan'=>'pro','status'=>'active','billing_interval'=>'lifetime']);
        $pending=User::factory()->unverified()->create();
        $this->artisan('accounts:prune-unverified')->assertSuccessful();
        $this->assertNotNull($expired->fresh());
        $this->artisan('accounts:prune-unverified',['--execute'=>true])->assertSuccessful();
        $this->assertSoftDeleted('users',['id'=>$expired->id]);
        $this->assertNull(User::find($expired->id));
        $this->assertDatabaseHas('links',['id'=>$link->id,'user_id'=>$expired->id]);
        $this->assertSame(0,$expired->tokens()->count());
        foreach ([$verified,$admin,$paid,$pending] as $user) $this->assertNotNull(User::find($user->id));
        $this->post('/login',['email'=>$expired->email,'password'=>'password'])->assertSessionHasErrors('email');
    }

    public function test_cleanup_does_not_run_until_explicitly_enabled(): void
    {
        $user=User::factory()->unverified()->create(['verification_due_at'=>now()->subDay()]);
        config(['services.email_verification.cleanup_enabled'=>false]);
        $this->artisan('accounts:prune-unverified',['--execute'=>true])->assertFailed();
        $this->assertNotNull(User::find($user->id));
    }

    public function test_final_week_reminder_is_sent_only_once(): void
    {
        $user=User::factory()->unverified()->create(['verification_due_at'=>now()->addDays(6)]);
        $this->artisan('accounts:remind-unverified')->assertSuccessful();
        $this->artisan('accounts:remind-unverified')->assertSuccessful();
        Notification::assertSentToTimes($user,VerifyAccountEmail::class,1);
        $this->assertNotNull($user->fresh()->verification_reminded_at);
    }

    public function test_mail_submission_failure_keeps_pending_account_and_resend_path(): void
    {
        $service=\Mockery::mock(\App\Services\AccountVerification::class);
        $service->shouldReceive('send')->once()->andReturn(false);
        $this->app->instance(\App\Services\AccountVerification::class,$service);
        $this->post('/register',['name'=>'Mail pending','email'=>'mail-pending@example.test','password'=>'secure-password','password_confirmation'=>'secure-password'])
            ->assertRedirect(route('dashboard'))->assertSessionHas('error');
        $this->assertDatabaseHas('users',['email_index'=>\App\Support\Pii::email('mail-pending@example.test'),'email_verified_at'=>null]);
        $this->get(route('dashboard'))->assertOk()->assertSee('Please verify your email');
    }

    public function test_admin_created_users_require_verification_and_editing_email_resets_it(): void
    {
        $admin=User::factory()->create(['is_admin'=>true]);
        $this->actingAs($admin)->post(route('admin.users.store'),['name'=>'Created user','email'=>'admin-created@example.test','password'=>'secure-password','password_confirmation'=>'secure-password'])
            ->assertRedirect(route('admin.users'));
        $created=User::whereEmailIs('admin-created@example.test')->firstOrFail();
        $this->assertNull($created->email_verified_at);
        Notification::assertSentTo($created,VerifyAccountEmail::class);
        $user=User::factory()->create();
        $this->put(route('admin.users.update',$user->id),['name'=>$user->name,'email'=>'changed-by-admin@example.test'])
            ->assertRedirect(route('admin.users'));
        $this->assertNull($user->fresh()->email_verified_at);
        Notification::assertSentTo($user,VerifyAccountEmail::class);
    }
}
