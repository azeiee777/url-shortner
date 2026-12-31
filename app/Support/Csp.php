<?php

namespace App\Support;

use Illuminate\Http\Request;

/** Content Security Policy: only scripts carrying this request's nonce may run. */
final class Csp
{
    private ?string $nonce = null;

    public function nonce(): string
    {
        return $this->nonce ??= base64_encode(random_bytes(18));
    }

    /** @param bool $meta Directives browsers ignore in a <meta> tag are left out. */
    public function policy(Request $request, bool $meta = false): string
    {
        $nonce = "'nonce-{$this->nonce()}'";
        $analytics = config('app.env') !== 'staging' && config('services.google_analytics.id')
            ? ' https://www.googletagmanager.com https://*.google-analytics.com https://*.analytics.google.com' : '';

        $policy = [
            "base-uri 'self'", "object-src 'none'",
        ];
        if (!$meta) {
            $policy[] = "frame-ancestors 'none'";
        }
        if (Advertising::providerActive()) {
            // Google's documented strict policy for AdSense, which loads from many origins.
            $policy[] = "script-src $nonce 'unsafe-inline' 'unsafe-eval' 'strict-dynamic' https: http:";
        } else {
            array_push($policy,
                "default-src 'self'", "script-src 'self' $nonce$analytics", "style-src 'self' 'unsafe-inline'",
                "img-src 'self' data: blob:$analytics", "font-src 'self'", "connect-src 'self'$analytics", "frame-src 'none'");
            // Continuing from a link preview redirects a form to an arbitrary website, so that page cannot limit it.
            if (!$request->routeIs('link.*')) {
                $policy[] = "form-action 'self' https://*.dodopayments.com https://accounts.google.com";
            }
        }

        return implode('; ', $policy);
    }
}
