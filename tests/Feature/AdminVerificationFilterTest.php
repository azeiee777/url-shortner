<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminVerificationFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_verification_icons_and_filters_use_real_email_status(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $verified = User::factory()->create(['name' => 'Customer Verified', 'email_verified_at' => now()]);
        $unverified = User::factory()->create(['name' => 'Customer Pending', 'email_verified_at' => null]);
        $this->actingAs($admin)->get('/admin/users')->assertOk()
            ->assertSee('aria-label="Email verified"', false)->assertSee('aria-label="Email not verified"', false)
            ->assertSee('name="verification"', false);
        $this->get('/admin/users?verification=verified&status=active&search=Customer')
            ->assertOk()->assertViewHas('users', fn ($users) => $users->modelKeys() === [$verified->id]);
        $this->get('/admin/users?verification=unverified&search=Customer')
            ->assertOk()->assertViewHas('users', fn ($users) => $users->modelKeys() === [$unverified->id]);
        $this->get('/admin/users?verification=invalid')->assertOk()->assertViewHas('verification', 'all');
    }

    public function test_verification_filter_survives_pagination_and_sorting_resets_page(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        User::factory()->count(22)->create(['email_verified_at' => null]);
        $this->get('/admin/users?verification=unverified&page=2&sort=name&direction=asc')
            ->assertOk()->assertViewHas('users', fn ($users) => $users->total() === 22 && str_contains($users->previousPageUrl(), 'verification=unverified'))
            ->assertSee('verification=unverified', false)->assertDontSee('page=2&amp;sort=', false);
    }
}
