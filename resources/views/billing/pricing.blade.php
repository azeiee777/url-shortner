@extends('layouts.master')
@section('title', 'Founding Pro Pricing: $2 Monthly or $10 Lifetime | TinyUrls')
@section('meta_description', 'TinyUrls is free forever. Founding Pro offers: $2/month for the first 100 monthly customers or $10 lifetime for the first 50 lifetime customers, while spots remain.')

@section('content')
@php
    $tiers = collect(config('plans.tiers'))->only(['free', 'pro']);
    $pro = config('plans.tiers.pro');
    $currentPlan = auth()->user()?->plan() ?? 'free';
    $isPaid = auth()->user()?->isPro() ?? false;
    $billingUnavailable = collect(config('plans.billable_intervals', []))
        ->contains(fn ($interval) => ! (bool) data_get($checkoutAvailability ?? [], "pro.$interval", false));
    $paidOptions = [
        'monthly' => [
            'name' => 'Pro Monthly',
            'badge' => 'First 100 customers',
            'price' => $pro['monthly'],
            'suffix' => '/ month',
            'billing' => 'Early Adopter offer. Billed monthly; cancel renewal anytime.',
            'button' => 'Choose monthly Pro',
            'class' => '',
        ],
        'lifetime' => [
            'name' => 'Pro Lifetime',
            'badge' => 'First 50 customers',
            'price' => $pro['lifetime'],
            'suffix' => 'one time',
            'billing' => 'Founding offer. One payment for lifetime Pro on this account.',
            'button' => 'Choose lifetime Pro',
            'class' => 'plan-card-featured',
        ],
    ];
@endphp
<section class="ui-hero text-center">
    <div class="container">
        <span class="ui-kicker"><i class="fas fa-bolt" aria-hidden="true"></i> Founding / Early Adopter Pricing</span>
        <h1>Free forever.<br><span class="text-aurora">Founding prices for Pro.</span></h1>
        <p class="ui-lead mx-auto mb-4">Founding offers are limited to the first 100 monthly customers at $2/month and the first 50 lifetime customers at $10 one time. See live availability below. Pro adds editing, protection, exports, bulk tools, API access and an ad-free signed-in workspace.</p>
        <p class="founder-hero-note">Pricing will be revised after these spots are filled. We have not set or announced a future price.</p>
        <p class="small mt-3 mb-0">USD pricing · Free needs no card · Lifetime is a one-time payment</p>
    </div>
</section>

