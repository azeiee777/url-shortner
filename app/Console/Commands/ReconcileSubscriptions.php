<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Models\BillingCheckout;
use App\Services\DodoPaymentsService;
use App\Services\DodoSubscriptionSynchronizer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ReconcileSubscriptions extends Command
{
    protected $signature = 'billing:reconcile {--subscription= : Local subscription ID}';
    protected $description = 'Recover missed subscription webhooks using read-only provider requests';

    public function handle(DodoPaymentsService $dodo, DodoSubscriptionSynchronizer $synchronizer): int
    {
        if (!$dodo->portalAvailable()) {
            $this->error('Billing provider is not configured for this environment.');
            return self::FAILURE;
        }
        $id = $this->option('subscription');
        if ($id !== null && (!ctype_digit((string) $id) || (int) $id < 1)) {
            $this->error('Use a positive local subscription ID.');
            return self::FAILURE;
        }
        $failed = $checked = 0;
        Subscription::where('provider', 'dodo')->whereNotNull('provider_subscription_id')
            ->where(fn ($query) => $query->whereNull('billing_interval')->orWhere('billing_interval', '!=', 'lifetime'))
            ->when($id !== null, fn ($query) => $query->whereKey($id))
            ->chunkById(50, function ($subscriptions) use ($dodo, $synchronizer, &$failed, &$checked) {
                foreach ($subscriptions as $subscription) {
                    try {
                        $synchronizer->reconcile($subscription, $dodo);
                        $checked++;
                    } catch (\Throwable $exception) {
                        $failed++;
                        // Do not log raw provider responses, tokens, or customer details.
                        Log::error('Subscription reconciliation failed.', ['subscription_id' => $subscription->id]);
                        $this->warn('Could not reconcile local subscription #' . $subscription->id);
                    }
                }
            });
        if ($id === null) {
            BillingCheckout::whereNull('provider_subscription_id')->whereNotNull('provider_session_id')
                ->where('created_at', '>=', now()->subDays(7))->chunkById(50, function ($checkouts) use ($dodo, $synchronizer, &$failed, &$checked) {
                    foreach ($checkouts as $checkout) {
                        try {
                            $synchronizer->recoverCheckout($checkout, $dodo);
                            $checked++;
                        } catch (\Throwable $exception) {
                            $failed++;
                            Log::error('Checkout reconciliation failed.', ['checkout_id' => $checkout->id]);
                            $this->warn('Could not reconcile local checkout #' . $checkout->id);
                        }
                    }
                });
        }
        $this->info("Checked: {$checked}; failed: {$failed}. No provider payments were created or changed.");
        return $failed || ($id !== null && !$checked) ? self::FAILURE : self::SUCCESS;
    }
}
