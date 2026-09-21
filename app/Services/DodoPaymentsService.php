<?php

namespace App\Services;

use App\Models\BillingCheckout;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class DodoPaymentsService
{
    public function portalAvailable(): bool
    {
        return (bool) config('services.dodo.api_key') && $this->validBaseUrl()
            && (config('app.env') !== 'staging'
                || rtrim((string) config('services.dodo.base_url'), '/') === 'https://test.dodopayments.com');
    }

    public function checkoutAvailable(string $plan, string $interval): bool
    {
        $product = $this->productId($plan, $interval);

        return $this->portalAvailable() && (bool) config('services.dodo.webhook_key')
            && $product !== null && $this->planForProduct($product) === ['plan' => $plan, 'interval' => $interval];
    }

    public function productId(string $plan, string $interval): ?string
    {
        if (!in_array($plan, ['creator', 'growth'], true) || !in_array($interval, ['monthly', 'yearly'], true)) {
            return null;
        }

        $id = config("services.dodo.{$plan}_{$interval}_product_id");

        return is_string($id) && trim($id) !== '' ? trim($id) : null;
    }

    /** Legacy products remain recognized for existing subscriptions only. */
    public function planForProduct(?string $productId): ?array
    {
        if (!$productId) {
            return null;
        }

        $matches = [];
        foreach (['creator', 'growth'] as $plan) {
            foreach (['monthly', 'yearly'] as $interval) {
                if ($this->productId($plan, $interval) === $productId) {
                    $matches[$plan . ':' . $interval] = compact('plan', 'interval');
                }
            }
        }
        foreach (['creator', 'growth', 'agency', 'weekly', 'annual'] as $plan) {
            if (config("services.dodo.{$plan}_product_id") === $productId) {
                $legacyInterval = $plan === 'weekly' ? 'weekly' : ($plan === 'annual' ? 'yearly' : 'monthly');
                $matches[$plan . ':' . $legacyInterval] = ['plan' => $plan, 'interval' => $legacyInterval];
            }
        }

        // Ambiguous product configuration must never grant the wrong tier.
        return count($matches) === 1 ? reset($matches) : null;
    }

    public function createCheckout(User $user, string $plan, string $interval = 'monthly'): string
    {
        if (!$this->checkoutAvailable($plan, $interval)) {
            throw new RuntimeException('This plan is not available for checkout yet. Please try again later or contact support.');
        }

        $productId = $this->productId($plan, $interval);
        $this->verifyProductPrice($productId, $plan, $interval);

        // A missed expiry/renewal webhook must not permanently strand an account.
        // Ask the provider before deciding whether another subscription is safe.
        foreach ($user->subscriptions()->where('provider', 'dodo')
            ->whereNotNull('provider_subscription_id')
            ->whereIn('status', ['active', 'on_hold', 'past_due', 'paused', 'pending'])
            ->where(function ($query) {
                $query->whereNull('current_period_ends_at')->orWhere('current_period_ends_at', '<=', now());
            })->get() as $subscription) {
            app(DodoSubscriptionSynchronizer::class)->reconcile($subscription, $this);
        }

        return DB::transaction(function () use ($user, $plan, $interval, $productId) {
            // Serializing on the account makes repeated clicks reuse one checkout.
            $account = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            if ($account->subscriptions()->whereIn('status', ['active', 'on_hold', 'past_due', 'paused', 'pending'])->exists()
                || $account->isPro()) {
                throw new RuntimeException('You already have a subscription. Open billing to manage your existing plan.');
            }

            $checkout = BillingCheckout::where('user_id', $user->id)
                ->where('plan', $plan)->where('billing_interval', $interval)
                ->where('provider_product_id', $productId)->whereNull('provider_subscription_id')
                ->where('expires_at', '>', now())->latest('id')->first();

            if ($checkout && $checkout->checkout_url) {
                return $checkout->checkout_url;
            }

            if (BillingCheckout::where('user_id', $user->id)->whereNull('provider_subscription_id')
                ->whereNotNull('checkout_url')->where('expires_at', '>', now())->exists()) {
                throw new RuntimeException('You already opened a checkout for another plan. Complete that checkout, or wait 30 minutes before choosing a different plan.');
            }

            $checkout = BillingCheckout::create([
                'user_id' => $user->id,
                'token' => bin2hex(random_bytes(32)),
                'plan' => $plan,
                'billing_interval' => $interval,
                'provider_product_id' => $productId,
                'expires_at' => now()->addMinutes(30),
            ]);
            $customerId = $account->subscriptions()->where('provider', 'dodo')
                ->whereNotNull('provider_customer_id')->value('provider_customer_id');

            $response = $this->request('POST', '/checkouts', [
                'product_cart' => [['product_id' => $productId, 'quantity' => 1]],
                'customer' => $customerId ? ['customer_id' => $customerId] : ['email' => $user->email, 'name' => $user->name],
                'metadata' => [
                    'user_id' => (string) $user->id,
                    'checkout_token' => $checkout->token,
                    'plan' => $plan,
                    'billing_interval' => $interval,
                ],
                'billing_currency' => 'USD',
                'feature_flags' => ['allow_customer_editing_email' => false, 'allow_currency_selection' => false],
                'return_url' => route('billing.success'),
                'cancel_url' => route('pricing'),
            ]);
            $url = $response['checkout_url'] ?? null;
            if (!$this->validProviderUrl($url) || empty($response['session_id'])) {
                throw new RuntimeException('We could not start checkout. Please try again in a moment.');
            }

            $checkout->update(['checkout_url' => $url, 'provider_session_id' => $response['session_id']]);

            return $url;
        });
    }

    public function verifyProductPrice(string $productId, string $plan, string $interval): void
    {
        $product = $this->request('GET', '/products/' . rawurlencode($productId));
        $price = $product['price'] ?? [];
        $expected = (int) round((float) config("plans.tiers.{$plan}.{$interval}", 0) * 100);
        if (($product['product_id'] ?? null) !== $productId
            || ($product['is_recurring'] ?? false) !== true
            || ($price['type'] ?? null) !== 'recurring_price'
            || ($price['currency'] ?? null) !== 'USD'
            || ($price['price'] ?? null) !== $expected || $expected <= 0
            || ($price['payment_frequency_count'] ?? null) !== 1
            || ($price['payment_frequency_interval'] ?? null) !== ($interval === 'yearly' ? 'Year' : 'Month')
            || !empty($price['trial_period_days'])) {
            Log::error('Dodo product does not match the published price.', ['product_id' => $productId, 'plan' => $plan, 'interval' => $interval]);
            throw new RuntimeException('This plan is temporarily unavailable. Please contact support; you have not been charged.');
        }
    }

    public function verifyWebhook(string $payload, array $headers): bool
    {
        $secret = config('services.dodo.webhook_key');
        $id = $headers['webhook-id'] ?? '';
        $timestamp = $headers['webhook-timestamp'] ?? '';
        $signatureHeader = $headers['webhook-signature'] ?? '';

        if (!is_string($secret) || $secret === '' || !is_string($id) || $id === '' || strlen($id) > 255
            || !is_string($timestamp) || !preg_match('/^\d{10}$/D', $timestamp)
            || !is_string($signatureHeader) || abs(now()->timestamp - (int) $timestamp) > 300) {
            return false;
        }

        // Standard Webhooks keys are base64 encoded, optionally prefixed whsec_.
        $key = base64_decode(str_starts_with($secret, 'whsec_') ? substr($secret, 6) : $secret, true);
        if ($key === false || $key === '') {
            return false;
        }

        $expected = base64_encode(hash_hmac('sha256', $id . '.' . $timestamp . '.' . $payload, $key, true));
        foreach (preg_split('/\s+/', trim($signatureHeader)) as $part) {
            $parts = explode(',', $part, 2);
            if (count($parts) === 2 && $parts[0] === 'v1' && hash_equals($expected, $parts[1])) {
                return true;
            }
        }

        return false;
    }

    public function createCustomerPortal(string $customerId): string
    {
        if (!$this->portalAvailable() || $customerId === '') {
            throw new RuntimeException('Your billing portal is not available yet. Please contact support.');
        }

        // Dodo defines these as query parameters, not a JSON request body.
        $response = $this->request('POST', '/customers/' . rawurlencode($customerId) . '/customer-portal/session?' . http_build_query([
            'return_url' => route('billing.manage'), 'send_email' => 'false',
        ]));
        if (!$this->validProviderUrl($response['link'] ?? null)) {
            throw new RuntimeException('We could not open the billing portal. Please try again in a moment.');
        }

        return $response['link'];
    }

    public function retrieveSubscription(string $id): array
    {
        $data = $this->request('GET', '/subscriptions/' . rawurlencode($id));
        if (($data['subscription_id'] ?? null) !== $id) {
            throw new RuntimeException('The billing service returned an unexpected subscription.');
        }

        return $data;
    }

    public function subscriptionFromCheckout(BillingCheckout $checkout): ?array
    {
        if (!$checkout->provider_session_id) {
            return null;
        }
        $session = $this->request('GET', '/checkouts/' . rawurlencode($checkout->provider_session_id));
        if (($session['id'] ?? null) !== $checkout->provider_session_id) {
            throw new RuntimeException('Unexpected checkout session.');
        }
        if (($session['payment_status'] ?? null) !== 'succeeded') {
            return null;
        }
        $paymentId = $session['payment_id'] ?? null;
        if (!is_string($paymentId) || $paymentId === '' || strlen($paymentId) > 255) {
            throw new RuntimeException('Missing checkout payment.');
        }
        $payment = $this->request('GET', '/payments/' . rawurlencode($paymentId));
        $subscriptionId = $payment['subscription_id'] ?? null;
        if (($payment['payment_id'] ?? null) !== $paymentId || ($payment['status'] ?? null) !== 'succeeded'
            || ($payment['checkout_session_id'] ?? null) !== $checkout->provider_session_id
            || !empty($payment['refund_status']) || !is_string($subscriptionId)
            || $subscriptionId === '' || strlen($subscriptionId) > 255) {
            throw new RuntimeException('Checkout payment requires manual verification.');
        }
        $subscription = $this->retrieveSubscription($subscriptionId);
        if (data_get($subscription, 'metadata.checkout_token') !== $checkout->token
            || (string) data_get($subscription, 'metadata.user_id') !== (string) $checkout->user_id
            || ($subscription['product_id'] ?? null) !== $checkout->provider_product_id) {
            throw new RuntimeException('Checkout subscription does not match the account.');
        }

        return $subscription;
    }

    private function request(string $method, string $path, array $data = []): array
    {
        if (!$this->portalAvailable()) {
            throw new RuntimeException('Billing is not available yet. Please contact support.');
        }
        try {
            $response = Http::acceptJson()->withToken(config('services.dodo.api_key'))
                ->timeout(20)->withOptions(['connect_timeout' => 5, 'allow_redirects' => false])
                ->send($method, rtrim(config('services.dodo.base_url'), '/') . $path, $data ? ['json' => $data] : []);
        } catch (ConnectionException $exception) {
            Log::warning('Dodo connection failed.', ['operation' => $method . ' ' . strtok($path, '?')]);
            throw new RuntimeException('The billing service is temporarily unavailable. Please try again shortly.');
        }
        if (!$response->successful() || !is_array($response->json())) {
            // Do not log response bodies: they can contain billing addresses and tokens.
            Log::warning('Dodo request failed.', ['status' => $response->status(), 'operation' => $method . ' ' . strtok($path, '?')]);
            throw new RuntimeException('The billing service is temporarily unavailable. Please try again shortly.');
        }

        return $response->json();
    }

    private function validBaseUrl(): bool
    {
        return in_array(rtrim((string) config('services.dodo.base_url'), '/'), [
            'https://test.dodopayments.com', 'https://live.dodopayments.com',
        ], true);
    }

    private function validProviderUrl($url): bool
    {
        if (!is_string($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        return parse_url($url, PHP_URL_SCHEME) === 'https'
            && !parse_url($url, PHP_URL_USER) && !parse_url($url, PHP_URL_PASS)
            && ($host === 'dodopayments.com' || str_ends_with($host, '.dodopayments.com'));
    }
}
