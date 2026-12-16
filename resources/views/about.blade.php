@extends('layouts.master')
@section('title', 'About TinyUrls, a Link Shortener from Noida, India')
@section('meta_description', 'TinyUrls is a free URL shortener by Zehn Technology in Noida, India. Learn why every link shows a preview and how we deal with scams.')
@section('content')
<x-page-hero tone="mint" :who="['shield', 'link']" title="A short link should not be a blind one" lead="TinyUrls is made by {{ config('brand.company') }} in Noida, India. We build link tools for shops, creators and teams who want people to feel safe clicking."/>
<x-room tone="white" title="How we work" lead="What you can expect from every link, and from us.">
    <div class="bento facts-grid">
        <article class="wide tone-mint fact"><x-buddy who="shield"/><h3>Why we show a preview</h3><p>Short links hide where they go. That is handy for a poster and just as handy for someone pretending to be your bank. So every TinyUrls link opens a page with the real website name and full address, and you decide whether to continue. There is no countdown and no advert on it.</p></article>
        <article class="tone-iris fact"><x-buddy who="link"/><h3>What we do about scams</h3><p>You need a confirmed email address to create links. New links are checked against known threats and for signs of impersonation. Suspicious ones are sent to a person for review, and anyone can <a href="{{ route('report') }}">report a link</a>. No check catches everything, so please only open links you trust.</p></article>
        <article class="tone-marigold fact"><x-buddy who="qr"/><h3>How we look after your details</h3><p>Your name and email address are stored encrypted, and passwords are stored only as one-way hashes. The IP addresses we keep to investigate abuse are encrypted too. Our <a href="{{ route('privacy') }}">privacy policy</a> has the specifics.</p></article>
        <article class="wide tone-coral fact"><x-buddy who="chart"/><h3>How we make money</h3><p>Free accounts see ads. Pro costs ${{ config('plans.tiers.pro.monthly') }} a month or ${{ config('plans.tiers.pro.lifetime') }} once while founding places last. It removes ads and adds tools such as changing where a link goes after you have shared it. <a href="{{ route('pricing') }}">See what each plan includes</a>.</p></article>
    </div>
</x-room>
<x-room tone="marigold" who="share" title="Where to find us"><p class="address">{{ config('brand.company') }}, {{ config('brand.street') }}, {{ config('brand.city') }}, {{ config('brand.region') }}, India. Email <a href="mailto:{{ config('brand.support_email') }}">{{ config('brand.support_email') }}</a>.</p></x-room>
<x-room tone="paper" title="Try the tools" lead="All free, and they open straight away.">@include('partials.tool-tiles')</x-room>
<x-finale/>
@endsection
