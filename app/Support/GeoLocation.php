<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Stevebauman\Location\Facades\Location;

/** Approximate country and city for an IP, without making visitors wait for the lookup service. */
final class GeoLocation
{
    /** @return array{country: ?string, city: ?string}|false|null  null means "not looked up yet" */
    public static function cached(?string $ip): array|false|null
    {
        return self::lookupAllowed($ip) ? Cache::get(self::key($ip)) : false;
    }

    /** Fills in location after the response is sent. Rows keep their IP even if the lookup fails. */
    public static function fillLater(string $table, int $id, ?string $ip): void
    {
        if (!self::lookupAllowed($ip)) {
            return;
        }
        app()->terminating(function () use ($table, $id, $ip) {
            static $done = false;
            if ($done) {
                return;
            }
            $done = true;
            try {
                $location = self::lookup($ip);
                if ($location) {
                    DB::table($table)->where('id', $id)->whereNull('country')->update($location);
                }
            } catch (\Throwable) {
                // Missing approximate location is preferable to invented evidence.
            }
        });
    }

    private static function lookup(string $ip): array|false
    {
        return Cache::remember(self::key($ip), 86400, function () use ($ip) {
            $position = Location::get($ip);

            return $position ? [
                'country' => $position->countryName ? mb_substr((string) $position->countryName, 0, 100) : null,
                'city' => $position->cityName ? mb_substr((string) $position->cityName, 0, 100) : null,
            ] : false;
        });
    }

    private static function lookupAllowed(?string $ip): bool
    {
        return (bool) filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    }

    private static function key(string $ip): string
    {
        return 'geo:v2:' . Pii::ip($ip);
    }
}
