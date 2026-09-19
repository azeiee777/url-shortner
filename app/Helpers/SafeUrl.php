<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\UnsafeUrl;

class SafeUrl
{
    /**
     * Blocked TLDs commonly used for spam/abuse.
     */
    private static $blockedTlds = [
        'tk', 'ml', 'ga', 'cf', 'gq', 'buzz', 'top', 'xyz',
        'work', 'click', 'link', 'racing', 'download', 'stream',
    ];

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
     * Suspicious keywords in URLs (commonly used in phishing/malware).
     */
    private static $suspiciousKeywords = [
        'hack', 'crack', 'warez', 'keygen', 'phishing', 'malware',
        'exploit', 'trojan', 'ransomware', 'spyware', 'botnet',
        'free-iphone', 'free-gift', 'you-won', 'claim-prize',
        'account-verify', 'security-alert', 'confirm-identity',
        'suspended-account', 'unusual-activity',
    ];

    /**
     * Protected brands for impersonation detection.
     * Key = keyword to match, Value = real domain that's allowed.
     */
    private static $protectedBrands = [
        'paypal'    => ['paypal.com'],
        'google'    => ['google.com', 'google.co.in', 'googleapis.com', 'googlevideo.com'],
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
     */
    public static function check($url)
    {
        $userId = Auth::id() ?? null;
        $ip     = request()->ip();
        $agent  = request()->userAgent();

        // ── Layer 1: Structure validation ──
        $structureCheck = self::checkStructure($url);
        if (!$structureCheck['safe']) {
            self::logUnsafe($url, $structureCheck['reason'], $userId, $ip, $agent, 'local');
            return $structureCheck;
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
    private static function checkStructure($url)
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
        $host = parse_url($url, PHP_URL_HOST) ?? '';
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return ['safe' => false, 'reason' => 'IP-address based URLs are not allowed'];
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
        $host = strtolower(parse_url($url, PHP_URL_HOST) ?? '');
        $path = strtolower(parse_url($url, PHP_URL_PATH) ?? '');

        // Check TLD
        $tld = pathinfo($host, PATHINFO_EXTENSION);
        // More robust TLD extraction for multi-dot domains
        $hostParts = explode('.', $host);
        $tld = end($hostParts);

        if (in_array($tld, self::$blockedTlds)) {
            return ['safe' => false, 'reason' => "URLs with .{$tld} domain are not allowed"];
        }

        // Check shortener chaining
        foreach (self::$blockedShorteners as $shortener) {
            if ($host === $shortener || str_ends_with($host, '.' . $shortener)) {
                return ['safe' => false, 'reason' => 'URL shortener chaining is not allowed'];
            }
        }

        // Check suspicious keywords in full URL
        $fullUrl = strtolower($url);
        foreach (self::$suspiciousKeywords as $keyword) {
            if (str_contains($fullUrl, $keyword)) {
                return ['safe' => false, 'reason' => "URL contains suspicious content"];
            }
        }

        return ['safe' => true, 'reason' => 'Blocklist passed'];
    }

    /**
     * Layer 3: Detect brand impersonation / lookalike domains.
     */
    private static function checkBrandImpersonation($url)
    {
        $host = strtolower(parse_url($url, PHP_URL_HOST) ?? '');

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

                // If contains brand name but isn't the real domain → impersonation
                if (!$isReal && !empty($realDomains)) {
                    return ['safe' => false, 'reason' => "Possible brand impersonation detected ({$brand})"];
                }

                // For generic keywords like "bank", "login" — only flag if in subdomain
                if (empty($realDomains)) {
                    // Only flag if brand keyword is in a subdomain pattern like "bank-login.evil.com"
                    $hostWithoutTld = implode('.', array_slice(explode('.', $host), 0, -1));
                    if (str_contains($hostWithoutTld, $brand) && count(explode('.', $host)) > 2) {
                        return ['safe' => false, 'reason' => "Suspicious domain pattern detected"];
                    }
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
            $response = Http::timeout(10)->post("https://safebrowsing.googleapis.com/v4/threatMatches:find?key={$apiKey}", [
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
                Log::error('Google Safe Browsing API error', ['url' => $url, 'response' => $response->body()]);
                return ['safe' => true, 'reason' => 'API call failed, unable to verify safety'];
            }

            if (!empty($response['matches'])) {
                self::logUnsafe($url, 'Detected as unsafe by Google Safe Browsing', $userId, $ip, $agent, 'google');
                return ['safe' => false, 'reason' => 'Unsafe URL detected by Google Safe Browsing'];
            }

            return ['safe' => true, 'reason' => 'URL passed all safety checks'];

        } catch (\Exception $e) {
            Log::error('Safe URL Check Exception', ['error' => $e->getMessage()]);
            return ['safe' => true, 'reason' => 'Error while checking URL safety'];
        }
    }

    /**
     * Log unsafe or invalid URLs into DB.
     */
    private static function logUnsafe($url, $reason, $userId, $ip, $agent, $source)
    {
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
            Log::error('Failed to log unsafe URL', ['error' => $e->getMessage()]);
        }
    }
}
