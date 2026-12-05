<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequireVerifiedAccount
{
    public function handle(Request $request, Closure $next)
    {
        if (config('account_security.enforce_verified')) {
            if (!$request->user()) {
                return $request->expectsJson()
                    ? response()->json(['message' => 'Sign in to use this feature.'], 401)
                    : redirect()->guest(route('login'));
            }
            if (!$request->user()->hasVerifiedEmail()) {
                return $request->expectsJson()
                    ? response()->json(['message' => 'Confirm your email before using this feature.', 'verification_url' => route('verification.notice')], 403)
                    : redirect()->route('verification.notice');
            }
        }
        return $next($request);
    }
}
