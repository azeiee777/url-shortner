<?php

namespace App\Support;

/** Static files are cached for a year, so their address changes whenever their content does. */
final class Asset
{
    public static function url(string $path): string
    {
        $modified = @filemtime(public_path($path));

        return asset($path) . ($modified ? '?v=' . dechex($modified) : '');
    }

    public static function icon(string $name): string
    {
        static $icons = [];

        return $icons[$name] ??= (string) file_get_contents(resource_path('icons/' . basename($name) . '.svg'));
    }
}
