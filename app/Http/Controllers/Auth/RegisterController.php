<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\AvailableEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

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
        // A field people never see. Automated sign-ups fill it in.
        if ($request->filled('company_website')) {
            return redirect()->route('login');
        }
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => ['required', 'string', 'email', 'max:255', new AvailableEmail()],
            'password' => ['required', 'string', 'max:4096', 'confirmed', Password::defaults()],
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

        // No confirmation step on this site, so this is the moment they join.
        app(\App\Services\Welcome::class)->later($user);

        return redirect()->intended(route('dashboard'))->with('success', 'Welcome to TinyUrls! Your account has been created.');
    }
}
