<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Greetings travel between people who trust each other, which is why scammers hide links in them. Cards never carry one. */
class PlainWords implements ValidationRule
{
    private const LINK = '~(?:\w+:)?//|\bwww\.|\b[a-z0-9-]+\.(?:com|net|org|info|xyz|online|site|shop|club|app|io|ly|gl|gg|biz)\b|\b[a-z0-9-]+\.[a-z]{2,10}/~iu';

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_string($value) && preg_match(self::LINK, $value)) {
            $fail('Cards cannot contain web addresses. Please take the link out.');
        }
    }

    /** Drops invisible characters that can reverse or hide text. Joiners stay, because Indian scripts and emoji need them. */
    public static function clean(?string $value, bool $lines = false): string
    {
        $value = str_replace(["\r\n", "\r"], "\n", (string) $value);
        $value = (string) preg_replace($lines ? '/[^\P{Cc}\n]|[\x{202A}-\x{202E}\x{2066}-\x{2069}\x{FEFF}]/u' : '/\p{Cc}|[\x{202A}-\x{202E}\x{2066}-\x{2069}\x{FEFF}]/u', $lines ? '' : ' ', $value);

        return trim($lines ? (string) preg_replace("/\n{3,}/", "\n\n", $value) : (string) preg_replace('/\s+/u', ' ', $value));
    }
}
