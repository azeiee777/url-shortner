<?php

namespace App\Support;

class Seo
{
    public const PUBLIC_ROUTES = ['home', 'about', 'contact', 'pricing', 'privacy', 'terms', 'refunds', 'tools.qr-code', 'tools.whatsapp-qr', 'tools.campaign-links', 'celebration.index'];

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
}
