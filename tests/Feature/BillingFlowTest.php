<?php

namespace Tests\Feature;

use App\Models\BillingCheckout;
use App\Models\Subscription;
use App\Models\User;
use App\Services\DodoPaymentsService;
use App\Services\FoundingOffers;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BillingFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.dodo.api_key' => 'test-not-a-real-key', 'services.dodo.webhook_key' => 'whsec_' . base64_encode('test-signing-secret'),
            'services.dodo.base_url' => 'https://test.dodopayments.com',
            'services.dodo.pro_monthly_product_id' => 'p_pro_monthly', 'services.dodo.pro_lifetime_product_id' => 'p_pro_lifetime']);
        Http::preventStrayRequests();
    }

    public static function paidPlans(): array
    {
        return [['pro', 'monthly'], ['pro', 'lifetime']];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('paidPlans')]
    public function test_each_product_activates_exactly_its_published_benefits(string $plan, string $interval): void
    {
        Http::fake(['https://test.dodopayments.com/products/*' => Http::response($this->product($plan, $interval)),
            'https://test.dodopayments.com/checkouts' => Http::response(['session_id' => 'cks_matrix', 'checkout_url' => 'https://checkout.dodopayments.com/session/matrix'])]);
        $user = User::factory()->create();
        $this->actingAs($user)->post('/billing/checkout', compact('plan', 'interval'))->assertRedirect();
        $this->assertSame('free', $user->plan());
        $checkout = BillingCheckout::firstOrFail();
        $payload = $interval === 'lifetime' ? $this->paymentPayload($checkout) : $this->payload($checkout);
        $this->deliver($payload)->assertOk();
        $this->assertSame($plan, $user->plan());
        $this->assertSame($interval, $user->subscriptions()->first()->billing_interval);
        $this->assertSame(730, $user->analyticsRetentionDays());
        foreach (['ad_free', 'csv_export', 'link_controls', 'utm_builder', 'campaigns', 'bulk_links', 'api_access'] as $feature) {
            $this->assertSame((bool) config("plans.tiers.$plan.entitlements.$feature", false), $user->hasFeature($feature));
        }
        $this->get('/')->assertDontSee('data-ad-placement', false)->assertDontSee('adsbygoogle.js', false);
        $this->get('/dashboard/analytics/export')->assertOk();
        $this->get('/dashboard/analytics?days=' . $user->analyticsRetentionDays())->assertOk();
        $this->getJson('/dashboard/analytics?days=' . ($user->analyticsRetentionDays() + 1))->assertStatus(422);
        $this->getJson('/dashboard/bulk')->assertOk();
        $offer = app(FoundingOffers::class)->status($interval);
        $this->assertSame(1, $offer['purchased']);
        $this->assertSame($offer['capacity'] - 1, $offer['remaining']);
    }

    public function test_founding_counts_show_only_confirmed_purchases_and_ignore_complimentary_access(): void
    {
        $this->get('/pricing')->assertOk()
            ->assertSee('100 of 100 founding spots remaining')
            ->assertSee('50 of 50 founding spots remaining')
            ->assertSee('Pricing will be revised after these spots are filled');
        $this->get('/')->assertOk()->assertSee('100 of 100 founding spots remaining');

        $user = User::factory()->create();
        Subscription::create(['user_id' => $user->id, 'provider' => 'manual', 'plan' => 'pro',
            'billing_interval' => 'lifetime', 'status' => 'active']);
        $checkout = $this->checkout(User::factory()->create());
        $checkout->update(['checkout_url' => 'https://checkout.dodopayments.com/session/unpaid']);

        $this->assertSame(0, app(FoundingOffers::class)->status('monthly')['purchased']);
        $this->assertSame(1, app(FoundingOffers::class)->status('monthly')['in_progress']);
        $this->assertSame(0, app(FoundingOffers::class)->status('lifetime')['purchased']);
    }

    public function test_founding_spot_is_claimed_once_after_verified_monthly_activation(): void
    {
        $checkout = $this->checkout(User::factory()->create());
        $payload = $this->payload($checkout);
        $this->deliver($payload, 'activation')->assertOk();
        $this->deliver($payload, 'activation')->assertOk();

        $this->assertDatabaseCount('founding_offer_purchases', 1);
        $this->get('/pricing')->assertOk()->assertSee('99 of 100 founding spots remaining');

        $this->travel(1)->seconds();
        $this->deliver($this->payload($checkout, 'cancelled'), 'cancellation')->assertOk();
        $this->assertDatabaseCount('founding_offer_purchases', 1);
    }

    public function test_founding_checkout_blocks_when_purchased_capacity_is_reached(): void
    {
        DB::table('founding_offers')->where('billing_interval', 'monthly')->update(['capacity' => 1]);
        DB::table('founding_offer_purchases')->insert([
            'billing_interval' => 'monthly', 'provider_customer_id' => 'paid_customer',
            'provider_transaction_id' => 'paid_subscription', 'purchased_at' => now(),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $offer = app(FoundingOffers::class)->status('monthly');
        $this->assertTrue($offer['sold_out']);
        $this->get('/pricing')->assertOk()->assertSee('Founding offer filled');

        Http::fake(['https://test.dodopayments.com/products/*' => Http::response($this->product())]);
        $this->actingAs(User::factory()->create())->post('/billing/checkout', ['plan' => 'pro', 'interval' => 'monthly'])
            ->assertSessionHas('error');
        Http::assertNotSent(fn ($request) => $request->method() === 'POST');
    }

    public function test_lifetime_offer_stops_at_50_confirmed_customers_without_inventing_a_next_price(): void
    {
        $purchases = [];
        for ($number = 1; $number <= 50; $number++) {
            $purchases[] = [
                'billing_interval' => 'lifetime',
                'provider_customer_id' => 'lifetime_customer_' . $number,
                'provider_transaction_id' => 'lifetime_payment_' . $number,
                'purchased_at' => now(), 'created_at' => now(), 'updated_at' => now(),
            ];
        }
        DB::table('founding_offer_purchases')->insert($purchases);

        $this->get('/pricing')->assertOk()
            ->assertSee('0 of 50 founding spots remaining')
            ->assertSee('Founding offer filled')
            ->assertSee('We have not set or announced a future price.');
        $this->assertTrue(app(FoundingOffers::class)->status('monthly')['checkout_available']);

        Http::fake(['https://test.dodopayments.com/products/*' => Http::response($this->product('pro', 'lifetime'))]);
        $this->actingAs(User::factory()->create())->post('/billing/checkout', ['plan' => 'pro', 'interval' => 'lifetime'])
            ->assertSessionHas('error');
        Http::assertNotSent(fn ($request) => $request->method() === 'POST');
    }

    public function test_active_checkout_holds_capacity_without_inflating_paid_count(): void
    {
        DB::table('founding_offers')->where('billing_interval', 'monthly')->update(['capacity' => 1]);
        $checkout = $this->checkout(User::factory()->create());
        $checkout->update(['checkout_url' => 'https://checkout.dodopayments.com/session/in-progress']);
        $offer = app(FoundingOffers::class)->status('monthly');
        $this->assertSame(1, $offer['remaining']);
        $this->assertFalse($offer['checkout_available']);
        $this->get('/pricing')->assertOk()->assertSee('Remaining spots are held in active checkouts');

        Http::fake(['https://test.dodopayments.com/products/*' => Http::response($this->product())]);
        $this->actingAs(User::factory()->create())->post('/billing/checkout', ['plan' => 'pro', 'interval' => 'monthly'])
            ->assertSessionHas('error');
        Http::assertNotSent(fn ($request) => $request->method() === 'POST');

        $this->travel(26)->hours();
        $this->assertTrue(app(FoundingOffers::class)->status('monthly')['checkout_available']);
    }

    public function test_provider_refresh_restores_missed_monthly_renewal(): void
    {
        $user = User::factory()->create();
        $checkout = $this->checkout($user);
        $payload = $this->payload($checkout);
        $this->deliver($payload)->assertOk();
        $this->travel(40)->days();
        $this->assertSame('free', $user->plan());
        $data = $payload['data'];
        $data['next_billing_date'] = now()->addMonth()->toIso8601String();
        Http::fake(['https://test.dodopayments.com/subscriptions/sub_test' => Http::response($data)]);
        $this->actingAs($user)->post('/billing/refresh', ['subscription_id' => 'untrusted'])->assertRedirect('/billing/manage');
        $this->assertSame('pro', $user->plan());
        $this->assertSame('monthly', $user->subscriptions()->first()->billing_interval);
        $this->assertTrue($user->hasFeature('api_access'));
        Http::assertSentCount(1);
    }

    public function test_verified_provider_expiry_unblocks_new_checkout(): void
    {
        $user = User::factory()->create();
        $checkout = $this->checkout($user);
        $payload = $this->payload($checkout);
        $this->deliver($payload)->assertOk();
        $this->travel(40)->days();
        $data = $payload['data']; $data['status'] = 'expired';
        Http::fake(['https://test.dodopayments.com/subscriptions/sub_test' => Http::response($data),
            'https://test.dodopayments.com/products/*' => Http::response($this->product()),
            'https://test.dodopayments.com/checkouts' => Http::response(['session_id' => 'cks_new', 'checkout_url' => 'https://checkout.dodopayments.com/session/new'])]);
        $this->actingAs($user)->post('/billing/checkout', ['plan' => 'pro', 'interval' => 'monthly'])->assertRedirect('https://checkout.dodopayments.com/session/new');
        $this->assertDatabaseHas('subscriptions', ['user_id' => $user->id, 'status' => 'expired']);
        $this->assertSame('free', $user->plan());
    }

    public function test_provider_failure_cannot_remove_duplicate_subscription_guard(): void
    {
        $user = User::factory()->create();
        $this->deliver($this->payload($this->checkout($user)))->assertOk();
        $this->travel(40)->days();
        Http::fake(['https://test.dodopayments.com/subscriptions/*' => Http::response([], 503),
            'https://test.dodopayments.com/products/*' => Http::response($this->product())]);
        $this->actingAs($user)->post('/billing/checkout', ['plan' => 'pro', 'interval' => 'monthly'])->assertSessionHas('error');
        $this->assertDatabaseCount('billing_checkouts', 1);
        Http::assertNotSent(fn ($request) => $request->method() !== 'GET');
    }

    public function test_refresh_rejects_provider_owner_mismatch(): void
    {
        $user = User::factory()->create();
        $payload = $this->payload($this->checkout($user));
        $this->deliver($payload)->assertOk();
        $this->travel(1)->minutes();
        $data = $payload['data']; $data['customer']['customer_id'] = 'different-customer';
        Http::fake(['https://test.dodopayments.com/subscriptions/*' => Http::response($data)]);
        $this->actingAs($user)->post('/billing/refresh')->assertSessionHas('error');
        $this->assertDatabaseHas('subscriptions', ['user_id' => $user->id, 'provider_customer_id' => 'cus_test']);
    }

    public function test_concurrent_webhook_wins_over_in_flight_reconciliation(): void
    {
        $user = User::factory()->create();
        $checkout = $this->checkout($user);
        $payload = $this->payload($checkout);
        $this->deliver($payload)->assertOk();
        $this->travel(1)->minutes();
        Http::fake(['https://test.dodopayments.com/subscriptions/*' => function () use ($payload, $checkout) {
            $this->travel(1)->seconds();
            $this->deliver($this->payload($checkout, 'expired'), 'concurrent-expiry')->assertOk();
            return Http::response($payload['data']);
        }]);
        $this->actingAs($user)->post('/billing/refresh')->assertRedirect('/billing/manage');
        $this->assertSame('free', $user->plan());
        $this->assertDatabaseHas('subscriptions', ['status' => 'expired']);
    }

    public function test_reconciliation_command_restores_paid_access_without_a_charge(): void
    {
        $user = User::factory()->create();
        $payload = $this->payload($this->checkout($user));
        $this->deliver($payload)->assertOk();
        $this->travel(40)->days();
        $payload['data']['next_billing_date'] = now()->addMonth()->toIso8601String();
        Http::fake(['https://test.dodopayments.com/subscriptions/*' => Http::response($payload['data'])]);
        $this->artisan('billing:reconcile')->assertExitCode(0);
        $this->assertSame('pro', $user->plan());
        Http::assertSentCount(1);
        Http::assertNotSent(fn ($request) => $request->method() !== 'GET');
    }

    public function test_staging_blocks_live_provider_requests(): void
    {
        config(['app.env' => 'staging', 'services.dodo.base_url' => 'https://live.dodopayments.com']);
        $this->assertFalse(app(DodoPaymentsService::class)->portalAvailable());
        $this->assertFalse(app(DodoPaymentsService::class)->checkoutAvailable('pro', 'monthly'));
        Http::fake();
        $this->actingAs(User::factory()->create())->post('/billing/checkout', ['plan' => 'pro', 'interval' => 'monthly'])->assertSessionHas('error');
        Http::assertNothingSent();
    }

    public function test_missing_activation_webhook_can_be_recovered_from_owned_checkout(): void
    {
        $user = User::factory()->create();
        $checkout = $this->checkout($user);
        $checkout->update(['provider_session_id' => 'cks_recover']);
        Http::fake([
            'https://test.dodopayments.com/checkouts/cks_recover' => Http::response(['id' => 'cks_recover', 'payment_status' => 'succeeded', 'payment_id' => 'pay_recover']),
            'https://test.dodopayments.com/payments/pay_recover' => Http::response(['payment_id' => 'pay_recover', 'checkout_session_id' => 'cks_recover', 'status' => 'succeeded', 'subscription_id' => 'sub_test']),
            'https://test.dodopayments.com/subscriptions/sub_test' => Http::response($this->payload($checkout)['data']),
        ]);
        $this->actingAs($user)->get('/billing/manage')->assertSee('Refresh payment status');
        $this->post('/billing/refresh', ['payment_id' => 'untrusted'])->assertRedirect('/billing/manage');
        $this->assertSame('pro', $user->plan());
        $this->assertDatabaseHas('billing_checkouts', ['id' => $checkout->id, 'provider_subscription_id' => 'sub_test']);
        Http::assertSentCount(3);
        Http::assertNotSent(fn ($request) => $request->method() !== 'GET');
    }

    public function test_checkout_recovery_does_not_trust_other_accounts_or_incomplete_payment(): void
    {
        $owner = User::factory()->create();
        $checkout = $this->checkout($owner);
        $checkout->update(['provider_session_id' => 'cks_owned']);
        Http::fake(['https://test.dodopayments.com/checkouts/cks_owned' => Http::response(['id' => 'cks_owned', 'payment_status' => 'processing'])]);
        $this->actingAs(User::factory()->create())->post('/billing/refresh', ['session_id' => 'cks_owned'])->assertSessionHas('error');
        Http::assertNothingSent();
        $this->actingAs($owner)->post('/billing/refresh')->assertSessionHas('error');
        $this->assertSame('free', $owner->plan());
        $this->assertDatabaseCount('subscriptions', 0);
        Http::assertSentCount(1);
    }

    public function test_refunded_checkout_is_not_automatically_restored(): void
    {
        $user = User::factory()->create();
        $checkout = $this->checkout($user);
        $checkout->update(['provider_session_id' => 'cks_refunded']);
        Http::fake([
            'https://test.dodopayments.com/checkouts/cks_refunded' => Http::response(['id' => 'cks_refunded', 'payment_status' => 'succeeded', 'payment_id' => 'pay_refund']),
            'https://test.dodopayments.com/payments/pay_refund' => Http::response(['payment_id' => 'pay_refund', 'checkout_session_id' => 'cks_refunded', 'status' => 'succeeded', 'refund_status' => 'full', 'subscription_id' => 'sub_test']),
        ]);
        $this->actingAs($user)->post('/billing/refresh')->assertSessionHas('error');
        $this->assertSame('free', $user->plan());
        $this->assertDatabaseCount('subscriptions', 0);
    }

    private function product(string $plan = 'pro', string $interval = 'monthly'): array
    {
        if ($interval === 'lifetime') {
            return ['product_id' => "p_{$plan}_{$interval}", 'is_recurring' => false, 'price' => ['type' => 'one_time_price', 'currency' => 'USD', 'price' => config("plans.tiers.$plan.$interval") * 100]];
        }

        return ['product_id' => "p_{$plan}_{$interval}", 'is_recurring' => true, 'price' => ['type' => 'recurring_price', 'currency' => 'USD', 'price' => config("plans.tiers.$plan.$interval") * 100, 'payment_frequency_count' => 1, 'payment_frequency_interval' => 'Month', 'trial_period_days' => 0]];
    }

    private function checkout(User $user): BillingCheckout
    {
        return BillingCheckout::create(['user_id' => $user->id, 'token' => bin2hex(random_bytes(32)), 'plan' => 'pro', 'billing_interval' => 'monthly', 'provider_product_id' => 'p_pro_monthly', 'expires_at' => now()->addMinutes(30)]);
    }

    private function payload(BillingCheckout $checkout, string $status = 'active'): array
    {
        return ['type' => 'subscription.' . $status, 'timestamp' => now()->toIso8601String(), 'data' => [
            'subscription_id' => 'sub_test', 'product_id' => 'p_pro_monthly', 'customer' => ['customer_id' => 'cus_test'],
            'status' => $status, 'next_billing_date' => now()->addMonth()->toIso8601String(),
            'metadata' => ['user_id' => (string) $checkout->user_id, 'checkout_token' => $checkout->token],
        ]];
    }

    private function paymentPayload(BillingCheckout $checkout, string $paymentId = 'pay_lifetime'): array
    {
        $checkout->update(['billing_interval' => 'lifetime', 'provider_product_id' => 'p_pro_lifetime', 'provider_session_id' => 'cks_lifetime']);

        return ['type' => 'payment.succeeded', 'timestamp' => now()->toIso8601String(), 'data' => [
            'payment_id' => $paymentId,
            'checkout_session_id' => 'cks_lifetime',
            'status' => 'succeeded',
            'customer' => ['customer_id' => 'cus_test'],
            'product_cart' => [['product_id' => 'p_pro_lifetime', 'quantity' => 1]],
            'metadata' => ['user_id' => (string) $checkout->user_id, 'checkout_token' => $checkout->token],
        ]];
    }

    private function deliver(array $payload, string $event = 'evt_test', ?int $timestamp = null, bool $valid = true)
    {
        $raw = json_encode($payload);
        $timestamp = $timestamp ?? now()->timestamp;
        $signature = base64_encode(hash_hmac('sha256', $event . '.' . $timestamp . '.' . $raw, $valid ? 'test-signing-secret' : 'wrong-key', true));
        return $this->call('POST', '/billing/webhook/dodo', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_WEBHOOK_ID' => $event, 'HTTP_WEBHOOK_TIMESTAMP' => (string) $timestamp, 'HTTP_WEBHOOK_SIGNATURE' => 'v1,' . $signature], $raw);
    }

    public function test_checkout_is_authenticated_and_ignores_client_price(): void
    {
        Http::fake(['https://test.dodopayments.com/products/*' => Http::response($this->product()), 'https://test.dodopayments.com/checkouts' => Http::response(['session_id' => 'cks_test', 'checkout_url' => 'https://checkout.dodopayments.com/session/cks_test'])]);
        $this->postJson('/billing/checkout', ['plan' => 'pro', 'interval' => 'monthly'])->assertUnauthorized();
        $user = User::factory()->create();
        $this->actingAs($user)->post('/billing/checkout', ['plan' => 'pro', 'interval' => 'monthly', 'price' => 1])->assertRedirect('https://checkout.dodopayments.com/session/cks_test');
        Http::assertSent(function ($request) use ($user) { return str_ends_with($request->url(), '/checkouts') && $request['product_cart'][0]['product_id'] === 'p_pro_monthly' && $request['metadata']['user_id'] === (string) $user->id && strlen($request['metadata']['checkout_token']) === 64 && !isset($request['price']); });
        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/checkouts')
            && $request['billing_currency'] === 'USD'
            && $request['feature_flags']['allow_currency_selection'] === false);
        $this->assertFalse($user->isPro());
        $this->assertDatabaseCount('billing_checkouts', 1);
        $this->post('/billing/checkout', ['plan' => 'pro', 'interval' => 'monthly'])->assertRedirect('https://checkout.dodopayments.com/session/cks_test');
        $this->assertDatabaseCount('billing_checkouts', 1);
    }

    public function test_pricing_disables_paid_checkout_when_billing_is_not_configured(): void
    {
        config([
            'services.dodo.api_key' => null,
            'services.dodo.webhook_key' => null,
            'services.dodo.pro_monthly_product_id' => null,
            'services.dodo.pro_lifetime_product_id' => null,
        ]);

        $this->get('/pricing')
            ->assertOk()
            ->assertSee('Paid checkout is coming soon')
            ->assertSee('Coming soon')
            ->assertDontSee('Choose monthly Pro');

        $this->actingAs(User::factory()->create())->get('/pricing')
            ->assertOk()
            ->assertSee('Paid checkout is temporarily unavailable. Please try again later.')
            ->assertDontSee('Choose lifetime Pro');
    }

    public function test_checkout_can_be_disabled_without_removing_dodo_credentials(): void
    {
        config(['services.dodo.checkout_enabled' => false]);

        $service = app(DodoPaymentsService::class);
        $this->assertFalse($service->checkoutAvailable('pro', 'monthly'));
        $this->assertTrue($service->portalAvailable());

        $this->actingAs(User::factory()->create())
            ->post('/billing/checkout', ['plan' => 'pro', 'interval' => 'monthly'])
            ->assertSessionHas('error');

        Http::assertNothingSent();
    }

    public function test_price_mismatch_fails_before_checkout(): void
    {
        $product = $this->product(); $product['price']['price'] = 700;
        Http::fake(['https://test.dodopayments.com/products/*' => Http::response($product)]);
        $this->actingAs(User::factory()->create())->post('/billing/checkout', ['plan' => 'pro', 'interval' => 'monthly'])->assertSessionHas('error');
        $this->assertDatabaseCount('billing_checkouts', 0);
        Http::assertNotSent(function ($request) { return str_ends_with($request->url(), '/checkouts'); });
    }

    public function test_checkout_requires_explicit_unambiguous_product_mapping(): void
    {
        config(['services.dodo.pro_monthly_product_id' => null, 'services.dodo.creator_product_id' => 'old-product']);
        $service = app(DodoPaymentsService::class);
        $this->assertFalse($service->checkoutAvailable('pro', 'monthly'));
        $this->assertSame(['plan' => 'pro', 'interval' => 'monthly'], $service->planForProduct('old-product'));
        config(['services.dodo.pro_monthly_product_id' => 'same', 'services.dodo.creator_monthly_product_id' => 'same']);
        $this->assertFalse($service->checkoutAvailable('pro', 'monthly'));
        $this->assertNull($service->planForProduct('same'));
    }

    public function test_return_page_never_grants_access(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/billing/success?status=succeeded&plan=pro')->assertOk();
        $this->assertSame('free', $user->fresh()->plan());
        $this->assertDatabaseCount('subscriptions', 0);
    }

    public function test_signature_replay_and_bad_signatures_are_rejected(): void
    {
        $payload = $this->payload($this->checkout(User::factory()->create()));
        $this->deliver($payload, 'bad', null, false)->assertUnauthorized();
        $this->deliver($payload, 'stale', now()->subMinutes(6)->timestamp)->assertUnauthorized();
        $this->assertDatabaseCount('subscriptions', 0);
    }

    public function test_signed_activation_is_idempotent_and_account_bound(): void
    {
        $user = User::factory()->create();
        $checkout = $this->checkout($user);
        $payload = $this->payload($checkout);
        $this->deliver($payload)->assertOk();
        $this->deliver($payload)->assertOk();
        $this->assertSame('pro', $user->fresh()->plan());
        $this->assertDatabaseCount('subscriptions', 1);
        $this->assertDatabaseCount('payment_webhook_events', 1);
        $this->assertDatabaseHas('billing_checkouts', ['id' => $checkout->id, 'provider_subscription_id' => 'sub_test']);
        $event = \App\Models\PaymentWebhookEvent::first();
        $this->assertStringNotContainsString($checkout->token, json_encode($event->payload));
    }

    public function test_lifetime_payment_refund_expires_access(): void
    {
        $user = User::factory()->create();
        $checkout = $this->checkout($user);
        $this->deliver($this->paymentPayload($checkout, 'pay_lifetime_refund'), 'lifetime-paid')->assertOk();
        $this->assertSame('pro', $user->fresh()->plan());
        $this->assertSame('lifetime', $user->subscriptions()->first()->billing_interval);
        $this->assertNull($user->subscriptions()->first()->current_period_ends_at);

        $refund = ['type' => 'refund.succeeded', 'timestamp' => now()->addSecond()->toIso8601String(), 'data' => ['payment_id' => 'pay_lifetime_refund']];
        $this->deliver($refund, 'lifetime-refunded', now()->addSecond()->timestamp)->assertOk();
        $this->assertSame('free', $user->fresh()->plan());
        $this->assertDatabaseHas('subscriptions', ['provider_subscription_id' => 'pay_lifetime_refund', 'status' => 'expired']);
    }

    public function test_only_active_lifetime_access_can_have_no_end_date(): void
    {
        $user = User::factory()->create();
        $subscription = $user->subscriptions()->create([
            'provider' => 'manual', 'plan' => 'pro', 'status' => 'active',
            'billing_interval' => 'lifetime', 'current_period_ends_at' => null,
        ]);
        $this->assertSame('pro', $user->fresh()->plan());
        $this->actingAs($user)->get('/billing/manage')->assertOk()->assertSee('Complimentary lifetime Pro');

        $subscription->update(['status' => 'expired']);
        $this->assertSame('free', $user->fresh()->plan());
        $subscription->update(['status' => 'active', 'billing_interval' => 'monthly']);
        $this->assertSame('free', $user->fresh()->plan());
    }

    public function test_previous_monthly_product_remains_recognized_after_repricing(): void
    {
        config(['services.dodo.pro_monthly_product_id' => 'p_new_monthly',
            'services.dodo.pro_monthly_legacy_product_id' => 'p_pro_monthly']);
        $dodo = app(DodoPaymentsService::class);
        $this->assertSame('p_new_monthly', $dodo->productId('pro', 'monthly'));
        $this->assertSame(['plan' => 'pro', 'interval' => 'monthly'], $dodo->planForProduct('p_pro_monthly'));
    }

    public function test_email_or_metadata_cannot_claim_an_unbound_subscription(): void
    {
        $user = User::factory()->create();
        $payload = $this->payload($this->checkout($user));
        $payload['data']['metadata']['checkout_token'] = 'unknown';
        $payload['data']['customer']['email'] = $user->email;
        $this->deliver($payload)->assertStatus(422);
        $this->assertDatabaseCount('subscriptions', 0);
    }

    public function test_stale_event_cannot_restore_expired_access(): void
    {
        $this->travelTo(now()->startOfSecond());
        $user = User::factory()->create();
        $checkout = $this->checkout($user);
        $active = $this->payload($checkout);
        $this->deliver($active, 'active')->assertOk();
        $this->travel(2)->seconds();
        $this->deliver($this->payload($checkout, 'expired'), 'expired')->assertOk();
        $this->deliver($active, 'late-active')->assertOk();
        $this->assertSame('free', $user->fresh()->plan());
        $this->assertDatabaseHas('payment_webhook_events', ['event_id' => 'late-active', 'processing_result' => 'ignored_stale_event']);
    }

    public function test_cancellation_preserves_paid_through_date_but_not_forever(): void
    {
        $this->travelTo(now()->startOfSecond());
        $user = User::factory()->create(); $checkout = $this->checkout($user);
        $this->deliver($this->payload($checkout), 'active')->assertOk();
        $this->travel(1)->seconds();
        $payload = $this->payload($checkout, 'cancelled'); unset($payload['data']['next_billing_date']);
        $this->deliver($payload, 'cancelled')->assertOk();
        $this->assertSame('pro', $user->fresh()->plan());
        $this->travel(40)->days();
        $this->assertSame('free', $user->fresh()->plan());
    }

    public function test_unknown_product_is_retryable_and_does_not_grant_access(): void
    {
        $payload = $this->payload($this->checkout(User::factory()->create()));
        $payload['data']['product_id'] = 'unknown-product';
        $this->deliver($payload)->assertStatus(422);
        $this->assertDatabaseCount('subscriptions', 0);
        $this->assertDatabaseCount('payment_webhook_events', 0);
    }

    public function test_portal_is_available_to_expired_customers_without_new_subscription(): void
    {
        $user = User::factory()->create();
        Subscription::create(['user_id' => $user->id, 'plan' => 'pro', 'status' => 'expired', 'provider_customer_id' => 'cus_test']);
        Http::fake(['https://test.dodopayments.com/customers/cus_test/customer-portal/session*' => Http::response(['link' => 'https://customer.dodopayments.com/portal/test'])]);
        $this->actingAs($user)->post('/billing/portal')->assertRedirect('https://customer.dodopayments.com/portal/test');
        Http::assertSent(function ($request) { return str_contains($request->url(), 'return_url=') && $request->method() === 'POST'; });
    }
}
