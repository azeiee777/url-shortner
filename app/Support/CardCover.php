<?php

namespace App\Support;

use App\Models\GreetingCard;

/** The picture WhatsApp and other apps show beside a card's link, with the names written on it. */
final class CardCover
{
    private const WIDTH = 1200;

    public static function art(string $scene): string
    {
        return public_path('images/cards/' . (array_key_exists($scene, config('cards.scenes')) ? $scene : 'midnight') . '.jpg');
    }

    public static function render(GreetingCard $card): string
    {
        $art = self::art($card->scene);
        $to = self::printable($card->to_name);
        $from = self::printable($card->from_name);
        if (!function_exists('imagettftext') || !($image = @imagecreatefromjpeg($art))) {
            return (string) file_get_contents($art);
        }
        $light = $card->scene === 'sunrise';
        // GD cannot join the letters of Indian or Arabic scripts, and a misspelt name is worse than none.
        self::line($image, $to === null ? 'A card for you' : 'For ' . $to, 'RozhaOne-Regular.ttf', 104, 330, $light);
        self::line($image, $from === null ? 'A card with music' : 'from ' . $from, 'Kalam-Bold.ttf', 44, 425, $light);

        ob_start();
        imagejpeg($image, null, 84);

        return (string) ob_get_clean();
    }

    /** Letters our fonts contain, or null when the name needs a script this cannot draw. */
    private static function printable(string $name): ?string
    {
        $name = trim((string) preg_replace('/[^\p{L}\p{M}\p{N}\p{P}\p{Zs}]+/u', '', $name));

        return $name !== '' && preg_match('/\A[\x{20}-\x{7E}\x{A0}-\x{FF}\x{2018}\x{2019}]+\z/u', $name) ? $name : null;
    }

    private static function line(\GdImage $image, string $text, string $font, int $size, int $baseline, bool $light): void
    {
        $font = resource_path('fonts/' . $font);
        do {
            $box = imagettfbbox($size, 0, $font, $text);
            $width = $box[2] - $box[0];
        } while ($width > self::WIDTH - 160 && ($size -= 4) > 20);
        $x = (int) ((self::WIDTH - $width) / 2) - $box[0];
        $shade = $light ? imagecolorallocatealpha($image, 255, 240, 220, 40) : imagecolorallocatealpha($image, 5, 4, 24, 60);
        foreach ([[0, 4], [3, 3], [-3, 3], [0, 6]] as [$dx, $dy]) {
            imagettftext($image, $size, 0, $x + $dx, $baseline + $dy, $shade, $font, $text);
        }
        imagettftext($image, $size, 0, $x, $baseline, $light ? imagecolorallocate($image, 92, 24, 40) : imagecolorallocate($image, 255, 246, 222), $font, $text);
    }
}
