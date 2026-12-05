<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class StagingReadinessTest extends TestCase
{
    use RefreshDatabase;

    private function staging(): void
    {
        config(['app.env' => 'staging', 'app.debug' => false, 'app.url' => 'https://staging.tinyurls.in',
            'session.secure' => true, 'session.cookie' => 'tinyurls_staging_session', 'session.domain' => null,
            'session.driver' => 'file', 'mail.default' => 'log', 'ads.enabled' => false,
            'deployment.staging_database_isolated' => true, 'services.dodo.base_url' => 'https://test.dodopayments.com']);
    }

    public function test_staging_preflight_requires_explicit_database_and_cookie_isolation(): void
    {
        $this->staging();
        // Preflight must not open a connection: this intentionally has no driver.
        config(['database.default' => 'preflight_only', 'database.connections.preflight_only.database' => 'tinyurls_staging']);
        try {
            $this->artisan('saas:check --staging --preflight')->assertExitCode(0);
            config(['session.domain' => '.tinyurls.in']);
            $this->artisan('saas:check --staging --preflight')->assertExitCode(1);
            config(['session.domain' => null, 'deployment.staging_database_isolated' => false]);
            $this->artisan('saas:check --staging --preflight')->assertExitCode(1);
            config(['deployment.staging_database_isolated' => true, 'database.connections.preflight_only.database' => 'production']);
            $this->artisan('saas:check --staging --preflight')->assertExitCode(1);
        } finally {
            config(['database.default' => 'sqlite']);
        }
    }

    public function test_staging_preflight_rejects_live_billing_and_real_mail(): void
    {
        $this->staging();
        config(['database.default' => 'preflight_only', 'database.connections.preflight_only.database' => 'tinyurls_staging']);
        try {
            config(['services.dodo.base_url' => 'https://live.dodopayments.com']);
            $this->artisan('saas:check --staging --preflight')->assertExitCode(1);
            config(['services.dodo.base_url' => 'https://test.dodopayments.com', 'mail.default' => 'smtp']);
            $this->artisan('saas:check --staging --preflight')->assertExitCode(1);
        } finally {
            config(['database.default' => 'sqlite']);
        }
    }

    public function test_staging_is_noindex_has_banner_and_no_third_party_ads_or_analytics(): void
    {
        $this->staging();
        config(['session.driver' => 'array', 'ads.enabled' => true, 'ads.slots.inline' => '1234567890', 'services.google_analytics.id' => 'G-STAGING-TEST']);
        $this->get('/')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('Staging preview')->assertDontSee('adsbygoogle.js', false)
            ->assertDontSee('gtag/js?id=', false);
    }

    public function test_billing_gate_checks_all_provider_prices_without_creating_checkouts(): void
    {
        config(['app.env' => 'production', 'app.debug' => false, 'app.url' => 'https://tinyurls.in',
            'session.secure' => true, 'mail.default' => 'smtp', 'mail.from.address' => 'test@example.com',
            'services.dodo.base_url' => 'https://live.dodopayments.com', 'services.dodo.api_key' => 'dummy',
            'services.dodo.webhook_key' => 'dummy']);
        Http::preventStrayRequests();
        $responses = [];
        foreach (config('plans.billable_intervals') as $interval) {
            $product = "p_pro_{$interval}";
            config(["services.dodo.pro_{$interval}_product_id" => $product]);
            $responses['https://live.dodopayments.com/products/' . $product] = Http::response([
                'product_id' => $product, 'is_recurring' => $interval !== 'lifetime',
                'price' => $interval === 'lifetime'
                    ? ['type' => 'one_time_price', 'currency' => 'USD', 'price' => (int) (config("plans.tiers.pro.$interval") * 100)]
                    : ['type' => 'recurring_price', 'currency' => 'USD', 'price' => (int) (config("plans.tiers.pro.$interval") * 100),
                        'payment_frequency_count' => 1, 'payment_frequency_interval' => 'Month', 'trial_period_days' => 0],
            ]);
        }
        Http::fake($responses);
        $this->artisan('saas:check --billing --verify-products')->assertExitCode(0);
        Http::assertSentCount(2);
        Http::assertNotSent(fn ($request) => $request->method() !== 'GET');
        config(['plans.tiers.pro.monthly' => 6]);
        $this->artisan('saas:check --billing --verify-products')->assertExitCode(1);
        $this->assertDatabaseCount('subscriptions', 0);
    }
}
