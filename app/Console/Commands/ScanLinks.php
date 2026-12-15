<?php

namespace App\Console\Commands;

use App\Models\Link;
use App\Models\LinkClick;
use App\Services\SecurityAlerts;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ScanLinks extends Command
{
    protected $signature = 'links:scan {--limit=1000 : Links to check in this run} {--spike=300 : Clicks within an hour that count as a spike}';
    protected $description = 'Check existing links for fraud patterns and sudden click spikes, and raise admin alerts.';

    public function handle(SecurityAlerts $alerts): int
    {
        $scanned = 0;
        Link::whereNull('risk_scanned_at')->orderByDesc('id')->limit(max(1, (int) $this->option('limit')))->get()
            ->each(function (Link $link) use ($alerts, &$scanned) {
                // Historic creation bursts are not useful evidence, so only the address itself is scored.
                $alerts->inspect($link, includeActivity: false);
                $scanned++;
            });

        // Scam links tend to be blasted out right after they are made.
        $spikes = LinkClick::query()->join('links', 'links.id', '=', 'link_clicks.link_id')
            ->where('link_clicks.created_at', '>=', now()->subHour())->where('links.created_at', '>=', now()->subDays(2))
            ->whereNull('links.deleted_at')->whereNull('links.blocked_at')
            ->groupBy('link_clicks.link_id')->havingRaw('COUNT(*) >= ?', [(int) $this->option('spike')])
            ->select('link_clicks.link_id', DB::raw('COUNT(*) as clicks'))->get();
        foreach ($spikes as $spike) {
            if ($link = Link::find($spike->link_id)) {
                $alerts->raise('click_spike', $link->risk_score >= 15 ? 'high' : 'medium', "/{$link->shortened_url} had {$spike->clicks} clicks in an hour",
                    ["{$spike->clicks} clicks within an hour of being shared", 'Link is less than two days old'], $link, $link->risk_score);
            }
        }
        $this->info("Scanned {$scanned} links; {$spikes->count()} click spikes.");

        return self::SUCCESS;
    }
}
