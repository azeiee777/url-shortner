<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Link;
use App\Models\LinkClick;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user    = Auth::user();
        $tab     = $request->query('tab', 'links');
        $links   = $user->links()->paginate(15, ['*'], 'links_page');
        $qrCodes = $user->qrCodes()->paginate(15, ['*'], 'qr_page');

        return view('dashboard.index', compact('user', 'links', 'qrCodes', 'tab'));
    }

    public function deleteLink($id)
    {
        Auth::user()->links()->findOrFail($id)->delete();
        return back()->with('success', 'Link deleted successfully.');
    }

    public function deleteQr($id)
    {
        Auth::user()->qrCodes()->findOrFail($id)->delete();
        return back()->with('success', 'QR code deleted successfully.');
    }

    public function globalAnalytics()
    {
        $user = Auth::user();
        $linkIds = $user->links()->pluck('id');

        $clicks = LinkClick::whereIn('link_id', $linkIds)
            ->where('created_at', '>=', Carbon::now()->subDays(30));

        $data = $this->getAnalyticsData($clicks);
        
        return view('dashboard.analytics-global', compact('data', 'user'));
    }

    public function linkAnalytics($id)
    {
        $user = Auth::user();
        $link = $user->links()->findOrFail($id);

        $clicks = LinkClick::where('link_id', $link->id)
            ->where('created_at', '>=', Carbon::now()->subDays(30));

        $data = $this->getAnalyticsData($clicks);
        $data['link'] = $link;

        return view('dashboard.analytics-link', compact('data', 'user'));
    }

    private function getAnalyticsData($query)
    {
        // Clone the query builder for different aggregations
        $chartData = (clone $query)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        // Fill in missing dates for the last 30 days
        $dates = collect();
        $clicks = collect();
        for ($i = 29; $i >= 0; $i--) {
            $dateStr = Carbon::now()->subDays($i)->format('Y-m-d');
            $dates->push(Carbon::parse($dateStr)->format('M d'));
            $clicks->push($chartData->has($dateStr) ? $chartData[$dateStr]->count : 0);
        }

        $countries = (clone $query)->select('country', DB::raw('count(*) as count'))->whereNotNull('country')->groupBy('country')->orderByDesc('count')->limit(10)->get();
        $browsers  = (clone $query)->select('browser', DB::raw('count(*) as count'))->whereNotNull('browser')->groupBy('browser')->orderByDesc('count')->get();
        $os        = (clone $query)->select('os', DB::raw('count(*) as count'))->whereNotNull('os')->groupBy('os')->orderByDesc('count')->get();
        $devices   = (clone $query)->select('device', DB::raw('count(*) as count'))->whereNotNull('device')->groupBy('device')->orderByDesc('count')->get();
        $referrers = (clone $query)->select('referrer', DB::raw('count(*) as count'))->whereNotNull('referrer')->groupBy('referrer')->orderByDesc('count')->limit(10)->get();

        return [
            'totalClicks' => (clone $query)->count(),
            'chartDates'  => $dates,
            'chartClicks' => $clicks,
            'countries'   => $countries,
            'browsers'    => $browsers,
            'os'          => $os,
            'devices'     => $devices,
            'referrers'   => $referrers,
        ];
    }
}
