<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class WorkspaceCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_workspace_custom_key_is_saved_to_its_owner_and_duplicate_errors_preserve_input(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('name="customLink"', false)->assertSee('Custom key');
        $this->from('/dashboard')->post('/shorten', ['url' => 'https://example.com/article', 'customLink' => 'my-custom-key'])
            ->assertRedirect('/dashboard')->assertSessionHas('shortened');
        $this->assertDatabaseHas('links', ['user_id' => $user->id, 'shortened_url' => 'my-custom-key']);
        $this->from('/dashboard')->post('/shorten', ['url' => 'https://example.com/another', 'customLink' => 'my-custom-key'])
            ->assertRedirect('/dashboard')->assertSessionHasErrors('alias')->assertSessionHasInput('customLink', 'my-custom-key');
        $this->get('/dashboard')->assertSee('id="quick-alias-error"', false)->assertSee('value="my-custom-key"', false);
        $this->assertDatabaseCount('links', 1);
    }

    public function test_custom_key_rejects_reserved_and_invalid_values(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (['dashboard', 'bad key', 'ab'] as $alias) {
            $this->post('/shorten', ['url' => 'https://example.com/article', 'customLink' => $alias])->assertSessionHasErrors('alias');
        }
        $this->assertDatabaseCount('links', 0);
    }

    public function test_admin_password_creation_and_edit_accept_eight_and_reject_seven_characters(): void
    {
        Notification::fake();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $data = ['name' => 'Test User', 'email' => 'eight@example.test', 'password' => 'eight123', 'password_confirmation' => 'eight123'];
        $this->post('/admin/users', $data)->assertRedirect('/admin/users');
        $user = User::where('email', $data['email'])->firstOrFail();
        $this->assertTrue(Hash::check('eight123', $user->password));
        $data['password'] = $data['password_confirmation'] = 'new12345';
        $this->put('/admin/users/'.$user->id, $data)->assertRedirect('/admin/users');
        $this->assertTrue(Hash::check('new12345', $user->fresh()->password));
        $data['password'] = $data['password_confirmation'] = 'short12';
        $this->put('/admin/users/'.$user->id, $data)->assertSessionHasErrors('password');
        $data['email'] = 'seven@example.test';
        $this->post('/admin/users', $data)->assertSessionHasErrors('password');
        $this->assertTrue(Hash::check('new12345', $user->fresh()->password));
        $this->get('/admin/users/'.$user->id.'/edit')->assertOk()->assertSee('minlength="8"', false)->assertDontSee('minlength="12"', false);
    }

    public function test_signed_in_users_stay_in_the_workspace_and_guest_home_still_renders(): void
    {
        $this->get('/')->assertOk();
        $this->actingAs(User::factory()->create());
        foreach (['/', '/login', '/register', '/admin'] as $path) {
            $this->get($path)->assertRedirect('/dashboard');
        }
        $this->get('/pricing')->assertOk()->assertDontSee('class="nav-start">Workspace', false)->assertSee('Your links');
    }
}
