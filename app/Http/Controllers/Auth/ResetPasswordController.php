<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class ResetPasswordController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function show(Request $request, $token)
    {
        try {
            $email = Crypt::decryptString((string) $request->query('for'));
        } catch (DecryptException) {
            // Older emails carry the address itself; otherwise the visitor types it.
            $email = $request->query('email');
        }

        return view('auth.reset-password', ['token' => $token, 'email' => is_string($email) ? $email : null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'token'    => 'required|string|max:255',
            'email'    => 'required|string|email|max:255',
            'password' => ['required', 'string', 'max:4096', 'confirmed', PasswordRule::defaults()],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password'       => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                // Whoever knew the old password may also have created API keys.
                $user->tokens()->delete();
                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}
