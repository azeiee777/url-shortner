<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BillingCheckout;
use App\Models\Link;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GrowthController extends Controller
{
    public function index(Request $request)
    {
        $days = in_array((int)$request->query('days'), [7,30,90], true) ? (int)$request->query('days') : 30;
        $start = now()->startOfDay()->subDays($days-1);
        $daily = DB::table('site_traffic_daily')->where('page','all')->where('day','>=',$start->toDateString())->orderByDesc('day')->get();
        $today = $daily->firstWhere('day', now()->toDateString());
        $pages = DB::table('site_traffic_daily')->where('page','!=','all')->where('day','>=',$start->toDateString())->select('page',DB::raw('SUM(pageviews) as views'))->groupBy('page')->orderByDesc('views')->get();
        $sources = DB::table('site_traffic_daily')->where('page','!=','all')->where('day','>=',$start->toDateString())->select('source',DB::raw('SUM(pageviews) as views'))->groupBy('source')->orderByDesc('views')->get();
        $activity = [
            'signups'=>User::where('is_admin',false)->where('created_at','>=',$start)->count(),
            'links'=>Link::where('created_at','>=',$start)->count(),
            'checkouts'=>BillingCheckout::where('created_at','>=',$start)->count(),
            'purchases'=>DB::table('founding_offer_purchases')->where('purchased_at','>=',$start)->count(),
        ];
        $trackingSince = DB::table('site_traffic_daily')->min('day');
        $guestTools = (bool) Settings::get('tools.guest_access', true);

        return view('admin.growth', compact('guestTools','days','daily','today','pages','sources','activity','trackingSince'));
    }

    public function tools(Request $request)
    {
        Settings::put('tools', ['guest_access' => $request->boolean('guest_access')]);

        return back()->with('success', $request->boolean('guest_access') ? 'Visitors can now try TinyUrls without an account.' : 'Visitors now need an account before they can create anything.');
    }
}
