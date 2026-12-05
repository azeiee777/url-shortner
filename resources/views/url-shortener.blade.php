@extends('layouts.master')
@section('title', 'Free URL Shortener & Custom Short Links | TinyUrls')
@section('meta_description', 'Shorten links free forever. Founding Pro offers: $2/month for the first 100 monthly customers or $10 lifetime for the first 50, while spots remain.')
@section('body_class', 'landing-page')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/landing.css') }}?v=20260928-1">
@endsection
@section('content')
<section class="home-hero home-hero-editorial"><div class="hero-orbit" aria-hidden="true"></div><div class="container"><div class="row align-items-center g-5">
    <div class="col-lg-6">
        <span class="hero-eyebrow"><span class="status-dot"></span> FREE URL SHORTENER · BUILT FOR YOUR NEXT BIG IDEA</span>
        <h1><span class="small-links-motion">Small links<span class="hero-period">.</span></span><br>Bigger<br><span class="hero-highlight">possibilities.</span></h1>
        <p class="home-lead">Free custom short links and QR codes for your next campaign.<br>Share cleaner URLs, track clicks, and keep your links organized.</p>
        <div class="home-benefits"><span><i class="fas fa-check" aria-hidden="true"></i> Free forever</span><span><i class="fas fa-check" aria-hidden="true"></i> No account needed</span><span><i class="fas fa-check" aria-hidden="true"></i> Custom aliases</span></div>
        <a class="hero-founding-offer" href="{{ route('pricing') }}"><span class="hero-founding-icon"><i class="fas fa-wand-magic-sparkles" aria-hidden="true"></i></span><span><strong>Explore founding Pro pricing</strong><small>$2/month for the first 100 · $10 lifetime for the first 50 · see availability</small></span><span class="hero-founding-arrow" aria-hidden="true">↗</span></a>
        <a class="hero-explore" href="#link-possibilities">A small link can do a lot <span aria-hidden="true">↘</span></a>
    </div>
    <div class="col-lg-6 hero-builder-column"><div class="builder-surround">
    <div class="builder-tabline"><span><i class="fas fa-link" aria-hidden="true"></i> Short link</span><a href="{{ route('tools.qr-code') }}"><i class="fas fa-qrcode" aria-hidden="true"></i> QR code <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></a><span class="builder-free">ALWAYS FREE</span></div>
    <div class="shortener-card" id="create-link">
        <div class="builder-title"><span class="builder-step">01 / CREATE</span><span class="builder-spark" aria-hidden="true">✳</span></div>
        <h2>Good things.<br>Smaller packages.</h2><p>Your next great link is a paste away.</p>
        @if(session('error') || $errors->any())<div class="alert alert-danger" role="alert">{{ session('error') ?: $errors->first() }}</div>@endif
        @if(session('shortened'))<div class="shortener-result" role="status"><span>Your link is ready to share</span><a href="{{ session('shortened') }}" target="_blank" rel="noopener">{{ session('shortened') }}</a><div class="d-flex flex-wrap gap-2 mt-2"><button type="button" class="ui-btn ui-btn-secondary" data-copy="{{ session('shortened') }}"><i class="far fa-copy" aria-hidden="true"></i> Copy link</button><a class="ui-btn ui-btn-secondary" href="{{ route('link.preview', basename(parse_url(session('shortened'), PHP_URL_PATH) ?: '')) }}"><i class="far fa-eye" aria-hidden="true"></i> Preview destination</a></div></div>@endif
        @if(!auth()->check())
        <div class="shortener-account"><i class="fas fa-shield-halved" aria-hidden="true"></i> Sign in and confirm your email to create safe, accountable links.</div>
        <a class="ui-btn ui-btn-primary w-100 mt-3" href="{{ route('login') }}">Sign in to shorten <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        <a class="ui-btn ui-btn-secondary w-100 mt-3" href="{{ route('register') }}">Create a free account</a>
        @else
        <form action="{{ route('shorten') }}" method="POST" id="shorten-form">
            @csrf
            <label class="ui-form-label" for="destination">Your destination URL</label><input type="url" id="destination" name="url" class="ui-input" placeholder="https://example.com/something-great" value="{{ old('url') }}" required maxlength="255" autocomplete="url" aria-describedby="destination-hint"><p class="form-hint" id="destination-hint">Use a public http:// or https:// address.</p>
            <label class="ui-form-label mt-4" for="custom-alias">Custom alias <span class="ui-muted fw-normal">(optional)</span></label><div class="alias-input"><span>{{ parse_url(config('app.url'), PHP_URL_HOST) }}/</span><input id="custom-alias" name="customLink" placeholder="your-next-big-thing" value="{{ old('customLink') }}" minlength="3" maxlength="80" pattern="[a-zA-Z0-9_-]+" aria-describedby="alias-hint"></div><p class="form-hint" id="alias-hint">3–80 letters, numbers, hyphens or underscores.</p>
            <button class="ui-btn ui-btn-primary w-100 mt-3" type="submit">Make it short <i class="fas fa-arrow-right" aria-hidden="true"></i></button><p class="shortener-terms">By creating a link, you agree to our <a href="{{ route('terms') }}">terms</a> and <a href="{{ route('privacy') }}">privacy policy</a>.</p>
        </form>
        @endif
        <div class="shortener-account"><i class="far fa-bookmark" aria-hidden="true"></i> @auth<a href="{{ route('dashboard') }}">Open your link workspace</a>@else<a href="{{ route('register') }}">Create a free account</a> to save &amp; track your links.@endauth</div>
    </div><div class="builder-caption"><i class="fas fa-shield-halved" aria-hidden="true"></i> Straight to your destination. No ad detours.</div></div>
    <div class="hero-link-example" aria-hidden="true"><span class="example-link-icon"><i class="fas fa-link"></i></span><span><small>LESS URL. MORE YOU.</small>tinyurls.in/your-next-idea</span><span class="example-arrow">↗</span></div>
    </div>
