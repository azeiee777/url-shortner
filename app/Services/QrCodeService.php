<?php

namespace App\Services;

class QrCodeService
{
    /** QR error correction level H = 30% data recovery (allows logo overlay) */
    const ERROR_CORRECTION = 'H';

    /** Supported size presets in pixels */
    const SIZE_PRESETS = [
        'sm' => 180,
        'md' => 280,
        'lg' => 400,
    ];

    const DEFAULT_PRESET    = 'md';
    const DEFAULT_DARK_HEX  = '#09090B';
    const DEFAULT_LIGHT_HEX = '#FFFFFF';

    /**
     * Build the configuration array consumed by qrcode.js on the client side.
     * Keeping generation client-side means zero server load per request.
     */
    public function buildClientConfig(string $url, string $preset = self::DEFAULT_PRESET): array
    {
        $size = self::SIZE_PRESETS[$preset] ?? self::SIZE_PRESETS[self::DEFAULT_PRESET];

        return [
            'text'           => $url,
            'width'          => $size,
            'height'         => $size,
            'colorDark'      => self::DEFAULT_DARK_HEX,
            'colorLight'     => self::DEFAULT_LIGHT_HEX,
            'correctLevel'   => self::ERROR_CORRECTION,
        ];
    }

    /**
     * Derive a clean, user-friendly filename for PNG downloads.
     */
    public function getDownloadFilename(string $url): string
    {
        $host = parse_url($url, PHP_URL_HOST) ?? 'qrcode';
        $slug = preg_replace('/[^a-z0-9\-]/', '', strtolower(str_replace(['.', '/'], ['-', ''], $host)));
        return 'qr-' . ltrim($slug, '-') . '.png';
    }

    /**
     * Return all available size presets for the UI size-picker.
     */
    public function getSizePresets(): array
    {
        return self::SIZE_PRESETS;
    }
}
