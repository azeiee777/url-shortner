<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function show()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|max:4096|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('password_hash_web', Auth::guard()->hashPasswordForCookie($user->getAuthPassword()));

        if (config('services.email_verification.enabled', false)) {
            $sent = app(\App\Services\AccountVerification::class)->send($user);
            return redirect()->route(config('account_security.enforce_verified') ? 'verification.notice' : 'dashboard')->with($sent ? 'status' : 'error', $sent
                ? 'Account created. Check your inbox to confirm your email.'
                : 'Account created, but the verification email could not be sent. Please resend or contact support.');
        }

        return redirect()->intended(route('dashboard'))->with('success', 'Welcome to TinyUrls! Your account has been created.');
    }
}
