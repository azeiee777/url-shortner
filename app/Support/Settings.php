<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/** Site options an administrator can change without a deployment. Config supplies the defaults. */
final class Settings
{
    private const CACHE_KEY = 'site-settings:v1';

    public static function get(string $key, mixed $default = null): mixed
    {
        return data_get(self::all(), $key, $default);
    }

    public static function put(string $key, array $value): void
    {
        DB::table('site_settings')->upsert([[
            'key' => $key, 'value' => json_encode($value, JSON_THROW_ON_ERROR), 'updated_by' => auth()->id(),
            'created_at' => now(), 'updated_at' => now(),
        ]], ['key'], ['value', 'updated_by', 'updated_at']);
        self::forget();
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
        app()->forgetInstance(self::CACHE_KEY);
    }

    private static function all(): array
    {
        // One read per request, backed by the shared cache between requests.
        if (!app()->bound(self::CACHE_KEY)) {
            try {
                $settings = Cache::remember(self::CACHE_KEY, 3600, fn () => DB::table('site_settings')->pluck('value', 'key')
                    ->map(fn ($value) => json_decode($value, true))->all());
            } catch (\Throwable) {
                // Public pages keep working on config defaults if the table is not available yet.
                $settings = [];
            }
            app()->instance(self::CACHE_KEY, $settings);
        }

        return app(self::CACHE_KEY);
    }
}
