@extends('layouts.workspace', ['suppressAds' => true])
@php
    $user = auth()->user();
    $tier = config('plans.tiers.' . $user->plan(), config('plans.tiers.free'));
    $paid = $user->isPro();
    $labels = ['active' => 'Active', 'on_hold' => 'Payment needs attention', 'cancelled' => 'Cancelled', 'expired' => 'Expired', 'failed' => 'Payment failed', 'pending' => 'Waiting for confirmation'];
    $lifetime = $subscription?->billing_interval === 'lifetime';
    $manual = $subscription?->provider === 'manual';
@endphp
@section('title', 'Plan and billing | TinyUrls')
@section('heading', 'Plan and billing')
@section('content')
<div class="split" style="grid-template-columns:repeat(auto-fit,minmax(min(100%,400px),1fr))">
    <section class="panel">
        <div class="panel-head"><h2>{{ $tier['name'] }} plan</h2><span class="badge {{ $paid ? 'good' : '' }}">{{ $paid ? 'Pro tools on' : 'Free' }}</span></div>
        <div class="panel-body stack" style="--gap:18px">
            @if($subscription)
                <dl class="detail-grid">
                    <div><dt>Status</dt><dd>{{ $labels[$subscription->status] ?? ucfirst(str_replace('_', ' ', $subscription->status)) }}</dd></div>
                    <div><dt>Type</dt><dd>{{ $manual ? ($lifetime ? 'Complimentary lifetime Pro' : 'Complimentary test access') : ($lifetime ? 'Lifetime, paid once' : ($subscription->billing_interval ? ucfirst($subscription->billing_interval) : 'See billing portal')) }}</dd></div>
                    <div><dt>{{ $lifetime ? 'Access' : ($subscription->cancel_at_period_end || $subscription->status === 'cancelled' || $manual ? 'Ends on' : 'Renews on') }}</dt><dd>{{ $lifetime ? 'For the life of this account' : ($subscription->current_period_ends_at?->format('j M Y') ?? 'Waiting for confirmation') }}</dd></div>
                </dl>
                @if($subscription->cancel_at_period_end && $paid)<x-notice>Renewal is off. Pro stays on until the date above.</x-notice>
                @elseif(in_array($subscription->status, ['on_hold', 'failed'], true))<x-notice tone="warn">Your payment needs attention. Open the billing portal to check your payment method.</x-notice>
                @elseif(!$paid)<x-notice>You have Free access now and your links are safe. If you just paid, refresh the status below.</x-notice>@endif
            @else<p class="muted">You have not bought a plan. Free includes short links, QR codes and 30 days of analytics.</p>@endif
            <div class="row">
                @if($portalAvailable ?? false)<form method="POST" action="{{ route('billing.portal') }}">@csrf<button type="submit" class="btn" data-busy="Opening…"><span>Open billing portal</span></button></form>@endif
                @if($refreshAvailable ?? false)<form method="POST" action="{{ route('billing.refresh') }}">@csrf<button type="submit" class="btn quiet">Refresh payment status</button></form>@endif
                <a class="btn {{ $paid ? 'quiet' : 'iris' }}" href="{{ route('pricing') }}">{{ $paid ? 'Compare plans' : 'See Pro' }}</a>
            </div>
        </div>
        <p class="panel-foot">Cancelling never deletes your links. <a href="{{ route('refunds') }}">Cancellations and refunds</a></p>
    </section>
    <section class="panel"><div class="panel-head"><h2>What you have</h2></div><div class="panel-body"><ul class="ticks">@foreach($tier['features'] as $feature)<li><x-icon name="check"/><span>{{ $feature }}</span></li>@endforeach</ul></div><p class="panel-foot">Charged but still on Free? <a href="{{ route('contact') }}">Contact us</a> before paying again.</p></section>
</div>
@endsection
