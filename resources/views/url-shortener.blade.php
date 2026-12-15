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
@endphp
@section('content')
<section class="hero"><div class="container">
    <h1>The free URL shortener <span class="soft">for links people <x-sticker icon="shield-check"/> <em>trust.</em></span></h1>
    <p class="hero-lead">Turn a long address into a short one, get its QR code and count the clicks. Everyone sees where it leads before they open it.</p>

    <div class="shortener" id="your-links">
        <div class="crew" aria-hidden="true">@foreach(['share', 'shield', 'link', 'chart', 'qr'] as $who)<x-buddy :who="$who"/>@endforeach</div>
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
        <p class="shortener-foot">
            <span><x-icon name="check"/> {{ $mayTry ? 'Try it now, no sign-up' : 'Free account, no card' }}</span><span><x-icon name="check"/> QR code included</span><span><x-icon name="check"/> Every link is scam-checked</span>
        </p>
        @endif
    </div>
    <p class="small muted hero-signin">Already a member? <a href="{{ route('login') }}">Sign in to shorten</a> with your own names.</p>

    @if($recentLinks->isEmpty())
    <div class="squeeze" aria-hidden="true" data-squeeze="{{ json_encode([
        ['https://www.example-store.in/festive/kurta-set/dp/B0C7X?ref=sr_1_4&keywords=diwali', 'tinyurls.in/diwali-sale'],
        ['https://docs.example.com/forms/d/e/1FAIpQLSf3kQ8vZ2/viewform?usp=sf_link', 'tinyurls.in/join-us'],
        ['https://maps.example.com/place/@28.5012,77.3910,17z/data=!3m1!4b1!4m6', 'tinyurls.in/our-shop'],
    ]) }}">
        <span class="squeeze-long">https://www.example-store.in/festive/kurta-set/dp/B0C7X?ref=sr_1_4&amp;keywords=diwali</span>
        <x-icon name="arrow-right"/>
        <span class="squeeze-short"><x-icon name="link-2"/><span data-squeeze-short>tinyurls.in/diwali-sale</span></span>
    </div>
    @endif
</div></section>

@if($totals['links'] >= 100)
<section class="container"><dl class="totals">
    <div><dt>links made with TinyUrls</dt><dd>{{ number_format($totals['links']) }}</dd></div>
    <div><dt>clicks counted</dt><dd>{{ number_format($totals['clicks']) }}</dd></div>
    <div><dt>unsafe links refused</dt><dd>{{ number_format($totals['refused']) }}</dd></div>
</dl></section>
@endif

<section class="section tight"><div class="container">
    <p class="statement reveal">Paste a link. We <x-sticker icon="scissors" tone="coral"/> shorten it, <x-sticker icon="shield-check"/> check where it goes, draw the <x-sticker icon="qr-code" tone="ink"/> QR code and <x-sticker icon="chart-column" tone="mint"/> count every click.</p>
</div></section>

<section class="section" id="link-possibilities"><div class="container">
    <div class="section-head"><h2>Small link, plenty of work done</h2><p>All of this comes with a free account.</p></div>
    <div class="bento">
        <div class="frame wide reveal"><article class="card">
            <h3>People see where they are going</h3>
            <p>Every link opens a preview with the real website name. Known threats are blocked, and links that imitate a bank or a brand carry a warning.</p>
            <div class="demo"><div class="demo-preview" aria-hidden="true"><small>This link goes to</small><strong>example-store.in</strong><span class="mono">https://www.example-store.in/festive/kurta-set</span><span class="row"><span class="badge good"><x-icon name="lock"/> Secure connection</span><span class="badge good"><x-icon name="shield-check"/> No known threats</span></span></div></div>
        </article></div>
        <div class="frame slim reveal"><article class="card">
            <h3>Names, not noise</h3>
            <p>Choose the ending yourself.</p>
            <div class="demo demo-alias" aria-hidden="true"><div><s>/x7Kq2Lp9</s></div><div>/diwali-sale <x-icon name="check"/></div></div>
        </article></div>
        <div class="frame slim reveal"><article class="card">
            <h3>QR codes in your colours</h3>
            <p>This one scans. Tap a colour.</p>
            <div class="demo demo-qr"><div data-tintable>@include('partials.sample-qr')</div><div class="tints" role="group" aria-label="QR code colour">@foreach(['#101014' => 'Ink', '#4329d0' => 'Violet', '#08704b' => 'Green', '#b3311a' => 'Red'] as $tint => $name)<button type="button" data-tint="{{ $tint }}" style="background:{{ $tint }}" aria-label="{{ $name }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"></button>@endforeach</div></div>
        </article></div>
        <div class="frame slim reveal"><article class="card">
            <h3>Know what worked</h3>
            <p>Clicks by day, country, device and source.</p>
            <div class="demo demo-bars" aria-hidden="true">@foreach([24, 38, 31, 52, 45, 68, 59, 84, 72, 100, 91] as $height)<i class="{{ $height === 100 ? 'on' : '' }}" style="height:{{ $height }}%"></i>@endforeach</div>
        </article></div>
        <div class="frame slim reveal"><article class="card">
            <h3>Share in one tap</h3>
            <p>Send it to WhatsApp, Telegram, X and more.</p>
            <div class="demo demo-share" aria-hidden="true">@foreach(['brand-whatsapp', 'brand-telegram', 'brand-x-twitter', 'brand-instagram', 'brand-facebook-f', 'mail'] as $icon)<span><x-icon :name="$icon"/></span>@endforeach</div>
        </article></div>
    </div>
