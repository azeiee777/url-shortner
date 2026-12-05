<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsurePro
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || !$request->user()->isPro()) {
            return redirect()->route('pricing')->with('error', 'This is a TinyUrls Pro feature. Upgrade to unlock it.');
        }

        return $next($request);
    }
}
