<?php

namespace App\Services;

use App\Models\Link;
use App\Models\User;
use App\Support\Pii;
use App\Support\ToolAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Real short links for visitors without an account. Scammers want volume, staying power and
 * anonymity, so trials have none of those: a few a day, a short life, stricter checks, and
 * the same creation record as every other link.
 */
class TrialLinks
{
    public const PER_DAY = 3;
    public const DAYS = 7;

    /** Ceiling for the whole site, in case an attack comes from many addresses at once. */
    private const SITE_PER_HOUR = 300;

    public function __construct(private LinkManagementService $links, private LinkRisk $risk)
    {
    }

    public function available(Request $request): bool
    {
        return ToolAccess::guestsMayTry() && $this->left($request) > 0
            && !RateLimiter::tooManyAttempts('trial-links:site', self::SITE_PER_HOUR);
    }

    public function left(Request $request): int
    {
        return RateLimiter::remaining($this->key($request), self::PER_DAY);
    }

    public function create(Request $request, string $url): Link
    {
        if ($this->risk->analyze($url)['score'] >= LinkRisk::REVIEW) {
            throw new NeedsAccount();
        }
        $link = $this->links->create(['url' => $url], null, false, ['trial' => true, 'expires_at' => now()->addDays(self::DAYS)]);
        RateLimiter::hit($this->key($request), 86400);
        RateLimiter::hit('trial-links:site', 3600);
        $request->session()->put('trial_links', array_slice([$link->id, ...$request->session()->get('trial_links', [])], 0, self::PER_DAY));

        return $link;
    }

    /** Links made in this browser session, newest first. */
    public function recent(Request $request): Collection
    {
        $ids = $request->session()->get('trial_links', []);

        return $ids ? Link::whereKey($ids)->whereNull('user_id')->latest('id')->get() : collect();
    }

    public function claim(User $user): void
    {
        $request = request();
        $ids = $request->hasSession() ? $request->session()->pull('trial_links', []) : [];
        if (!$ids) {
            return;
        }
        Link::whereKey($ids)->whereNull('user_id')->where('trial', true)->update(['user_id' => $user->id]);
        if (!config('account_security.enforce_verified') || $user->hasVerifiedEmail()) {
            $this->keep($user);
        }
    }

    /** A verified owner keeps their trial links for good. */
    public function keep(User $user): void
    {
        Link::where('user_id', $user->id)->where('trial', true)->update(['trial' => false, 'expires_at' => null]);
    }

    private function key(Request $request): string
    {
        return 'trial-links:' . Pii::ip($request->ip());
    }
}
