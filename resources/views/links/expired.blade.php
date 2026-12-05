@extends('layouts.master', ['suppressAds' => true])
@section('title', 'This link has expired — TinyUrls')
@section('robots', 'noindex, nofollow')
@section('styles')
@include('dashboard.partials.link-tools-style')
@endsection
@section('content')
<section class="tools-page"><div class="container"><div class="tools-wrap" style="max-width:540px;padding-top:28px">
    <div class="tools-hero text-center"><span class="tools-eyebrow"><i class="fas fa-hourglass-end me-2" aria-hidden="true"></i> Link expired</span><h1>This link has reached its end.</h1><p>The owner set an expiry for this link. Ask them for an updated link or to extend its availability.</p></div>
    <div class="tools-panel text-center"><p class="tools-description">The destination is no longer available through this short link.</p><a class="btn-brand" href="{{ route('home') }}">Go to TinyUrls <i class="fas fa-arrow-right" aria-hidden="true"></i></a></div>
</div></div></section>
@endsection
