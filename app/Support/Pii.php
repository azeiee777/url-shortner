<?php

namespace App\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

/**
 * Encryption and keyed lookups for personal data at rest.
 *
 * Values are encrypted with APP_KEY (AES-256, authenticated). Columns that must be
 * searched keep a separate HMAC "blind index", so equality lookups work without a
 * readable copy in the database. Losing APP_KEY makes encrypted data unreadable.
 */
final class Pii
{
    public static function encrypt(?string $value): ?string
    {
        return $value === null || $value === '' ? $value : Crypt::encryptString($value);
    }

    /** Rows written before encryption was introduced are returned unchanged until backfilled. */
    public static function decrypt(?string $value): ?string
    {
        if ($value === null || $value === '' || !self::isEncrypted($value)) {
            return $value;
        }

        // A failure here means the wrong APP_KEY is loaded. Never hide it behind a blank value.
        return Crypt::decryptString($value);
    }

    /** For read-only screens, where one unreadable row must not take the page down. */
    public static function reveal(?string $value): ?string
    {
        try {
            return self::decrypt($value);
        } catch (DecryptException) {
            return '[unreadable]';
        }
    }

    public static function isEncrypted(string $value): bool
    {
        if (strlen($value) < 100 || !str_starts_with($value, 'eyJ')) {
            return false;
        }
        $payload = json_decode((string) base64_decode($value, true), true);

        return is_array($payload) && isset($payload['iv'], $payload['value'], $payload['mac']);
    }

    /** Keyed, purpose-separated hash. Not reversible without APP_KEY. */
    public static function index(string $purpose, ?string $value): ?string
    {
        return $value === null || $value === '' ? null : hash_hmac('sha256', $purpose . '|' . $value, self::indexKey());
    }

    public static function email(?string $email): ?string
    {
        return self::index('email', Str::lower(trim((string) $email)));
    }

    public static function ip(?string $ip): ?string
    {
        // Canonical form, so the same IPv6 address always produces the same index.
        $packed = $ip ? @inet_pton($ip) : false;

        return self::index('ip', $packed === false ? $ip : inet_ntop($packed));
    }

    /**
     * Indexes for "starts with" search over a name and email address.
     *
     * @return list<string>
     */
    public static function searchTokens(?string ...$values): array
    {
        $tokens = [];
        foreach (self::words(implode(' ', array_filter($values))) as $word) {
            for ($length = 2, $max = min(12, mb_strlen($word)); $length <= $max; $length++) {
                $tokens[] = self::searchToken(mb_substr($word, 0, $length));
            }
        }

        return array_values(array_unique($tokens));
    }

    /** @return list<string> */
    public static function queryTokens(string $search): array
    {
        return array_map(fn ($word) => self::searchToken(mb_substr($word, 0, 12)), self::words($search));
    }

    private static function searchToken(string $word): string
    {
        return substr((string) self::index('search', $word), 0, 32);
    }

    /** @return list<string> */
    private static function words(string $value): array
    {
        return array_slice(array_values(array_unique(array_filter(
            preg_split('/[^\p{L}\p{N}]+/u', Str::lower($value)) ?: [],
            fn ($word) => mb_strlen($word) >= 2
        ))), 0, 12);
    }

    private static function indexKey(): string
    {
        $key = (string) config('app.key');
        if (str_starts_with($key, 'base64:')) {
            $key = (string) base64_decode(substr($key, 7));
        }

        return hash_hkdf('sha256', $key, 32, 'tinyurls-blind-index');
    }
}
