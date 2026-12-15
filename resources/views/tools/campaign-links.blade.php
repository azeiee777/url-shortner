@extends('layouts.master')
@section('title', 'Campaign Links for Instagram, WhatsApp and Print | TinyUrls')
@section('meta_description', 'Give every post, message and poster its own short link, then compare clicks to see which placement works. Free to start.')
@section('content')
<div class="container">
    <div class="page-intro"><x-breadcrumbs :trail="['Home' => route('home'), 'Free tools' => route('tools.index'), 'Campaign links' => null]"/><h1>One page, a different link for every placement</h1><p>Send the same page out as <code>/diwali-bio</code>, <code>/diwali-story</code> and <code>/diwali-poster</code>. The click counts tell you where to spend next time.</p></div>
    <div class="designer">
        <div class="frame"><div class="card stack" style="--gap:18px"><h2 style="font-size:1.4rem">Create a free short link</h2><x-flash/>
            @if(session('shortened'))<div class="row between"><a class="mono break" href="{{ session('shortened') }}" target="_blank" rel="noopener">{{ session('shortened') }}</a><button type="button" class="btn sm" data-copy="{{ session('shortened') }}"><x-icon name="copy"/> <span data-copy-label>Copy</span></button></div>@endif
            @auth
            <form method="POST" action="{{ route('shorten') }}" class="stack" style="--gap:18px">@csrf
                <x-field name="url" id="campaign-url" type="url" label="Web address" placeholder="https://your-shop.com/diwali" maxlength="2048" required/>
                <div class="field"><label for="campaign-alias">Name for this placement</label><div class="input-group"><span class="prefix">/</span><input class="input" id="campaign-alias" name="customLink" value="{{ old('customLink') }}" placeholder="diwali-story" minlength="3" maxlength="80" pattern="[a-zA-Z0-9_\-]+"></div>@error('alias')<p class="error"><x-icon name="circle-alert"/> {{ $message }}</p>@enderror</div>
                <button class="btn iris lg" type="submit" data-busy="Shortening…"><span>Shorten link</span></button>
            </form>
            @else
            <form method="POST" action="{{ route('start') }}" class="stack" style="--gap:18px">@csrf<x-field name="url" id="campaign-url" type="url" label="Web address" placeholder="https://your-shop.com/diwali" maxlength="2048" required/><button class="btn iris lg" type="submit">Shorten link</button><p class="hint">Names such as /diwali-story need a <a href="{{ route('register') }}">free account</a>.</p></form>
            @endauth
        </div></div>
        <article class="prose"><h2 style="margin-top:0">Plan it in four steps</h2><ol><li>Open the page on a phone and check that it loads quickly.</li><li>List every place the link will appear.</li><li>Make one link per place, named after the place.</li><li>After a week, compare clicks in your workspace.</li></ol><p>Clicks are not the same as people or sales. To follow visits through to a purchase, add tags with the <a href="{{ route('tools.utm-builder') }}">UTM builder</a> before you shorten.</p></article>
    </div>
</div>
<section class="section"><div class="container"><div class="section-head"><h2>What Pro adds for campaigns</h2></div><div class="tiles"><div class="tile"><x-sticker icon="tag" tone="marigold"/><h3>Campaign labels</h3><p>Group links and see a whole campaign in one report.</p></div><div class="tile"><x-sticker icon="layers"/><h3>Bulk creation</h3><p>Shorten up to 100 addresses at once.</p></div><div class="tile"><x-sticker icon="pencil" tone="coral"/><h3>Edit after printing</h3><p>Change where a link goes without reprinting its QR code.</p></div><a class="tile" href="{{ route('pricing') }}"><x-sticker icon="sparkles" tone="mint"/><h3>Compare plans</h3><p>From ${{ config('plans.tiers.pro.monthly') }} a month.</p></a></div></div></section>
<section class="section white"><div class="container"><div class="section-head"><h2>More free tools</h2></div>@include('partials.tool-tiles')</div></section>
@endsection
