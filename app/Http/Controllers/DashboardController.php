<?php

namespace App\Http\Controllers;

use App\Models\LinkClick;
use App\Support\DashboardDateRange;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $request->validate(['q' => 'nullable|string|max:200', 'campaign' => 'nullable|string|max:120']);
        $user = $request->user();
        $dateRange = DashboardDateRange::fromRequest($request);
        $datedLinks = DashboardDateRange::apply($user->links(), $dateRange);
        $datedQrCodes = DashboardDateRange::apply($user->qrCodes(), $dateRange);
        $dashboardStats = [
            'links' => (clone $datedLinks)->count(),
            'qr' => (clone $datedQrCodes)->count(),
            'today' => (clone $datedLinks)->whereDate('created_at', today())->count()
                + (clone $datedQrCodes)->whereDate('created_at', today())->count(),
            'week' => (clone $datedLinks)->where('created_at', '>=', now()->startOfWeek(Carbon::MONDAY))->count()
                + (clone $datedQrCodes)->where('created_at', '>=', now()->startOfWeek(Carbon::MONDAY))->count(),
        ];
        $tab = $request->query('tab') === 'qr' ? 'qr' : 'links';
        $query = clone $datedLinks;
        if ($request->filled('q')) {
            $search = $request->query('q');
            $query->where(function ($query) use ($search) {
                $query->where('url', 'like', '%' . $search . '%')
                    ->orWhere('shortened_url', 'like', '%' . $search . '%');
            });
        }
        if ($request->filled('campaign')) {
            abort_unless($user->hasFeature('campaigns'), 403);
            $query->where('campaign', $request->query('campaign'));
        }
        $links = $query->paginate(15, ['*'], 'links_page')->withQueryString();
        $qrCodes = $datedQrCodes->paginate(15, ['*'], 'qr_page')->withQueryString();
        $campaigns = $this->campaigns($user);

        return view('dashboard.index', compact('user', 'links', 'qrCodes', 'tab', 'campaigns', 'dateRange', 'dashboardStats'));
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

    public function globalAnalytics(Request $request)
    {
        $user = $request->user();
        [$query, $days, $start] = $this->analyticsQuery($request);
        $data = $this->getAnalyticsData($query, $days, $start);
        $campaigns = $this->campaigns($user);
        return view('dashboard.analytics-global', compact('data', 'user', 'campaigns'));
    }

    public function linkAnalytics(Request $request, $id)
    {
        $user = $request->user();
        $link = $user->links()->findOrFail($id);
        [$query, $days, $start] = $this->analyticsQuery($request, $link->id);
        $data = $this->getAnalyticsData($query, $days, $start);
        $data['link'] = $link;
        $campaigns = collect();
        return view('dashboard.analytics-link', compact('data', 'user', 'campaigns'));
    }

    public function exportAnalytics(Request $request)
    {
        abort_unless($request->user()->hasFeature('csv_export'), 403);
        $request->validate(['link_id' => 'nullable|integer|min:1']);
        $linkId = $request->input('link_id');
        if ($linkId) {
            $request->user()->links()->findOrFail($linkId);
        }
        [$query] = $this->analyticsQuery($request, $linkId);

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Clicked at (UTC)', 'Link ID', 'Country', 'City', 'Device', 'Browser', 'OS', 'Referrer']);
            foreach ($query->orderBy('id')->cursor() as $click) {
                $row = [$click->created_at->utc()->format('Y-m-d H:i:s'), $click->link_id, $click->country,
                    $click->city, $click->device, $click->browser, $click->os, $click->referrer];
                fputcsv($out, array_map(function ($value) {
                    $value = (string) $value;
                    // Spreadsheet applications must not execute attacker-controlled cells.
                    return preg_match('/^[\\s\\x00-\\x1f]*[=+@-]/u', $value) ? "'" . $value : $value;
                }, $row));
            }
            fclose($out);
        }, 'tinyurls-analytics-' . now()->format('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'private, no-store',
        ]);
    }

    private function campaigns($user)
    {
        if (!$user->hasFeature('campaigns') || !Schema::hasColumn('links', 'campaign')) {
            return collect();
        }
        return $user->links()->reorder()->whereNotNull('campaign')->distinct()->orderBy('campaign')->pluck('campaign');
    }

    private function analyticsQuery(Request $request, $linkId = null): array
    {
        $maximum = $request->user()->analyticsRetentionDays();
        $request->validate([
            'days' => 'nullable|integer|min:1|max:' . $maximum,
            'campaign' => 'nullable|string|max:120',
        ]);
        $days = (int) ($request->input('days') ?: 30);
        $start = now()->subDays($days - 1)->startOfDay();
        $links = $request->user()->links()->reorder()->select('id');
        if ($linkId) {
            $links->where('id', $linkId);
        }
        if ($request->filled('campaign')) {
            abort_unless($request->user()->hasFeature('campaigns'), 403);
            $links->where('campaign', $request->input('campaign'));
        }
        $query = LinkClick::whereIn('link_id', $links)
            ->where('created_at', '>=', $start)->where('created_at', '<=', now());

        return [$query, $days, $start];
    }

    private function getAnalyticsData($query, int $days, Carbon $start): array
    {
        $chartData = (clone $query)->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')->orderBy('date')->get()->keyBy('date');
        $dates = collect();
        $clicks = collect();
        $step = $days > 90 ? 7 : 1;
        for ($i = 0; $i < $days; $i += $step) {
            $date = $start->copy()->addDays($i);
            $dates->push($date->format($days > 365 ? 'M d Y' : 'M d'));
            $count = 0;
            for ($j = 0; $j < min($step, $days - $i); $j++) {
                $key = $date->copy()->addDays($j)->format('Y-m-d');
                $count += (int) ($chartData->get($key)->count ?? 0);
            }
            $clicks->push($count);
        }
        $breakdown = function ($column, ?int $limit = 10) use ($query) {
            $grouped = (clone $query)->select($column, DB::raw('count(*) as count'))
                ->whereNotNull($column)->groupBy($column)->orderByDesc('count');

            return ($limit === null ? $grouped : $grouped->limit($limit))->get();
        };
        // Normalize in a derived table so strict MariaDB/MySQL groups an actual
        // column, not an expression whose alias collides with the source column.
        $normalizedReferrers = (clone $query)
            ->selectRaw("COALESCE(NULLIF(referrer, ''), 'Direct') as referrer");
        $referrers = DB::query()->fromSub($normalizedReferrers, 'normalized_referrers')
            ->select('referrer')->selectRaw('count(*) as count')
            ->groupBy('referrer')->orderByDesc('count')->limit(10)->get();

        return [
            'totalClicks' => (clone $query)->count(), 'chartDates' => $dates, 'chartClicks' => $clicks,
            'rangeDays' => $days, 'chartInterval' => $step === 7 ? 'Weekly totals' : 'Daily totals',
            'countries' => $breakdown('country', null), 'browsers' => $breakdown('browser'),
            'os' => $breakdown('os'), 'devices' => $breakdown('device'), 'referrers' => $referrers,
        ];
    }
}
