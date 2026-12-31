<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function show(Request $request)
    {
        return view('account.show', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100']]);
        $request->user()->update($data);

        return back()->with('success', 'Your name has been updated.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string', 'max:4096', 'current_password:web'],
            'password' => ['required', 'string', 'max:4096', 'confirmed', 'different:current_password', Password::defaults()],
        ]);
        $user = $request->user();
        $user->forceFill(['password' => Hash::make($data['password']), 'remember_token' => Str::random(60)])->save();
        // Every other signed-in device holds the old fingerprint and is signed out on its next request.
        $request->session()->regenerate();
        $request->session()->put('password_hash_web', Auth::guard()->hashPasswordForCookie($user->getAuthPassword()));

        return back()->with('success', 'Password changed. Other devices have been signed out.');
    }

    public function destroy(Request $request)
    {
        $request->validate(['password' => ['required', 'string', 'max:4096', 'current_password:web']]);
        $user = $request->user();
        if ($user->isAdmin()) {
            return back()->with('error', 'Administrator accounts cannot be closed here. Remove admin access first.');
        }
        if ($user->activeSubscription()->where('billing_interval', '!=', 'lifetime')->where('cancel_at_period_end', false)->where('status', 'active')->exists()) {
            return back()->with('error', 'Cancel your subscription renewal in Billing first, so you are not charged again.');
        }
        DB::transaction(function () use ($user) {
            $user->tokens()->delete();
            $user->delete();
        });
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Your account is closed. Contact support if you want its data erased.');
    }
}
