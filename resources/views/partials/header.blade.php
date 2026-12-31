@php
    $toolLinks = [
        ['tools.qr-code', 'qr-code', 'ink', 'QR code generator', 'Colours, logo, PNG and SVG'],
        ['tools.whatsapp-qr', 'message-circle', 'mint', 'WhatsApp link and QR', 'Open a chat with one scan'],
        ['tools.utm-builder', 'tag', 'marigold', 'UTM builder', 'Tag campaign links correctly'],
        ['tools.campaign-links', 'megaphone', 'coral', 'Campaign links', 'One link for every placement'],
        ['cards.index', 'gift', 'coral', 'Greeting cards', 'Music, fireworks and their name'],
        ['celebration.index', 'party-popper', 'iris', 'Celebration pages', 'Share a result or milestone'],
    ];
    // Answers to greeting cards that the sender has not looked at yet, with or without an account.
    $cardNews = request()->hasSession() ? min(99, app(\App\Services\GreetingCards::class)->unseen(request())) : 0;
@endphp
<header class="site-header">
    <div class="container header-row">
        <a class="brand" href="{{ route('home') }}" aria-label="TinyUrls home"><span class="brand-mark"><x-icon name="link-2"/></span> TinyUrls</a>
        <nav class="nav-pill" aria-label="Main navigation">
            <button type="button" class="nav-menu-toggle" aria-expanded="false" aria-controls="site-menu" data-menu-toggle><x-icon name="menu"/> Menu @if($cardNews)<b class="nav-news">{{ $cardNews }}<span class="sr-only"> new on your cards</span></b>@endif</button>
            <div class="nav-links">
                <button type="button" aria-expanded="false" aria-controls="site-menu" data-menu-toggle>Tools <x-icon name="chevron-down"/></button>
                @foreach(['cards.index' => 'Cards', 'guides.index' => 'Guides', 'pricing' => 'Pricing', 'about' => 'About'] as $route => $label)
                    <a href="{{ route($route) }}" @if(request()->routeIs($route, str_replace('.index', '.*', $route))) aria-current="page" @endif>{{ $label }}@if($route === 'cards.index' && $cardNews) <b class="nav-news">{{ $cardNews }}<span class="sr-only"> new {{ $cardNews === 1 ? 'answer' : 'answers' }}</span></b>@endif</a>
                @endforeach
            </div>
            @auth<a class="nav-cta" href="{{ route('dashboard') }}">Your links</a>@else<a class="nav-cta" href="{{ route('register') }}">Start free</a>@endauth
        </nav>
        <div class="header-side">
            @auth
                @if(auth()->user()->isAdmin())<a href="{{ route('admin.dashboard') }}">Admin</a>@endif
                <a href="{{ route('account') }}">Account</a>
            @else
                <a href="{{ route('login') }}">Sign in</a>
            @endauth
        </div>
    </div>
    <div class="container site-menu-wrap">
        <div class="site-menu" id="site-menu" hidden>
            <div class="site-menu-tools">
                @foreach($toolLinks as [$route, $icon, $tone, $label, $copy])
                    <a href="{{ route($route) }}"><x-sticker :icon="$icon" :tone="$tone"/><span><strong>{{ $label }}@if($route === 'cards.index' && $cardNews) <b class="nav-news">{{ $cardNews }} new</b>@endif</strong><small>{{ $copy }}</small></span></a>
                @endforeach
            </div>
            <div class="site-menu-more">
                @foreach(['guides.index' => 'Guides', 'pricing' => 'Pricing', 'about' => 'About', 'contact' => 'Contact', 'report' => 'Report a link'] as $route => $label)<a href="{{ route($route) }}">{{ $label }}</a>@endforeach
                @guest<a href="{{ route('login') }}">Sign in</a>@else<a href="{{ route('account') }}">Account</a>@endguest
            </div>
        </div>
    </div>
</header>
