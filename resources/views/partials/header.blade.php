<nav class="site-nav navbar navbar-expand-lg" id="mainNav" aria-label="Main navigation">
    <div class="container nav-shell">
        <a class="navbar-brand" href="{{ route('home') }}" aria-label="TinyUrls Home">
            <span class="brand-mark" aria-hidden="true"><i class="fas fa-link"></i></span>
            <span class="brand-wordmark">tinyurls<span>.</span></span>
        </a>
        <button class="navbar-toggler nav-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span></span><span></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" @if(request()->routeIs('home')) aria-current="page" @endif href="{{ route('home') }}">Overview</a></li>
                <li class="nav-item dropdown">
                    <button type="button" class="nav-link nav-product-toggle {{ request()->routeIs('tools.*', 'celebration.*') ? 'active' : '' }}" id="toolsMenu" data-bs-toggle="dropdown" aria-expanded="false">
                        Tools <i class="fas fa-chevron-down" aria-hidden="true"></i>
                    </button>
                    <div class="dropdown-menu nav-products" aria-labelledby="toolsMenu">
                        <p class="nav-menu-label">A little link. A lot of potential.</p>
                        <a class="nav-product" href="{{ route('home') }}#shorten-form"><span class="nav-product-icon"><i class="fas fa-link" aria-hidden="true"></i></span><span><strong>Short links</strong><small>Make every share memorable</small></span><i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
                        <a class="nav-product" href="{{ route('tools.qr-code') }}"><span class="nav-product-icon mint"><i class="fas fa-qrcode" aria-hidden="true"></i></span><span><strong>QR codes</strong><small>Connect the physical and digital</small></span><i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
                        <a class="nav-product" href="{{ route('celebration.index') }}"><span class="nav-product-icon peach"><i class="fas fa-gift" aria-hidden="true"></i></span><span><strong>Celebration pages</strong><small>Share something worth celebrating</small></span><i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
                    </div>
                </li>
                @foreach(['pricing' => 'Pricing', 'about' => 'Our story', 'contact' => 'Contact'] as $route => $label)
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs($route) ? 'active' : '' }}" @if(request()->routeIs($route)) aria-current="page" @endif href="{{ route($route) }}">{{ $label }}</a></li>
                @endforeach
            </ul>
            <div class="nav-actions">
                @guest
                    <a href="{{ route('login') }}" class="nav-signin">Sign in</a>
                    <a href="{{ route('register') }}" class="nav-start">Start for free <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
                @else
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="nav-signin nav-admin-link"><i class="fas fa-shield-halved" aria-hidden="true"></i> Admin</a>
                    @endif
                    <div class="dropdown">
                        <button class="nav-account" type="button" id="userMenuBtn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="User menu">
                            <span>{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span><i class="fas fa-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end nav-account-menu" aria-labelledby="userMenuBtn">
                            <div class="nav-account-details"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small><span class="ui-badge mt-2">{{ ucfirst(auth()->user()->plan()) }} plan</span></div>
                            <a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fas fa-layer-group" aria-hidden="true"></i> Your links</a>
                            <a class="dropdown-item" href="{{ route('dashboard.analytics') }}"><i class="fas fa-chart-line" aria-hidden="true"></i> Analytics</a>
                            <a class="dropdown-item" href="{{ route('verification.notice') }}"><i class="fas fa-envelope" aria-hidden="true"></i> Email &amp; security</a>
                            <a class="dropdown-item" href="{{ route('billing.manage') }}"><i class="fas fa-credit-card" aria-hidden="true"></i> Billing &amp; plan</a>
                            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="dropdown-item nav-signout"><i class="fas fa-arrow-right-from-bracket" aria-hidden="true"></i> Sign out</button></form>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>
