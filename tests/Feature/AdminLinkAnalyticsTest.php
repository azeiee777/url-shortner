<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\LinkClick;
use App\Models\User;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminLinkAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_link_report_is_scoped_paginated_and_includes_unknown_country_in_shares(): void
    {
        $this->travelTo(now()->setDate(2026,10,12)->setTime(12,0));
        $admin=User::factory()->create(['is_admin'=>true]);
        $link=Link::create(['user_id'=>$admin->id,'url'=>'https://example.com/details','shortened_url'=>'detail-report','click_count'=>100]);
        $link->forceFill(['click_count'=>100])->save();
        $other=Link::create(['url'=>'https://example.com/private','shortened_url'=>'other-report']);
        for($i=0;$i<30;$i++) {
            LinkClick::create(['link_id'=>$link->id,'ip_address'=>'2001:db8::1','country'=>$i<15?'India':null,'city'=>'Example city','device'=>'desktop','browser'=>'Firefox','destination_url'=>'https://example.com/'.str_repeat('long-path',20),'user_agent'=>'<script>unsafe()</script>']);
        }
        LinkClick::create(['link_id'=>$other->id,'ip_address'=>'203.0.113.77','country'=>'Private country']);
        DB::table('security_events')->insert(['link_id'=>$link->id,'user_id'=>$admin->id,'event'=>'link.created','ip_address'=>'198.51.100.17','country'=>'India','created_at'=>now()->subDay(),'destination_url'=>$link->url]);
        DB::table('security_events')->insert(['link_id'=>$link->id,'user_id'=>$admin->id,'event'=>'link.continued','created_at'=>now()]);
        $response=$this->actingAs($admin)->get(route('admin.link.analytics',$link->id))->assertOk()
            ->assertHeader('Cache-Control','max-age=0, no-store, private')
            ->assertSee('198.51.100.17')->assertSee('50.0%')->assertSee('Unknown')->assertSee('Browser signature')
            ->assertDontSee('203.0.113.77')->assertDontSee('Private country')->assertDontSee('<script>unsafe()</script>',false);
        $this->assertSame(['lifetime'=>100,'recorded'=>30,'ips'=>1,'outbound'=>1,'bots'=>0],$response->viewData('stats'));
        $this->assertSame(25,$response->viewData('clicks')->count());
        $xpath=$this->htmlXpath($response->getContent());
        foreach(['Link overview','Creation evidence','Report filters','Country breakdown','Click history'] as $title) {
            $sections=$xpath->query('//section[contains(concat(" ",normalize-space(@class)," ")," link-report-section ")][.//*[self::h2 or self::h3][contains(concat(" ",normalize-space(@class)," ")," report-section-heading ") and normalize-space(.)="'.$title.'"]]');
            $this->assertSame(1,$sections->length,'Missing distinct report section: '.$title);
            $labelledBy=$sections->item(0)->getAttribute('aria-labelledby');
            $this->assertNotSame('',$labelledBy,'Report section needs an accessible heading: '.$title);
            $this->assertSame(1,$xpath->query('.//*[self::h2 or self::h3][@id="'.$labelledBy.'"]',$sections->item(0))->length,'Report section must reference its own heading: '.$title);
        }
        $this->actingAs($admin)->get(route('admin.link.analytics',[$link->id,'country'=>'Unknown','ip'=>'2001:db8::1']))->assertOk()
            ->assertViewHas('clicks',fn($clicks)=>$clicks->total()===15)
            ->assertViewHas('stats',fn($stats)=>$stats['recorded']===30);
        foreach(['admin.links','admin.dashboard','admin.user.links'] as $route) {
            $tableResponse=$this->get(route($route,$route==='admin.user.links'?[$admin->id]:[]))->assertOk()->assertSee(route('admin.link.analytics',$link->id));
            $tableXpath=$this->htmlXpath($tableResponse->getContent());
            $action='//a[@href="'.route('admin.link.analytics',$link->id).'"]';
            $actionCount=$tableXpath->query($action)->length;
            $this->assertGreaterThanOrEqual(1,$actionCount,$route);
            $this->assertSame($actionCount,$tableXpath->query($action.'[contains(concat(" ",normalize-space(@class)," ")," admin-icon-action ") and contains(concat(" ",normalize-space(@class)," ")," analytics ")]/i[contains(concat(" ",normalize-space(@class)," ")," fas ") and contains(concat(" ",normalize-space(@class)," ")," fa-chart-pie ")]')->length,'Analytics actions must match the Users page icon and treatment: '.$route);
        }
        $this->travelBack();
    }

    public function test_access_dates_missing_history_and_owner_privacy_are_preserved(): void
    {
        $admin=User::factory()->create(['is_admin'=>true]);
        $owner=User::factory()->create();
        $link=Link::create(['user_id'=>$owner->id,'url'=>'https://example.com','shortened_url'=>'historic']);
        LinkClick::create(['link_id'=>$link->id,'ip_address'=>'198.51.100.51','country'=>'India']);
        $this->get(route('admin.link.analytics',$link->id))->assertRedirect(route('login'));
        $this->actingAs($owner)->get(route('admin.link.analytics',$link->id))->assertRedirect(route('dashboard'));
        $this->get(route('dashboard.link.analytics',$link->id))->assertOk()->assertDontSee('198.51.100.51');
        $this->actingAs($admin)->get(route('admin.link.analytics',[$link->id,'start_date'=>'2020-01-01','end_date'=>'2020-01-02']))->assertOk()
            ->assertSee('Historical creation IP unavailable')->assertSee('No recorded clicks in this date range.')
            ->assertViewHas('stats',fn($stats)=>$stats['recorded']===0);
        $this->get(route('admin.link.analytics',[$link->id,'start_date'=>'2026-10-12','end_date'=>'2026-10-01']))->assertSessionHasErrors('end_date');
        $this->get(route('admin.link.analytics',999999))->assertNotFound();
    }

    private function htmlXpath(string $html): DOMXPath
    {
        $previous=libxml_use_internal_errors(true);
        $document=new DOMDocument();
        $document->loadHTML($html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return new DOMXPath($document);
    }
}
