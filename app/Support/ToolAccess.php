<?php

namespace App\Support;

/** Who may create things. Anyone may read the tool pages. */
final class ToolAccess
{
    /** Signed in, and verified where the site requires it: may save codes and create links. */
    public static function canSave(): bool
    {
        $user = auth()->user();

        return $user !== null && (!config('account_security.enforce_verified') || $user->hasVerifiedEmail());
    }

    /** Visitors may try the product unless an administrator turns that off. */
    public static function guestsMayTry(): bool
    {
        return (bool) Settings::get('tools.guest_access', true);
    }

    public static function open(): bool
    {
        return self::canSave() || (!auth()->check() && self::guestsMayTry());
    }

    public static function signInUrl(): string
    {
        return auth()->check() ? route('verification.notice') : route('register');
    }
}