</div></section>

<section class="workshop" id="pro-tools"><div class="container">
    <div class="section-head"><h2>When links are part of your job</h2><p>Pro adds the tools that save you an afternoon. ${{ $pro['monthly'] }} a month{{ $offer ? ', or $' . $offer['price'] . ' once while launch places last' : '' }}.</p></div>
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
    <div class="row" style="margin-top:30px"><a class="btn lg" href="{{ route('pricing') }}">Compare Free and Pro</a><span class="muted">No ads while you are signed in, either.</span></div>
</div></section>

@include('components.ad-slot', ['placement' => 'inline'])

<section class="section white"><div class="container">
    <div class="section-head"><h2>Free tools for the job in hand</h2></div>
    @include('partials.tool-tiles')
</div></section>

<section class="section"><div class="container">
    <div class="section-head"><h2>Shorten a URL in three steps</h2></div>
    <ol class="steps">
        <li><h3>Paste the long link</h3><p>Any public web address works, up to 2,048 characters.</p></li>
        <li><h3>Get your short link</h3><p>It is ready in a second, with a QR code to match. Members can choose the name.</p></li>
        <li><h3>Share it anywhere</h3><p>Copy it, send it to WhatsApp or print it. Clicks appear in your workspace.</p></li>
    </ol>
</div></section>

<section class="section white"><div class="container">
    <div class="section-head"><h2>Free, until you need more control</h2><p>Launch prices end when the places run out.</p></div>
    <div class="pricing-grid">
        <article class="plan-card"><h3>Free</h3><p class="plan-price">$0</p><p class="muted">Links, custom names, QR codes and 30 days of analytics. Supported by ads.</p><a class="btn quiet block" href="{{ route('register') }}" style="margin-top:auto">Start free</a></article>
        <article class="plan-card"><h3>Pro, monthly</h3><p class="plan-price">${{ $pro['monthly'] }} <small>/ month</small></p><p class="muted">Bulk tools, API, link editing, passwords, end dates and no ads.</p>@include('components.founding-offer-meter', ['offer' => $offerStatus['monthly'] ?? null])<a class="btn quiet block" href="{{ route('pricing') }}" style="margin-top:auto">See monthly Pro</a></article>
        <article class="plan-card featured"><h3>Pro, for life</h3><p class="plan-price">${{ $pro['lifetime'] }} <small>one time</small></p><p class="muted">The same Pro tools on this account with a single payment.</p>@include('components.founding-offer-meter', ['offer' => $offerStatus['lifetime'] ?? null])<a class="btn block" href="{{ route('pricing') }}" style="margin-top:auto">See lifetime Pro</a></article>
    </div>
</div></section>

@if(($guides = \App\Support\Guides::all()->take(3))->isNotEmpty())
<section class="section"><div class="container">
    <div class="section-head row between" style="max-width:none"><h2>Learn the useful bits</h2><a class="text-link" href="{{ route('guides.index') }}">All guides <x-icon name="arrow-right"/></a></div>
    <div class="tiles">@foreach($guides as $guide)@include('partials.guide-card')@endforeach</div>
</div></section>
@endif

<section class="section tight"><div class="container narrow">
    <div class="section-head"><h2>Questions people ask</h2></div>
    <x-faq :items="$questions"/>
</div></section>

<section class="section tight"><div class="container"><div class="cta-band"><div><h2>Got a long link open right now?</h2><p>Paste it at the top of this page. Your short link and QR code take about five seconds.</p></div><a class="btn lg" href="#guest-url">Shorten it</a></div></div></section>

@include('partials.link-dialogs')
@if($offer)@include('partials.launch-offer')@endif
@endsection
@section('scripts')<script src="{{ \App\Support\Asset::url('vendor/qrcode/qrcode.js') }}" defer></script>@endsection
