<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\LinkClick;
use App\Models\User;
use App\Support\Pii;
use App\Support\PiiBackfill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PersonalDataEncryptionTest extends TestCase
{
    use RefreshDatabase;

    private function user(array $attributes = []): User
    {
        return User::factory()->create($attributes + ['name' => 'Asha Verma', 'email' => 'Asha.Verma@Example.in', 'password' => Hash::make('a-good-password')]);
    }

    public function test_a_stolen_database_does_not_reveal_names_emails_or_ip_addresses(): void
    {
        $user = $this->user();
        $link = Link::create(['user_id' => $user->id, 'url' => 'https://example.com', 'shortened_url' => 'plain-link']);
        Password::createToken($user);
        $this->get('/')->assertOk();
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])->get('/plain-link')->assertOk();

        $dump = '';
        foreach (['users', 'user_search_tokens', 'password_resets', 'link_clicks', 'security_events', 'visits'] as $table) {
            $dump .= json_encode(DB::table($table)->get());
        }
        foreach (['asha', 'verma', 'example.in', '203.0.113.9', '127.0.0.1'] as $secret) {
            $this->assertStringNotContainsStringIgnoringCase($secret, $dump);
        }
        // Still readable to the application itself.
        $this->assertSame('Asha.Verma@Example.in', $user->fresh()->email);
        $this->assertSame('203.0.113.9', LinkClick::where('link_id', $link->id)->value('ip_address') ? LinkClick::where('link_id', $link->id)->first()->ip_address : null);
        $this->assertArrayNotHasKey('email_index', $user->fresh()->toArray());
    }

    public function test_sign_in_and_uniqueness_ignore_letter_case(): void
    {
        $this->user();
        $this->post('/register', ['name' => 'Copy', 'email' => 'ASHA.verma@example.IN', 'password' => 'another-password', 'password_confirmation' => 'another-password'])
            ->assertSessionHasErrors('email');
        $this->post('/login', ['email' => 'asha.verma@example.in', 'password' => 'a-good-password'])->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_admin_search_matches_the_start_of_names_and_email_parts(): void
    {
        $admin = User::factory()->create(['is_admin' => true, 'name' => 'Site Owner', 'email' => 'owner@tinyurls.test']);
        $asha = $this->user();
        $find = fn (string $term) => $this->actingAs($admin)->get('/admin/users?search=' . urlencode($term))->assertOk()->viewData('users')->modelKeys();
        foreach (['asha', 'Ver', 'asha ver', 'asha.verma@example.in'] as $term) {
            $this->assertSame([$asha->id], $find($term), $term);
        }
        $this->assertSame([], $find('zzz'));
        $this->assertSame([], $find('%'));

        $asha->update(['name' => 'Meera Nair']);
        $this->assertSame([$asha->id], $find('meera'));
        $this->actingAs($admin)->get('/admin/users?search=asha')->assertOk()->assertSee('Asha.Verma@Example.in')->assertSee('Meera Nair');
    }

    public function test_rows_from_before_encryption_are_readable_and_converted_once(): void
    {
        $user = $this->user();
        $link = Link::create(['user_id' => $user->id, 'url' => 'https://example.com', 'shortened_url' => 'old-link']);
        DB::table('users')->where('id', $user->id)->update(['name' => 'Old Name', 'email' => 'old@example.com', 'email_index' => null]);
        DB::table('link_clicks')->insert(['link_id' => $link->id, 'ip_address' => '2001:0db8:0:0::1', 'created_at' => now()]);
        DB::table('visits')->insert(['ip_address' => '198.51.100.4', 'created_at' => now(), 'updated_at' => now()]);

        $this->assertSame('old@example.com', $user->fresh()->email);
        $this->artisan('pii:encrypt')->assertSuccessful();

        $this->assertTrue(Pii::isEncrypted(DB::table('users')->value('email')));
        $this->assertSame('Old Name', $user->fresh()->name);
        $this->assertTrue(User::whereEmailIs('old@example.com')->exists());
        $this->assertSame(Pii::ip('2001:db8::1'), DB::table('link_clicks')->value('ip_index'));
        $this->assertDatabaseHas('visits', ['ip_address' => Pii::ip('198.51.100.4')]);
        $this->assertSame(0, PiiBackfill::encryptUsers() + PiiBackfill::encryptVisitorData());
    }

    public function test_the_release_can_be_rolled_back_without_losing_accounts(): void
    {
        $this->user();
        $this->artisan('migrate:rollback', ['--step' => 3])->assertSuccessful();
        $this->assertSame('Asha.Verma@Example.in', DB::table('users')->value('email'));
        $this->artisan('migrate')->assertSuccessful();
        $this->assertTrue(User::whereEmailIs('asha.verma@example.in')->exists());
    }
}
