<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\User;
use App\Services\TrialLinks;
use App\Support\Settings;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestTrialTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_try_a_link_and_gets_visit_qr_share_and_copy(): void
    {
        $this->post('/start', ['url' => 'https://example.com/a-long-page'])->assertRedirect(route('home') . '#your-links');
        $link = Link::sole();
        $this->assertTrue($link->trial);
        $this->assertNull($link->user_id);
        $this->assertTrue($link->expires_at->isSameDay(now()->addDays(TrialLinks::DAYS)));
        $this->assertDatabaseHas('security_events', ['link_id' => $link->id, 'event' => 'link.created']);

        $short = url($link->shortened_url);
        $this->get('/')->assertOk()->assertSee('Your recent links')
            ->assertSee('data-link-qr="' . $short . '"', false)->assertSee('data-link-share="' . $short . '"', false)
            ->assertSee('data-copy="' . $short . '"', false)->assertSee('href="' . $short . '"', false);
        $this->get('/' . $link->shortened_url)->assertOk()->assertSee('https://example.com/a-long-page');

        $this->travel(TrialLinks::DAYS + 1)->days();
        $this->get('/' . $link->shortened_url)->assertStatus(410);
    }

    public function test_trials_are_limited_and_risky_addresses_need_an_account(): void
    {
        $this->post('/start', ['url' => 'https://sbi-kyc-update.web.app/verify'])->assertRedirect('/register')->assertSessionHas('pending_link');
        $this->assertSame(0, Link::count());
        for ($count = 1; $count <= TrialLinks::PER_DAY; $count++) {
            $this->post('/start', ['url' => "https://example.com/$count"])->assertRedirect(route('home') . '#your-links');
        }
        $this->post('/start', ['url' => 'https://example.com/one-too-many'])->assertRedirect('/register')->assertSessionHas('pending_link', 'https://example.com/one-too-many');
        $this->assertSame(TrialLinks::PER_DAY, Link::count());
        $this->get('/register')->assertOk()->assertSee('example.com/one-too-many');
        $this->post('/start', ['url' => 'javascript:alert(1)'])->assertSessionHasErrors('url');
        $this->post('/start', ['url' => 'https://bit.ly/abc']);
        $this->assertSame(TrialLinks::PER_DAY, Link::count());
    }

    public function test_signing_up_keeps_trial_links_for_good(): void
    {
        $this->post('/start', ['url' => 'https://example.com/keep-me']);
        $this->post('/register', ['name' => 'Asha', 'email' => 'asha@example.com', 'password' => 'a-good-password', 'password_confirmation' => 'a-good-password'])->assertRedirect('/dashboard');
        $link = Link::sole();
        $this->assertSame(User::sole()->id, $link->user_id);
        $this->assertFalse($link->trial);
        $this->assertNull($link->expires_at);
        $this->get('/dashboard')->assertOk()->assertSee('example.com/keep-me');
    }

    public function test_where_verification_is_required_the_link_is_kept_only_after_verifying(): void
    {
        config(['account_security.enforce_verified' => true]);
        $this->post('/start', ['url' => 'https://example.com/keep-me']);
        $this->post('/register', ['name' => 'Asha', 'email' => 'asha@example.com', 'password' => 'a-good-password', 'password_confirmation' => 'a-good-password']);
        $this->assertNotNull(Link::sole()->expires_at);
        $user = User::sole();
        $user->forceFill(['email_verified_at' => now()])->save();
        event(new Verified($user));
        $this->assertNull(Link::sole()->expires_at);
    }

    public function test_admin_can_switch_trials_off(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]))->put(route('admin.growth.tools'), [])->assertSessionHas('success');
        $this->assertFalse(Settings::get('tools.guest_access'));
        auth()->logout();
        $this->post('/start', ['url' => 'https://example.com'])->assertRedirect('/register');
        $this->assertSame(0, Link::count());
        $this->get('/tools/qr-code')->assertOk()->assertSee('Sign up free to create it');
    }
}
