<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccountVerification;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EmailVerificationController extends Controller
{
    public function notice(Request $request)
    {
        return view('auth.verify-email', ['user' => $request->user()]);
    }

    public function verify(EmailVerificationRequest $request)
    {
        if (config('account_security.otp_enabled')) {
            return redirect()->route('verification.notice')->with('error', 'Verification now uses a code. Request a new code below.');
        }
        DB::transaction(function () use ($request) {
            $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            // Recheck under lock: an email change or cleanup may race with this request.
            abort_unless(hash_equals(sha1($user->getEmailForVerification()), (string) $request->route('hash')), 403);
            if (!$user->hasVerifiedEmail()) {
                $user->email_verified_at = now();
                $user->verification_due_at = null;
                $user->verification_reminded_at = null;
                $user->save();
                event(new Verified($user));
            }
        });
        $request->user()->refresh();
        $request->session()->regenerate();
        return redirect()->route('dashboard')->with('success', 'Email verified. Your workspace is ready.');
    }

    public function resend(Request $request, AccountVerification $verification)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }
        $sent = $verification->send($request->user());
        return back()->with($sent ? 'status' : 'error', $sent
            ? 'Verification email sent. Check your inbox and spam folder.'
            : 'Please wait a minute before resending. If email still does not arrive, contact support.');
    }

    public function confirmCode(Request $request, \App\Services\EmailVerificationCode $codes)
    {
        abort_unless(config('account_security.otp_enabled'), 404);
        $data = $request->validate(['code' => ['required', 'string', 'regex:/\A[0-9]{6}\z/']]);
        if (!$codes->confirm($request->user(), $data['code'])) {
            return back()->withErrors(['code' => 'Invalid or expired code. After five attempts, request a new code.']);
        }
        $request->user()->refresh();
        $request->session()->regenerate();
        return redirect()->route('dashboard')->with('success', 'Email verified. Your workspace is ready.');
    }

    public function changeEmail(Request $request, AccountVerification $verification)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($request->user()->id)],
            'password' => ['required', 'string', 'max:4096', 'current_password:web'],
        ]);
        DB::transaction(function () use ($request, $data) {
            $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            if (strcasecmp($user->email, $data['email']) === 0) {
                return;
            }
            // Never grant repeated grace periods to unverified addresses.
            if ($user->hasVerifiedEmail() || !$user->verification_due_at) {
                $user->verification_due_at = now()->addMonthNoOverflow();
            }
            $user->email = $data['email'];
            $user->email_verified_at = null;
            $user->verification_reminded_at = null;
            $user->setRememberToken(Str::random(60));
            $user->save();
            $user->tokens()->delete();
            if (config('account_security.otp_enabled')) {
                DB::table('email_verification_codes')->where('user_id', $user->id)->delete();
            }
            $request->user()->setRawAttributes($user->getAttributes(), true);
        });
        $request->user()->refresh();
        $request->session()->regenerate();
        $sent = $verification->send($request->user());
        return redirect()->route('verification.notice')->with($sent ? 'status' : 'error', $sent
            ? 'Email updated. Check the new address for verification instructions.'
            : 'Email updated, but a verification email could not be sent yet. Wait a minute and resend, or contact support.');
    }
}
