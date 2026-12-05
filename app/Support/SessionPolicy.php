<?php
namespace App\Support;

class SessionPolicy
{
    public static function minutes($user): int
    {
        return max(1, (int) config($user->isAdmin() ? 'session.admin_idle_minutes' : 'session.idle_minutes', $user->isAdmin() ? 15 : 30));
    }

    public static function initialize($session): void
    {
        $session->put('idle_last_activity', now()->timestamp);
        if (!$session->has('idle_channel')) $session->put('idle_channel', bin2hex(random_bytes(16)));
    }
}
