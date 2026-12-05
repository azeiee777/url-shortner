@extends('layouts.master')
@section('title', 'Cancellations & refunds — TinyUrls')
@section('meta_description', 'Learn how to cancel a TinyUrls subscription, understand paid access after cancellation, and contact Zehn Technology about refunds or billing problems.')
@section('content')
<section class="ui-hero"><div class="container"><span class="ui-kicker">Billing help</span><h1>Your plan. Your choice.</h1><p class="ui-lead mb-0">How to cancel renewal, get help with a payment, or request a refund.</p></div></section>
<section class="ui-section"><div class="container"><div class="row g-4">
    <div class="col-lg-8"><article class="ui-card ui-prose">
        <h2>Cancel future renewal</h2><p>Sign in, open <a href="{{ route('billing.manage') }}">Billing &amp; plan</a>, and use the secure billing portal to cancel monthly Pro renewal. Paid access continues through the confirmed paid-through date shown in your account, then your account returns to Free. Lifetime Pro is a one-time purchase and does not renew. Failed, refunded or reversed payments can affect access earlier.</p>
        <h2>Your links stay yours</h2><p>Cancelling does not delete your links or account. Existing passwords and expiry dates still apply, and you can remove those restrictions without resubscribing. Free accounts have ads and the Free reporting window.</p>
        <h2>Request a refund or report a billing problem</h2><p>Email <a href="mailto:{{ config('brand.support_email') }}?subject=TinyUrls%20billing%20help">{{ config('brand.support_email') }}</a> from your account email. Include your payment or subscription reference, the charge date, and what went wrong. Do not send full card details. We review requests with the payment provider; submitting a request is not an automatic refund approval.</p>
        <h2>What happens next</h2><p>We will explain the outcome and any effect on paid access. Approved refunds return through the payment provider; the time to appear depends on the payment method and financial institution. Cancellation alone does not refund prior charges. Any mandatory refund or cancellation rights under applicable law remain unaffected.</p>
    </article></div>
    <div class="col-lg-4"><aside class="ui-card h-auto"><span class="ui-icon"><i class="fas fa-credit-card" aria-hidden="true"></i></span><h2>One place for billing.</h2><p>Review your Pro access and open the provider portal for billing details, invoices and available management options.</p><a href="{{ route('billing.manage') }}" class="ui-btn ui-btn-primary w-100 mt-3">Open billing</a><p class="small mt-3">Need help signing in? <a href="{{ route('password.request') }}">Reset your password</a>.</p></aside></div>
</div></div></section>
@endsection
