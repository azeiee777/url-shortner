@extends('layouts.master')
@section('title', 'Free URL Shortener with Custom Links and QR Codes | TinyUrls')
@section('meta_description', 'Shorten any URL free. Try it without signing up, then name your links, design QR codes, create links in bulk and use the API. Every link shows where it leads.')
@section('body_class', 'home')
@php
    $pro = config('plans.tiers.pro');
    $offer = \App\Support\LaunchOffer::current();
    $mayTry = \App\Support\ToolAccess::guestsMayTry();
    $fresh = (int) session('fresh_link');
    $trialDays = \App\Services\TrialLinks::DAYS;
    $questions = array_values(array_filter([
        ['question' => 'Is the URL shortener really free?', 'answer' => 'Yes. Short links, custom names, QR codes and 30 days of click analytics are free, with no monthly limit on links you create by hand. Free pages show ads. Pro removes them while you are signed in and adds more control.'],
        $mayTry ? ['question' => 'Can I try it without an account?', 'answer' => 'Yes. Make up to ' . \App\Services\TrialLinks::PER_DAY . ' short links a day from this page. They work for ' . $trialDays . ' days. Create a free account and you keep them for good.'] : null,
        ['question' => 'Do short links expire?', 'answer' => 'Links in an account keep working until you delete them. Pro lets you set an end date when you want one. Links that break our rules against scams and malware are switched off.'],
        ['question' => 'What do people see when they open my link?', 'answer' => 'A quick preview with the website name and the full address, then a Continue button. There is no countdown and no advert. Pro accounts can send visitors straight through to secure destinations using the API.'],
        ['question' => 'Can I create many links at once?', 'answer' => 'Yes, with Pro. Paste up to 100 addresses to shorten them together and export the results, or create 1,000 links a month from your own software with the API.'],
        ['question' => 'Can I change where a link goes after sharing it?', 'answer' => 'Yes, with Pro. The short link and any printed QR code stay the same while the destination changes.'],
        ['question' => 'How do you deal with scam links?', 'answer' => 'New links are checked for known threats and for signs of impersonation, such as a fake bank address. Suspicious ones go to a person for review and carry a warning. Anyone can report a link, and blocked links stop opening.'],
    ]));
    $workshop = [
        'bulk' => ['layers', 'Bulk creation', 'Paste 100 addresses, get 100 short links. Export the list as CSV.'],
        'api' => ['code-xml', 'API access', 'Create links from your shop, CRM or script. 1,000 a month included.'],
        'campaigns' => ['megaphone', 'Campaigns', 'Label links, tag them with UTM and see which placement wins.'],
        'protect' => ['lock', 'Passwords and end dates', 'Share a price list with clients only, or close an offer on time.'],
        'edit' => ['pencil', 'Edit after sharing', 'Fix a typo or swap the page. The link and printed QR stay the same.'],
        'history' => ['chart-line', '730 days of analytics', 'Compare this Diwali with the last one, then download the data.'],
    ];
    $jobs = [
        'link' => ['Shortens it', 'Any web address, up to 2,048 characters.'],
        'shield' => ['Checks it', 'Known threats are refused. Fake bank pages get flagged.'],
        'qr' => ['Draws the code', 'A QR code that is ready to print or post.'],
        'share' => ['Sends it out', 'WhatsApp, Telegram, email and more in one tap.'],
        'chart' => ['Counts clicks', 'By day, country, device and source.'],
    ];
