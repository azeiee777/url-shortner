<?php

namespace App\Support;

/** Re-encodes an upload, which drops GPS location and other hidden data and anything smuggled into the file. */
final class SafeImage
{
    private const MAX_EDGE = 1200;

    public static function store(string $source, string $destination): bool
    {
        if (!function_exists('imagecreatefromstring')) {
            return false;
        }
        $image = @imagecreatefromstring((string) file_get_contents($source));
        if (!$image) {
            return false;
        }
        $image = self::upright($image, $source);
        $width = imagesx($image);
        $height = imagesy($image);
        $scale = min(1, self::MAX_EDGE / max($width, $height));
        $output = imagecreatetruecolor(max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale)));
        imagefill($output, 0, 0, imagecolorallocate($output, 255, 255, 255));
        imagecopyresampled($output, $image, 0, 0, 0, 0, imagesx($output), imagesy($output), $width, $height);

        $directory = dirname($destination);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        return imagejpeg($output, $destination, 85);
    }

    /** Phone photos store their rotation in the metadata that is about to be removed. */
    private static function upright(\GdImage $image, string $source): \GdImage
    {
        $orientation = function_exists('exif_read_data') ? (@exif_read_data($source)['Orientation'] ?? 1) : 1;
        $angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0;

        return $angle ? imagerotate($image, $angle, 0) : $image;
    }
}
