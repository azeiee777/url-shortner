<?php

namespace App\Services;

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
        $position = false;
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            try {
                $position = \Illuminate\Support\Facades\Cache::remember('geo:'.hash_hmac('sha256', $ip, config('app.key')), 3600, fn () => \Stevebauman\Location\Facades\Location::get($ip) ?: false);
            } catch (\Throwable $exception) {
                // Missing approximate location is preferable to invented evidence.
            }
        }
        DB::table('security_events')->insert([
            'user_id' => $request->user()?->id,
            'link_id' => $linkId,
            'destination_url' => $linkId ? DB::table('links')->where('id', $linkId)->value('url') : null,
            'destination_url' => $linkId ? DB::table('links')->where('id', $linkId)->value('url') : null,
            'event' => $event,
            'ip_address' => filter_var($ip, FILTER_VALIDATE_IP) ? $ip : null,
            'country' => $position ? mb_substr((string) $position->countryName, 0, 100) : null,
            'city' => $position ? mb_substr((string) $position->cityName, 0, 100) : null,
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 512),
            'route' => mb_substr((string) $request->route()?->getName(), 0, 120),
            'response_status' => $status,
            'created_at' => now(),
        ]);
    }
}
