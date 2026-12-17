<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SecurityAlert;
use App\Services\SecurityAlerts;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SecurityAlertsController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:open,resolved,all'],
            'severity' => ['nullable', 'in:high,medium,low'],
            'type' => ['nullable', 'in:' . implode(',', array_keys(SecurityAlert::TYPES))],
        ]);
        $status = $filters['status'] ?? 'open';
        $alerts = SecurityAlert::with(['link.user', 'user'])
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->when($filters['severity'] ?? null, fn ($query, $severity) => $query->where('severity', $severity))
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->orderByRaw("CASE severity WHEN 'high' THEN 0 WHEN 'medium' THEN 1 ELSE 2 END")
            ->latest('last_seen_at')->paginate(20)->withQueryString();

        $reports = DB::table('link_reports')->whereIn('link_id', $alerts->pluck('link_id')->filter())
            ->orderByDesc('id')->get()->groupBy('link_id');

        return response()->view('admin.alerts', [
            'alerts' => $alerts, 'status' => $status, 'reports' => $reports,
            'summary' => [
                'high' => SecurityAlert::open()->where('severity', 'high')->count(),
                'medium' => SecurityAlert::open()->where('severity', 'medium')->count(),
                'blocked' => DB::table('links')->whereNotNull('blocked_at')->count(),
                'unscanned' => DB::table('links')->whereNull('deleted_at')->whereNull('risk_scanned_at')->count(),
            ],
            'emailEnabled' => (bool) Settings::get('alerts.email_enabled', false),
            'emailAddress' => Settings::get('alerts.email') ?: config('brand.support_email'),
        ])->header('Cache-Control', 'private, no-store')->header('Referrer-Policy', 'no-referrer');
    }

    public function resolve(Request $request, SecurityAlert $alert)
    {
        $data = $request->validate(['action' => ['required', 'in:safe,block,ban']]);
        $link = $alert->link;
        $owner = $alert->user ?? $link?->user;
        if ($data['action'] === 'ban' && (!$owner || $owner->isAdmin() || $owner->id === $request->user()->id)) {
            return back()->with('error', 'This account cannot be suspended from here.');
        }
        if ($data['action'] === 'block' && !$link) {
            return back()->with('error', 'This alert has no link to block.');
        }

        DB::transaction(function () use ($data, $alert, $link, $owner, $request) {
            if ($data['action'] !== 'safe' && $link) {
                $link->forceFill(['blocked_at' => now(), 'blocked_reason' => mb_substr($alert->summary, 0, 300)])->save();
            }
            if ($data['action'] === 'ban') {
                $owner->forceFill(['is_banned' => true])->save();
                $owner->tokens()->delete();
            }
            $resolution = ['safe' => 'Marked safe', 'block' => 'Link blocked', 'ban' => 'Link blocked and account suspended'][$data['action']];
            // Every open alert about the same link is answered by this decision.
            SecurityAlert::open()->when($link, fn ($query) => $query->where('link_id', $link->id), fn ($query) => $query->whereKey($alert->id))
                ->update(['status' => 'resolved', 'resolved_at' => now(), 'resolved_by' => $request->user()->id, 'resolution' => $resolution, 'updated_at' => now()]);
        });
        SecurityAlerts::forgetCount();

        return back()->with('success', match ($data['action']) {
            'safe' => 'Marked safe. The link works normally again.',
            'block' => 'Link blocked. Visitors now see a warning instead of the destination.',
            'ban' => 'Link blocked and account suspended. All links from this account are now disabled.',
        });
    }

    public function unblock(Request $request, int $id)
    {
        DB::table('links')->where('id', $id)->update(['blocked_at' => null, 'blocked_reason' => null]);

        return back()->with('success', 'Link unblocked. Normal safety checks still apply.');
    }

    public function notifications(Request $request)
    {
        $data = $request->validate(['email_enabled' => ['nullable', 'boolean'], 'email' => ['required', 'email', 'max:255']]);
        Settings::put('alerts', ['email_enabled' => $request->boolean('email_enabled'), 'email' => $data['email']]);

        return back()->with('success', $request->boolean('email_enabled') ? 'Email alerts are on.' : 'Email alerts are off.');
    }
}
