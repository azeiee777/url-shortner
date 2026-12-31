<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\UnsafeUrl;

class SafeUrl
{
    private static bool $recording = true;

    /**
     * Known URL shortener domains (prevents chaining).
     */
    private static $blockedShorteners = [
        'bit.ly', 'bitly.com', 'tinyurl.com', 't.co', 'goo.gl',
        'ow.ly', 'is.gd', 'buff.ly', 'cutt.ly', 'rb.gy',
        'short.io', 'rebrandly.com', 'bl.ink', 'snip.ly',
        'tiny.cc', 'surl.li', 'shorturl.at',
    ];

    /**
     * Protected brands for impersonation detection.
     * Key = keyword to match, Value = real domain that's allowed.
     */
    private static $protectedBrands = [
        'paypal'    => ['paypal.com'],
        'google'    => ['google.com', 'google.co.in', 'googleapis.com', 'googlevideo.com', 'googleusercontent.com', 'share.google', 'goo.gl', 'gstatic.com'],
        'apple'     => ['apple.com', 'icloud.com'],
        'microsoft' => ['microsoft.com', 'live.com', 'outlook.com', 'office.com'],
        'amazon'    => ['amazon.com', 'amazon.in', 'amazonaws.com', 'aws.amazon.com'],
        'facebook'  => ['facebook.com', 'fb.com', 'fb.me'],
        'instagram' => ['instagram.com'],
        'netflix'   => ['netflix.com'],
        'twitter'   => ['twitter.com', 'x.com'],
        'whatsapp'  => ['whatsapp.com'],
        'bank'      => [],
        'login'     => [],
    ];

    /**
     * Full URL safety check — runs 4 local layers + optional Google Safe Browsing.
     *
     * Layer 1: URL structure (scheme, length, IP address detection)
     * Layer 2: Local blocklist (TLDs, shorteners, suspicious keywords)
     * Layer 3: Brand impersonation / lookalike detection
     * Layer 4: Google Safe Browsing API (if key is configured)
     *
     * Pass $record = false when re-checking a link someone is merely visiting: a visitor
     * must never be listed as the person who submitted the destination.
     */
    public static function check($url, bool $record = true)
    {
        self::$recording = $record;
        $userId = Auth::id() ?? null;
        $ip     = request()->ip();
        $agent  = request()->userAgent();

        // ── Layer 1: Structure validation ──
        $structureCheck = self::checkStructure($url);
        if (!$structureCheck['safe']) {
            self::logUnsafe($url, $structureCheck['reason'], $userId, $ip, $agent, 'local');
            return $structureCheck;
        }

        // Mandatory fraud/APK policy cannot be overridden by an old approval.
        $mandatory = \App\Services\LinkSafety::mandatoryPolicy((string) $url);
        if (!$mandatory['safe']) {
            self::logUnsafe($url, $mandatory['reason'], $userId, $ip, $agent, 'local');
            return $mandatory;
        }

        // Admin approvals apply to the exact URL, after mandatory checks.
        if (UnsafeUrl::isUnblocked($url)) {
            return ['safe' => true, 'reason' => 'URL unblocked by an administrator'];
        }

        // ── Layer 2: Local blocklist ──
        $blocklistCheck = self::checkBlocklist($url);
        if (!$blocklistCheck['safe']) {
            self::logUnsafe($url, $blocklistCheck['reason'], $userId, $ip, $agent, 'local');
            return $blocklistCheck;
        }

        // ── Layer 3: Brand impersonation ──
        $brandCheck = self::checkBrandImpersonation($url);
        if (!$brandCheck['safe']) {
            self::logUnsafe($url, $brandCheck['reason'], $userId, $ip, $agent, 'local');
            return $brandCheck;
        }

        // ── Layer 4: Google Safe Browsing API ──
        return self::checkGoogleSafeBrowsing($url, $userId, $ip, $agent);
    }

    /**
     * Layer 1: Validate URL structure.
     */
    public static function checkStructure($url)
    {
        // Basic URL format
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return ['safe' => false, 'reason' => 'Invalid URL format'];
        }

        // Only http:// and https:// schemes
        $scheme = strtolower(parse_url($url, PHP_URL_SCHEME) ?? '');
        if (!in_array($scheme, ['http', 'https'])) {
            return ['safe' => false, 'reason' => 'Only HTTP and HTTPS URLs are allowed'];
        }

        // Block URLs longer than 2048 characters
        if (strlen($url) > 2048) {
            return ['safe' => false, 'reason' => 'URL is too long (max 2048 characters)'];
        }

        // Block IP-address based URLs (e.g., http://192.168.1.1/payload)
        $host = rtrim(strtolower(parse_url($url, PHP_URL_HOST) ?? ''), '.');
        if (parse_url($url, PHP_URL_USER) !== null || parse_url($url, PHP_URL_PASS) !== null) {
            return ['safe' => false, 'reason' => 'URLs containing login credentials are not allowed'];
        }
        if (filter_var(trim($host, '[]'), FILTER_VALIDATE_IP)
            || preg_match('/^(?:0x[0-9a-f]+|[0-9]+)(?:\.(?:0x[0-9a-f]+|[0-9]+))*$/i', $host)) {
            return ['safe' => false, 'reason' => 'IP-address based URLs are not allowed'];
        }
        if (!str_contains($host, '.') || preg_match('/\.(localhost|local|internal|test|invalid)$/i', $host)) {
            return ['safe' => false, 'reason' => 'Use a public website address'];
        }

