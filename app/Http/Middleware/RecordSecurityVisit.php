<?php

namespace App\Http\Middleware;

use App\Services\SecurityAudit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RecordSecurityVisit
{
    public function handle(Request $request, Closure $next)
    {
        // Record before the downstream action, including rejected requests.
        try {
            $alias = $request->route('shortened_url');
            $linkId = is_string($alias) ? \App\Models\Link::where('shortened_url', $alias)->value('id') : null;
            app(SecurityAudit::class)->record($request, 'visit', $linkId);
        } catch (\Throwable $exception) {
            // Visits must not fail because an audit database is unavailable.
            Log::error('Security visit recording failed', ['exception' => $exception::class]);
        }
        return $next($request);
    }
}
