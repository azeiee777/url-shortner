<?php

namespace App\Support;

class CountryFlags
{
    private static ?array $countries = null;

    public static function code(?string $country): ?string
    {
        if (self::$countries === null) {
            self::$countries = [];
            foreach (json_decode(file_get_contents(public_path('vendor/flag-icons/country.json')), true, 512, JSON_THROW_ON_ERROR) as $entry) {
                self::$countries[mb_strtolower($entry['name'])] = $entry['code'];
                self::$countries[$entry['code']] = $entry['code'];
            }
            self::$countries += [
                'united states of america' => 'us', 'united states' => 'us', 'usa' => 'us', 'uk' => 'gb', 'uae' => 'ae',
                'russian federation' => 'ru', 'south korea' => 'kr', 'north korea' => 'kp',
                'korea, republic of' => 'kr', 'viet nam' => 'vn', 'czech republic' => 'cz',
                'türkiye' => 'tr', 'turkey' => 'tr', 'taiwan, province of china' => 'tw',
                'iran, islamic republic of' => 'ir', 'moldova, republic of' => 'md',
                'tanzania, united republic of' => 'tz', 'ivory coast' => 'ci',
                'côte d’ivoire' => 'ci', "côte d'ivoire" => 'ci',
            ];
        }
        $code = self::$countries[mb_strtolower(trim((string) $country))] ?? null;
        return $code && $code !== 'xx' && is_file(public_path('vendor/flag-icons/flags/4x3/' . $code . '.svg')) ? $code : null;
    }
}
