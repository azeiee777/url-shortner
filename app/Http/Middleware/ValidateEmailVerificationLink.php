<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class ValidateEmailVerificationLink
{
    public function handle(Request $request, Closure $next)
    {
        if (config('account_security.otp_enabled')) {
            return redirect()->route('verification.notice')->with('error', 'Verification now uses a code. Request a fresh email below.');
        }
        $user = $request->user();
        if (!URL::hasValidSignature($request) || !$user
            || !hash_equals((string) $user->getKey(), (string) $request->route('id'))
            || !hash_equals(sha1($user->getEmailForVerification()), (string) $request->route('hash'))) {
            return redirect()->route('verification.notice')->with('error',
                'This verification link has expired, is invalid, or belongs to a different account. Request a fresh email below. You can still use your workspace.');
        }
        return $next($request);
    }
}
