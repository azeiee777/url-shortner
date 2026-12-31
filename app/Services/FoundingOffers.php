<?php

namespace App\Services;

use App\Models\BillingCheckout;
use App\Models\Subscription;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class FoundingOffers
{
    private const SESSION_HOLD_HOURS = 25;

    public function status(string $interval): array
    {
        if (!Schema::hasTable('founding_offers') || !Schema::hasTable('founding_offer_purchases')) {
            return ['known' => false, 'capacity' => null, 'purchased' => null, 'remaining' => null,
                'in_progress' => null, 'sold_out' => false, 'checkout_available' => false];
        }

        $offer = DB::table('founding_offers')->where('billing_interval', $interval)->first();
        if (!$offer) {
            return ['known' => false, 'capacity' => null, 'purchased' => null, 'remaining' => null,
                'in_progress' => null, 'sold_out' => false, 'checkout_available' => false];
        }

        $purchased = DB::table('founding_offer_purchases')->where('billing_interval', $interval)->count();
        $inProgress = BillingCheckout::where('billing_interval', $interval)
            ->where('provider_product_id', config("services.dodo.pro_{$interval}_product_id"))
            ->whereNull('provider_subscription_id')->whereNotNull('checkout_url')
            ->where('created_at', '>', now()->subHours(self::SESSION_HOLD_HOURS))->count();
        $remaining = max(0, (int) $offer->capacity - $purchased);
        $endsAt = !empty($offer->ends_at) ? Carbon::parse($offer->ends_at) : null;
        $ended = $endsAt !== null && $endsAt->isPast();

        return [
            'known' => true, 'capacity' => (int) $offer->capacity,
            'purchased' => $purchased, 'remaining' => $remaining,
            'in_progress' => $inProgress, 'sold_out' => $remaining === 0 || $ended,
            'checkout_available' => !$ended && $purchased + $inProgress < (int) $offer->capacity,
            'ends_at' => $endsAt,
        ];
    }

    /** Call inside the checkout transaction, after locking this offer's row. */
    public function assertCheckoutCapacity(string $interval): void
    {
        if (!Schema::hasTable('founding_offers')) {
            throw new RuntimeException('This offer is temporarily unavailable. Please try again shortly.');
        }
        DB::table('founding_offers')->where('billing_interval', $interval)->lockForUpdate()->first()
            ?? throw new RuntimeException('This offer is temporarily unavailable. Please try again shortly.');

        $status = $this->status($interval);
        if ($status['sold_out']) {
            throw new RuntimeException('The founding offer is closed. Pricing will be revised after these slots are filled.');
        }
        if (!$status['checkout_available']) {
            throw new RuntimeException('All remaining founding spots are currently held in active checkouts. Please try again later.');
        }
    }

    /** A successful provider event is the only source of a paid spot. */
    public function recordPurchase(Subscription $subscription): void
    {
        $interval = $subscription->billing_interval;
        if ($subscription->provider !== 'dodo' || !in_array($interval, ['monthly', 'lifetime'], true)
            || $subscription->provider_product_id !== config("services.dodo.pro_{$interval}_product_id")
            || !$subscription->provider_customer_id || !$subscription->provider_subscription_id) {
            return;
        }

        DB::table('founding_offers')->where('billing_interval', $interval)->lockForUpdate()->first();
        DB::table('founding_offer_purchases')->insertOrIgnore([
            'user_id' => $subscription->user_id,
            'billing_interval' => $interval,
            'provider_customer_id' => $subscription->provider_customer_id,
            'provider_transaction_id' => $subscription->provider_subscription_id,
            'purchased_at' => $subscription->last_event_at ?? now(),
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}
