@extends('layouts.master')
@section('title', 'Simple, affordable pricing — TinyUrls')
@section('meta_description', 'Free link shortening forever. Creator adds editable links, passwords and analytics. Growth adds bulk creation, campaigns and API access.')

@section('content')
@php
    $interval = request('interval') === 'yearly' ? 'yearly' : 'monthly';
    $tiers = collect(config('plans.tiers'))->only(['free', 'creator', 'growth']);
    $currentPlan = auth()->user()?->plan() ?? 'free';
    $isPaid = auth()->user()?->isPro() ?? false;
@endphp
<section class="ui-hero text-center">
    <div class="container">
        <span class="ui-kicker"><i class="fas fa-layer-group" aria-hidden="true"></i> Small links. Fair prices.</span>
        <h1>Start free.<br><span class="text-aurora">Grow on your terms.</span></h1>
        <p class="ui-lead mx-auto mb-4">Share your first link for free. When your links become part of your work, get the control and insight to make them work harder.</p>
        <nav class="billing-toggle" aria-label="Billing frequency">
            <a href="{{ route('pricing', ['interval' => 'monthly']) }}" aria-current="{{ $interval === 'monthly' ? 'true' : 'false' }}">Monthly</a>
            <a href="{{ route('pricing', ['interval' => 'yearly']) }}" aria-current="{{ $interval === 'yearly' ? 'true' : 'false' }}">Yearly <span>Save up to {{ round((1 - config('plans.tiers.creator.yearly') / (config('plans.tiers.creator.monthly') * 12)) * 100) }}%</span></a>
        </nav>
        <p class="small mt-3 mb-0">USD pricing · No card needed for Free</p>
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
        <div class="pricing-grid">
            @foreach($tiers as $key => $tier)
                @php
                    $isFree = $key === 'free';
                    $available = (bool) data_get($checkoutAvailability ?? [], "$key.$interval", false);
                    $price = $isFree ? 0 : ($interval === 'yearly' ? $tier['yearly'] / 12 : $tier['monthly']);
                @endphp
                <article class="plan-card {{ $key === 'creator' ? 'plan-card-featured' : '' }}">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <h2>{{ $tier['name'] }}</h2>
                        @if($key === 'creator')<span class="plan-recommended">For everyday work</span>@endif
                    </div>
                    <p class="plan-description">{{ $tier['description'] }}</p>
                    <div class="plan-price">${{ $interval === 'yearly' && !$isFree ? number_format($price, 2) : number_format($price, 0) }} <small>{{ $isFree ? 'forever' : '/ month' }}</small></div>
                    <p class="plan-billing">
                        @if($isFree)
                            No subscription. No card.
                        @elseif($interval === 'yearly')
                            ${{ $tier['yearly'] }} billed yearly. Save ${{ ($tier['monthly'] * 12) - $tier['yearly'] }} a year.
                        @else
                            ${{ $tier['monthly'] }} billed monthly. Cancel renewal anytime.
                        @endif
                    </p>
                    @if($isFree)
                        <a class="ui-btn ui-btn-secondary w-100" href="{{ auth()->check() ? route('dashboard') : route('register') }}">{{ auth()->check() ? 'Open dashboard' : 'Start for free' }}</a>
                    @elseif($isPaid)
                        <a class="ui-btn {{ $currentPlan === $key ? 'ui-btn-primary' : 'ui-btn-secondary' }} w-100" href="{{ route('billing.manage') }}">{{ $currentPlan === $key ? 'Manage your plan' : 'View plan options' }}</a>
                    @elseif(!$available)
                        <button class="ui-btn w-100" type="button" disabled>Checkout coming soon</button>
                    @elseif(auth()->check())
                        <form method="POST" action="{{ route('billing.checkout') }}">
                            @csrf
                            <input type="hidden" name="plan" value="{{ $key }}">
                            <input type="hidden" name="interval" value="{{ $interval }}">
                            <button class="ui-btn {{ $key === 'creator' ? 'ui-btn-primary' : 'ui-btn-secondary' }} w-100" type="submit">Choose {{ $tier['name'] }} <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                        </form>
                    @else
                        <a class="ui-btn {{ $key === 'creator' ? 'ui-btn-primary' : 'ui-btn-secondary' }} w-100" href="{{ route('login', ['redirect' => route('pricing', ['interval' => $interval])]) }}">Sign in to choose {{ $tier['name'] }}</a>
                    @endif
                    <ul class="ui-checklist">
                        @foreach($tier['features'] as $feature)
                            <li><i class="fas fa-check" aria-hidden="true"></i><span>{{ $feature }}</span></li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
        <p class="text-center ui-muted small mt-4 mb-0">Prices shown in USD before applicable taxes. Checkout shows your final total and renewal schedule.<br>Free shortening has no monthly link quota. Fair-use rate limits apply to every plan.</p>
    </div>
</section>

