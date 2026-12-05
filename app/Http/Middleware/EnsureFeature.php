<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureFeature
{
    public function handle(Request $request, Closure $next, string $feature)
    {
        if (!$request->user() || !$request->user()->hasFeature($feature)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Your plan does not include this feature.'], 403);
            }
            return redirect()->route('pricing')->with('error', 'Choose a plan with this feature to continue.');
        }
        return $next($request);
    }
}
