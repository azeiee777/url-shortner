<?php

namespace App\Services;

use App\Models\BillingCheckout;
use App\Models\PaymentWebhookEvent;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class DodoSubscriptionSynchronizer
{
    public function recoverCheckout(BillingCheckout $checkout, DodoPaymentsService $dodo): bool
    {
        $startedAt = now();
        $data = $dodo->subscriptionFromCheckout($checkout);
        if ($data === null) {
            return false;
        }
        if ($checkout->billing_interval === 'lifetime') {
            $this->process('checkout_recovery_' . bin2hex(random_bytes(16)), [
                'type' => 'payment.succeeded', 'timestamp' => $startedAt->toISOString(), 'data' => $data,
            ], $dodo);

            return true;
        }
        $this->process('checkout_recovery_' . bin2hex(random_bytes(16)), [
            'type' => 'subscription.updated', 'timestamp' => $startedAt->toISOString(), 'data' => $data,
        ], $dodo);

        return true;
    }

    /** Read provider state only; never charge, cancel, or infer payment from a browser. */
    public function reconcile(Subscription $subscription, DodoPaymentsService $dodo): void
    {
        if ($subscription->provider !== 'dodo' || !$subscription->provider_subscription_id) {
            throw new RuntimeException('This subscription cannot be refreshed automatically.');
        }
        $startedAt = now();
        $observedEvent = $subscription->getRawOriginal('last_event_at');
        $data = $dodo->retrieveSubscription($subscription->provider_subscription_id);

        DB::transaction(function () use ($subscription, $dodo, $startedAt, $observedEvent, $data) {
            $current = Subscription::whereKey($subscription->id)->lockForUpdate()->firstOrFail();
            // Do not overwrite a webhook received while the provider request was in flight.
            if ($current->getRawOriginal('last_event_at') !== $observedEvent) {
                return;
            }
            $this->process('reconcile_' . bin2hex(random_bytes(16)), [
                'type' => 'subscription.updated', 'timestamp' => $startedAt->toISOString(), 'data' => $data,
            ], $dodo);
        });
    }

    public function process(string $eventId, array $payload, DodoPaymentsService $dodo): void
    {
        DB::transaction(function () use ($eventId, $payload, $dodo) {
            // A unique database key plus row lock handles concurrent provider retries.
            PaymentWebhookEvent::insertOrIgnore([
                'provider' => 'dodo', 'event_id' => $eventId,
                'event_type' => $payload['type'],
                'payload' => json_encode($this->auditPayload($payload), JSON_THROW_ON_ERROR),
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $event = PaymentWebhookEvent::where('event_id', $eventId)->lockForUpdate()->firstOrFail();
            if ($event->processed_at) {
                return;
            }

            $types = [
                'payment.succeeded', 'refund.succeeded',
                'subscription.active', 'subscription.updated', 'subscription.renewed',
                'subscription.plan_changed', 'subscription.on_hold', 'subscription.cancelled',
                'subscription.failed', 'subscription.expired', 'subscription.paused', 'subscription.past_due',
            ];
            if (!in_array($payload['type'], $types, true)) {
                $event->update(['processed_at' => now(), 'processing_result' => 'ignored_event_type']);
                return;
            }

            $data = $payload['data'];
            if ($payload['type'] === 'payment.succeeded') {
                $this->processLifetimePayment($event, $data, $payload['timestamp'] ?? null, $dodo);
                return;
            }
            if ($payload['type'] === 'refund.succeeded') {
                $paymentId = $this->identifier($data['payment_id'] ?? null);
                $subscription = $paymentId ? Subscription::where('provider', 'dodo')
                    ->where('provider_subscription_id', $paymentId)
                    ->where('billing_interval', 'lifetime')->lockForUpdate()->first() : null;
                if ($subscription) {
                    $subscription->update([
                        'status' => 'expired',
                        'cancelled_at' => now(),
                        'current_period_ends_at' => now(),
                        'last_event_at' => $this->date($payload['timestamp'] ?? null) ?? now(),
                    ]);
                }
                $event->update(['processed_at' => now(), 'processing_result' => $subscription ? 'lifetime_refund_expired' : 'ignored_unknown_lifetime_payment']);
                return;
            }
            $subscriptionId = $this->identifier($data['subscription_id'] ?? null);
            $productId = $this->identifier($data['product_id'] ?? null);
            $customerId = $this->identifier(data_get($data, 'customer.customer_id'));
            $eventTime = $this->date($payload['timestamp'] ?? null);
            $status = $data['status'] ?? null;
            if (!$subscriptionId || !$productId || !$customerId || !$eventTime
                || $eventTime->greaterThan(now()->addMinutes(5))
                || !in_array($status, ['pending', 'active', 'on_hold', 'paused', 'cancelled', 'failed', 'expired', 'past_due'], true)) {
                throw new RuntimeException('Invalid subscription event.');
            }

            $subscription = Subscription::where('provider', 'dodo')
                ->where('provider_subscription_id', $subscriptionId)->lockForUpdate()->first();

            // Delivery timestamp is only for signature replay prevention. Event time
            // is the ordering key, so a delayed activation cannot undo a cancellation.
            if ($subscription && $subscription->last_event_at && $eventTime->lessThanOrEqualTo($subscription->last_event_at)) {
                $event->update(['processed_at' => now(), 'processing_result' => 'ignored_stale_event']);
                return;
            }

            $product = $dodo->planForProduct($productId);
            if (!$product) {
                Log::error('Unknown Dodo subscription product; event left retryable.', ['event_id' => $eventId, 'product_id' => $productId]);
                throw new RuntimeException('Unrecognized subscription product.');
            }

            $checkout = null;
            $metadataUserId = data_get($data, 'metadata.user_id');
            if ($subscription) {
                // The existing subscription is the authority; never reassign its owner
                // based on editable customer email or event metadata.
                if (($subscription->provider_customer_id && $subscription->provider_customer_id !== $customerId)
                    || ($metadataUserId !== null && (string) $metadataUserId !== (string) $subscription->user_id)) {
                    throw new RuntimeException('Subscription owner mismatch.');
                }
            } else {
                $token = data_get($data, 'metadata.checkout_token');
                $checkout = is_string($token) ? BillingCheckout::where('token', $token)->lockForUpdate()->first() : null;
                if (!$checkout || (string) $checkout->user_id !== (string) $metadataUserId
                    || $checkout->provider_product_id !== $productId
                    || ($checkout->provider_subscription_id && $checkout->provider_subscription_id !== $subscriptionId)) {
                    throw new RuntimeException('Subscription was not created by a matching account checkout.');
                }
                $subscription = new Subscription([
                    'user_id' => $checkout->user_id, 'provider' => 'dodo',
                    'provider_subscription_id' => $subscriptionId,
                ]);
            }

            $periodEnd = $this->date($data['next_billing_date'] ?? null);
            $expiresAt = $this->date($data['expires_at'] ?? null);
            if ($expiresAt && (!$periodEnd || $expiresAt->lessThan($periodEnd))) {
                $periodEnd = $expiresAt;
            }
            // Cancellation payloads can omit the next billing date. Preserve the
            // paid-through date already verified by an earlier active/renewed event.
            if (!$periodEnd && $status === 'cancelled') {
                $periodEnd = $subscription->current_period_ends_at;
            }
            if ($status === 'active' && !$periodEnd) {
                throw new RuntimeException('Active subscription is missing its paid-through date.');
            }

            $subscription->fill([
                'provider_customer_id' => $customerId,
                'provider_product_id' => $productId,
                'plan' => $product['plan'],
                'billing_interval' => $product['interval'],
                'status' => $status,
                'current_period_ends_at' => $periodEnd,
                'cancelled_at' => $this->date($data['cancelled_at'] ?? null),
                'cancel_at_period_end' => ($data['cancel_at_next_billing_date'] ?? false) === true,
                'last_event_at' => $eventTime,
            ])->save();
            if ($status === 'active') {
                app(FoundingOffers::class)->recordPurchase($subscription);
            }
            if ($checkout) {
                $checkout->update(['provider_subscription_id' => $subscriptionId]);
            }
            $event->update(['processed_at' => now(), 'processing_result' => 'subscription_synced']);
        }, 3);
    }

    private function processLifetimePayment(PaymentWebhookEvent $event, array $data, ?string $timestamp, DodoPaymentsService $dodo): void
    {
        $paymentId = $this->identifier($data['payment_id'] ?? null);
        $customerId = $this->identifier(data_get($data, 'customer.customer_id'));
        $eventTime = $this->date($timestamp);
        $productId = collect($data['product_cart'] ?? [])->pluck('product_id')->filter()->first();
        $product = $dodo->planForProduct(is_string($productId) ? $productId : null);
        if (!$paymentId || !$customerId || !$eventTime || $eventTime->greaterThan(now()->addMinutes(5))
            || ($data['status'] ?? null) !== 'succeeded' || !empty($data['refund_status'])
            || !$product || $product['interval'] !== 'lifetime') {
            throw new RuntimeException('Invalid lifetime payment event.');
        }

        $token = data_get($data, 'metadata.checkout_token');
        $metadataUserId = data_get($data, 'metadata.user_id');
        $checkout = is_string($token) ? BillingCheckout::where('token', $token)->lockForUpdate()->first() : null;
        if (!$checkout || (string) $checkout->user_id !== (string) $metadataUserId
            || $checkout->provider_product_id !== $productId
            || $checkout->billing_interval !== 'lifetime'
            || ($checkout->provider_session_id && ($data['checkout_session_id'] ?? null) !== $checkout->provider_session_id)
            || ($checkout->provider_subscription_id && $checkout->provider_subscription_id !== $paymentId)) {
            throw new RuntimeException('Lifetime payment was not created by a matching account checkout.');
        }

        $subscription = Subscription::where('provider', 'dodo')
            ->where('provider_subscription_id', $paymentId)->lockForUpdate()->first();
        if ($subscription && $subscription->last_event_at && $eventTime->lessThanOrEqualTo($subscription->last_event_at)) {
            $event->update(['processed_at' => now(), 'processing_result' => 'ignored_stale_event']);
            return;
        }

        $subscription ??= new Subscription([
            'user_id' => $checkout->user_id, 'provider' => 'dodo',
            'provider_subscription_id' => $paymentId,
        ]);
        if ((string) $subscription->user_id !== (string) $checkout->user_id) {
            throw new RuntimeException('Lifetime payment owner mismatch.');
        }

        $subscription->fill([
            'provider_customer_id' => $customerId,
            'provider_product_id' => $productId,
            'plan' => $product['plan'],
            'billing_interval' => 'lifetime',
            'status' => 'active',
            'current_period_ends_at' => null,
            'cancelled_at' => null,
            'cancel_at_period_end' => false,
            'last_event_at' => $eventTime,
        ])->save();
        app(FoundingOffers::class)->recordPurchase($subscription);
        $checkout->update(['provider_subscription_id' => $paymentId]);
        $event->update(['processed_at' => now(), 'processing_result' => 'lifetime_payment_synced']);
    }

    private function identifier($value): ?string
    {
        return is_string($value) && $value !== '' && strlen($value) <= 255 ? $value : null;
    }

    private function date($value): ?Carbon
    {
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}T/', $value)) {
            return null;
        }
        try {
            return Carbon::parse($value)->utc();
        } catch (\Throwable $exception) {
            return null;
        }
    }

    private function auditPayload(array $payload): array
    {
        // Store operational evidence, not billing addresses, card data or checkout tokens.
        return [
            'type' => $payload['type'], 'timestamp' => $payload['timestamp'] ?? null,
            'subscription_id' => data_get($payload, 'data.subscription_id'),
            'payment_id' => data_get($payload, 'data.payment_id'),
            'product_id' => data_get($payload, 'data.product_id'),
            'status' => data_get($payload, 'data.status'),
        ];
    }
}
