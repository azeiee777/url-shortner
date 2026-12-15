<?php

namespace App\Services;

use App\Support\GeoLocation;
use App\Support\Pii;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SecurityAudit
{
    public function record(Request $request, string $event, ?int $linkId = null, ?int $status = null): void
    {
        if (!config('account_security.audit_enabled') && !(str_starts_with($event, 'link.') && config('account_security.link_audit_enabled', true))) {
            return;
        }
        // Only server-observed metadata. Never store query/body, cookies, passwords,
        // OTPs, tokens or client-supplied forwarding headers as evidence.
        $ip = $request->ip();
        $location = GeoLocation::cached($ip);
        $id = DB::table('security_events')->insertGetId([
            'user_id' => $request->user()?->id,
            'link_id' => $linkId,
            'destination_url' => $linkId ? DB::table('links')->where('id', $linkId)->value('url') : null,
            'event' => $event,
            'ip_address' => filter_var($ip, FILTER_VALIDATE_IP) ? Pii::encrypt($ip) : null,
            'ip_index' => filter_var($ip, FILTER_VALIDATE_IP) ? Pii::ip($ip) : null,
            'country' => $location['country'] ?? null,
            'city' => $location['city'] ?? null,
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 512),
            'route' => mb_substr((string) $request->route()?->getName(), 0, 120),
            'response_status' => $status,
            'created_at' => now(),
        ]);
        if ($location === null) {
            GeoLocation::fillLater('security_events', $id, $ip);
        }
    }
}
