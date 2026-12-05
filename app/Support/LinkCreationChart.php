<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class LinkCreationChart
{
    /** At most 90 points, preserving exact totals and zero-activity intervals. */
    public static function build(Collection $daily, array $range): array
    {
        if ($daily->isEmpty() && !$range['start']) {
            return ['points' => collect(), 'intervalDays' => 1];
        }
        $start = $range['start'] ? $range['start']->copy() : Carbon::parse($daily->min('date'))->startOfDay();
        $end = $range['start'] ? $range['end']->copy()->subDay() : Carbon::parse($daily->max('date'))->startOfDay()->max(today());
        $days = (int) $start->diffInDays($end) + 1;
        $interval = max(1, (int) ceil($days / 90));
        $counts = [];
        foreach ($daily as $row) {
            $index = (int) floor($start->diffInDays(Carbon::parse($row->date)) / $interval);
            $counts[$index] = ($counts[$index] ?? 0) + (int) $row->count;
        }
        $points = collect();
        for ($offset = 0, $index = 0; $offset < $days; $offset += $interval, $index++) {
            $from = $start->copy()->addDays($offset);
            $to = $from->copy()->addDays($interval - 1)->min($end);
            $points->push((object) ['date' => $from->toDateString(), 'label' => $interval === 1 ? $from->format('d M Y') : $from->format('d M Y').' – '.$to->format('d M Y'), 'count' => $counts[$index] ?? 0]);
        }
        return ['points' => $points, 'intervalDays' => $interval];
    }
}
