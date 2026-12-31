<?php

namespace App\Support;

/**
 * Voice notes arrive as plain 16-bit, 16 kHz mono WAV, made in the browser. That plays on every phone,
 * and because it is so simple the file can be rebuilt here from nothing but its sound samples.
 */
final class VoiceNote
{
    public const RATE = 16000;

    /** @return int|null Length in seconds, or null when the file is not a voice note we accept. */
    public static function store(string $source, string $destination, int $maxSeconds): ?int
    {
        $bytes = (string) file_get_contents($source, false, null, 0, 1024 + ($maxSeconds + 1) * self::RATE * 2);
        if (strlen($bytes) < 44 || !str_starts_with($bytes, 'RIFF') || substr($bytes, 8, 8) !== 'WAVEfmt ') {
            return null;
        }
        $format = unpack('Vsize/vformat/vchannels/Vrate/Vbytes/vblock/vbits', substr($bytes, 16, 20));
        if ($format !== ['size' => 16, 'format' => 1, 'channels' => 1, 'rate' => self::RATE, 'bytes' => self::RATE * 2, 'block' => 2, 'bits' => 16]
            || substr($bytes, 36, 4) !== 'data') {
            return null;
        }
        $samples = substr($bytes, 44, min(unpack('V', substr($bytes, 40, 4))[1], $maxSeconds * self::RATE * 2));
        $samples = substr($samples, 0, strlen($samples) - strlen($samples) % 2);
        if (strlen($samples) < self::RATE) {
            return null; // Under half a second is an accidental tap.
        }
        if (!is_dir(dirname($destination))) {
            mkdir(dirname($destination), 0755, true);
        }
        $header = 'RIFF' . pack('V', 36 + strlen($samples)) . 'WAVEfmt ' . pack('VvvVVvv', 16, 1, 1, self::RATE, self::RATE * 2, 2, 16) . 'data' . pack('V', strlen($samples));

        return file_put_contents($destination, $header . $samples) === false ? null : (int) max(1, round(strlen($samples) / (self::RATE * 2)));
    }
}
