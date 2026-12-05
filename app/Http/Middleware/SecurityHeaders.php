<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    /**
     * Add security headers to every response.
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (!\App\Support\Seo::indexable() || $response->getStatusCode() >= 400) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '0');
        // Restrict embedding/base-tag attacks without breaking checkout, charts or ads.
        $response->headers->set('Content-Security-Policy', "base-uri 'self'; object-src 'none'; frame-ancestors 'none'");
        if (!$response->headers->has('Referrer-Policy')) {
            $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        }
        // Personalized plan/ad state and private account pages must not be cached
        // by a shared proxy and then served to a different account.
        $privateRoute = $request->is('dashboard*', 'billing*', 'admin*', 'api/*', 'login', 'register', 'forgot-password', 'reset-password*');
        if ($request->user() || $privateRoute) {
            $response->headers->set('Cache-Control', 'private, no-store, max-age=0');
        }
        if ($request->is('forgot-password', 'reset-password*')) {
            $response->headers->set('Referrer-Policy', 'no-referrer');
        }
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // HSTS only in production
        if (config('app.env') === 'production') {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
