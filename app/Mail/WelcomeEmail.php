<?php

namespace App\Mail;

use App\Models\User;
use App\Services\DodoPaymentsService;
use App\Support\LaunchOffer;
use Illuminate\Mail\Mailable;

/** The one email every new member gets: what they have now, and why Pro is worth it. */
class WelcomeEmail extends Mailable
{
    /** @param int $savedLinks Links made before signing up, which now belong to the account. */
    public function __construct(public string $name = '', public int $savedLinks = 0)
    {
    }

    public static function for(User $user): self
    {
        return new self(self::greetingName($user), $user->links()->count());
    }

    /** What a brand-new member sees, for previews. */
    public static function sample(User $reader): self
    {
        return new self(self::greetingName($reader));
    }

    /** A name is typed by a stranger, so anything that could pass for a link or a sentence is left out. */
    private static function greetingName(User $user): string
    {
        $name = $user->firstName();

        return $name !== 'there' && preg_match('/\A[\p{L}\p{M}\'’-]{2,20}\z/u', $name) ? $name : '';
    }

    public function build()
    {
        $site = rtrim(config('app.url'), '/');
        // Built from the configured address, never from the Host header of the request being answered.
        $url = fn (string $route, array $query = []) => $site . route($route, $query, false);
        $monthly = (int) config('plans.tiers.pro.monthly');
        $offer = LaunchOffer::open();

        return $this->from(config('account_security.sender'), 'TinyUrls')
            ->subject(($this->name ? "You're in, {$this->name}." : "You're in.") . ' One thing before you share a link')
            ->view('mail.welcome')->text('mail.welcome-text')
            ->with([
                'pro' => config('plans.tiers.pro'), 'freeDays' => config('plans.tiers.free.analytics_days'),
                'offer' => $offer, 'months' => $offer ? (int) ceil($offer['price'] / max(1, $monthly)) : null,
                'monthlyOpen' => app(DodoPaymentsService::class)->checkoutAvailable('pro', 'monthly'),
                'urls' => [
                    'site' => $site, 'start' => $url('dashboard') . '#quick-url',
                    'lifetime' => $url('pricing', ['utm_source' => 'welcome', 'utm_medium' => 'email']) . '#lifetime',
                    'pricing' => $url('pricing', ['utm_source' => 'welcome', 'utm_medium' => 'email']),
                    'refunds' => $url('refunds'), 'privacy' => $url('privacy'), 'terms' => $url('terms'),
                ],
            ]);
    }
}
