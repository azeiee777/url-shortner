<?php

namespace App\Support;

final class TechnologyIcons
{
    /** Only trusted, self-hosted Font Awesome classes may reach the template. */
    public static function for(string $kind, ?string $label): string
    {
        $name = strtolower(trim((string) $label));
        $icons = [
            'devices' => [
                'mobile' => 'fas fa-mobile-screen-button', 'phone' => 'fas fa-mobile-screen-button',
                'smartphone' => 'fas fa-mobile-screen-button', 'tablet' => 'fas fa-tablet-screen-button',
                'desktop' => 'fas fa-desktop', 'computer' => 'fas fa-desktop', 'laptop' => 'fas fa-laptop',
                'bot' => 'fas fa-robot', 'robot' => 'fas fa-robot', 'crawler' => 'fas fa-robot',
                'tv' => 'fas fa-tv', 'console' => 'fas fa-gamepad', 'wearable' => 'fas fa-clock',
            ],
            'browsers' => [
                'chrome' => 'fab fa-chrome', 'google chrome' => 'fab fa-chrome', 'chromium' => 'fab fa-chrome',
                'chrome mobile' => 'fab fa-chrome', 'chrome mobile ios' => 'fab fa-chrome',
                'safari' => 'fab fa-safari', 'mobile safari' => 'fab fa-safari',
                'firefox' => 'fab fa-firefox-browser', 'mozilla' => 'fab fa-firefox-browser',
                'firefox mobile' => 'fab fa-firefox-browser', 'firefox ios' => 'fab fa-firefox-browser',
                'edge' => 'fab fa-edge', 'microsoft edge' => 'fab fa-edge', 'edge mobile' => 'fab fa-edge',
                'opera' => 'fab fa-opera', 'opera mobile' => 'fab fa-opera', 'opera mini' => 'fab fa-opera',
                'ie' => 'fab fa-internet-explorer', 'internet explorer' => 'fab fa-internet-explorer',
                'samsung internet' => 'fas fa-globe', 'uc browser' => 'fas fa-globe',
                'bot' => 'fas fa-robot',
            ],
            'os' => [
                'android' => 'fab fa-android', 'windows' => 'fab fa-windows', 'windows phone' => 'fab fa-windows',
                'ios' => 'fab fa-apple', 'ipados' => 'fab fa-apple', 'mac' => 'fab fa-apple',
                'macos' => 'fab fa-apple', 'mac os' => 'fab fa-apple', 'os x' => 'fab fa-apple',
                'linux' => 'fab fa-linux', 'ubuntu' => 'fab fa-ubuntu', 'chrome os' => 'fab fa-chrome',
                'chromeos' => 'fab fa-chrome', 'debian' => 'fab fa-linux',
            ],
        ];

        return $icons[$kind][$name] ?? match ($kind) {
            'devices' => 'fas fa-display',
            'browsers' => 'fas fa-globe',
            default => 'fas fa-microchip',
        };
    }
}
