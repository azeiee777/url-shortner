<?php

namespace App\Support;

use App\Models\UnsafeUrl;
use App\Models\User;
use App\Services\SecurityAlerts;
use Illuminate\Support\Facades\Cache;

/** Sidebar entries. Every signed-in page is reachable from here. */
final class WorkspaceNav
{
    /** @return array<string, list<array>> */
    public static function for(User $user, bool $admin): array
    {
        return $admin ? self::admin($user) : self::workspace($user);
    }

    private static function workspace(User $user): array
    {
        $tab = request()->routeIs('dashboard') ? (request()->query('tab') === 'qr' ? 'qr' : 'links') : null;

        return [
            '' => [
                self::link('Links', 'link', route('dashboard'), $tab === 'links' || request()->routeIs('dashboard.link.*')),
                self::link('QR codes', 'qr-code', route('dashboard', ['tab' => 'qr']), $tab === 'qr'),
                self::link('Analytics', 'chart-column', route('dashboard.analytics'), request()->routeIs('dashboard.analytics')),
                self::link('Bulk create', 'layers', route('dashboard.bulk'), request()->routeIs('dashboard.bulk')),
                self::link('API keys', 'code-xml', route('dashboard.api'), request()->routeIs('dashboard.api')),
            ],
            'Free tools' => [
                self::link('QR code designer', 'palette', route('tools.qr-code'), false),
                self::link('WhatsApp QR', 'message-circle', route('tools.whatsapp-qr'), false),
                self::link('UTM builder', 'tag', route('tools.utm-builder'), false),
                self::link('Greeting cards', 'gift', route('cards.index'), false),
            ],
            'Account' => [
                self::link('Plan and billing', 'credit-card', route('billing.manage'), request()->routeIs('billing.*')),
                self::link('Account settings', 'settings', route('account'), request()->routeIs('account')),
            ],
        ];
    }

    private static function admin(User $user): array
    {
        $blocked = Cache::remember('admin-nav:blocked-urls', 60, fn () => UnsafeUrl::where('status', 'blocked')->count());
        $sections = [
            'Overview' => [
                self::link('Dashboard', 'layout-dashboard', route('admin.dashboard'), request()->routeIs('admin.dashboard')),
                self::link('Website growth', 'trending-up', route('admin.growth'), request()->routeIs('admin.growth')),
                self::link('Link analytics', 'chart-column', route('admin.analytics.system'), request()->routeIs('admin.analytics.system')),
            ],
            'Safety' => [
                self::link('Security alerts', 'shield-alert', route('admin.alerts'), request()->routeIs('admin.alerts*')) + ['count' => SecurityAlerts::openCount(), 'urgent' => true],
                self::link('Blocked URLs', 'shield-ban', route('admin.unsafe-urls'), request()->routeIs('admin.unsafe-urls*')) + ['count' => $blocked],
                self::link('Activity records', 'fingerprint', route('admin.security-events'), request()->routeIs('admin.security-events')),
            ],
            'Manage' => [
                self::link('Users', 'users', route('admin.users'), request()->routeIs('admin.users*', 'admin.user.*', 'admin.analytics.user')),
                self::link('Links', 'link', route('admin.links'), request()->routeIs('admin.links', 'admin.link.*')),
                self::link('Greeting cards', 'mail', route('admin.cards'), request()->routeIs('admin.cards*')),
                self::link('Launch offer', 'gift', route('admin.offers'), request()->routeIs('admin.offers*')),
                self::link('Google Ads', 'megaphone', route('admin.ads'), request()->routeIs('admin.ads*')),
                self::link('Deleted records', 'trash-2', route('admin.deleted-records'), request()->routeIs('admin.deleted-records*')),
            ],
        ];
        // Only the configured owner may open the mail connection.
        if (config('gmail.enabled') && (int) config('gmail.owner_id') === (int) $user->id) {
            $sections['Manage'][] = self::link('Email sender', 'mail', route('admin.mail.google'), request()->routeIs('admin.mail.*'));
        }

        return $sections;
    }

    /** The character and colour that head each area, so people can tell where they are at a glance. @return array{string, string} */
    public static function host(): array
    {
        $areas = [
            ['shield', 'coral', ['admin.alerts*', 'admin.unsafe-urls*', 'admin.security-events', 'admin.deleted-records*']],
            ['chart', 'marigold', ['dashboard.analytics', 'dashboard.link.analytics', 'admin.growth', 'admin.analytics.*', 'admin.dashboard', 'billing.*']],
            ['share', 'mint', ['dashboard.bulk', 'admin.ads*', 'admin.offers*', 'admin.users*', 'admin.user.*', 'account', 'admin.mail.*']],
            ['qr', 'coral', ['dashboard.api']],
        ];
        foreach ($areas as [$who, $tone, $routes]) {
            if (request()->routeIs(...$routes)) {
                return [$who, $tone];
            }
        }

        return request()->routeIs('dashboard') && request()->query('tab') === 'qr' ? ['qr', 'coral'] : ['link', 'iris'];
    }

    /** The five pages within thumb reach on a phone. */
    public static function tabs(bool $admin): array
    {
        if ($admin) {
            return [
                self::link('Home', 'layout-dashboard', route('admin.dashboard'), request()->routeIs('admin.dashboard')),
                self::link('Alerts', 'shield-alert', route('admin.alerts'), request()->routeIs('admin.alerts*')) + ['count' => SecurityAlerts::openCount()],
                self::link('Links', 'link', route('admin.links'), request()->routeIs('admin.links', 'admin.link.*')),
                self::link('Users', 'users', route('admin.users'), request()->routeIs('admin.users*', 'admin.user.*')),
                self::link('Growth', 'trending-up', route('admin.growth'), request()->routeIs('admin.growth')),
            ];
        }
        $qr = request()->query('tab') === 'qr';

        return [
            self::link('Links', 'link', route('dashboard'), request()->routeIs('dashboard') && !$qr),
            self::link('QR codes', 'qr-code', route('dashboard', ['tab' => 'qr']), request()->routeIs('dashboard') && $qr),
            self::link('New link', 'plus', route('dashboard') . '#quick-url', false) + ['main' => true],
            self::link('Analytics', 'chart-column', route('dashboard.analytics'), request()->routeIs('dashboard.analytics', 'dashboard.link.analytics')),
            self::link('Account', 'settings', route('account'), request()->routeIs('account', 'billing.*')),
        ];
    }

    private static function link(string $label, string $icon, string $url, bool $active): array
    {
        return compact('label', 'icon', 'url', 'active');
    }
}