        // Block excessive subdomains (more than 4 levels: a.b.c.d.example.com)
        $parts = explode('.', $host);
        if (count($parts) > 5) {
            return ['safe' => false, 'reason' => 'URL has too many subdomains'];
        }

        return ['safe' => true, 'reason' => 'Structure valid'];
    }

    /**
     * Layer 2: Check against local blocklists.
     */
    private static function checkBlocklist($url)
    {
        $host = rtrim(strtolower(parse_url($url, PHP_URL_HOST) ?? ''), '.');
        $path = strtolower(parse_url($url, PHP_URL_PATH) ?? '');

        // Official Google product-sharing links are destinations, not generic shortener chains.
        if (in_array($host, ['maps.app.goo.gl', 'photos.app.goo.gl'], true)) {
            return ['safe' => true, 'reason' => 'Product sharing URL'];
        }

        // Check shortener chaining
        foreach (self::$blockedShorteners as $shortener) {
            if ($host === $shortener || str_ends_with($host, '.' . $shortener)) {
                return ['safe' => false, 'reason' => 'URL shortener chaining is not allowed'];
            }
        }

        // A TLD or a word in a destination/path alone does not establish abuse.
        return ['safe' => true, 'reason' => 'Blocklist passed'];
    }

    /**
     * Layer 3: Detect brand impersonation / lookalike domains.
     */
    private static function checkBrandImpersonation($url)
    {
        $host = rtrim(strtolower(parse_url($url, PHP_URL_HOST) ?? ''), '.');

        foreach (self::$protectedBrands as $brand => $realDomains) {
            // Check if the domain contains the brand name
            if (str_contains($host, $brand)) {
                // If it's the actual brand domain, allow it
                $isReal = false;
                foreach ($realDomains as $real) {
                    if ($host === $real || $host === 'www.' . $real || str_ends_with($host, '.' . $real)) {
                        $isReal = true;
                        break;
                    }
                }

                // Require both a protected-brand token and a phishing lure in the host.
                // Generic login/bank subdomains and words in articles are not evidence.
                $labels = preg_split('/[.\\-]/', $host);
                $hasLure = (bool) preg_match('/(?:^|[.\\-])(login|verify|verification|secure|account|support)(?:[.\\-]|$)/', $host);
                if (!$isReal && !empty($realDomains) && in_array($brand, $labels, true) && $hasLure) {
                    return ['safe' => false, 'reason' => "Possible brand impersonation detected ({$brand})"];
                }
            }
        }

        return ['safe' => true, 'reason' => 'Brand check passed'];
    }

    /**
     * Layer 4: Google Safe Browsing API check.
     */
    private static function checkGoogleSafeBrowsing($url, $userId, $ip, $agent)
    {
        $apiKey = config('services.google.safe_browsing_key');

        if (empty($apiKey)) {
            Log::debug('Google Safe Browsing key not configured — skipping external check.');
            return ['safe' => true, 'reason' => 'API key missing, skipped external safety check'];
        }

        try {
            $response = Http::connectTimeout(3)->timeout(5)->post("https://safebrowsing.googleapis.com/v4/threatMatches:find?key={$apiKey}", [
                "client" => [
                    "clientId"      => "tinyurls",
                    "clientVersion" => "1.0"
                ],
                "threatInfo" => [
                    "threatTypes"      => ["MALWARE", "SOCIAL_ENGINEERING", "UNWANTED_SOFTWARE", "POTENTIALLY_HARMFUL_APPLICATION"],
                    "platformTypes"    => ["ANY_PLATFORM"],
                    "threatEntryTypes" => ["URL"],
                    "threatEntries"    => [["url" => $url]]
                ]
            ]);

            if ($response->failed()) {
                Log::error('Google Safe Browsing API error', ['status' => $response->status()]);
                return ['safe' => true, 'reason' => 'API call failed, unable to verify safety'];
            }

            if (!empty($response['matches'])) {
                self::logUnsafe($url, 'Detected as unsafe by Google Safe Browsing', $userId, $ip, $agent, 'google');
                return ['safe' => false, 'reason' => 'Unsafe URL detected by Google Safe Browsing'];
            }

            return ['safe' => true, 'reason' => 'URL passed all safety checks'];

        } catch (\Exception $e) {
            Log::error('Safe URL Check Exception', ['exception' => $e::class]);
            return ['safe' => true, 'reason' => 'Error while checking URL safety'];
        }
    }

    /**
     * Log unsafe or invalid URLs into DB.
     */
    private static function logUnsafe($url, $reason, $userId, $ip, $agent, $source)
    {
        if (!self::$recording) {
            return;
        }
        try {
            UnsafeUrl::create([
                'user_id'    => $userId,
                'url'        => $url,
                'reason'     => $reason,
                'source'     => $source,
                'ip_address' => $ip,
                'user_agent' => $agent,
                'status'     => 'blocked'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to log unsafe URL', ['exception' => $e::class]);
        }
    }
}
