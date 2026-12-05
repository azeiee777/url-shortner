<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function show()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email'    => 'required|string|email|max:255',
            'password' => 'required|string|max:4096',
        ]);

        $credentials = $request->only('email', 'password');
        // Preserve logins through persistent sessions, not permanent recaller cookies.
        if (Auth::attempt($credentials, false)) {
            if (Auth::user()->is_banned) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors(['email' => 'These credentials do not match our records.'])->onlyInput('email');
            }
            $request->session()->regenerate();
            \App\Support\SessionPolicy::initialize($request->session());
            $request->session()->put('password_hash_web', Auth::guard()->hashPasswordForCookie(Auth::user()->getAuthPassword()));
            if (config('account_security.enforce_verified') && !Auth::user()->hasVerifiedEmail()) {
                app(\App\Services\AccountVerification::class)->send(Auth::user());
                return redirect()->route('verification.notice');
            }
            return redirect()->intended(route('dashboard'))->with('success', 'Welcome back!');
        }

        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
