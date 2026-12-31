<!DOCTYPE html>
<html lang="en-IN" prefix="og: https://ogp.me/ns#">
<head>
    @include('partials.head')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('css/marketing.css') }}">
    @yield('styles')
    @stack('schema')
    @php($cspNonce = app(\App\Support\Csp::class)->nonce())
    @if(\App\Support\Advertising::providerActive((bool) ($suppressAds ?? false)))
    <script async nonce="{{ $cspNonce }}" src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ config('ads.client') }}" data-overlays="bottom" crossorigin="anonymous"></script>
    @endif
    @if(config('app.env') !== 'staging' && config('services.google_analytics.id'))
    <script async nonce="{{ $cspNonce }}" src="https://www.googletagmanager.com/gtag/js?id={{ config('services.google_analytics.id') }}"></script>
    <script nonce="{{ $cspNonce }}">window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ config('services.google_analytics.id') }}');</script>
    @endif
</head>
<body class="site @yield('body_class')">
    <a href="#main-content" class="skip-link">Skip to main content</a>
    @if(config('app.env') === 'staging')<p class="staging-note" role="note">Staging preview · Test accounts and sandbox payments only · Not the live TinyUrls service</p>@endif
    @php($launch = request()->routeIs('home', 'guides.*') ? \App\Support\LaunchOffer::current() : null)
    @if($launch)@include('partials.offer-bar')@endif
    @include('partials.header')
    <main id="main-content" tabindex="-1">
        @yield('content')
        @include('components.ad-slot', ['placement' => 'bottom'])
    </main>
    @include('partials.footer')
    @include('partials.confirm-dialog')
    <script nonce="{{ app(\App\Support\Csp::class)->nonce() }}" src="{{ \App\Support\Asset::url('js/ui.js') }}" defer></script>
    <script nonce="{{ app(\App\Support\Csp::class)->nonce() }}" src="{{ \App\Support\Asset::url('js/journey.js') }}" defer></script>
    @yield('scripts')
    @include('partials.session-idle')
</body>
</html>
