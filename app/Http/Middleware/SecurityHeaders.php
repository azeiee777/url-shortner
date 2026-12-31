<?php

namespace App\Http\Middleware;

use App\Support\Csp;
use App\Support\Seo;
use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    public function __construct(private Csp $csp)
    {
    }

    /**
     * Add security headers to every response.
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (!Seo::indexable() || $response->getStatusCode() >= 400) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '0');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');
        $response->headers->set('Content-Security-Policy', $this->csp->policy($request));
        if (!$response->headers->has('Referrer-Policy')) {
            $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        }
        // Personalized plan/ad state and private account pages must not be cached
        // by a shared proxy and then served to a different account.
        $privateRoute = $request->is('dashboard*', 'account*', 'billing*', 'admin*', 'api/*', 'login', 'register', 'forgot-password', 'reset-password*');
        if ($request->user() || $privateRoute) {
            $response->headers->set('Cache-Control', 'private, no-store, max-age=0');
        }
        if ($request->is('forgot-password', 'reset-password*')) {
            $response->headers->set('Referrer-Policy', 'no-referrer');
        }
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=' . ($request->routeIs('cards.index', 'cards.edit') ? '(self)' : '()') . ', geolocation=(), payment=(), usb=()');

        // HSTS only in production
        if (config('app.env') === 'production') {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }
        // PHP adds its exact version outside the response object.
        if (!headers_sent()) {
            header_remove('X-Powered-By');
        }

        return $response;
    }
}
