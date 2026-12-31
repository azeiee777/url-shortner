<?php

namespace App\Support;

/** Decides where Google ads and TinyUrls promotions may appear. Controlled from Admin → Google Ads. */
class Advertising
{
    /** Page groups an administrator can switch individually. Everything else never shows ads. */
    public const GROUPS = [
        'home' => ['label' => 'Homepage', 'routes' => ['home'], 'default' => false],
        'tools' => ['label' => 'Free tools and celebration pages', 'routes' => ['tools.*', 'celebration.index', 'cards.index'], 'default' => true],
        'guides' => ['label' => 'Guides', 'routes' => ['guides.*'], 'default' => true],
        'workspace' => ['label' => 'Free users’ workspace', 'routes' => ['dashboard', 'dashboard.analytics', 'dashboard.link.analytics'], 'default' => true],
    ];

    /** @return array{enabled: bool, auto: bool, house: bool, pages: array<string, bool>, slots: array<string, ?string>} */
    public static function settings(): array
    {
        $pages = [];
        foreach (self::GROUPS as $key => $group) {
            $pages[$key] = (bool) Settings::get("ads.pages.$key", $group['default']);
        }

        return [
            'enabled' => (bool) Settings::get('ads.enabled', config('ads.enabled')),
            'auto' => (bool) Settings::get('ads.auto', true),
            'house' => (bool) Settings::get('ads.house', config('ads.house_enabled')),
            'pages' => $pages,
            'slots' => [
                'inline' => Settings::get('ads.slots.inline') ?? config('ads.slots.inline'),
                'bottom' => Settings::get('ads.slots.bottom') ?? config('ads.slots.bottom'),
            ],
        ];
    }

    public static function eligible(bool $suppressed = false): bool
    {
        return !$suppressed && self::group() !== null && !(auth()->check() && auth()->user()->hasFeature('ad_free'));
    }

    /** Whether the AdSense script belongs on the current page. */
    public static function providerActive(bool $suppressed = false): bool
    {
        if (!self::adsenseEnabled() || !self::eligible($suppressed)) {
            return false;
        }
        $settings = self::settings();

        return $settings['pages'][self::group()]
            && ($settings['auto'] || collect($settings['slots'])->contains(fn ($slot) => self::validSlot($slot)));
    }

    public static function slot(string $placement): ?string
    {
        $slot = self::settings()['slots'][$placement] ?? null;

        return self::validSlot($slot) ? (string) $slot : null;
    }

    public static function placementAllowed(string $placement, bool $providerAd): bool
    {
        // Preserve the first impression: never put an ad between nav and hero.
        if (in_array(self::group(), ['home', 'guides'], true)) {
            return $placement === 'inline';
        }
        if ($placement !== 'bottom') {
            return false;
        }

        // Workspaces already have contextual plan and feature prompts.
        return $providerAd || self::group() === 'tools';
    }

    public static function adsenseEnabled(): bool
    {
        return config('app.env') !== 'staging' && self::settings()['enabled'] && self::validClient();
    }

    public static function validClient(): bool
    {
        return preg_match('/^ca-pub-\d+$/D', (string) config('ads.client')) === 1;
    }

    private static function validSlot(mixed $slot): bool
    {
        return preg_match('/^\d+$/D', (string) $slot) === 1;
    }

    private static function group(): ?string
    {
        foreach (self::GROUPS as $key => $group) {
            if (request()->routeIs(...$group['routes'])) {
                return $key;
            }
        }

        return null;
    }
}
