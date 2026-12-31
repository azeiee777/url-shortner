<?php

namespace App\Support;

final class TechnologyIcons
{
    /** Returns the name of a file in resources/icons; labels come from visitors and never reach the path. */
    public static function for(string $kind, ?string $label): string
    {
        $name = strtolower(trim((string) $label));
        $icons = [
            'devices' => [
                'mobile' => 'smartphone', 'phone' => 'smartphone',
                'smartphone' => 'smartphone', 'tablet' => 'tablet',
                'desktop' => 'monitor', 'computer' => 'monitor', 'laptop' => 'laptop',
                'bot' => 'bot', 'robot' => 'bot', 'crawler' => 'bot',
                'tv' => 'tv', 'console' => 'gamepad-2', 'wearable' => 'watch',
            ],
            'browsers' => [
                'chrome' => 'brand-chrome', 'google chrome' => 'brand-chrome', 'chromium' => 'brand-chrome',
                'chrome mobile' => 'brand-chrome', 'chrome mobile ios' => 'brand-chrome',
                'safari' => 'brand-safari', 'mobile safari' => 'brand-safari',
                'firefox' => 'brand-firefox-browser', 'mozilla' => 'brand-firefox-browser',
                'firefox mobile' => 'brand-firefox-browser', 'firefox ios' => 'brand-firefox-browser',
                'edge' => 'brand-edge', 'microsoft edge' => 'brand-edge', 'edge mobile' => 'brand-edge',
                'opera' => 'brand-opera', 'opera mobile' => 'brand-opera', 'opera mini' => 'brand-opera',
                'ie' => 'brand-internet-explorer', 'internet explorer' => 'brand-internet-explorer',
                'samsung internet' => 'globe', 'uc browser' => 'globe',
                'bot' => 'bot',
            ],
            'os' => [
                'android' => 'brand-android', 'windows' => 'brand-windows', 'windows phone' => 'brand-windows',
                'ios' => 'brand-apple', 'ipados' => 'brand-apple', 'mac' => 'brand-apple',
                'macos' => 'brand-apple', 'mac os' => 'brand-apple', 'os x' => 'brand-apple',
                'linux' => 'brand-linux', 'ubuntu' => 'brand-ubuntu', 'chrome os' => 'brand-chrome',
                'chromeos' => 'brand-chrome', 'debian' => 'brand-linux',
            ],
        ];

        return $icons[$kind][$name] ?? match ($kind) {
            'devices' => 'monitor',
            'browsers' => 'globe',
            default => 'cpu',
        };
    }
}