</div></div></section>
@include('partials.discovery-tools')
<div class="home-usecases"><div class="container"><span>MADE FOR YOUR EVERYDAY</span><span><i class="fas fa-bullhorn" aria-hidden="true"></i> Campaigns</span><span><i class="fas fa-camera" aria-hidden="true"></i> Creators</span><span><i class="fas fa-store" aria-hidden="true"></i> Small businesses</span><span><i class="fas fa-code" aria-hidden="true"></i> Developers</span></div></div>
<section class="ui-section ui-section-white home-possibilities" id="link-possibilities"><div class="container"><div class="row align-items-center g-5">
    <div class="col-lg-5"><p class="ui-eyebrow">A little link. A lot of potential.</p><h2>Share once.<br>Stay in control.</h2><p class="ui-muted my-4">Your content evolves. Your links should keep up. Start with the essentials, then add the tools that make your work easier.</p><a class="ui-btn ui-btn-secondary" href="{{ route('pricing') }}">Find your fit <i class="fas fa-arrow-right" aria-hidden="true"></i></a></div>
    <div class="col-lg-7"><div class="home-feature-grid">
        <article class="ui-card"><span class="ui-icon"><i class="fas fa-wand-magic-sparkles" aria-hidden="true"></i></span><h3>Make it memorable</h3><p>Turn a messy URL into a clean, custom alias people can recognize.</p><span class="ui-badge">Every plan</span></article>
        <article class="ui-card"><span class="ui-icon icon-mint"><i class="fas fa-qrcode" aria-hidden="true"></i></span><h3>From screen to street</h3><p>Create QR codes for menus, packaging, posters and everything in between.</p><a href="{{ route('tools.qr-code') }}">Try the QR tool →</a></article>
        <article class="ui-card"><span class="ui-icon icon-peach"><i class="fas fa-sliders" aria-hidden="true"></i></span><h3>Change your mind</h3><p>Edit a destination without replacing the link you’ve already shared.</p><span class="ui-badge">Pro</span></article>
        <article class="ui-card"><span class="ui-icon icon-blue"><i class="fas fa-chart-simple" aria-hidden="true"></i></span><h3>Find your signal</h3><p>See clicks, traffic sources and devices. Export your reports on paid plans.</p><span class="ui-badge">Insights included</span></article>
    </div></div>
</div></div></section>
@include('components.ad-slot', ['placement' => 'inline'])
<section class="ui-section"><div class="container"><div class="row g-5 align-items-center">
    <div class="col-lg-7"><div class="insights-preview" aria-label="Illustrative analytics preview, not live account data">
        <div class="d-flex justify-content-between align-items-center mb-4"><span class="preview-brand"><i class="fas fa-chart-line" aria-hidden="true"></i> Link insights</span><span class="ui-badge">Illustrative preview</span></div>
        <span class="ui-muted small">Clicks, all in one place</span><h3 class="preview-number">A clearer picture.</h3>
        <div class="preview-chart" aria-hidden="true">@foreach([22,35,28,45,33,52,42,65,54,78,66,91,75,100,87,116] as $height)<span style="height:{{ $height }}px"></span>@endforeach</div>
        <div class="preview-caption"><span>Understand the journey</span><span>Measure what matters</span></div><div class="preview-row"><span><span class="preview-dot"></span> Your next campaign</span><span>One organized workspace</span></div>
    </div></div>
    <div class="col-lg-5"><p class="ui-eyebrow">Less guesswork. More insight.</p><h2>Know what happens<br>after the click.</h2><p class="ui-muted mt-4">Follow activity across your links without a complicated setup. Pro adds campaign labels, batch creation and a scoped API for your own workflow.</p><ul class="ui-checklist my-4"><li><i class="fas fa-check" aria-hidden="true"></i> 30-day analytics on Free</li><li><i class="fas fa-check" aria-hidden="true"></i> 730-day insights and CSV exports on Pro</li><li><i class="fas fa-check" aria-hidden="true"></i> Bulk tools and API access on Pro</li></ul><a class="ui-btn ui-btn-primary" href="{{ auth()->check() ? route('dashboard.analytics') : route('register') }}">Open your workspace <i class="fas fa-arrow-right" aria-hidden="true"></i></a></div>
