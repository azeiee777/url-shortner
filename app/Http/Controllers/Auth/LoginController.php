<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SecurityAlerts;
use App\Support\Pii;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function show(Request $request)
    {
        // Return people to the plan they were choosing. Only our own pages are accepted.
        if ($request->query('from') === 'pricing') {
            $request->session()->put('url.intended', route('pricing'));
        }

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
            RateLimiter::clear('login-failures:' . Pii::email($request->input('email')));
            $request->session()->regenerate();
            \App\Support\SessionPolicy::initialize($request->session());
            $request->session()->put('password_hash_web', Auth::guard()->hashPasswordForCookie(Auth::user()->getAuthPassword()));
            if (config('account_security.enforce_verified') && !Auth::user()->hasVerifiedEmail()) {
                app(\App\Services\AccountVerification::class)->send(Auth::user());
                return redirect()->route('verification.notice');
            }
            return redirect()->intended(route('dashboard'))->with('success', 'Welcome back!');
        }

        $this->noteFailure($request->input('email'));

        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ])->onlyInput('email');
    }

    /** Password guessing spread over many networks stays under per-IP limits, so watch the account itself. */
    private function noteFailure(string $email): void
    {
        if (RateLimiter::hit('login-failures:' . Pii::email($email), 3600) !== 20) {
            return;
        }
        if ($user = User::whereEmailIs($email)->first()) {
            app(SecurityAlerts::class)->raise('login_attack', $user->isAdmin() ? 'high' : 'medium', "Repeated failed sign-ins for account #{$user->id}",
                ['20 or more wrong passwords within an hour', $user->isAdmin() ? 'This is an administrator account' : 'The account is still protected by its password'], null, 0, $user->id);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