@endphp
@section('content')
<div class="journey" data-journey>
    <section class="hero"><div class="container">
        <h1>The free URL shortener <span class="soft">for links people <x-sticker icon="shield-check"/> <em>trust.</em></span></h1>
        <p class="hero-lead">Turn a long address into a short one, get its QR code and count the clicks. Everyone sees where it leads before they open it.</p>

        <div class="shortener" id="your-links">
            <div class="frame"><div class="card">
                <form action="{{ route('start') }}" method="POST" id="guest-link-form" class="shortener-row">
                    @csrf
                    <div class="input-group"><x-icon name="link"/><label class="sr-only" for="guest-url">Long web address</label><input class="input" id="guest-url" type="url" name="url" value="{{ old('url') }}" placeholder="https://paste-your-long-link-here" maxlength="2048" autocomplete="off" required @error('url') aria-invalid="true" aria-describedby="guest-url-error" @enderror></div>
                    <button class="btn iris lg" type="submit" data-busy="Shortening…"><span>Shorten link</span> <x-icon name="arrow-right"/></button>
                </form>
            </div></div>
            @error('url')<p class="error" id="guest-url-error" style="margin-top:12px"><x-icon name="circle-alert"/> {{ $message }}</p>@enderror
            @if(session('success'))<div style="margin-top:14px"><x-flash/></div>@endif

            @if($recentLinks->isNotEmpty())
            <section class="recent" aria-labelledby="recent-title">
                <h2 id="recent-title">Your recent links</h2>
                <div class="link-list">@foreach($recentLinks as $link)<x-link-card :link="$link" :fresh="$link->id === $fresh"/>@endforeach</div>
                <div class="keep"><x-sticker icon="clock" tone="marigold"/><p><strong>These work for {{ $trialDays }} days.</strong> Create a free account to keep them for good, see who clicks and choose your own names.</p><a class="btn sm" href="{{ route('register') }}">Keep my links</a></div>
            </section>
            @else
            <p class="shortener-foot"><span><x-icon name="check"/> {{ $mayTry ? 'Try it now, no sign-up' : 'Free account, no card' }}</span><span><x-icon name="check"/> QR code included</span><span>Already a member? <a href="{{ route('login') }}">Sign in to shorten</a></span></p>
            @endif
        </div>
    </div></section>

    {{-- The crew starts here, flies into the sentence, then lands in the showcase below. See public/js/journey.js. --}}
    <div class="crew-dock" aria-hidden="true">@foreach(['link', 'shield', 'qr', 'share', 'chart'] as $who)<div class="dock" data-dock="{{ $who }}"><x-buddy :who="$who"/></div>@endforeach</div>
    <section class="promise"><div class="promise-stick"><p class="promise-line" data-words>Paste a long link. We <span class="slot" data-slot="link"><x-buddy who="link"/></span> shorten it, <span class="slot" data-slot="shield"><x-buddy who="shield"/></span> check it for scams, draw a <span class="slot" data-slot="qr"><x-buddy who="qr"/></span> QR code, <span class="slot" data-slot="share"><x-buddy who="share"/></span> share it anywhere and <span class="slot" data-slot="chart"><x-buddy who="chart"/></span> count every click.</p></div></section>
</div>

<section class="room ink arrival" id="how-it-works">
    <div class="container"><div class="arrival-head"><h2>Five helpers on every link you make</h2><p>They start the moment you press Shorten. All five are free.</p></div></div>
    <div class="arrivals-bed"><ul class="arrivals container">
        @foreach($jobs as $who => [$job, $copy])<li><div class="arrive" data-arrive="{{ $who }}" aria-hidden="true"><x-buddy :who="$who"/></div><div class="job"><strong>{{ $job }}</strong><span>{{ $copy }}</span></div></li>@endforeach
    </ul></div>
</section>

@php($newYear = \App\Services\GreetingCards::newYear())
<section class="home-cards" aria-labelledby="home-cards-title">
    <picture><source media="(max-width: 700px)" srcset="{{ \App\Support\Asset::url('images/cards/home-tall.jpg') }}"><img src="{{ \App\Support\Asset::url('images/cards/home.jpg') }}" alt="Fireworks over a city at night, with the name Priya written in golden lights" width="1600" height="800" loading="lazy"></picture>
    <div class="container"><h2 id="home-cards-title">Send a New Year {{ $newYear }} card that says their name</h2><p>Fireworks that spell it out, music, your words and your voice. Free, and ready for WhatsApp in a minute.</p><a class="btn lg" href="{{ route('cards.index') }}">Make a card <x-icon name="arrow-right"/></a></div>
</section>

@if($totals['links'] >= 100)
<dl class="totals">
    <div><dt>links made with TinyUrls</dt><dd>{{ number_format($totals['links']) }}</dd></div>
    <div><dt>clicks counted so far</dt><dd>{{ number_format($totals['clicks']) }}</dd></div>
    <div><dt>unsafe links refused</dt><dd>{{ number_format($totals['refused']) }}</dd></div>
</dl>
@endif

