<?php

namespace App\Http\Controllers;

use App\Services\DodoPaymentsService;
use App\Services\DodoSubscriptionSynchronizer;
use App\Services\FoundingOffers;
use App\Models\BillingCheckout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class BillingController extends Controller
{
    public function pricing(DodoPaymentsService $dodo, FoundingOffers $foundingOffers)
    {
        $checkoutAvailability = [];
        $offerStatus = [];
        foreach (config('plans.sellable', []) as $plan) {
            foreach (config('plans.billable_intervals', []) as $interval) {
                $checkoutAvailability[$plan][$interval] = $dodo->checkoutAvailable($plan, $interval);
                $offerStatus[$interval] = $foundingOffers->status($interval);
            }
        }

        return view('billing.pricing', compact('checkoutAvailability', 'offerStatus'));
    }

    public function checkout(Request $request, DodoPaymentsService $dodo)
    {
        $validated = $request->validate([
            'plan' => 'required|in:pro',
            'interval' => 'required|in:monthly,lifetime',
        ]);

        if (Auth::user()->isPro()) {
            return redirect()->route('billing.manage')->with('success', 'Manage your existing subscription from your billing portal.');
        }

        try {
            return redirect()->away($dodo->createCheckout(Auth::user(), $validated['plan'], $validated['interval']));
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function success()
    {
        return view('billing.success');
    }

    public function manage(DodoPaymentsService $dodo, FoundingOffers $foundingOffers)
    {
        $subscription = Schema::hasTable('subscriptions')
            ? (Auth::user()->activeSubscription()->first() ?? Auth::user()->subscriptions()->first()) : null;
        $portalAvailable = $subscription && $subscription->provider_customer_id && $dodo->portalAvailable();

        $refreshAvailable = $dodo->portalAvailable() && (($subscription?->provider_subscription_id && $subscription?->billing_interval !== 'lifetime')
            || (Schema::hasTable('billing_checkouts') && BillingCheckout::where('user_id', Auth::id())->whereNotNull('provider_session_id')->exists()));

        $offerStatus = [
            'monthly' => $foundingOffers->status('monthly'),
            'lifetime' => $foundingOffers->status('lifetime'),
        ];

        return view('billing.manage', compact('subscription', 'portalAvailable', 'refreshAvailable', 'offerStatus'));
    }

    public function portal(DodoPaymentsService $dodo)
    {
        $subscription = Schema::hasTable('subscriptions') ? Auth::user()->subscriptions()
            ->where('provider', 'dodo')->whereNotNull('provider_customer_id')->first() : null;
        if (!$subscription || !$subscription->provider_customer_id) {
            return back()->with('error', 'Your billing profile is still being synchronized. Please try again shortly.');
        }

        try {
            return redirect()->away($dodo->createCustomerPortal($subscription->provider_customer_id));
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function refresh(DodoPaymentsService $dodo, DodoSubscriptionSynchronizer $synchronizer)
    {
        $subscription = Auth::user()->subscriptions()->where('provider', 'dodo')
            ->whereNotNull('provider_subscription_id')->first();
        try {
            // Prefer a newer unbound purchase even when an older subscription exists.
            // The browser cannot select a session/payment ID belonging to someone else.
            $checkout = BillingCheckout::where('user_id', Auth::id())->whereNull('provider_subscription_id')
                ->whereNotNull('provider_session_id')->latest('id')->first();
            if ($checkout && $synchronizer->recoverCheckout($checkout, $dodo)) {
                return redirect()->route('billing.manage')->with('success', 'Your subscription was recovered from the verified payment.');
            }
            if (!$subscription) {
                return back()->with('error', 'Payment is not confirmed yet. If you were charged, contact support before paying again.');
            }
            $synchronizer->reconcile($subscription, $dodo);
            return redirect()->route('billing.manage')->with('success', 'Your subscription status has been checked with the payment provider.');
        } catch (RuntimeException $exception) {
            return back()->with('error', 'We could not verify your subscription right now. Your saved billing details are unchanged. Try again later or contact support.');
        }
    }

    public function webhook(Request $request, DodoPaymentsService $dodo, DodoSubscriptionSynchronizer $synchronizer)
    {
        $rawPayload = $request->getContent();
        $headers = [
            'webhook-id' => $request->header('webhook-id'),
            'webhook-timestamp' => $request->header('webhook-timestamp'),
            'webhook-signature' => $request->header('webhook-signature'),
        ];

        if (!$dodo->verifyWebhook($rawPayload, $headers)) {
            return response()->json(['message' => 'Invalid webhook signature.'], 401);
        }

        $payload = json_decode($rawPayload, true);
        if (!is_array($payload) || !is_string($payload['type'] ?? null) || strlen($payload['type']) > 100
            || !is_array($payload['data'] ?? null)) {
            return response()->json(['message' => 'Invalid JSON payload.'], 422);
        }

        try {
            $synchronizer->process($headers['webhook-id'], $payload, $dodo);
        } catch (RuntimeException $exception) {
            Log::warning('Dodo webhook needs reconciliation.', ['event_id' => $headers['webhook-id'], 'reason' => $exception->getMessage()]);

            return response()->json(['message' => 'Subscription could not be synchronized.'], 422);
        }

        return response()->json(['received' => true]);
    }
}