<section class="ui-overlap" aria-label="Available plans">
    <div class="container">
        @if(session('error'))
            <div class="alert alert-danger mb-4" role="alert">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger mb-4" role="alert">{{ $errors->first() }}</div>
        @endif
        @if($billingUnavailable)
            <div class="alert alert-warning mb-4" role="status">
                Paid checkout is coming soon. Free links still work normally.
            </div>
        @endif
        <div class="pricing-grid">
            <article class="plan-card">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <h2>{{ $tiers['free']['name'] }}</h2>
                    <span class="plan-recommended">Ad-supported</span>
                </div>
                <p class="plan-description">{{ $tiers['free']['description'] }}</p>
                <div class="plan-price">$0 <small>forever</small></div>
                <p class="plan-billing">No subscription. No card. Ads help keep basic shortening free.</p>
                <a class="ui-btn ui-btn-secondary w-100" href="{{ auth()->check() ? route('dashboard') : route('register') }}">{{ auth()->check() ? 'Open dashboard' : 'Start for free' }}</a>
                <ul class="ui-checklist">
                    @foreach($tiers['free']['features'] as $feature)
                        <li><i class="fas fa-check" aria-hidden="true"></i><span>{{ $feature }}</span></li>
                    @endforeach
                </ul>
            </article>

            @foreach($paidOptions as $optionInterval => $option)
                @php
                    $offer = $offerStatus[$optionInterval] ?? ['known' => false, 'checkout_available' => false, 'sold_out' => false];
                    $providerReady = (bool) data_get($checkoutAvailability ?? [], "pro.$optionInterval", false);
                    $available = $providerReady && $offer['checkout_available'];
                @endphp
                <article class="plan-card {{ $option['class'] }}">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <h2>{{ $option['name'] }}</h2>
                        <span class="plan-recommended">{{ $option['badge'] }}</span>
                    </div>
                    <p class="plan-description">{{ $pro['description'] }}</p>
                    <div class="plan-price">${{ $option['price'] }} <small>{{ $option['suffix'] }}</small></div>
                    <p class="plan-billing">{{ $option['billing'] }}</p>
                    @include('components.founding-offer-meter', ['offer' => $offer])
                    @if($isPaid)
                        <a class="ui-btn {{ $currentPlan === 'pro' ? 'ui-btn-primary' : 'ui-btn-secondary' }} w-100" href="{{ route('billing.manage') }}">{{ $currentPlan === 'pro' ? 'Manage your Pro plan' : 'View billing' }}</a>
                    @elseif($offer['sold_out'])
                        <button class="ui-btn w-100" type="button" disabled>Founding offer filled</button>
                        <p class="small ui-muted mt-2 mb-0">Pricing will be revised. Free remains available.</p>
                    @elseif($offer['known'] && !$offer['checkout_available'])
                        <button class="ui-btn w-100" type="button" disabled>Check back for an opening</button>
                        <p class="small ui-muted mt-2 mb-0">Remaining spots are held in active checkouts, not counted as purchases.</p>
                    @elseif(!$available)
                        <button class="ui-btn w-100" type="button" disabled>Coming soon</button>
                        <p class="small ui-muted mt-2 mb-0">Paid checkout is temporarily unavailable. Please try again later.</p>
                    @elseif(auth()->check())
                        <form method="POST" action="{{ route('billing.checkout') }}">
                            @csrf
                            <input type="hidden" name="plan" value="pro">
                            <input type="hidden" name="interval" value="{{ $optionInterval }}">
                            <button class="ui-btn {{ $optionInterval === 'lifetime' ? 'ui-btn-primary' : 'ui-btn-secondary' }} w-100" type="submit">{{ $option['button'] }} <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                        </form>
                    @else
                        <a class="ui-btn {{ $optionInterval === 'lifetime' ? 'ui-btn-primary' : 'ui-btn-secondary' }} w-100" href="{{ route('login', ['redirect' => route('pricing')]) }}">{{ $option['button'] }}</a>
                    @endif
                    @if($available && !$isPaid)
                        <p class="founder-checkout-note">Your founding spot is secured after successful payment. Checkout sessions hold a spot temporarily.</p>
                    @endif
                    <ul class="ui-checklist">
                        @foreach($pro['features'] as $feature)
                            <li><i class="fas fa-check" aria-hidden="true"></i><span>{{ $feature }}</span></li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
        <p class="text-center ui-muted small mt-4 mb-0">Founding prices are limited to the first 100 confirmed monthly customers and first 50 confirmed lifetime customers. Pricing will be revised when each offer fills; no future price has been announced.<br>Prices shown in USD before applicable taxes. Checkout shows the final total before payment.<br>Eligible customers in India can select INR and UPI for the one-time lifetime plan. Monthly checkout currently uses USD card payments.<br>Free shortening has no monthly manual-link quota. Fair-use rate limits protect every plan.</p>
    </div>
</section>

<section class="ui-section ui-section-white" aria-labelledby="value-heading">
    <div class="container">
        <div class="row align-items-end g-4 mb-4">
            <div class="col-lg-7">
                <p class="ui-eyebrow">Paid should feel worth it</p>
                <h2 id="value-heading">Pro removes friction from every serious link.</h2>
            </div>
            <div class="col-lg-5"><p class="ui-muted mb-0">For less than most short-link tools, Pro combines the controls creators, small businesses and developers usually need first.</p></div>
        </div>
        <div class="row g-4">
            <div class="col-md-4"><article class="ui-card"><span class="ui-icon"><i class="fas fa-pen" aria-hidden="true"></i></span><h3>Fix links after sharing</h3><p>Change destinations without changing the short URL or replacing a QR code.</p></article></div>
            <div class="col-md-4"><article class="ui-card"><span class="ui-icon"><i class="fas fa-chart-line" aria-hidden="true"></i></span><h3>Keep useful analytics</h3><p>Use campaign labels, UTM links, CSV exports and a 730-day reporting window.</p></article></div>
            <div class="col-md-4"><article class="ui-card"><span class="ui-icon"><i class="fas fa-layer-group" aria-hidden="true"></i></span><h3>Move faster</h3><p>Create up to 100 links at once and connect your workflow with scoped API keys.</p></article></div>
        </div>
    </div>
