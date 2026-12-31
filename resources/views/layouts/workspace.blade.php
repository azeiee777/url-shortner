{{-- Signed-in shell shared by the user workspace and the admin area. --}}
@php
    $account = auth()->user();
    $isAdminArea = request()->routeIs('admin.*');
    $nav = \App\Support\WorkspaceNav::for($account, $isAdminArea);
    $showsAds = \App\Support\Advertising::providerActive((bool) ($suppressAds ?? false));
    [$host, $tone] = \App\Support\WorkspaceNav::host();
    // Ads may pin themselves to the bottom of a phone screen, so the tab bar only appears where there are none.
    $tabs = $showsAds ? [] : \App\Support\WorkspaceNav::tabs($isAdminArea);
@endphp
<!DOCTYPE html>
<html lang="en-IN">
<head>
    @include('partials.head')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('css/workspace.css') }}">
    @yield('styles')
    @php($cspNonce = app(\App\Support\Csp::class)->nonce())
    @if($showsAds)
    <script async nonce="{{ $cspNonce }}" src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ config('ads.client') }}" data-overlays="bottom" crossorigin="anonymous"></script>
    @endif
</head>
<body class="app {{ $isAdminArea ? 'app-admin' : '' }} {{ $tabs ? 'has-tabs' : '' }}">
    <a class="skip-link" href="#main-content">Skip to main content</a>
    <aside class="sidebar" id="{{ $isAdminArea ? 'adminSidebar' : 'workspaceSidebar' }}" data-sidebar>
        <div class="sidebar-top">
            <a href="{{ $isAdminArea ? route('admin.dashboard') : route('home') }}" class="brand"><span class="brand-mark"><x-icon name="link-2"/></span> TinyUrls @if($isAdminArea)<small>Admin</small>@endif</a>
            <button type="button" class="icon-btn sidebar-close" data-sidebar-close aria-label="Close menu"><x-icon name="x"/></button>
        </div>
        <button type="button" class="jump-open" data-jump><x-icon name="search"/> <span>Search or jump</span><kbd>Ctrl K</kbd></button>
        <nav aria-label="{{ $isAdminArea ? 'Admin' : 'Workspace' }}">
            @foreach($nav as $heading => $links)
                @if($heading)<p class="sidebar-heading">{{ $heading }}</p>@endif
                <ul>
                    @foreach($links as $link)
                        <li><a href="{{ $link['url'] }}" @if($link['active']) aria-current="page" @endif><x-icon :name="$link['icon']"/> <span>{{ $link['label'] }}</span>@if(!empty($link['count']))<b class="{{ $link['urgent'] ?? false ? 'urgent' : '' }}">{{ number_format($link['count']) }}</b>@endif</a></li>
                    @endforeach
                </ul>
            @endforeach
        </nav>
        <div class="sidebar-bottom">
            @if($isAdminArea)
                <a href="{{ route('dashboard') }}" class="sidebar-switch"><x-icon name="arrow-left"/> My workspace</a>
            @elseif($account->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="sidebar-switch"><x-icon name="shield"/> Admin area</a>
            @elseif(!$account->isPro())
                <a href="{{ route('pricing') }}" class="sidebar-upgrade"><strong>Upgrade to Pro</strong><span>Edit links after sharing, no ads</span></a>
            @endif
            <div class="sidebar-account">
                <span class="avatar">{{ $account->initial() }}</span>
                <a class="grow" href="{{ route('account') }}"><strong>{{ $account->name }}</strong><small>{{ $isAdminArea ? 'Administrator' : ucfirst($account->plan()) . ' plan' }}</small></a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="icon-btn" title="Sign out" aria-label="Sign out"><x-icon name="log-out"/></button></form>
            </div>
        </div>
    </aside>
    <button type="button" class="sidebar-backdrop" data-sidebar-close aria-label="Close menu" tabindex="-1"></button>

    <div class="app-body">
        <header class="app-bar">
            <button type="button" class="icon-btn" data-sidebar-open aria-label="Open menu" aria-controls="{{ $isAdminArea ? 'adminSidebar' : 'workspaceSidebar' }}" aria-expanded="false"><x-icon name="menu"/></button>
            <a href="{{ $isAdminArea ? route('admin.dashboard') : route('dashboard') }}" class="brand"><span class="brand-mark"><x-icon name="link-2"/></span> TinyUrls</a>
            <button type="button" class="icon-btn" data-jump aria-label="Search or jump to a page" style="margin-left:auto"><x-icon name="search"/></button>
        </header>
        <main id="main-content" tabindex="-1">
            <div class="page-head {{ $tone }}">
                <div class="page-title"><h1>@yield('heading')</h1>@hasSection('lead')<p>@yield('lead')</p>@endif @hasSection('head-actions')<div class="row">@yield('head-actions')</div>@endif</div>
                <x-buddy :who="$host"/>
            </div>
            <div class="stack" style="--gap:20px">
                @if(config('app.env') === 'staging')<x-notice tone="warn">Staging preview. Test accounts and sandbox payments only.</x-notice>@endif
                @include('partials.verification-reminder')
                <x-flash/>
                @yield('content')
            </div>
            @include('components.ad-slot', ['placement' => 'bottom'])
        </main>
    </div>
    @if($tabs)
    <nav class="tabbar" aria-label="Main pages">@foreach($tabs as $tab)<a href="{{ $tab['url'] }}" @if($tab['active']) aria-current="page" @endif @class(['main' => $tab['main'] ?? false])><x-icon :name="$tab['icon']"/><span>{{ $tab['label'] }}</span>@if(!empty($tab['count']))<b>{{ $tab['count'] > 99 ? '99+' : $tab['count'] }}</b>@endif</a>@endforeach</nav>
    @endif
    @include('partials.jump')
    @include('partials.confirm-dialog')
    {{-- Page libraries first: workspace.js uses them as soon as it runs. --}}
    @yield('scripts')
    <script nonce="{{ app(\App\Support\Csp::class)->nonce() }}" src="{{ \App\Support\Asset::url('js/ui.js') }}" defer></script>
    <script nonce="{{ app(\App\Support\Csp::class)->nonce() }}" src="{{ \App\Support\Asset::url('js/workspace.js') }}" defer></script>
    @include('partials.session-idle')
</body>
</html>
