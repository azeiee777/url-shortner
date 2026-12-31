<?php

namespace App\Support;

use App\Services\DodoPaymentsService;
use App\Services\FoundingOffers;

/**
 * The limited lifetime offer promoted on the homepage. Every number comes from confirmed
 * purchases and open checkouts, and checkout really does stop when the places run out.
 */
final class LaunchOffer
{
    /** @return array{price: int, places: int, taken: int, held: int, left: int, filled: float, ends_at: ?\Illuminate\Support\Carbon}|null */
    public static function current(): ?array
    {
        return Settings::get('offer.enabled', true) && !auth()->user()?->isPro() ? self::open() : null;
    }

    /** The same numbers whoever is looking, for places that are not shown to a visitor, such as email. */
    public static function open(): ?array
    {
        if (!app(DodoPaymentsService::class)->checkoutAvailable('pro', 'lifetime')) {
            return null;
        }
        $status = app(FoundingOffers::class)->status('lifetime');
        if (!$status['known'] || !$status['checkout_available']) {
            return null;
        }

        return [
            'price' => (int) config('plans.tiers.pro.lifetime'),
            'places' => $status['capacity'],
            'taken' => $status['purchased'],
            'held' => $status['in_progress'],
            'left' => $status['capacity'] - $status['purchased'] - $status['in_progress'],
            'filled' => round(100 * ($status['purchased'] + $status['in_progress']) / max(1, $status['capacity']), 1),
            'ends_at' => $status['ends_at'],
        ];
    }
}
