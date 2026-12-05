<?php
namespace App\Http\Middleware;

use App\Support\SessionPolicy;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnforceIdleSession
{
    public function handle(Request $request, Closure $next)
    {
        $guard = Auth::guard('web');
        if (!$request->hasSession() || !$guard->check()) return $next($request);
        $session = $request->session();
        $last = $session->get('idle_last_activity');
        $timeout = SessionPolicy::minutes($guard->user()) * 60;
        // Do not let a persistent recaller resurrect an expired session.
        // Existing authenticated sessions get initialized without being logged out.
        if ($guard->viaRemember() || ($last !== null && now()->timestamp - (int)$last >= $timeout)) {
            $guard->logout();
            $session->invalidate();
            $session->regenerateToken();
            return $request->expectsJson()
                ? response()->json(['message' => 'Your session expired due to inactivity.', 'session_expired' => true, 'login_url' => route('login', ['session_expired' => 1])], 401)->header('Cache-Control', 'private, no-store')
                : redirect()->route('login', ['session_expired' => 1])->with('error', 'Your session expired due to inactivity. Please sign in again.');
        }
        if ($last === null || !$request->routeIs('session.status', 'session.expire')) SessionPolicy::initialize($session);
        return $next($request);
    }
}
