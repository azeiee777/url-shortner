<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Log;

class ForgotPasswordController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function show()
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request)
    {
        $request->validate(['email' => 'required|string|email|max:255']);

        try {
            Password::sendResetLink($request->only('email'));
        } catch (\Throwable $exception) {
            // Mail transport errors may contain credentials or recipient details.
            Log::error('Password reset delivery failed', ['exception' => $exception::class]);
        }

        // The response must not disclose whether an account exists or is throttled.
        return back()->with('status', 'If an account matches that email, we will send a password reset link. Please check your inbox and spam folder.');
    }
}
