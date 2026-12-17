@extends('layouts.workspace', ['suppressAds' => true])
@php($paid = auth()->user()->isPro())
@section('title', 'Payment status | TinyUrls')
@section('heading', $paid ? 'Pro is on' : 'Waiting for your payment to be confirmed')
@section('content')
<section class="panel" style="max-width:620px"><div class="panel-body stack">
    @if($paid)<p>Thank you. Every Pro tool is ready to use.</p><div><a class="btn iris" href="{{ route('dashboard') }}">Open your links</a></div>
    @else<p>This usually takes less than a minute. Your plan changes as soon as the payment provider confirms it, and you can keep using Free until then.</p><div class="row"><a class="btn" href="{{ route('billing.manage') }}">Check status</a><a class="btn quiet" href="{{ route('pricing') }}">Back to plans</a></div><p class="hint">Charged, but still on Free after a few minutes? <a href="{{ route('contact') }}">Contact support</a> before paying again.</p>@endif
</div></section>
@endsection
