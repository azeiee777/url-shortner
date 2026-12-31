<?php

namespace App\Support;

class Seo
{
    public const PUBLIC_ROUTES = ['home', 'about', 'contact', 'pricing', 'privacy', 'terms', 'refunds', 'report', 'tools.index', 'tools.qr-code',
        'tools.whatsapp-qr', 'tools.campaign-links', 'tools.utm-builder', 'celebration.index', 'cards.index', 'guides.index', 'guides.show'];

    public static function publicPage(): bool
    {
        return request()->routeIs(...self::PUBLIC_ROUTES);
    }

    public static function indexable(): bool
    {
        return config('app.env') === 'production' && self::publicPage();
    }

    public static function baseUrl(): string
    {
        return rtrim(config('app.url'), '/');
    }

    public static function canonical(): string
    {
        // The configured origin prevents Host-header injection and query duplicates.
        return self::baseUrl() . '/' . ltrim(request()->path(), '/');
    }

    /** Name used in the aggregate traffic report. Guides are counted one by one. */
    public static function pageName(): string
    {
        return mb_substr(request()->routeIs('guides.show') ? 'guide/' . request()->route('slug') : (string) request()->route()?->getName(), 0, 64);
    }

    /** @return array<string, ?string> Public URL path => last meaningful change, when known. */
    public static function sitemap(): array
    {
        $pages = [];
        foreach (array_diff(self::PUBLIC_ROUTES, ['guides.show']) as $route) {
            $pages[route($route, [], false)] = null;
        }
        foreach (Guides::all() as $guide) {
            $pages[route('guides.show', $guide['slug'], false)] = $guide['updated'];
        }

        return $pages;
    }

    /** Safe to print inside a script tag. */
    public static function jsonLd(array $node): string
    {
        return json_encode(['@context' => 'https://schema.org'] + $node, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
    }
}
