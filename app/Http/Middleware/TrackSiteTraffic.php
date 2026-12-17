<?php

namespace App\Http\Middleware;

use App\Support\Seo;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TrackSiteTraffic
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        if (!config('services.site_analytics.enabled', true) || !in_array(config('app.env'), ['production', 'testing'], true)
            || !$request->isMethod('GET') || $response->getStatusCode() !== 200 || !Seo::publicPage()
            || !$request->hasSession() || $request->user()?->is_admin
            || !$request->userAgent() || preg_match('/bot|crawler|spider|slurp|headless|curl|wget|python|monitor|preview|facebookexternalhit|lighthouse/i', $request->userAgent())
            || $request->header('Sec-Purpose') === 'prefetch' || $request->header('Purpose') === 'prefetch'
            || $request->header('DNT') === '1' || $request->header('Sec-GPC') === '1') return $response;

        try {
            $day = now()->toDateString();
            $identity = hash_hmac('sha256', $day.'|'.$request->session()->getId(), config('app.key'));
            $source = self::source($request);
            $page = Seo::pageName();
            foreach ([['all', 'all'], [$page, $source]] as [$bucketPage, $bucketSource]) {
                DB::table('site_traffic_daily')->insertOrIgnore(['day'=>$day, 'page'=>$bucketPage, 'source'=>$bucketSource, 'pageviews'=>0, 'visitors'=>0]);
                $first = Cache::add('site-traffic:'.hash('sha256', $identity.'|'.$bucketPage.'|'.$bucketSource), true, now()->addDays(2));
                DB::table('site_traffic_daily')->where(['day'=>$day, 'page'=>$bucketPage, 'source'=>$bucketSource])->update([
                    'pageviews'=>DB::raw('pageviews + 1'), 'visitors'=>DB::raw('visitors + '.($first ? '1' : '0')),
                ]);
            }
        } catch (\Throwable $exception) {
            // Analytics must never break shortening, checkout or public pages.
            Log::warning('Site traffic aggregation unavailable', ['exception'=>get_class($exception)]);
        }
        return $response;
    }

    public static function source(Request $request): string
    {
        // Links in our own emails are labelled, because mail apps rarely say where a visit came from.
        if ($request->query('utm_medium') === 'email') return 'email';
        $host = strtolower(parse_url((string)$request->header('referer'), PHP_URL_HOST) ?: '');
        $ownHost = strtolower(parse_url(config('app.url'), PHP_URL_HOST) ?: '');
        if (!$host || $host === $ownHost) return 'direct';
        if (preg_match('/(^|\.)(google\.(com|[a-z]{2}|com\.[a-z]{2}|co\.[a-z]{2})|bing\.com|duckduckgo\.com|search\.yahoo\.com)$/', $host)) return 'search';
        if (preg_match('/(^|\.)(instagram\.com|facebook\.com|t\.co|x\.com|linkedin\.com|youtube\.com|reddit\.com|pinterest\.com|whatsapp\.com)$/', $host)) return 'social';
        return 'referral';
    }
}
