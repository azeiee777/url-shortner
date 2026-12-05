@extends('layouts.master')
@section('title', 'Your plan and billing — TinyUrls')
@section('robots', 'noindex, nofollow')

@section('content')
@php
    $user = auth()->user();
    $plan = $user->plan();
    $tier = config("plans.tiers.$plan", config('plans.tiers.free'));
    $hasPaidAccess = $user->isPro();
    $statusLabels = [
        'active' => 'Active', 'on_hold' => 'Payment needs attention', 'cancelled' => 'Cancelled',
        'expired' => 'Expired', 'failed' => 'Payment failed', 'pending' => 'Awaiting confirmation',
    ];
@endphp
<section class="ui-hero">
    <div class="container">
        <div class="ui-page-nav"><a href="{{ route('dashboard') }}"><i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Dashboard</a><span>/</span><span>Billing &amp; plan</span></div>
        <span class="ui-kicker"><i class="fas fa-credit-card" aria-hidden="true"></i> Your subscription</span>
        <h1>Your tools. Your plan.</h1>
        <p class="ui-lead mb-0">See what your account includes, check renewal details, and manage your payments in one place.</p>
    </div>
</section>
<section class="ui-overlap">
    <div class="container">
        @foreach(['success' => 'success', 'error' => 'danger'] as $key => $type)
            @if(session($key))<div class="alert alert-{{ $type }}" role="alert">{{ session($key) }}</div>@endif
        @endforeach
        @if(!$hasPaidAccess)
            <div class="founder-billing-banner">
                <div><strong>Founding Pro offers</strong><p>${{ config('plans.tiers.pro.monthly') }}/month for the first 100 monthly customers · ${{ config('plans.tiers.pro.lifetime') }} lifetime for the first 50. Pricing will be revised after these spots fill.</p>@if(($offerStatus['monthly']['known'] ?? false) && ($offerStatus['lifetime']['known'] ?? false))<p>{{ $offerStatus['monthly']['remaining'] }} monthly spots remaining · {{ $offerStatus['lifetime']['remaining'] }} lifetime spots remaining, based on confirmed purchases. Active checkouts may reserve some.</p>@endif</div>
                <a class="ui-btn ui-btn-primary" href="{{ route('pricing') }}">Check live availability <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        @endif
        <div class="row g-4">
            <div class="col-lg-8">
                <article class="ui-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div><p class="ui-eyebrow mb-2">Current access</p><h2 class="h3 mb-0">{{ $tier['name'] }} plan</h2></div>
                        <span class="ui-badge {{ $hasPaidAccess ? 'ui-badge-success' : '' }}">{{ $hasPaidAccess ? 'Pro features enabled' : 'Free forever' }}</span>
                    </div>
                    <p class="mt-3">{{ $tier['description'] }}</p>
                    @if($subscription)
                        <dl class="billing-facts">
                            <div><dt>Subscription status</dt><dd>{{ $statusLabels[$subscription->status] ?? ucfirst(str_replace('_', ' ', $subscription->status)) }}</dd></div>
                            <div><dt>Billing type</dt><dd>{{ $subscription->provider === 'manual' ? ($subscription->billing_interval === 'lifetime' ? 'Complimentary lifetime Pro' : 'Complimentary test access') : ($subscription->billing_interval === 'lifetime' ? 'Lifetime access' : ($subscription->billing_interval ? ucfirst($subscription->billing_interval) : 'See billing portal')) }}</dd></div>
                            <div>
                                <dt>{{ $subscription->billing_interval === 'lifetime' ? 'Access duration' : ($subscription->provider === 'manual' ? 'Test access ends' : ($subscription->cancel_at_period_end || $subscription->status === 'cancelled' ? 'Paid period ends' : 'Current period ends')) }}</dt>
                                <dd>{{ $subscription->billing_interval === 'lifetime' ? 'Lifetime access' : ($subscription->current_period_ends_at?->format('j M Y') ?? 'Awaiting confirmation') }}</dd>
                            </div>
                        </dl>
                        @if($subscription->cancel_at_period_end && $hasPaidAccess)
                            <div class="ui-notice mb-4">Renewal is cancelled. Your paid features remain available until the end of your confirmed paid period.</div>
                        @elseif(in_array($subscription->status, ['on_hold', 'failed']))
                            <div class="alert alert-warning" role="status">Your payment needs attention. Open the billing portal to review your payment method. Your current feature access is shown above.</div>
                        @elseif(!$hasPaidAccess)
                            <div class="ui-notice mb-4">Your account currently has Free access. A previous or pending subscription does not delete your existing links. If you just checked out, refresh this page after payment confirmation.</div>
                        @endif
                    @else
                        <div class="ui-notice my-4">No paid subscription yet. Your Free account includes unlimited basic links, QR codes, and 30-day analytics. Upgrade when you need more control.</div>
                    @endif
                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        @if($refreshAvailable ?? false)
                            <form method="POST" action="{{ route('billing.refresh') }}">
                                @csrf
                                <button type="submit" class="ui-btn ui-btn-secondary">Refresh payment status</button>
                            </form>
                        @endif
                        @if($portalAvailable ?? false)
                            <form method="POST" action="{{ route('billing.portal') }}">
                                @csrf
                                <button type="submit" class="ui-btn ui-btn-primary">Open billing portal <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></button>
                            </form>
                        @endif
                        <a class="ui-btn ui-btn-secondary" href="{{ route('pricing') }}">{{ $hasPaidAccess ? 'Compare plans' : 'Explore upgrades' }}</a>
                    </div>
                    @if($subscription && $subscription->provider === 'dodo')
                        <p class="small ui-muted mt-3 mb-0">The payment portal shows receipts, payment details, and available subscription options. Contact us if the portal is unavailable or you need help changing your plan.</p>
                    @endif
                </article>
            </div>
            <div class="col-lg-4">
                <aside class="ui-card">
                    <span class="ui-icon"><i class="fas fa-gem" aria-hidden="true"></i></span>
                    <h2>Included in your plan</h2>
                    <ul class="ui-checklist mt-3">
                        @foreach($tier['features'] as $feature)<li><i class="fas fa-check" aria-hidden="true"></i><span>{{ $feature }}</span></li>@endforeach
                    </ul>
                    <a class="ui-btn ui-btn-secondary w-100 mt-4" href="{{ route('dashboard') }}">Use your tools <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                </aside>
            </div>
        </div>
        <div class="row g-4 mt-2">
            <div class="col-md-6"><article class="ui-card"><h2>You're in control</h2><p>Monthly Pro can be cancelled from the billing portal. Lifetime Pro does not renew. Existing links stay in your account if paid access ends; passwords and expiry dates you configured still apply.</p><a href="{{ route('refunds') }}">Cancellation &amp; refunds</a></article></div>
            <div class="col-md-6"><article class="ui-card"><h2>Need help with a payment?</h2><p>Contact us with your account email and the receipt or payment ID. Please do not send card numbers, passwords, or API tokens.</p><a href="{{ route('contact') }}">Get billing help</a></article></div>
        </div>
    </div>
</section>
@endsection
