<?php

// Generate deterministic brand assets; no network or application/database access.
// Usage: php scripts/build-social-assets.php [path-to-a-bold-ttf-font]
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$font = $argv[1] ?? (PHP_OS_FAMILY === 'Windows' ? 'C:/Windows/Fonts/arialbd.ttf' : '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf');
if (!extension_loaded('gd') || !is_file($font)) {
    fwrite(STDERR, "GD and a TrueType font are required. Pass the font path as the first argument.\n");
    exit(1);
}
$directory = dirname(__DIR__) . '/public/images';
if (!is_dir($directory)) { mkdir($directory, 0755, true); }
$canvas = imagecreatetruecolor(1200, 630);
$ink = imagecolorallocate($canvas, 20, 16, 35);
$white = imagecolorallocate($canvas, 250, 248, 255);
$lavender = imagecolorallocate($canvas, 188, 158, 246);
$muted = imagecolorallocate($canvas, 182, 172, 202);
$mint = imagecolorallocate($canvas, 211, 242, 190);
imagefill($canvas, 0, 0, $ink);
imagesetthickness($canvas, 2);
imagearc($canvas, 1160, 200, 780, 780, 0, 360, imagecolorallocate($canvas, 50, 38, 71));
imagearc($canvas, 1160, 200, 640, 640, 0, 360, imagecolorallocate($canvas, 43, 32, 60));
imagettftext($canvas, 33, 0, 70, 96, $white, $font, 'tinyurls.');
imagettftext($canvas, 69, 0, 70, 255, $white, $font, 'Small links.');
imagettftext($canvas, 69, 0, 70, 350, $lavender, $font, 'Bigger possibilities.');
imagettftext($canvas, 21, 0, 74, 421, $muted, $font, 'Free URL shortener. Custom links. QR codes.');
imageline($canvas, 70, 478, 1130, 478, imagecolorallocate($canvas, 71, 57, 92));
imagettftext($canvas, 19, 0, 74, 533, $mint, $font, 'A product of Zehn Technology');
imagettftext($canvas, 16, 0, 74, 570, $muted, $font, 'Sector 132, Noida, India');
imagepng($canvas, $directory . '/tinyurls-social.png', 9);
imagedestroy($canvas);

$icon = imagecreatetruecolor(180, 180);
$purple = imagecolorallocate($icon, 104, 68, 219);
$iconWhite = imagecolorallocate($icon, 255, 255, 255);
imagefill($icon, 0, 0, $purple);
imagettftext($icon, 90, 0, 32, 127, $iconWhite, $font, 't.');
imagepng($icon, $directory . '/apple-touch-icon.png', 9);
imagedestroy($icon);
echo "Generated 1200x630 social image and 180x180 touch icon.\n";
