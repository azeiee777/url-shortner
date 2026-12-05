<?php

namespace App\Support;

class Advertising
{
    public static function eligible(bool $suppressed = false): bool
    {
        if ($suppressed || (auth()->check() && auth()->user()->hasFeature('ad_free'))) {
            return false;
        }

        // No ads on authentication, billing, legal, errors, or redirect/unlock pages.
        return request()->routeIs('home', 'tools.qr-code',
            'celebration.index', 'dashboard', 'dashboard.analytics', 'dashboard.link.analytics');
    }

    public static function placementAllowed(string $placement, bool $providerAd): bool
    {
        // Preserve the first impression: never put an ad between nav and hero.
        if (request()->routeIs('home')) {
            return $placement === 'inline';
        }
        if ($placement !== 'bottom') {
            return false;
        }
        // Workspaces already have contextual plan/feature prompts.
        return $providerAd || request()->routeIs('tools.qr-code', 'celebration.index');
    }

    public static function providerEnabled(): bool
    {
        return self::adsenseEnabled()
            && collect(config('ads.slots', []))->only(['inline', 'bottom'])->contains(function ($slot) {
                return preg_match('/^\d+$/D', (string) $slot) === 1;
            });
    }

    public static function adsenseEnabled(): bool
    {
        return config('app.env') !== 'staging'
            && (bool) config('ads.enabled')
            && preg_match('/^ca-pub-\d+$/D', (string) config('ads.client')) === 1;
    }
}
