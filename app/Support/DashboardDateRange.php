<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardDateRange
{
    public static function fromRequest(Request $request): array
    {
        $request->validate([
            'period' => ['nullable', Rule::in(['all', 'today', 'week', 'month', 'last7', 'last30', 'custom'])],
            'start_date' => ['exclude_unless:period,custom', 'required', 'date_format:Y-m-d'],
            'end_date' => ['exclude_unless:period,custom', 'required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ]);

        $period = $request->input('period') ?: 'all';
        $today = now()->startOfDay();
        $start = match ($period) {
            'today' => $today->copy(),
            'week' => $today->copy()->startOfWeek(Carbon::MONDAY),
            'month' => $today->copy()->startOfMonth(),
            'last7' => $today->copy()->subDays(6),
            'last30' => $today->copy()->subDays(29),
            'custom' => Carbon::createFromFormat('!Y-m-d', $request->input('start_date')),
            default => null,
        };
        $end = $period === 'custom'
            ? Carbon::createFromFormat('!Y-m-d', $request->input('end_date'))->addDay()
            : $today->copy()->addDay();

        return [
            'period' => $period, 'start' => $start, 'end' => $end,
            'label' => match ($period) {
                'today' => 'Today', 'week' => 'This Week', 'month' => 'This Month',
                'last7' => 'Last 7 Days', 'last30' => 'Last 30 Days',
                'custom' => $start->format('d M Y') . ' – ' . $end->copy()->subDay()->format('d M Y'),
                default => 'All Time',
            },
        ];
    }

    public static function apply($query, array $range)
    {
        if ($range['start']) {
            $query->where('created_at', '>=', $range['start'])->where('created_at', '<', $range['end']);
        }

        return $query;
    }
}