</div></div></section>
<section class="ui-section ui-section-white"><div class="container">
    <div class="text-center mb-5"><p class="ui-eyebrow">Founding / Early Adopter Pricing</p><h2>Free for the basics.<br>Founding prices for Pro.</h2><p class="ui-muted mt-3">The first 100 monthly customers can join at $2/month; the first 50 lifetime customers can join at $10 one time. Pricing will be revised after those spots fill. No future price has been announced.</p></div>
    @php($pro = config('plans.tiers.pro'))
    <div class="home-plan-grid">
        <article class="home-plan"><span class="ui-eyebrow">Free</span><h3>$0<small> / forever</small></h3><p>{{ config('plans.tiers.free.description') }}</p><div class="small mb-4">Ad-supported. No card required.</div><a class="ui-btn ui-btn-secondary w-100" href="{{ route('register') }}">Get started free <i class="fas fa-arrow-right" aria-hidden="true"></i></a></article>
        <article class="home-plan"><span class="ui-eyebrow">Early Adopter · First 100</span><h3>${{ $pro['monthly'] }}<small> / month</small></h3><p>{{ $pro['description'] }}</p><div class="small mb-3">Ad-free workspace. Cancel renewal anytime.</div>@include('components.founding-offer-meter', ['offer' => $offerStatus['monthly'] ?? null])<a class="ui-btn ui-btn-secondary w-100" href="{{ route('pricing') }}">Explore monthly offer <i class="fas fa-arrow-right" aria-hidden="true"></i></a></article>
        <article class="home-plan home-plan-featured"><span class="ui-eyebrow">Founding Lifetime · First 50</span><h3>${{ $pro['lifetime'] }}<small> one time</small></h3><p>{{ $pro['description'] }}</p><div class="small mb-3">One payment for lifetime Pro access.</div>@include('components.founding-offer-meter', ['offer' => $offerStatus['lifetime'] ?? null])<a class="ui-btn ui-btn-primary w-100" href="{{ route('pricing') }}">Explore lifetime offer <i class="fas fa-arrow-right" aria-hidden="true"></i></a></article>
    </div>
    <p class="small text-center ui-muted mt-4">Founding availability is based on confirmed purchases; active checkouts may hold spots. USD, before applicable taxes. Monthly Pro renews until cancelled; lifetime Pro is one payment.</p>
</div></section>
<section class="ui-section"><div class="container" style="max-width:900px"><p class="ui-eyebrow">Good to know</p><h2 class="mb-4">Small questions, answered.</h2>
    <details class="ui-faq"><summary>Can I really shorten links for free?</summary><p>Yes. Basic shortening, custom aliases and QR codes are free, with no monthly manual-link quota. Free accounts have ads and fair-use rate limits. Pro is optional.</p></details>
    <details class="ui-faq"><summary>Will my existing links keep working?</summary><p>Your existing links and account remain in place. A plan change does not delete links. Expiry dates or passwords you deliberately set still apply, and unsafe or abusive destinations may be restricted.</p></details>
    <details class="ui-faq"><summary>What happens when someone opens a short link?</summary><p>A safety preview shows the destination website and full URL before continuing. Blocked destinations cannot be opened through TinyUrls. Previews have no advertisements or countdown. Ads support the free website and workspace; paid users see no ads while signed in.</p></details>
    <details class="ui-faq"><summary>What makes Pro useful?</summary><p>Pro adds ad-free signed-in pages, editable destinations, password protection, scheduled expiry, UTM building, 730-day analytics, CSV exports, campaign organization, bulk tools and API access. <a href="{{ route('pricing') }}">Compare every feature</a>.</p></details>
    <details class="ui-faq"><summary>Are shortened links always safe?</summary><p>We validate destinations and apply safety checks, but no scanner guarantees that a website is safe. Only open links from sources you trust. <a href="{{ route('contact') }}">Report a suspicious link</a> if something looks wrong.</p></details>
</div></section>
<section class="pb-5"><div class="container"><div class="ui-cta d-flex flex-wrap justify-content-between align-items-center gap-4"><div><p class="ui-eyebrow text-white-50">Ready for your next share?</p><h2 class="mb-2">Good things come in small links.</h2><p class="mb-0">Your free workspace is one click away.</p></div><a class="ui-btn ui-btn-light" href="{{ auth()->check() ? route('dashboard') : route('register') }}">{{ auth()->check() ? 'Open dashboard' : 'Create a free account' }} <i class="fas fa-arrow-right" aria-hidden="true"></i></a></div></div></section>
@endsection
@section('scripts')
<script>
document.querySelectorAll('[data-copy]').forEach(button => button.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(button.dataset.copy); button.textContent = 'Copied!'; }
    catch (_) { button.textContent = 'Select the link above to copy'; }
}));
document.getElementById('shorten-form')?.addEventListener('submit', function () {
    const button = this.querySelector('[type=submit]'); button.disabled = true; button.textContent = 'Creating your link…';
});
</script>
@endsection
