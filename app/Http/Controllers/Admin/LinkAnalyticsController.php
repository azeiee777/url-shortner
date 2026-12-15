<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Link;
use App\Models\LinkClick;
use App\Support\Pii;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LinkAnalyticsController extends Controller
{
    public function show(Request $request, int $id)
    {
        $link = Link::withTrashed()->with(['user' => fn ($query) => $query->withTrashed()])->findOrFail($id);
        $filters = $request->validate([
            'days' => ['nullable', 'in:all,7,30,90,365'],
            'start_date' => ['nullable', 'required_with:end_date', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'required_with:start_date', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'country' => ['nullable', 'string', 'max:100'],
            'ip' => ['nullable', 'ip'],
        ]);
        $days = $filters['days'] ?? '30';
        $start = !empty($filters['start_date']) ? Carbon::parse($filters['start_date'])->startOfDay()
            : ($days === 'all' ? null : today()->subDays((int)$days - 1));
        $end = !empty($filters['end_date']) ? Carbon::parse($filters['end_date'])->addDay()->startOfDay() : today()->addDay();
        $base = LinkClick::where('link_id', $link->id)->where('created_at', '<', $end);
        if ($start) { $base->where('created_at', '>=', $start); }
        $recorded = (clone $base)->count();
        $outbound = DB::table('security_events')->where('link_id', $link->id)->where('event', 'link.continued')->where('created_at', '<', $end);
        if ($start) { $outbound->where('created_at', '>=', $start); }
        $stats = [
            'lifetime' => (int)$link->click_count, 'recorded' => $recorded,
            'ips' => (clone $base)->whereNotNull('ip_address')->distinct()->count(DB::raw('COALESCE(ip_index, ip_address)')),
            'outbound' => $outbound->count(), 'bots' => (clone $base)->where('device','bot')->count(),
        ];
        // Use a derived column for strict MySQL/MariaDB grouping; unknowns count in the denominator.
        $normalized = (clone $base)->selectRaw("COALESCE(NULLIF(TRIM(country), ''), 'Unknown') as country_name");
        $countryQuery = DB::query()->fromSub($normalized, 'country_rows')->select('country_name')->selectRaw('COUNT(*) as clicks')->groupBy('country_name')->orderByDesc('clicks')->orderBy('country_name');
        $countries = (clone $countryQuery)->paginate(15, ['*'], 'countries_page')->withQueryString();
        $countryOptions = (clone $countryQuery)->pluck('country_name');
        $clickQuery = clone $base;
        if (!empty($filters['country'])) {
            $clickQuery->whereRaw("COALESCE(NULLIF(TRIM(country), ''), 'Unknown') = ?", [$filters['country']]);
        }
        if (!empty($filters['ip'])) { $clickQuery->where(fn ($query) => $query->where('ip_index', Pii::ip($filters['ip']))->orWhere('ip_address', $filters['ip'])); }
        $clicks = $clickQuery->orderByDesc('created_at')->orderByDesc('id')->paginate(25, ['*'], 'clicks_page')->withQueryString();
        $creator = DB::table('security_events')->where('link_id',$link->id)->where('event','link.created')->orderBy('created_at')->orderBy('id')->first();
        $rangeLabel = $start ? $start->format('d M Y').' – '.$end->copy()->subDay()->format('d M Y').' UTC' : 'All available history · UTC';
        return response()->view('admin.analytics-link', compact('link','filters','days','stats','countries','countryOptions','clicks','creator','rangeLabel'))
            ->header('Cache-Control','private, no-store')->header('Referrer-Policy','no-referrer');
    }
}
