<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\SafeUrl;
use App\Rules\AvailableEmail;
use App\Support\DashboardDateRange;
use App\Models\User;
use App\Models\Link;
use App\Models\Visit;
use App\Models\UnsafeUrl;
use App\Models\LinkClick;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /**
     * Admin dashboard with overview stats.
     */
    public function dashboard(Request $request)
    {
        $dateRange = DashboardDateRange::fromRequest($request);
        $users = DashboardDateRange::apply(User::query(), $dateRange);
        $links = DashboardDateRange::apply(Link::query(), $dateRange);
        $unsafe = DashboardDateRange::apply(UnsafeUrl::query(), $dateRange);
        $stats = [
            'total_users'       => (clone $users)->count(),
            'total_links'       => (clone $links)->count(),
            'total_visits'      => DashboardDateRange::apply(Visit::query(), $dateRange)->count(),
            'total_unsafe'      => (clone $unsafe)->where('status', 'blocked')->count(),
            'links_today'       => (clone $links)->whereDate('created_at', today())->count(),
            'links_this_week'   => (clone $links)->where('created_at', '>=', now()->startOfWeek(Carbon::MONDAY))->count(),
            'users_this_week'   => (clone $users)->where('created_at', '>=', now()->startOfWeek(Carbon::MONDAY))->count(),
            'banned_users'      => (clone $users)->where('is_banned', true)->count(),
        ];

        $recentLinks = (clone $links)->with('user')->latest()->orderByDesc('id')->paginate(10, ['*'], 'recent_page')->withQueryString();
        $topLinks    = (clone $links)->orderByDesc('click_count')->orderByDesc('id')->paginate(5, ['*'], 'top_page')->withQueryString();
        $recentUnsafe = (clone $unsafe)->where('status', 'blocked')->with('user')->latest()->orderByDesc('id')->paginate(5, ['*'], 'blocked_page')->withQueryString();

        // Reuse the same filtered query as the summary and tables.
        $dailyLinks = (clone $links)->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();
        $chart = \App\Support\LinkCreationChart::build($dailyLinks, $dateRange);
        $chartData = $chart['points'];
        $chartIntervalDays = $chart['intervalDays'];

        $highAlerts = \App\Models\SecurityAlert::open()->where('severity', 'high')->count();

        return view('admin.dashboard', compact('highAlerts', 'stats', 'recentLinks', 'topLinks', 'recentUnsafe', 'chartData', 'chartIntervalDays', 'dateRange'));
    }

    /**
     * List all users with search and pagination.
     */
    public function users(Request $request)
    {
        $query = User::withCount(['links', 'qrCodes']);
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', 'all');
        $verification = in_array($request->query('verification'), ['verified', 'unverified'], true)
            ? $request->query('verification') : 'all';
        $sort = $request->query('sort', 'joined');
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';

        if ($search !== '') {
            $query->matching($search);
        }

        match ($status) {
            'admin'  => $query->where('is_admin', true),
            'banned' => $query->where('is_banned', true),
            'active' => $query->where('is_admin', false)->where('is_banned', false),
            default  => null,
        };

        if ($verification === 'verified') {
            $query->whereNotNull('email_verified_at');
        } elseif ($verification === 'unverified') {
            $query->whereNull('email_verified_at');
        }

        $sortable = [
            'links'  => 'links_count',
            'qr'     => 'qr_codes_count',
            'joined' => 'created_at',
        ];

        if ($sort === 'status') {
            $query->orderBy('is_admin', $direction)
                ->orderBy('is_banned', $direction)
                ->orderByDesc('id');
        } else {
            $query->orderBy($sortable[$sort] ?? 'created_at', $direction)
                ->orderBy('id', 'desc');
        }

        $users = $query->paginate(20)->appends($request->query());
        $summary = [
            'total'  => User::count(),
            'active' => User::where('is_admin', false)->where('is_banned', false)->count(),
            'admin'  => User::where('is_admin', true)->count(),
            'banned' => User::where('is_banned', true)->count(),
        ];

        return view('admin.users', compact('users', 'search', 'status', 'verification', 'sort', 'direction', 'summary'));
    }

    public function createUser()
    {
        return view('admin.user-form', [
            'user' => new User(),
            'mode' => 'create',
        ]);
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', new AvailableEmail()],
            'password' => ['required', 'string', 'min:8', 'max:4096', 'confirmed'],
            'is_admin' => ['nullable', 'boolean'],
            'is_banned' => ['nullable', 'boolean'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
        if (!config('services.email_verification.enabled', false)) {
            $user->email_verified_at = now();
        }
        $user->is_admin = $request->boolean('is_admin');
        $user->is_banned = $request->boolean('is_banned') && !$user->is_admin;
        $user->save();

        if (config('services.email_verification.enabled', false)) {
            app(\App\Services\AccountVerification::class)->send($user);
        }
        return redirect()->route('admin.users')->with('success', "User {$user->name} has been created.");
    }

    public function editUser($userId)
    {
        return view('admin.user-form', [
            'user' => User::findOrFail($userId),
            'mode' => 'edit',
        ]);
    }

    public function updateUser(Request $request, $userId)
    {
        $user = User::findOrFail($userId);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', new AvailableEmail($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'max:4096', 'confirmed'],
            'is_admin' => ['nullable', 'boolean'],
            'is_banned' => ['nullable', 'boolean'],
        ]);

        $user->name = $validated['name'];
        $emailChanged = strcasecmp($user->email, $validated['email']) !== 0;
        if ($emailChanged && config('services.email_verification.enabled', false)) {
            if ($user->hasVerifiedEmail() || !$user->verification_due_at) {
                $user->verification_due_at = now()->addMonthNoOverflow();
            }
            $user->email_verified_at = null;
            $user->verification_reminded_at = null;
            $user->setRememberToken(\Illuminate\Support\Str::random(60));
            $user->tokens()->delete();
        }
        $user->email = $validated['email'];
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
            $user->setRememberToken(\Illuminate\Support\Str::random(60));
        }

        $requestedAdmin = $request->boolean('is_admin');
        $requestedBanned = $request->boolean('is_banned');

        if ($user->id === auth()->id()) {
            $requestedAdmin = true;
            $requestedBanned = false;
        }

        if (!$requestedAdmin && $this->wouldRemoveLastAdmin($user)) {
            return back()->withInput()->with('error', 'Create or promote another admin before removing this admin role.');
        }

        $user->is_admin = $requestedAdmin;
        $user->is_banned = $requestedAdmin ? false : $requestedBanned;
        $user->save();

        if ($emailChanged && config('services.email_verification.enabled', false)) {
            app(\App\Services\AccountVerification::class)->send($user);
        }
        return redirect()->route('admin.users')->with('success', "User {$user->name} has been updated.");
    }

    public function deleteUser($userId)
    {
        $user = User::withCount(['links', 'qrCodes'])->findOrFail($userId);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own admin account.');
        }

        if ($this->wouldRemoveLastAdmin($user)) {
            return back()->with('error', 'Create or promote another admin before deleting this admin account.');
        }

        $name = $user->name;
        DB::transaction(function () use ($user) {
            $user->tokens()->delete();
            $user->remember_token = null;
            $user->save();
            $user->delete();
        });

        return back()->with('success', "User {$name} moved to Deleted records. Links, QR codes, ownership and billing history are preserved; account access is disabled.");
    }

    public function toggleAdmin($userId)
    {
        $user = User::findOrFail($userId);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot remove your own admin access.');
        }

        if ($this->wouldRemoveLastAdmin($user)) {
            return back()->with('error', 'Create or promote another admin before removing this admin role.');
        }

        $user->is_admin = !$user->is_admin;
        if ($user->is_admin) {
            $user->is_banned = false;
        }
        $user->save();

        return back()->with('success', "{$user->name} is now " . ($user->is_admin ? 'an admin.' : 'a standard user.'));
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

        $sort = in_array($request->query('sort'), ['clicks', 'risk'], true) ? $request->query('sort') : 'latest';
        if ($sort === 'clicks') {
            $query->orderByDesc('click_count')->orderByDesc('id');
        } elseif ($sort === 'risk') {
            $query->orderByDesc('risk_score')->orderByDesc('id');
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
        $status = $request->query('status') === 'unblocked' ? 'unblocked' : 'blocked';
        $unsafeUrls = UnsafeUrl::with('user')->where('status', $status)->latest()->paginate(20)->withQueryString();

        return view('admin.unsafe-urls', compact('unsafeUrls', 'status'));
    }

    public function updateUnsafeUrlStatus(Request $request, UnsafeUrl $unsafeUrl)
    {
        $data = $request->validate(['status' => ['required', Rule::in(['blocked', 'unblocked'])]]);

        if ($data['status'] === 'unblocked') {
            $structure = SafeUrl::checkStructure($unsafeUrl->url);
            if (!$structure['safe']) {
                return back()->with('error', 'This URL cannot be unblocked: ' . $structure['reason']);
            }
        }

        // Keep repeated attempts consistent without approving other URL variants.
        $ids = UnsafeUrl::where('url', $unsafeUrl->url)->get(['id', 'url'])
            ->filter(fn ($attempt) => $attempt->url === $unsafeUrl->url)->modelKeys();
        DB::transaction(function () use ($ids, $data) {
            $attempts = UnsafeUrl::whereKey($ids)->lockForUpdate()->get();
            UnsafeUrl::whereKey($ids)->update(['status' => $data['status']]);
            if ($data['status'] === 'unblocked') {
                foreach ($attempts->unique(fn ($attempt) => $attempt->user_id ?? 'guest') as $attempt) {
                    $owner = $attempt->user_id && $attempt->user ? $attempt->user : null;
                    $exists = Link::where('user_id', $owner?->id)->where('url', $attempt->url)->get(['url'])
                        ->contains(fn ($link) => $link->url === $attempt->url);
                    if (!$exists) {
                        app(\App\Services\LinkManagementService::class)->create(['url' => $attempt->url], $owner);
                    }
                }
            }
        });

        return back()->with('success', $data['status'] === 'unblocked'
            ? 'URL approved and restored to its original user or guest links. Removed from the blocked list.'
            : 'URL approval revoked. Normal safety checks apply again.');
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

    public function systemAnalytics(Request $request)
    {
        $filters = $this->analyticsFilters($request);
        $baseClicks = LinkClick::whereBetween('created_at', [Carbon::today()->subDays($filters['days'] - 1), Carbon::now()]);
        $filterOptions = $this->analyticsFilterOptions(clone $baseClicks);
        $clicks = $this->applyAnalyticsFilters(clone $baseClicks, $filters);
        $data = $this->getAnalyticsData($clicks, $filters['days']);
        
        return view('admin.analytics-system', compact('data', 'filters', 'filterOptions'));
    }

    public function userAnalytics(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $linkIds = $user->links()->pluck('id');
        $filters = $this->analyticsFilters($request);

        $baseClicks = LinkClick::whereIn('link_id', $linkIds)
            ->whereBetween('created_at', [Carbon::today()->subDays($filters['days'] - 1), Carbon::now()]);

        $filterOptions = $this->analyticsFilterOptions(clone $baseClicks);
        $clicks = $this->applyAnalyticsFilters(clone $baseClicks, $filters);
        $data = $this->getAnalyticsData($clicks, $filters['days']);
        
        return view('admin.analytics-user', compact('data', 'user', 'filters', 'filterOptions'));
    }

    private function getAnalyticsData($query, int $days = 30)
    {
        // Clone the query builder for different aggregations
        $chartData = (clone $query)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        // Fill in missing dates for the selected window
        $dates = collect();
        $clicks = collect();
        for ($i = $days - 1; $i >= 0; $i--) {
            $dateStr = Carbon::now()->subDays($i)->format('Y-m-d');
            $dates->push(Carbon::parse($dateStr)->format('d M Y'));
            $clicks->push($chartData->has($dateStr) ? $chartData[$dateStr]->count : 0);
        }

        $countries = (clone $query)->select('country', DB::raw('count(*) as count'))->whereNotNull('country')->groupBy('country')->orderByDesc('count')->get();
        $browsers  = (clone $query)->select('browser', DB::raw('count(*) as count'))->whereNotNull('browser')->groupBy('browser')->orderByDesc('count')->get();
        $os        = (clone $query)->select('os', DB::raw('count(*) as count'))->whereNotNull('os')->groupBy('os')->orderByDesc('count')->get();
        $devices   = (clone $query)->select('device', DB::raw('count(*) as count'))->whereNotNull('device')->groupBy('device')->orderByDesc('count')->get();
        // Normalize in a derived table for MariaDB's ONLY_FULL_GROUP_BY mode.
        $referrers = DB::query()->fromSub(
            (clone $query)->selectRaw("COALESCE(NULLIF(TRIM(referrer), ''), '') as normalized_referrer"),
            'normalized_sources'
        )->selectRaw('normalized_referrer as referrer, count(*) as count')
            ->groupBy('normalized_referrer')
            ->orderByDesc('count')->limit(100)->get();

        return [
            'totalClicks' => (clone $query)->count(),
            'rangeDays'   => $days,
            'activeLinks' => (clone $query)->distinct()->count('link_id'),
            'rangeLabel'  => Carbon::today()->subDays($days - 1)->format('d M Y') . ' – ' . Carbon::today()->format('d M Y'),
            'timezone'    => config('app.timezone'),
            'chartDates'  => $dates,
            'chartClicks' => $clicks,
            'countries'   => $countries,
            'browsers'    => $browsers,
            'os'          => $os,
            'devices'     => $devices,
            'referrers'   => $referrers,
        ];
    }

    private function analyticsFilters(Request $request): array
    {
        $days = (int) $request->query('days', 30);

        return [
            'days' => in_array($days, [7, 30, 90, 180, 365], true) ? $days : 30,
            'country' => trim((string) $request->query('country', '')),
            'device' => trim((string) $request->query('device', '')),
            'browser' => trim((string) $request->query('browser', '')),
            'referrer' => trim((string) $request->query('referrer', '')),
        ];
    }

    private function applyAnalyticsFilters($query, array $filters)
    {
        foreach (['country', 'device', 'browser', 'referrer'] as $field) {
            if (($filters[$field] ?? '') !== '') {
                if ($field === 'referrer' && $filters[$field] === '__direct__') {
                    $query->where(fn ($q) => $q->whereNull('referrer')->orWhereRaw("TRIM(referrer) = ''"));
                    continue;
                }
                $query->where($field, $filters[$field]);
            }
        }

        return $query;
    }

    private function analyticsFilterOptions($query): array
    {
        return [
            'countries' => (clone $query)->whereNotNull('country')->select('country')->distinct()->orderBy('country')->pluck('country'),
            'devices' => (clone $query)->whereNotNull('device')->select('device')->distinct()->orderBy('device')->limit(50)->pluck('device'),
            'browsers' => (clone $query)->whereNotNull('browser')->select('browser')->distinct()->orderBy('browser')->limit(50)->pluck('browser'),
            'referrers' => (clone $query)->whereNotNull('referrer')->select('referrer')->distinct()->orderBy('referrer')->limit(100)->pluck('referrer'),
        ];
    }

    private function wouldRemoveLastAdmin(User $user): bool
    {
        return $user->is_admin && !User::where('is_admin', true)->where('id', '!=', $user->id)->exists();
    }
}