</section>

<section class="ui-section" aria-labelledby="compare-heading">
    <div class="container">
        <p class="ui-eyebrow">The details, side by side</p>
        <h2 id="compare-heading" class="mb-4">Free for basics. Pro for serious use.</h2>
        <div class="ui-card p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="plan-comparison">
                    <caption class="px-4">Analytics windows apply to data collected by TinyUrls. An upgrade cannot recreate clicks that were never recorded.</caption>
                    <thead><tr><th scope="col">Included</th><th scope="col">Free</th><th scope="col">Pro</th></tr></thead>
                    <tbody>
                        <tr><th scope="row">Manual short links &amp; custom aliases</th><td>Unlimited*</td><td>Unlimited*</td></tr>
                        <tr><th scope="row">QR code generator</th><td>Included</td><td>Included</td></tr>
                        <tr><th scope="row">Ads while signed in</th><td>Included</td><td>No ads</td></tr>
                        <tr><th scope="row">Analytics window</th><td>{{ config('plans.tiers.free.analytics_days') }} days</td><td>{{ $pro['analytics_days'] }} days</td></tr>
                        @foreach([
                            ['link_controls', 'Edit destinations, passwords and expiry'],
                            ['utm_builder', 'UTM builder'],
                            ['csv_export', 'CSV analytics exports'],
                            ['campaigns', 'Campaign tags'],
                            ['bulk_links', 'Bulk link creation'],
                            ['api_access', 'API access'],
                        ] as [$feature, $label])
                            <tr>
                                <th scope="row">{{ $label }}</th>
                                <td>-</td>
                                <td>{{ $feature === 'bulk_links' ? $pro['bulk_limit'] . ' per batch' : ($feature === 'api_access' ? number_format($pro['api_monthly_limit']) . ' creates / month' : 'Included') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <p class="small ui-muted mt-3">* No monthly quota for normal manual shortening. API creation has its own monthly allowance.</p>
    </div>
</section>

<section class="ui-section ui-section-white">
    <div class="container" style="max-width:900px">
        <p class="ui-eyebrow">Before you choose</p>
        <h2 class="mb-4">Good questions. Clear answers.</h2>
        <details class="ui-faq"><summary>Can I keep using TinyUrls for free?</summary><p>Yes. Free includes basic shortening, custom aliases, QR codes and a 30-day analytics window. Free pages are ad-supported and have fair-use limits.</p></details>
        <details class="ui-faq"><summary>What is included in the $10 lifetime option?</summary><p>The founding lifetime offer gives the same Pro features as monthly on this account for a one-time payment. It is limited to the first 50 confirmed lifetime customers, does not renew, and will be revised after those spots fill.</p></details>
        <details class="ui-faq"><summary>What happens when founding spots are filled?</summary><p>We will revise pricing after the first 100 monthly or 50 lifetime purchases, respectively. We have not set a future price. Existing paid access and billing terms remain as shown in each customer’s checkout and billing portal.</p></details>
        <details class="ui-faq"><summary>What happens when I cancel monthly Pro?</summary><p>Paid access continues through the confirmed paid period, then your account returns to Free. Your links are not deleted. Existing passwords and expiry dates still apply; new paid edits and tools require Pro.</p></details>
        <details class="ui-faq"><summary>Where does ad-free apply?</summary><p>TinyUrls pages are ad-free while you are signed in with an active Pro plan. Visitors to your shared links do not inherit your plan, and destination websites are outside TinyUrls.</p></details>
        <details class="ui-faq"><summary>How do payments and refunds work?</summary><p>Dodo Payments handles checkout, payment details and receipts. For refund requests, see our <a href="{{ route('refunds') }}">cancellation and refund information</a>; your applicable consumer rights are unaffected.</p></details>
        <p class="small ui-muted mt-4">Still deciding? <a href="{{ route('contact') }}">Talk to us</a>. Paid access is subject to our <a href="{{ route('terms') }}">terms of service</a>.</p>
    </div>
</section>
@endsection
