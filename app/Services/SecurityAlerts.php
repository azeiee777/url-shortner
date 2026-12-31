<?php

namespace App\Services;

use App\Models\Link;
use App\Models\SecurityAlert;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/** Creates and groups the alerts shown in Admin → Security alerts. */
class SecurityAlerts
{
    private const RANK = ['low' => 1, 'medium' => 2, 'high' => 3];

    public function __construct(private LinkRisk $risk)
    {
    }

    /** Scores a new or edited link. Alerting must never stop a legitimate link from being created. */
    public function inspect(Link $link, bool $includeActivity = true): void
    {
        try {
            $result = $this->risk->analyze($link->url, $link->shortened_url);
            $score = $result['score'];
            $reasons = $result['reasons'];
            foreach ($includeActivity ? $this->risk->activity($link) : [] as [$points, $reason]) {
                $score = min(100, $score + $points);
                $reasons[] = $reason;
            }
            Link::withoutTimestamps(fn () => $link->forceFill(['risk_score' => $score, 'risk_scanned_at' => now()])->saveQuietly());

            if ($score >= LinkRisk::REVIEW) {
                $this->raise('risky_link', $score >= LinkRisk::HIGH ? 'high' : 'medium', $result['host'] . ' looks suspicious', $reasons, $link, $score);
            }
        } catch (\Throwable $exception) {
            Log::error('Link risk check failed', ['link_id' => $link->id, 'exception' => $exception::class]);
        }
    }

    /** Opens an alert, or updates the matching open one so repeated activity stays in one place. */
    public function raise(string $type, string $severity, string $summary, array $reasons, ?Link $link = null, int $score = 0, ?int $userId = null): SecurityAlert
    {
        $userId ??= $link?->user_id;
        $alert = SecurityAlert::open()->where('type', $type)->where('link_id', $link?->id)
            ->when(!$link, fn ($query) => $query->where('user_id', $userId))->first() ?? new SecurityAlert([
                'type' => $type, 'severity' => $severity, 'link_id' => $link?->id, 'user_id' => $userId, 'occurrences' => 0, 'reasons' => [],
            ]);
        if (self::RANK[$severity] > self::RANK[$alert->severity]) {
            $alert->severity = $severity;
            $alert->notified_at = null;
        }
        $alert->fill([
            'score' => max((int) $alert->score, $score),
            'host' => $link ? mb_substr((string) parse_url($link->url, PHP_URL_HOST), 0, 255) : null,
            'summary' => mb_substr($summary, 0, 300),
            'reasons' => array_slice(array_values(array_unique([...$reasons, ...$alert->reasons])), 0, 12),
            'occurrences' => $alert->occurrences + 1,
            'last_seen_at' => now(),
        ])->save();
        self::forgetCount();

        return $alert;
    }

    /** Links under a serious open alert keep working, but always show the preview with a warning. */
    public static function warningFor(Link $link): bool
    {
        return SecurityAlert::open()->where('link_id', $link->id)->where('severity', 'high')->exists();
    }

    public static function openCount(): int
    {
        return (int) Cache::remember('security-alerts:open', 60, fn () => SecurityAlert::open()->count());
    }

    public static function forgetCount(): void
    {
        Cache::forget('security-alerts:open');
    }
}
