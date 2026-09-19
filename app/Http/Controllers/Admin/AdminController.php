<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Link;
use App\Models\Visit;
use App\Models\UnsafeUrl;
use App\Models\LinkClick;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Admin dashboard with overview stats.
     */
    public function dashboard()
    {
        $stats = [
            'total_users'       => User::count(),
            'total_links'       => Link::count(),
            'total_visits'      => Visit::count(),
            'total_unsafe'      => UnsafeUrl::count(),
            'links_today'       => Link::whereDate('created_at', today())->count(),
            'links_this_week'   => Link::where('created_at', '>=', now()->subDays(7))->count(),
            'users_this_week'   => User::where('created_at', '>=', now()->subDays(7))->count(),
            'banned_users'      => User::where('is_banned', true)->count(),
        ];

        $recentLinks = Link::with('user')->latest()->limit(10)->get();
        $topLinks    = Link::orderByDesc('click_count')->limit(5)->get();
        $recentUnsafe = UnsafeUrl::with('user')->latest()->limit(5)->get();

        // Chart data: links per day for the last 30 days
        $chartData = Link::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentLinks', 'topLinks', 'recentUnsafe', 'chartData'));
    }

    /**
     * List all users with search and pagination.
     */
    public function users(Request $request)
    {
        $query = User::withCount(['links', 'qrCodes']);

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(20)->appends($request->query());

        return view('admin.users', compact('users', 'search'));
    }

    /**
     * View all links belonging to a specific user.
     */
    public function userLinks($userId)
    {
        $user  = User::withCount(['links', 'qrCodes'])->findOrFail($userId);
        $links = Link::where('user_id', $userId)->latest()->paginate(20);

        return view('admin.user-links', compact('user', 'links'));
    }

    /**
     * List all links across all users with search.
     */
    public function links(Request $request)
    {
        $query = Link::with('user');

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('url', 'like', "%{$search}%")
                  ->orWhere('shortened_url', 'like', "%{$search}%");
            });
        }

        $sort = $request->query('sort', 'latest');
        if ($sort === 'clicks') {
            $query->orderByDesc('click_count');
        } else {
            $query->latest();
        }

        $links = $query->paginate(20)->appends($request->query());

        return view('admin.links', compact('links', 'search', 'sort'));
    }

    /**
     * List all blocked/unsafe URL submissions.
     */
    public function unsafeUrls(Request $request)
    {
        $unsafeUrls = UnsafeUrl::with('user')->latest()->paginate(20);

        return view('admin.unsafe-urls', compact('unsafeUrls'));
    }

    /**
     * Delete a link (admin action) with reason.
     */
    public function deleteLink(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $link = Link::findOrFail($id);

        // Store info before deletion for the flash message
        $shortUrl = $link->shortened_url;
        $ownerId  = $link->user_id;

        $link->delete();

        return back()->with('success', "Link /{$shortUrl} has been deleted. Reason: {$request->reason}");
    }

    /**
     * Toggle ban/unban on a user.
     */
    public function toggleBan($userId)
    {
        $user = User::findOrFail($userId);

        // Prevent banning yourself
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot ban yourself.');
        }

        // Prevent banning other admins
        if ($user->is_admin) {
            return back()->with('error', 'You cannot ban another admin.');
        }

        $user->is_banned = !$user->is_banned;
        $user->save();

        $action = $user->is_banned ? 'banned' : 'unbanned';
        return back()->with('success', "User {$user->name} has been {$action}.");
    }

    /**
     * JSON endpoint for chart data (links per day, last 30 days).
     */
    public function statsJson()
    {
        $data = Link::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        return response()->json($data);
    }

    public function systemAnalytics()
    {
        $clicks = LinkClick::where('created_at', '>=', Carbon::now()->subDays(30));
        $data = $this->getAnalyticsData($clicks);
        
        return view('admin.analytics-system', compact('data'));
    }

    public function userAnalytics($id)
    {
        $user = User::findOrFail($id);
        $linkIds = $user->links()->pluck('id');

        $clicks = LinkClick::whereIn('link_id', $linkIds)
            ->where('created_at', '>=', Carbon::now()->subDays(30));

        $data = $this->getAnalyticsData($clicks);
        
        return view('admin.analytics-user', compact('data', 'user'));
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

        $countries = (clone $query)->select('country', DB::raw('count(*) as count'))->whereNotNull('country')->groupBy('country')->orderByDesc('count')->limit(15)->get();
        $browsers  = (clone $query)->select('browser', DB::raw('count(*) as count'))->whereNotNull('browser')->groupBy('browser')->orderByDesc('count')->get();
        $os        = (clone $query)->select('os', DB::raw('count(*) as count'))->whereNotNull('os')->groupBy('os')->orderByDesc('count')->get();
        $devices   = (clone $query)->select('device', DB::raw('count(*) as count'))->whereNotNull('device')->groupBy('device')->orderByDesc('count')->get();
        $referrers = (clone $query)->select('referrer', DB::raw('count(*) as count'))->whereNotNull('referrer')->groupBy('referrer')->orderByDesc('count')->limit(15)->get();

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