<x-room tone="white" id="link-possibilities" title="Small link, plenty of work done" lead="All of this comes with a free account. No card, and no monthly limit on links you make by hand.">
    <div class="bento">
        <article class="wide tone-mint">
            <h3>People see where they are going</h3>
            <p>Every link opens a preview with the real website name. Links that imitate a bank or a brand carry a warning.</p>
            <div class="demo"><div class="demo-preview" aria-hidden="true"><small>This link goes to</small><strong>example-store.in</strong><span class="mono">https://www.example-store.in/festive/kurta-set</span><span class="row"><span class="badge good"><x-icon name="lock"/> Secure connection</span><span class="badge good"><x-icon name="shield-check"/> No known threats</span></span></div></div>
        </article>
        <article class="tone-iris">
            <h3>Names, not noise</h3>
            <p>Choose the ending yourself.</p>
            <div class="demo demo-alias" aria-hidden="true"><div><s>/x7Kq2Lp9</s></div><div>/diwali-sale <x-icon name="check"/></div></div>
        </article>
        <article class="tone-coral">
            <h3>QR codes in your colours</h3>
            <p>This one scans. Tap a colour.</p>
            <div class="demo demo-qr"><div data-tintable>@include('partials.sample-qr')</div><div class="tints" role="group" aria-label="QR code colour">@foreach(['#101014' => 'Ink', '#4329d0' => 'Violet', '#08704b' => 'Green', '#b3311a' => 'Red'] as $tint => $name)<button type="button" data-tint="{{ $tint }}" style="background:{{ $tint }}" aria-label="{{ $name }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"></button>@endforeach</div></div>
        </article>
        <article class="tone-marigold">
            <h3>Know what worked</h3>
            <p>Clicks by day, country, device and source.</p>
            <div class="demo demo-bars" aria-hidden="true">@foreach([24, 38, 31, 52, 45, 68, 59, 84, 72, 100, 91] as $height)<i class="{{ $height === 100 ? 'on' : '' }}" style="height:{{ $height }}%"></i>@endforeach</div>
        </article>
        <article class="tone-iris">
            <h3>Share in one tap</h3>
            <p>Send it to WhatsApp, Telegram, X and more.</p>
            <div class="demo demo-share" aria-hidden="true">@foreach(['brand-whatsapp', 'brand-telegram', 'brand-x-twitter', 'brand-instagram', 'brand-facebook-f', 'mail'] as $icon)<span><x-icon :name="$icon"/></span>@endforeach</div>
        </article>
    </div>
</x-room>

<section class="room ink workshop" id="pro-tools"><div class="perch" data-perch aria-hidden="true"><x-buddy who="link"/></div><div class="container">
    <header class="room-head"><h2>When links are part of your job</h2><div><p>Pro adds the tools that save you an afternoon. ${{ $pro['monthly'] }} a month{{ $offer ? ', or $' . $offer['price'] . ' once while launch places last' : '' }}. No ads while you are signed in, either.</p><p><a class="btn" href="{{ route('pricing') }}">Compare Free and Pro</a></p></div></header>
    <div class="workshop-grid">
        <div class="workshop-tabs" role="tablist" aria-label="Pro tools" aria-orientation="vertical">
            @foreach($workshop as $key => [$icon, $name, $copy])<button type="button" role="tab" id="pro-{{ $key }}" aria-controls="demo-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}"><x-icon :name="$icon"/><span><strong>{{ $name }}</strong><small>{{ $copy }}</small></span></button>@endforeach
        </div>
        <div class="workshop-stage">
            <div role="tabpanel" id="demo-bulk" aria-labelledby="pro-bulk" tabindex="0"><div class="bulk-demo">@foreach([['/products/brass-lamp-set', 'x8Rk2mQa'], ['/products/cotton-kurta-blue', 'p3Lw9vTe'], ['/products/festive-hamper', 'k7Zn4cYd'], ['/products/silk-dupatta', 'h2Vb6sGu']] as [$from, $to])<div><span>{{ $from }}</span><x-icon name="arrow-right"/><b>/{{ $to }}</b></div>@endforeach<p><x-icon name="circle-check"/> 100 of 100 links created</p></div></div>
            <div role="tabpanel" id="demo-api" aria-labelledby="pro-api" tabindex="0" hidden><pre class="api-demo"><span>POST</span> /api/v1/links
{
  "url": "https://example.com/launch",
  "alias": "launch-day",
  "campaign": "Diwali 2026"
}

