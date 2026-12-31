@extends('layouts.master', ['suppressAds' => true])
@section('title', 'Cancellations and Refunds | TinyUrls')
@section('meta_description', 'How to cancel TinyUrls Pro, what happens to your links afterwards, and how to ask for a refund.')
@section('content')
<x-page-hero class="article" tone="marigold" who="shield" title="Cancellations and refunds" lead="How to stop renewal, what happens to your links, and how to ask for money back."/>
<div class="sheet"><div class="reading solo"><article class="prose">
    <h2>Cancel renewal</h2><p>Sign in, open <a href="{{ route('billing.manage') }}">Plan and billing</a>, and use the billing portal to switch off monthly renewal. Pro stays on until the paid-through date shown in your account, then your account becomes Free. Lifetime Pro is bought once and does not renew. Failed, refunded or reversed payments can end access earlier.</p>
    <h2>Your links</h2><p>Cancelling does not delete your links or account. Passwords and end dates you set still apply, and you can remove them without paying again. Free accounts have ads and a 30-day analytics window.</p>
    <h2>Ask for a refund</h2><p>Email <a href="mailto:{{ config('brand.support_email') }}?subject=TinyUrls%20billing%20help">{{ config('brand.support_email') }}</a> from your account address. Include the payment or subscription reference, the date of the charge and what went wrong. Do not send card details. We review each request with the payment provider, so sending one is not an automatic approval.</p>
    <h2>What happens next</h2><p>We will tell you the outcome and whether it changes your access. Approved refunds go back through the payment provider, and the time they take depends on your payment method and bank. Cancelling on its own does not refund earlier charges. Any rights you have under the law are unaffected.</p>
</article></div></div>
@endsection
