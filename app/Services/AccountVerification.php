<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

class AccountVerification
{
    public function send(User $user): bool
    {
        if (!config('services.email_verification.enabled', false) || $user->hasVerifiedEmail()) {
            return false;
        }
        // Account-level cooldown also covers registration and email changes.
        $key = 'verification-mail:'.$user->id;
        if (RateLimiter::tooManyAttempts($key, 1)) {
            return false;
        }
        RateLimiter::hit($key, 60);
        try {
            if (config('account_security.otp_enabled')) {
                app(EmailVerificationCode::class)->send($user);
            } else {
                $user->sendEmailVerificationNotification();
            }
            return true;
        } catch (\Throwable $exception) {
            // SMTP exceptions may contain recipient details and credentials.
            Log::error('Email verification delivery failed', ['exception' => $exception::class]);
            return false;
        }
    }
}
