<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\UnsafeUrl;

class SafeUrl
{
    /**
     * Validate URL using Google Safe Browsing API.
     * Logs unsafe URLs into database for moderation/audit.
     */
    public static function check($url)
    {
        $apiKey = env('GOOGLE_SAFE_BROWSING_KEY');
        $userId = Auth::id() ?? null;
        $ip = request()->ip();
        $agent = request()->userAgent();

        // Step 1: Quick structure validation
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            self::logUnsafe($url, 'Invalid URL structure', $userId, $ip, $agent, 'local');
            return [
                'safe' => false,
                'reason' => 'Invalid URL format'
            ];
        }

        // Step 2: Skip check if API not configured
        if (empty($apiKey)) {
            Log::debug('Google Safe Browsing key not configured — skipping external check.');
            return [
                'safe' => true,
                'reason' => 'API key missing, skipped external safety check'
            ];
        }

        try {
            $response = Http::timeout(10)->post("https://safebrowsing.googleapis.com/v4/threatMatches:find?key={$apiKey}", [
                "client" => [
                    "clientId" => "tinyurls",
                    "clientVersion" => "1.0"
                ],
                "threatInfo" => [
                    "threatTypes" => [
                        "MALWARE", "SOCIAL_ENGINEERING", "UNWANTED_SOFTWARE", "POTENTIALLY_HARMFUL_APPLICATION"
                    ],
                    "platformTypes" => ["ANY_PLATFORM"],
                    "threatEntryTypes" => ["URL"],
                    "threatEntries" => [
                        ["url" => $url]
                    ]
                ]
            ]);

            if ($response->failed()) {
                Log::error('Google Safe Browsing API error', ['url' => $url, 'response' => $response->body()]);
                return [
                    'safe' => true,
                    'reason' => 'API call failed, unable to verify safety'
                ];
            }

            if (!empty($response['matches'])) {
                self::logUnsafe($url, 'Detected as unsafe by Google Safe Browsing', $userId, $ip, $agent, 'google');
                return [
                    'safe' => false,
                    'reason' => 'Unsafe URL detected by Google Safe Browsing'
                ];
            }

            return [
                'safe' => true,
                'reason' => 'URL passed all safety checks'
            ];

        } catch (\Exception $e) {
            Log::error('Safe URL Check Exception', ['error' => $e->getMessage()]);
            return [
                'safe' => true,
                'reason' => 'Error while checking URL safety'
            ];
        }
    }

    /**
     * Log unsafe or invalid URLs into DB
     */
    private static function logUnsafe($url, $reason, $userId, $ip, $agent, $source)
    {
        UnsafeUrl::create([
            'user_id' => $userId,
            'url' => $url,
            'reason' => $reason,
            'source' => $source,
            'ip_address' => $ip,
            'user_agent' => $agent,
            'status' => 'blocked'
        ]);
    }
}
