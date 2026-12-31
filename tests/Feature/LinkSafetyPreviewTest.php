<?php

namespace Tests\Feature;

use App\Helpers\SafeUrl;
use App\Models\Link;
use App\Models\User;
use App\Services\LinkSafety;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LinkSafetyPreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_mandatory_block_detects_encoded_keyword_and_non_play_apks(): void
    {
        foreach (['https://example.com/GeneralApp_v3.4.1.apk','https://example.com/%47eneral%41pp','https://general-app.example.com/','https://example.com/download?file=safe.APK','https://play.google.com.evil.example/store/apps/details?file=app.apk','https://example.com/?next=https%3A%2F%2Ffiles.example.com%2Fa.apk'] as $url) {
            $this->assertFalse(LinkSafety::mandatoryPolicy($url)['safe'],$url);
        }
        $this->assertTrue(LinkSafety::mandatoryPolicy('https://play.google.com/store/apps/details?id=com.example.apk')['safe']);
        $this->assertFalse(LinkSafety::mandatoryPolicy('https://play.google.com/store/apps/details?id=com.GeneralApp')['safe']);
    }

    public function test_every_short_click_previews_and_continue_is_single_use_and_not_double_counted(): void
    {
        $link = Link::create(['url'=>'https://example.com/path?x=one&y=two','shortened_url'=>'preview-safe']);
        $response = $this->get('/preview-safe')->assertOk()->assertSee($link->url)->assertSee('Continue to website');
        $token = $response->viewData('continueToken');
        $this->assertDatabaseHas('link_clicks',['link_id'=>$link->id,'ip_index'=>\App\Support\Pii::ip('127.0.0.1')]);
        $this->post(route('link.continue',$link->shortened_url),['preview_token'=>$token])->assertRedirect($link->url);
        $this->assertSame(1,(int)$link->fresh()->click_count);
        $this->assertDatabaseCount('link_clicks',1);
        $this->assertDatabaseHas('security_events',['event'=>'link.continued','link_id'=>$link->id]);
        $this->post(route('link.continue',$link->shortened_url),['preview_token'=>$token])->assertRedirect(route('link.preview',$link->shortened_url));
    }

    public function test_existing_approved_generalapp_link_is_blocked_and_still_logged(): void
    {
        $url = 'https://example.com/GeneralApp_v3.4.1.apk';
        DB::table('unsafe_urls')->insert(['url'=>$url,'reason'=>'Previously approved','status'=>'unblocked','created_at'=>now(),'updated_at'=>now()]);
        $this->assertFalse(SafeUrl::check($url)['safe']);
        $link = Link::create(['url'=>$url,'shortened_url'=>'legacy-fraud']);
        $this->get('/legacy-fraud')->assertForbidden()->assertSee('This destination is blocked.')->assertSee('destination-preview-danger')->assertDontSee('Continue to website')->assertDontSee('preview_token');
        $this->assertDatabaseHas('link_clicks',['link_id'=>$link->id,'ip_index'=>\App\Support\Pii::ip('127.0.0.1')]);
    }

    public function test_changed_destination_invalidates_preview_and_creator_metadata_is_persisted(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->postJson('/shorten',['url'=>'https://example.com','customLink'=>'owned-link'])->assertSuccessful();
        $link = Link::where('shortened_url','owned-link')->firstOrFail();
        $this->assertDatabaseHas('security_events',['event'=>'link.created','link_id'=>$link->id,'user_id'=>$user->id,'ip_index'=>\App\Support\Pii::ip('127.0.0.1')]);
        $token = $this->get('/owned-link')->viewData('continueToken');
        $link->update(['url'=>'https://example.com/GeneralApp.apk']);
        $this->post(route('link.continue',$link->shortened_url),['preview_token'=>$token])->assertRedirect(route('link.preview',$link->shortened_url));
        $this->get(route('link.preview',$link->shortened_url))->assertForbidden()->assertDontSee('Continue to website');
    }
}
