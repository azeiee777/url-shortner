<?php

namespace App\Services;

use App\Mail\WelcomeEmail;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

/** Sends the welcome email once per account, after the page has been delivered so nobody waits for it. */
class Welcome
{
    /** A free Gmail sender stops near 500 emails a day, and sign-up codes must always get through. */
    private const PER_DAY = 200;

    public function later(User $user): void
    {
        $id = $user->id;
        dispatch(fn () => app(self::class)->send($id))->afterResponse();
    }

    public function send(int $userId): bool
    {
        $user = User::find($userId);
        if (!Settings::get('welcome.enabled', true) || !$user || $user->isBanned() || $user->isPro()) {
            return false;
        }
        if (RateLimiter::tooManyAttempts('welcome-mail:site', self::PER_DAY)) {
            Log::warning('Welcome emails paused: daily limit reached');

            return false;
        }
        // Claimed before sending, so two confirmations at once or a slow mail server can never send it twice.
        if (!User::whereKey($user->id)->whereNull('welcomed_at')->update(['welcomed_at' => now()])) {
            return false;
        }
        RateLimiter::hit('welcome-mail:site', 86400);
        try {
            Mail::to($user->email)->send(WelcomeEmail::for($user));

            return true;
        } catch (\Throwable $exception) {
            // Mail errors can contain the address, so only the type is recorded.
            Log::error('Welcome email failed', ['exception' => $exception::class]);
            User::whereKey($user->id)->update(['welcomed_at' => null]);

            return false;
        }
    }
}