<section class="ui-section ui-section-white" aria-labelledby="value-heading">
    <div class="container">
        <div class="row align-items-end g-4 mb-4">
            <div class="col-lg-7">
                <p class="ui-eyebrow">A useful upgrade, every day</p>
                <h2 id="value-heading">Spend less time managing links.<br>Get more from every campaign.</h2>
            </div>
            <div class="col-lg-5"><p class="ui-muted mb-0">Every paid plan removes ads while you're signed in. The rest is about practical tools you can use from day one.</p></div>
        </div>
        <div class="row g-4">
            <div class="col-md-4"><article class="ui-card"><span class="ui-icon"><i class="fas fa-pen" aria-hidden="true"></i></span><h3>Fix a link after you share it</h3><p>Change its destination without changing the short URL or reprinting its QR code. Creator and Growth keep you in control.</p></article></div>
            <div class="col-md-4"><article class="ui-card"><span class="ui-icon"><i class="fas fa-chart-line" aria-hidden="true"></i></span><h3>See what brings people back</h3><p>Build UTM links, follow click trends, and download CSV reports. Creator opens a 365-day analytics window; Growth opens 730 days.</p></article></div>
            <div class="col-md-4"><article class="ui-card"><span class="ui-icon"><i class="fas fa-layer-group" aria-hidden="true"></i></span><h3>Launch more with less repetition</h3><p>Growth adds campaign tags, bulk creation of up to 100 links per batch, and API access for your own integrations.</p></article></div>
        </div>
    </div>
</section>

<section class="ui-section" aria-labelledby="compare-heading">
    <div class="container">
        <p class="ui-eyebrow">The details, side by side</p>
        <h2 id="compare-heading" class="mb-4">Choose what your work needs.</h2>
        <div class="ui-card p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="plan-comparison">
                    <caption class="px-4">Analytics windows apply to data collected by TinyUrls. An upgrade cannot recreate clicks that were never recorded.</caption>
                    <thead><tr><th scope="col">Included</th>@foreach($tiers as $tier)<th scope="col">{{ $tier['name'] }}</th>@endforeach</tr></thead>
                    <tbody>
                        <tr><th scope="row">Short links &amp; custom aliases</th><td>Unlimited*</td><td>Unlimited*</td><td>Unlimited*</td></tr>
                        <tr><th scope="row">QR code generator</th><td>Included</td><td>Included</td><td>Included</td></tr>
                        <tr><th scope="row">Analytics window</th>@foreach($tiers as $tier)<td>{{ $tier['analytics_days'] }} days</td>@endforeach</tr>
                        @foreach([
                            ['ad_free', 'Ad-free while signed in'],
                            ['link_controls', 'Edit link destinations'],
                            ['link_controls', 'Password protection'],
                            ['link_controls', 'Scheduled link expiry'],
                            ['utm_builder', 'UTM builder'],
                            ['csv_export', 'CSV analytics exports'],
                            ['campaigns', 'Campaign tags'],
                            ['bulk_links', 'Bulk link creation'],
                            ['api_access', 'API access'],
                        ] as [$feature, $label])
                            <tr>
                                <th scope="row">{{ $label }}</th>
                                @foreach($tiers as $tier)
                                    <td>{{ data_get($tier, "entitlements.$feature", false) ? ($feature === 'bulk_links' ? $tier['bulk_limit'] . ' per batch' : ($feature === 'api_access' ? number_format($tier['api_monthly_limit']) . ' creates / month' : 'Included')) : '—' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <p class="small ui-muted mt-3">* No monthly quota for normal manual shortening. Request limits protect the service from abuse. Growth API requests are also rate limited.</p>
    </div>
</section>

<section class="ui-section ui-section-white">
    <div class="container" style="max-width:900px">
        <p class="ui-eyebrow">Before you choose</p>
        <h2 class="mb-4">Good questions. Clear answers.</h2>
        <details class="ui-faq"><summary>Can I keep using TinyUrls for free?</summary><p>Yes. The Free plan includes basic shortening, custom aliases, QR codes, and a 30-day analytics window for your account's links. There is no trial countdown and no card required.</p></details>
        <details class="ui-faq"><summary>What happens when I cancel?</summary><p>You can cancel renewal from your billing portal. Paid access continues through the confirmed paid period, then your account returns to Free. Your links are not deleted. Existing passwords and expiry dates still apply; new paid edits and tools require an active subscription.</p></details>
        <details class="ui-faq"><summary>Where does ad-free apply?</summary><p>All TinyUrls pages are ad-free while you are signed in with an active paid plan. People visiting a shared link do not inherit your account's plan. Ad-free does not control advertising on destination websites.</p></details>
        <details class="ui-faq"><summary>How do payments and refunds work?</summary><p>Dodo Payments handles checkout, recurring billing, payment details, and receipts. Choose monthly or yearly billing before checkout. For refund requests, see our <a href="{{ route('refunds') }}">cancellation and refund information</a>; your applicable consumer rights are unaffected.</p></details>
        <details class="ui-faq"><summary>Does Growth include a team or a custom domain?</summary><p>Growth is for one account with campaign, bulk, and API tools. Shared workspaces, seats, and custom-domain hosting are not currently included in any plan.</p></details>
        <p class="small ui-muted mt-4">Still deciding? <a href="{{ route('contact') }}">Talk to us</a>. Subscriptions are subject to our <a href="{{ route('terms') }}">terms of service</a>.</p>
    </div>
</section>
@endsection
