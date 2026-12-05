<?php
namespace Tests\Feature;

use App\Models\{User, Link, QrCode, LinkClick, Celebration, UnsafeUrl};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RecoverableDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_link_delete_disables_public_address_preserves_clicks_and_admin_can_restore(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $link = Link::create(['user_id' => $user->id, 'url' => 'https://example.com', 'shortened_url' => 'recover-link']);
        DB::table('link_clicks')->insert(['link_id' => $link->id, 'ip_address' => '192.0.2.1', 'created_at' => now()]);
        $this->actingAs($user)->delete('/dashboard/link/'.$link->id)->assertSessionHas('success');
        $this->assertSoftDeleted('links', ['id' => $link->id]);
        $this->get('/recover-link')->assertNotFound();
        $this->assertDatabaseHas('link_clicks', ['link_id' => $link->id]);
        $this->post('/admin/deleted-records/links/'.$link->id.'/restore')->assertRedirect('/dashboard');
        $this->assertSoftDeleted('links', ['id' => $link->id]);
        $this->actingAs($admin)->get('/admin/deleted-records?type=links')->assertOk()->assertSee('/recover-link');
        $this->get('/admin/links/'.$link->id.'/analytics')->assertOk();
        $this->post('/admin/deleted-records/links/'.$link->id.'/restore')->assertRedirect('/admin/deleted-records?type=links');
        $this->assertNotNull(Link::find($link->id));
        $this->assertDatabaseHas('record_deletion_events', ['record_type' => 'links', 'record_id' => $link->id, 'action' => 'deleted', 'actor_id' => $user->id]);
        $this->assertDatabaseHas('record_deletion_events', ['record_type' => 'links', 'record_id' => $link->id, 'action' => 'restored', 'actor_id' => $admin->id]);
    }

    public function test_account_restore_preserves_ownership_ban_verification_and_revokes_tokens(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create(['email_verified_at' => null, 'is_banned' => true]);
        $token = $user->createToken('links:test');
        $link = Link::create(['user_id' => $user->id, 'url' => 'https://example.com', 'shortened_url' => 'owned-link']);
        $this->actingAs($admin)->delete('/admin/users/'.$user->id)->assertSessionHas('success');
        $this->assertSoftDeleted('users', ['id' => $user->id]);
        $this->assertSame($user->id, $link->fresh()->user_id);
        $this->assertSame($user->id, $link->fresh()->user->id);
        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $token->accessToken->id]);
        $this->post('/admin/deleted-records/users/'.$user->id.'/restore')->assertRedirect();
        $restored = User::findOrFail($user->id);
        $this->assertTrue($restored->is_banned);
        $this->assertNull($restored->email_verified_at);
        $this->assertSame(0, $restored->tokens()->count());
    }

    public function test_qr_deletion_and_deleted_record_filters_are_paginated(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $qr = QrCode::create(['user_id' => $admin->id, 'url' => 'https://example.com/qr']);
        $this->actingAs($admin)->delete('/dashboard/qr/'.$qr->id)->assertSessionHas('success');
        $this->assertSoftDeleted('qr_codes', ['id' => $qr->id]);
        for ($i = 0; $i < 22; $i++) {
            $link = Link::create(['url' => 'https://example.com/match', 'shortened_url' => 'deleted-'.$i]);
            $link->delete();
        }
        $this->get('/admin/deleted-records?type=links&q=match')->assertOk()
            ->assertViewHas('records', fn ($records) => $records->total() === 22 && $records->count() === 20 && str_contains($records->nextPageUrl(), 'q=match'));
        $this->get('/admin/deleted-records?type=invalid')->assertSessionHasErrors('type');
        $this->post('/admin/deleted-records/invalid/1/restore')->assertNotFound();
        $this->post('/admin/deleted-records/qr_codes/'.$qr->id.'/restore')->assertRedirect();
        $this->assertNotNull(QrCode::find($qr->id));
    }

    public function test_deleted_alias_cannot_be_reused_and_permanent_deletion_is_disabled(): void
    {
        $link = Link::create(['url' => 'https://example.com', 'shortened_url' => 'reserved-deleted']);
        $link->delete();
        $validator = \Illuminate\Support\Facades\Validator::make(['alias' => 'reserved-deleted'], ['alias' => \Illuminate\Validation\Rule::unique('links', 'shortened_url')]);
        $this->assertTrue($validator->fails());
        $this->expectException(\LogicException::class);
        $link->forceDelete();
    }

    public function test_onboarding_is_account_scoped_persistent_and_does_not_bypass_verification(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->get('/admin/deleted-records')->assertRedirect('/login');
        $this->post('/dashboard/onboarding/complete')->assertRedirect('/login');
        $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('data-auto="true"', false)->assertSee('Workspace guide');
        $this->post('/dashboard/onboarding/complete', ['user_id' => $other->id])->assertJson(['saved' => true]);
        $this->assertNotNull($user->fresh()->onboarding_completed_at);
        $this->assertNull($other->fresh()->onboarding_completed_at);
        $this->get('/dashboard')->assertOk()->assertSee('data-auto="false"', false);
        config(['account_security.enforce_verified' => true]);
        $unverified = User::factory()->create(['email_verified_at' => null]);
        $this->actingAs($unverified)->post('/dashboard/onboarding/complete')->assertRedirect(route('verification.notice'));
    }
}
