@extends('layouts.master')
@section('title', 'About TinyUrls & Zehn Technology | Noida, Sector 132')
@section('meta_description', 'TinyUrls is a link-management product of Zehn Technology in Sector 132, Noida. Meet the team behind free short links, QR tools and affordable paid plans.')

@section('content')
<section class="ui-hero text-center">
    <div class="container">
        <span class="ui-kicker"><i class="fas fa-link" aria-hidden="true"></i> About TinyUrls</span>
        <h1>A small link can<br><span class="text-aurora">do a lot of good.</span></h1>
        <p class="ui-lead mx-auto mb-0">A useful article. Your next product launch. A page worth sharing. We make it easier to connect people with what matters to you.</p>
    </div>
</section>
<section class="ui-section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <p class="ui-eyebrow">Built for real life</p>
                <h2>Simple at the start.<br>Useful as you grow.</h2>
                <p class="ui-muted mt-3">TinyUrls began with a simple idea: sharing a clean link should be easy and accessible. Basic shortening, custom aliases, and QR codes remain free.</p>
                <p class="ui-muted">When links become part of your work, you need more control. Our paid plans add editable destinations, passwords, expiry dates, deeper reporting, and tools for organizing and automating campaigns.</p>
                <a href="{{ route('pricing') }}" class="ui-btn ui-btn-primary mt-2">Find your plan <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="col-lg-6">
                <div class="ui-cta">
                    <span class="ui-kicker mb-4">Our approach</span>
                    <h2 class="mb-3">Pay for tools you use.<br>Keep the basics free.</h2>
                    <p>No complicated seat bundles. No upgrade needed just to share a link. Founding Pro pricing is $2/month for the first 100 monthly customers or $10 one time for the first 50 lifetime customers. Pricing will be revised after those spots fill.</p>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <span class="ui-kicker">Free forever</span>
                        <span class="ui-kicker">$2/month · first 100</span>
                        <span class="ui-kicker">$10 lifetime · first 50</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="ui-section ui-section-white">
    <div class="container">
        <p class="ui-eyebrow text-center">What we care about</p>
        <h2 class="text-center mb-5">Less friction. More control.</h2>
        <div class="row g-4">
            <div class="col-md-4"><article class="ui-card"><span class="ui-icon"><i class="fas fa-hand-pointer" aria-hidden="true"></i></span><h3>Easy to begin</h3><p>Create a basic short link without an account. Sign in for saved links, ownership controls, and an analytics dashboard.</p></article></div>
            <div class="col-md-4"><article class="ui-card"><span class="ui-icon"><i class="fas fa-sliders" aria-hidden="true"></i></span><h3>Control after sharing</h3><p>Pro lets you change a destination while keeping the same short link and QR code. Your printed materials can keep working.</p></article></div>
            <div class="col-md-4"><article class="ui-card"><span class="ui-icon"><i class="fas fa-magnifying-glass-chart" aria-hidden="true"></i></span><h3>Useful insight</h3><p>Understand your click activity by time, device, and source. Paid plans add longer reporting windows and CSV downloads for your own analysis.</p></article></div>
        </div>
    </div>
</section>
<section class="ui-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7"><article class="ui-card"><p class="ui-eyebrow">A product of {{ config('brand.company') }}</p><h2>Built in Noida. Made for sharing everywhere.</h2><p>TinyUrls is a product of {{ config('brand.company') }}, based in {{ config('brand.street') }}, {{ config('brand.city') }}, {{ config('brand.region') }}, India. We build practical link-management tools for individuals, creators and small businesses.</p><p>Have a workflow that feels harder than it should? Tell our team. Your feedback helps shape what we build next.</p><a href="{{ route('contact') }}" class="ui-btn ui-btn-secondary mt-2">Contact Zehn Technology</a></article></div>
            <div class="col-lg-5"><article class="ui-card"><span class="ui-icon"><i class="fas fa-shield-halved" aria-hidden="true"></i></span><h2>Responsible sharing</h2><p>We validate destinations, check for unsafe links, and apply fair-use limits. No link scanner can guarantee that a destination is safe, so only open links you trust.</p><a href="{{ route('terms') }}">Read our acceptable-use terms</a></article></div>
        </div>
    </div>
</section>
@endsection
