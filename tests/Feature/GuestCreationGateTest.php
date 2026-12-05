<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestCreationGateTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_creation_is_blocked_even_while_otp_rollout_is_disabled(): void
    {
        config(['account_security.enforce_verified' => false]);
        foreach (['/shorten', '/tools/qr-code/generate', '/celebration'] as $path) {
            $this->postJson($path, [])->assertUnauthorized();
            $this->post($path, [])->assertRedirect(route('login'));
        }
        $this->assertDatabaseCount('links', 0);
        $this->get('/')->assertOk()->assertSee('Sign in to shorten')->assertDontSee('id="shorten-form"', false);
    }
}
