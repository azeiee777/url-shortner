<?php

namespace Tests\Feature;

use App\Http\Middleware\TrackSiteTraffic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GrowthTrackingTest extends TestCase
{
    use RefreshDatabase;

    private function visit(array $headers = [], string $name = 'home', ?User $user = null, int $status = 200): void
    {
        config(['app.env'=>'production','app.url'=>'https://tinyurls.in','services.site_analytics.enabled'=>true]);
        $request = Request::create('https://tinyurls.in/');
        $request->headers->set('User-Agent','Mozilla/5.0 Chrome/128 Safari/537.36');
        foreach ($headers as $key=>$value) $request->headers->set($key,$value);
        $route=(new Route('GET','/',[]))->name($name);
        $request->setRouteResolver(fn()=>$route);
        $request->setUserResolver(fn()=>$user);
        $session=app('session')->driver(); $session->setId(str_repeat('a',40)); $session->start();
        $request->setLaravelSession($session);
        app()->instance('request',$request);
        $request->setUserResolver(fn()=>$user);
        $response=(new TrackSiteTraffic)->handle($request,fn()=>response('<html></html>',$status));
        $this->assertSame($status,$response->getStatusCode());
    }

    public function test_repeated_pages_count_one_daily_session_without_storing_identifiers(): void
    {
        Cache::flush();
        $this->visit(['Referer'=>'https://www.google.com/search?q=private-value']);
        $this->visit(['Referer'=>'https://www.google.com/search?q=private-value']);
        $this->visit([], 'tools.whatsapp-qr');
        $total=DB::table('site_traffic_daily')->where('page','all')->first();
        $this->assertSame(3,(int)$total->pageviews);
        $this->assertSame(1,(int)$total->visitors);
        $this->assertDatabaseHas('site_traffic_daily',['page'=>'home','source'=>'search','pageviews'=>2,'visitors'=>1]);
        $this->assertStringNotContainsString('private-value',json_encode(DB::table('site_traffic_daily')->get()));
        $this->travel(1)->days(); $this->visit();
        $this->assertSame(2,DB::table('site_traffic_daily')->where('page','all')->sum('visitors'));
    }

    public function test_bots_privacy_signals_admin_and_redirects_are_not_website_visitors(): void
    {
        foreach ([['User-Agent'=>'Googlebot'],['DNT'=>'1'],['Sec-GPC'=>'1'],['Purpose'=>'prefetch'],['Sec-Purpose'=>'prefetch']] as $headers) { $this->visit($headers); $this->assertSame(0,DB::table('site_traffic_daily')->count(),json_encode($headers)); }
        $this->visit([], 'home', User::factory()->create(['is_admin'=>true]));
        $this->assertSame(0,DB::table('site_traffic_daily')->count(),'admin');
        $this->visit([], 'link.redirect');
        $this->assertSame(0,DB::table('site_traffic_daily')->count(),'redirect');
        $this->visit([], 'home', null, 500);
        $this->assertDatabaseCount('site_traffic_daily',0);
    }

    public function test_report_is_admin_only_and_new_tools_are_public(): void
    {
        $this->get(route('admin.growth'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('admin.growth'))->assertRedirect();
        $this->actingAs(User::factory()->create(['is_admin'=>true]))->get(route('admin.growth'))->assertOk()->assertSee('Website growth')->assertSee('not a user-attributed conversion funnel');
        $this->get(route('tools.whatsapp-qr'))->assertOk()->assertSee('js/whatsapp-qr.js',false);
        $this->get(route('tools.campaign-links'))->assertOk()->assertSee('Create a free short link');
    }
}
