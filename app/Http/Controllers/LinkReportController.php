<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Services\SecurityAlerts;
use App\Support\Pii;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LinkReportController extends Controller
{
    public const REASONS = [
        'scam' => 'Scam or fraud', 'phishing' => 'Asks for an OTP, password or card', 'malware' => 'Downloads an app or file',
        'impersonation' => 'Pretends to be a company or person', 'other' => 'Something else',
    ];

    public function create(Request $request)
    {
        $alias = $request->query('link');

        return view('report', ['reasons' => self::REASONS, 'alias' => is_string($alias) && preg_match('/\A[a-zA-Z0-9_-]{1,80}\z/', $alias) ? $alias : null]);
    }

    public function store(Request $request, SecurityAlerts $alerts)
    {
        $data = $request->validate([
            'link' => ['required', 'string', 'max:300'],
            'reason' => ['required', 'in:' . implode(',', array_keys(self::REASONS))],
            'details' => ['nullable', 'string', 'max:500'],
        ]);
        $alias = trim((string) parse_url(preg_match('~^https?://~i', $data['link']) ? $data['link'] : 'https://tinyurls.in/' . basename($data['link']), PHP_URL_PATH), '/');
        $alias = preg_replace('~^preview/~', '', $alias);

        if ($link = Link::where('shortened_url', $alias)->first()) {
            $added = DB::table('link_reports')->insertOrIgnore([
                'link_id' => $link->id, 'reason' => $data['reason'], 'details' => $data['details'] ?? null,
                'ip_index' => Pii::ip($request->ip()), 'created_at' => now(),
            ]);
            if ($added) {
                $total = DB::table('link_reports')->where('link_id', $link->id)->count();
                $alerts->raise('visitor_report', $total >= 3 || $link->risk_score >= 30 ? 'high' : 'medium',
                    $total === 1 ? "/{$link->shortened_url} was reported by a visitor" : "/{$link->shortened_url} was reported by {$total} visitors",
                    [self::REASONS[$data['reason']]], $link, $link->risk_score);
            }
        }

        // The same answer either way, so the form cannot be used to test which links exist.
        return redirect()->route('report')->with('success', 'Thank you. If that link exists, our team will review it.');
    }
}
