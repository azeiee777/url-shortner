<?php

namespace App\Services;

use App\Mail\VerificationCode;
use App\Models\User;
use App\Support\Pii;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class EmailVerificationCode
{
    public function send(User $recipient): void
    {
        // Lock the account across delivery to serialize resend/email-change races.
        DB::transaction(function () use ($recipient) {
            $user = User::whereKey($recipient->id)->lockForUpdate()->firstOrFail();
            if ($user->hasVerifiedEmail()) {
                return;
            }
            $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            DB::table('email_verification_codes')->updateOrInsert(['user_id' => $user->id], [
                // Only used to detect an address change, so a keyed hash is enough.
                'email' => Pii::email($user->email),
                'code_hash' => Hash::make($code),
                'attempts' => 0,
                'expires_at' => now()->addMinutes(10),
            ]);
            // Synchronous delivery; no queue worker required. Failure rolls back challenge.
            Mail::mailer(config('account_security.otp_mailer'))->to($user->email)->send(new VerificationCode($code));
        });
    }

    public function confirm(User $recipient, string $code): bool
    {
        return DB::transaction(function () use ($recipient, $code) {
            $user = User::whereKey($recipient->id)->lockForUpdate()->firstOrFail();
            $challenge = DB::table('email_verification_codes')->where('user_id', $user->id)->lockForUpdate()->first();
            if (!$challenge || !hash_equals((string) $challenge->email, (string) Pii::email($user->email))
                || now()->greaterThanOrEqualTo($challenge->expires_at) || $challenge->attempts >= 5) {
                return false;
            }
            // Persist failed attempts; do not throw inside this transaction.
            DB::table('email_verification_codes')->where('user_id', $user->id)->increment('attempts');
            if (!Hash::check($code, $challenge->code_hash)) {
                return false;
            }
            DB::table('email_verification_codes')->where('user_id', $user->id)->delete();
            $user->forceFill(['email_verified_at' => now(), 'verification_due_at' => null, 'verification_reminded_at' => null])->save();
            event(new Verified($user));
            return true;
        });
    }
}
