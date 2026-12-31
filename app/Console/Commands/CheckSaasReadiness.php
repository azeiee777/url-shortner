<?php

namespace App\Console\Commands;

use App\Services\DodoPaymentsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class CheckSaasReadiness extends Command
{
    protected $signature = 'saas:check {--billing : Require billing configuration for the target environment}
        {--staging : Require isolated staging settings instead of production}
        {--preflight : Check configuration before migrations; skip schema checks}
        {--verify-products : Read all configured provider products and verify published prices}';
    protected $description = 'Read-only launch checks; does not migrate, charge, or expose credentials';

    public function handle(DodoPaymentsService $dodo): int
    {
        $staging = (bool) $this->option('staging');
        $checks = [
            'PHP 8.3+' => PHP_VERSION_ID >= 80300,
            'Correct environment' => config('app.env') === ($staging ? 'staging' : 'production'),
            'GD image extension (celebration photos)' => extension_loaded('gd'),
            'Debug disabled' => !config('app.debug'),
            'HTTPS app URL' => parse_url(config('app.url'), PHP_URL_SCHEME) === 'https',
            'Application key configured' => (bool) config('app.key'),
            'Secure session cookies' => (bool) config('session.secure'),
            'Safe mail transport' => $staging ? in_array(config('mail.default'), ['log', 'array'], true)
                : (!in_array(config('mail.default'), ['log', 'array'], true) && (bool) config('mail.from.address')),
        ];
        if ($staging) {
            $connection = config('database.default');
            $checks['Staging hostname'] = parse_url(config('app.url'), PHP_URL_HOST) === 'staging.tinyurls.in';
            $checks['Staging database explicitly acknowledged'] = (bool) config('deployment.staging_database_isolated');
            $checks['Staging database name'] = str_contains(strtolower((string) config("database.connections.$connection.database")), 'staging');
            $checks['Dedicated host-only session cookie'] = config('session.cookie') === 'tinyurls_staging_session'
                && !config('session.domain') && config('session.driver') === 'file';
            $checks['Staging Dodo sandbox only'] = rtrim((string) config('services.dodo.base_url'), '/') === 'https://test.dodopayments.com';
            $checks['Third-party ads disabled'] = !config('ads.enabled');
        }
        if (!$this->option('preflight')) {
            foreach (['users', 'links', 'link_clicks', 'subscriptions', 'billing_checkouts', 'founding_offers', 'founding_offer_purchases', 'payment_webhook_events', 'api_link_usage', 'personal_access_tokens', 'site_settings', 'security_alerts', 'link_reports'] as $table) {
                $checks['Table: ' . $table] = Schema::hasTable($table);
            }
            foreach (['campaign', 'expires_at', 'password_hash', 'click_count', 'trial', 'blocked_at', 'risk_score'] as $column) {
                $checks['Link column: ' . $column] = Schema::hasColumn('links', $column);
            }
            $checks['Accounts encrypted'] = Schema::hasColumn('users', 'email_index') && !\Illuminate\Support\Facades\DB::table('users')->whereNull('email_index')->exists();
            $checks['Token expiry column'] = Schema::hasColumn('personal_access_tokens', 'expires_at');
        }
        if ($this->option('billing') || $this->option('verify-products')) {
            $checks['Dodo environment'] = rtrim((string) config('services.dodo.base_url'), '/') === ($staging ? 'https://test.dodopayments.com' : 'https://live.dodopayments.com');
            foreach (config('plans.sellable', []) as $plan) {
                foreach (config('plans.billable_intervals', []) as $interval) {
                    $checks['Billing mapping: ' . $plan . ' / ' . $interval] = $dodo->checkoutAvailable($plan, $interval);
                    if ($this->option('verify-products')) {
                        try {
                            if (!$dodo->checkoutAvailable($plan, $interval)) {
                                throw new \RuntimeException('Missing billing configuration.');
                            }
                            $dodo->verifyProductPrice($dodo->productId($plan, $interval), $plan, $interval);
                            $checks['Provider price: ' . $plan . ' / ' . $interval] = true;
                        } catch (\RuntimeException $exception) {
                            $checks['Provider price: ' . $plan . ' / ' . $interval] = false;
                        }
                    }
                }
            }
        }
        $this->table(['Check', 'Result'], collect($checks)->map(function ($ok, $name) { return [$name, $ok ? 'PASS' : 'ACTION REQUIRED']; })->values()->all());
        $this->warn('No charges or migrations performed. Product prices are checked only with --verify-products. Payment delivery, backups, mail delivery and host/database isolation still require verification. See docs/LAUNCH.md.');

        return in_array(false, $checks, true) ? 1 : 0;
    }
}