<em>201 Created</em>
{
  "short_url": "https://tinyurls.in/launch-day",
  "click_count": 0
}</pre></div>
            <div role="tabpanel" id="demo-campaigns" aria-labelledby="pro-campaigns" tabindex="0" hidden><ul class="campaign-demo">@foreach([['diwali-story', 92, '1,840'], ['diwali-whatsapp', 71, '1,420'], ['diwali-poster', 38, '760'], ['diwali-email', 22, '440']] as [$name, $share, $clicks])<li><span class="mono">/{{ $name }}</span><b>{{ $clicks }}</b><i style="width:{{ $share }}%"></i></li>@endforeach</ul><p class="stage-note">Example data</p></div>
            <div role="tabpanel" id="demo-protect" aria-labelledby="pro-protect" tabindex="0" hidden><div class="protect-demo"><x-sticker icon="lock" tone="marigold" class="lg"/><strong>This link is password protected</strong><span class="fake-input">••••••••••</span><span class="badge"><x-icon name="clock"/> Closes 31 Oct, 23:59</span></div></div>
            <div role="tabpanel" id="demo-edit" aria-labelledby="pro-edit" tabindex="0" hidden><div class="edit-demo"><span class="mono">tinyurls.in/menu</span><div><s>/menu-summer.pdf</s><x-icon name="arrow-right"/><b>/menu-winter.pdf</b></div><p>Every printed menu keeps working.</p></div></div>
            <div role="tabpanel" id="demo-history" aria-labelledby="pro-history" tabindex="0" hidden><svg class="history-demo" viewBox="0 0 400 180" preserveAspectRatio="none" aria-hidden="true"><path d="M0 150 C30 140 45 120 70 128 S110 70 140 84 S180 140 210 122 S255 40 290 52 S340 96 360 60 S390 20 400 26 L400 180 L0 180Z" fill="#8f7bff" fill-opacity=".22"/><path d="M0 150 C30 140 45 120 70 128 S110 70 140 84 S180 140 210 122 S255 40 290 52 S340 96 360 60 S390 20 400 26" fill="none" stroke="#a898ff" stroke-width="3" vector-effect="non-scaling-stroke"/></svg><p class="stage-note">Example data</p></div>
        </div>
    </div>
</div></section>

@include('components.ad-slot', ['placement' => 'inline'])

<x-room tone="paper" title="Free tools for the job in hand" lead="Each one opens straight away and does one thing well.">@include('partials.tool-tiles')</x-room>

<x-room tone="mint" who="share" title="Shorten a URL in three steps">
    <ol class="steps">
        <li><h3>Paste the long link</h3><p>Any public web address works, up to 2,048 characters.</p></li>
        <li><h3>Get your short link</h3><p>It comes with a QR code to match. Members can choose the name.</p></li>
        <li><h3>Share it anywhere</h3><p>Copy it, send it to WhatsApp or print it. Clicks appear in your workspace.</p></li>
    </ol>
</x-room>

<x-room tone="iris" who="chart" title="Free, until you need more control" lead="Launch prices end when the places run out. Links you already made stay yours on every plan.">
    <div class="pricing-grid">
        <article class="plan-card"><h3>Free</h3><p class="plan-price">$0</p><p class="muted">Links, custom names, QR codes and 30 days of analytics. Supported by ads.</p><a class="btn quiet block" href="{{ route('register') }}">Start free</a></article>
        <article class="plan-card"><h3>Pro, monthly</h3><p class="plan-price">${{ $pro['monthly'] }} <small>/ month</small></p><p class="muted">Bulk tools, API, link editing, passwords, end dates and no ads.</p>@include('components.founding-offer-meter', ['offer' => $offerStatus['monthly'] ?? null])<a class="btn quiet block" href="{{ route('pricing') }}">See monthly Pro</a></article>
        <article class="plan-card featured"><h3>Pro, for life</h3><p class="plan-price">${{ $pro['lifetime'] }} <small>one time</small></p><p class="muted">The same Pro tools on this account with a single payment.</p>@include('components.founding-offer-meter', ['offer' => $offerStatus['lifetime'] ?? null])<a class="btn block" href="{{ route('pricing') }}">See lifetime Pro</a></article>
    </div>
</x-room>

@if(($guides = \App\Support\Guides::all()->take(3))->isNotEmpty())
<x-room tone="paper" title="Learn the useful bits"><x-slot:aside><p>Short answers on sharing links, printing QR codes and spotting scams.</p><p><a class="text-link" href="{{ route('guides.index') }}">All guides <x-icon name="arrow-right"/></a></p></x-slot:aside><div class="tiles">@foreach($guides as $guide)@include('partials.guide-card')@endforeach</div></x-room>
@endif

<x-ask :items="$questions" title="Questions people ask" tone="marigold" who="shield"/>
<x-finale href="#guest-url"/>

@include('partials.link-dialogs')
@if($offer)@include('partials.launch-offer')@endif
@endsection
@section('scripts')<script nonce="{{ app(\App\Support\Csp::class)->nonce() }}" src="{{ \App\Support\Asset::url('vendor/qrcode/qrcode.js') }}" defer></script>@endsection
