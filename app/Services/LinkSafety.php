<?php

namespace App\Services;

use App\Helpers\SafeUrl;
use App\Models\Link;
use App\Models\LinkClick;
use App\Support\GeoLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Jenssegers\Agent\Agent;

class LinkSafety
{
    public static function mandatoryPolicy(string $url): array
    {
        $decoded = $url;
        for ($i = 0; $i < 16; $i++) {
            $next = rawurldecode($decoded);
            if ($next === $decoded) { break; }
            $decoded = $next;
        }
        if (rawurldecode($decoded) !== $decoded) {
            return ['safe' => false, 'reason' => 'Excessively encoded destination is blocked.'];
        }
        if (class_exists(\Normalizer::class)) { $decoded = \Normalizer::normalize($decoded, \Normalizer::FORM_KC) ?: $decoded; }
        $compact = strtolower(preg_replace('/[^a-z0-9]/i', '', $decoded));
        if (str_contains($compact, 'generalapp')) {
            return ['safe' => false, 'reason' => 'GeneralApp destinations are blocked due to reported fraud.'];
        }
        $apk = str_contains(strtolower($decoded), '.apk');
        if ($apk) {
            $parts = parse_url($url);
            parse_str($parts['query'] ?? '', $query);
            $store = strtolower($parts['scheme'] ?? '') === 'https'
                && strtolower($parts['host'] ?? '') === 'play.google.com'
                && ($parts['path'] ?? '') === '/store/apps/details'
                && !isset($parts['user']) && !isset($parts['pass'])
                && (!isset($parts['port']) || $parts['port'] === 443)
                && isset($query['id']) && is_string($query['id']) && preg_match('/\A[a-zA-Z0-9_]+(?:\.[a-zA-Z0-9_]+)+\z/', $query['id']);
            if (!$store) {
                return ['safe' => false, 'reason' => 'APK downloads outside official Google Play app listings are blocked.'];
            }
        }
        return ['safe' => true, 'reason' => null];
    }

    public function assess(string $url): array
    {
        $structure = SafeUrl::checkStructure($url);
        if (!$structure['safe']) { return $structure; }
        $mandatory = self::mandatoryPolicy($url);
        if (!$mandatory['safe']) { return $mandatory; }
        // Cache only optional reputation checks. Mandatory blocks always re-run.
        return Cache::remember('preview-safety:'.hash_hmac('sha256',$url,config('app.key')), 300, fn () => SafeUrl::check($url, record: false));
    }

    public function recordClick(Request $request, Link $link): void
    {
        $ip = $request->ip();
        $location = GeoLocation::cached($ip);
        $agent = new Agent(); $agent->setUserAgent((string)$request->userAgent());
        $click = DB::transaction(function () use ($request,$link,$location,$agent,$ip) {
            $click = LinkClick::create([
                'link_id'=>$link->id,'ip_address'=>$ip,
                'viewer_user_id'=>$request->user()?->id,
                'destination_url'=>$link->url,
                'user_agent'=>mb_substr((string)$request->userAgent(),0,512),
                'referrer'=>($host=parse_url((string)$request->headers->get('referer'),PHP_URL_HOST)) ? mb_substr($host,0,255) : null,
                'country'=>$location['country'] ?? null,'city'=>$location['city'] ?? null,
                'os'=>$agent->platform() ?: null,'browser'=>$agent->browser() ?: null,
                'device'=>$agent->isRobot() ? 'bot' : ($agent->isTablet() ? 'tablet' : ($agent->isMobile() ? 'mobile' : 'desktop')),
            ]);
            $link->increment('click_count');

            return $click;
        });
        if ($location === null) {
            GeoLocation::fillLater('link_clicks', $click->id, $ip);
        }
    }
}
