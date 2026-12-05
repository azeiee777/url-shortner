<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    /**
     * Only allow authenticated users with is_admin = true.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            return redirect()->route(auth()->check() ? 'dashboard' : 'login')->with('error', 'You do not have permission to access this area.');
        }

        return $next($request);
    }
}
