@extends('layouts.master')
@section('title', 'Check your subscription status — TinyUrls')
@section('robots', 'noindex, nofollow')

@section('content')
<section class="ui-hero text-center">
    <div class="container">
        <span class="ui-kicker"><i class="fas fa-clock" aria-hidden="true"></i> Checkout return</span>
        <h1>Let's check your subscription.</h1>
        <p class="ui-lead mx-auto">Returning from checkout doesn't confirm a payment. Your billing page shows the latest confirmed status.</p>
    </div>
</section>
<section class="ui-overlap">
    <div class="container" style="max-width:720px">
        <div class="ui-card text-center p-md-5">
            <span class="ui-icon"><i class="fas fa-credit-card" aria-hidden="true"></i></span>
            @if(auth()->user()->isPro())
                <h2>Your paid features are available.</h2>
                <p>Thanks for choosing TinyUrls. Your account has an active paid plan; you can start using your included tools now.</p>
                <a class="ui-btn ui-btn-primary mt-2" href="{{ route('dashboard') }}">Open dashboard <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            @else
                <h2>Waiting for confirmation</h2>
                <p>If you completed payment, your plan and founding spot update after the payment provider confirms the purchase. This may take a moment. You can keep using your Free account while you wait.</p>
                <a class="ui-btn ui-btn-primary mt-2" href="{{ route('billing.manage') }}">Check billing status <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                <p class="small mt-4 mb-0">Payment incomplete? <a href="{{ route('pricing') }}">Return to plans</a>. If you were charged and your plan has not updated, <a href="{{ route('contact') }}">contact support</a> before paying again.</p>
            @endif
        </div>
    </div>
</section>
@endsection
