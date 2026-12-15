@extends('layouts.master')
@section('title', 'About TinyUrls, a Link Shortener from Noida, India')
@section('meta_description', 'TinyUrls is a free URL shortener by Zehn Technology in Noida, India. Learn why every link shows a preview and how we deal with scams.')
@section('content')
<div class="container">
    <div class="page-intro"><h1>A short link should not be a blind one</h1><p>TinyUrls is made by {{ config('brand.company') }} in Noida, India. We build link tools for shops, creators and teams who want people to feel safe clicking.</p></div>
    <div class="reading" style="grid-template-columns:minmax(0,1fr)"><article class="prose">
        <h2>Why we show a preview</h2>
        <p>Short links hide where they go. That is handy for a poster and just as handy for someone pretending to be your bank. So every TinyUrls link opens a page with the real website name and full address, and you decide whether to continue. There is no countdown and no advert on it.</p>
        <h2>What we do about scams</h2>
        <p>You need a confirmed email address to create links. New links are checked against known threats and for signs of impersonation. Suspicious ones are sent to a person for review, and anyone can <a href="{{ route('report') }}">report a link</a>. No check catches everything, so please only open links you trust.</p>
        <h2>How we look after your details</h2>
        <p>Your name and email address are stored encrypted, and passwords are stored only as one-way hashes. The IP addresses we keep to investigate abuse are encrypted too. Our <a href="{{ route('privacy') }}">privacy policy</a> has the specifics.</p>
        <h2>How we make money</h2>
        <p>Free accounts see ads. Pro costs ${{ config('plans.tiers.pro.monthly') }} a month or ${{ config('plans.tiers.pro.lifetime') }} once while founding places last. It removes ads and adds tools such as changing where a link goes after you have shared it. <a href="{{ route('pricing') }}">See what each plan includes</a>.</p>
        <h2>Where to find us</h2>
        <p>{{ config('brand.company') }}, {{ config('brand.street') }}, {{ config('brand.city') }}, {{ config('brand.region') }}, India. Email <a href="mailto:{{ config('brand.support_email') }}">{{ config('brand.support_email') }}</a>.</p>
    </article></div>
</div>
<section class="section white"><div class="container"><div class="section-head"><h2>Try the tools</h2></div>@include('partials.tool-tiles')</div></section>
@endsection
