<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Sends www visitors and crawlers to the one canonical address, so ranking signals are not split. */
class CanonicalHost
{
    public function handle(Request $request, Closure $next)
    {
        $host = (string) parse_url((string) config('app.url'), PHP_URL_HOST);
        if ($host !== '' && $request->isMethodSafe() && $request->getHost() === 'www.' . $host) {
            return redirect()->away(rtrim(config('app.url'), '/') . $request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
