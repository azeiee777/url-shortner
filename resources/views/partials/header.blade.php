<nav class="navbar navbar-expand-lg" id="mainNav" aria-label="Main navigation">
    <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand" href="{{ url('/') }}" aria-label="TinyUrls Home">
            <div class="brand-logo">
                <div class="brand-icon">
                    <i class="fas fa-link" aria-hidden="true"></i>
                </div>
                <span class="brand-name">
                    <span class="brand-tiny">Tiny</span><span class="brand-urls">Urls</span>
                </span>
            </div>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="toggler-bar"></span>
            <span class="toggler-bar"></span>
            <span class="toggler-bar"></span>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto" role="list">
                <li class="nav-item" role="listitem">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">Home</a>
                </li>

                <!-- Tools dropdown -->
                <li class="nav-item dropdown" role="listitem">
                    <button class="nav-link tools-toggle {{ request()->routeIs('tools.*') ? 'active' : '' }}"
                            id="toolsMenu" data-bs-toggle="dropdown"
                            aria-expanded="false" aria-haspopup="true">
                        Tools <i class="fas fa-chevron-down tools-chevron" aria-hidden="true"></i>
                    </button>
                    <div class="dropdown-menu tools-dropdown" aria-labelledby="toolsMenu">
                        <a class="tools-item {{ request()->routeIs('home') ? 'tools-item-active' : '' }}"
                           href="{{ route('home') }}">
                            <div class="tools-item-icon" style="background:linear-gradient(135deg,#4F46E5,#7C3AED);">
                                <i class="fas fa-link"></i>
                            </div>
                            <div>
                                <div class="tools-item-title">URL Shortener</div>
                                <div class="tools-item-desc">Shorten any long URL instantly</div>
                            </div>
                        </a>
                        <a class="tools-item {{ request()->routeIs('tools.qr-code') ? 'tools-item-active' : '' }}"
                           href="{{ route('tools.qr-code') }}">
                            <div class="tools-item-icon" style="background:linear-gradient(135deg,#059669,#10B981);">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <div>
                                <div class="tools-item-title">QR Code Generator</div>
                                <div class="tools-item-desc">Create scannable QR codes free</div>
                            </div>
                        </a>
                    </div>
                </li>

                <li class="nav-item" role="listitem">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                       href="{{ route('about') }}">About</a>
                </li>
                <li class="nav-item" role="listitem">
                    <a class="nav-link {{ request()->routeIs('privacy') ? 'active' : '' }}"
                       href="{{ route('privacy') }}">Privacy</a>
                </li>
                <li class="nav-item" role="listitem">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                       href="{{ route('contact') }}">Contact</a>
                </li>
            </ul>

            <div class="nav-cta d-flex align-items-center gap-2">
                @guest
                    <a href="{{ route('login') }}" class="btn-nav-ghost">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="btn-nav-cta">
                        <i class="fas fa-user-plus" aria-hidden="true"></i>
                        Sign Up Free
                    </a>
                @else
                    <!-- User dropdown -->
                    <div class="dropdown">
                        <button class="btn-user-menu" type="button"
                                id="userMenuBtn" data-bs-toggle="dropdown"
                                aria-expanded="false" aria-label="User menu">
                            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                            <span class="user-name-short d-none d-lg-inline">{{ explode(' ', auth()->user()->name)[0] }}</span>
                            <i class="fas fa-chevron-down" style="font-size:0.65rem; color:#A1A1AA;"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end user-dropdown" aria-labelledby="userMenuBtn">
                            <li class="dropdown-header-custom">
                                <div class="dd-name">{{ auth()->user()->name }}</div>
                                <div class="dd-email">{{ auth()->user()->email }}</div>
                            </li>
                            <li><hr class="dropdown-divider" style="margin:6px 0;"></li>
                            <li>
                                <a class="dropdown-item-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                   href="{{ route('dashboard') }}">
                                    <i class="fas fa-th-large"></i> Dashboard
                                </a>
                            </li>
                            <li><hr class="dropdown-divider" style="margin:6px 0;"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item-custom text-danger w-100 text-start border-0 bg-transparent">
                                        <i class="fas fa-sign-out-alt"></i> Sign Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>

<style>
    /* ============================
       NAVBAR STYLES
    ============================ */
    #mainNav {
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(108, 99, 255, 0.1);
        padding: 14px 0;
        position: sticky;
        top: 0;
        z-index: 1030;
        transition: all 0.3s ease;
    }
    #mainNav.scrolled {
        padding: 10px 0;
        box-shadow: 0 4px 30px rgba(108, 99, 255, 0.12);
    }

    /* Brand */
    .brand-logo {
        display: flex; align-items: center; gap: 10px; text-decoration: none;
    }
    .brand-icon {
        width: 38px; height: 38px;
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1rem;
        box-shadow: 0 4px 12px rgba(108, 99, 255, 0.3);
    }
    .brand-name { font-size: 1.35rem; font-weight: 800; line-height: 1; }
    .brand-tiny  { color: #4F46E5; }
    .brand-urls  { color: #09090B; }

    /* Nav Links */
    .navbar-nav .nav-link {
        color: #4a4a6a !important;
        font-weight: 600; font-size: 0.95rem;
        padding: 8px 16px !important;
        border-radius: 8px; transition: all 0.2s ease;
    }
    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
        color: #4F46E5 !important;
        background: rgba(108, 99, 255, 0.08);
    }
    .navbar-nav .nav-link.active { font-weight: 700; }

    /* Suppress Bootstrap's auto-caret on ALL dropdown toggles */
    .btn-user-menu::after,
    .tools-toggle::after { display: none !important; }

    /* Tools Toggle */
    .tools-toggle {
        background: none; border: none; cursor: pointer;
        display: inline-flex; align-items: center; gap: 5px;
    }
    .tools-chevron {
        font-size: 0.6rem; transition: transform 0.2s ease;
        color: #A1A1AA;
    }
    .tools-toggle[aria-expanded="true"] .tools-chevron {
        transform: rotate(180deg);
    }
    .tools-toggle[aria-expanded="true"],
    .tools-toggle:hover {
        color: #4F46E5 !important;
        background: rgba(79,70,229,0.08);
    }

    /* Tools Dropdown */
    .tools-dropdown {
        border: 1px solid rgba(79,70,229,0.12);
        border-radius: 18px;
        box-shadow: 0 8px 32px rgba(79,70,229,0.14), 0 2px 8px rgba(0,0,0,0.06);
        padding: 8px; min-width: 260px;
        margin-top: 6px;
    }
    .tools-item {
        display: flex; align-items: center; gap: 12px;
        padding: 10px 12px; border-radius: 12px;
        text-decoration: none; transition: background 0.15s ease;
        color: #09090B;
    }
    .tools-item:hover { background: rgba(79,70,229,0.06); }
    .tools-item-active { background: rgba(79,70,229,0.08); }
    .tools-item-icon {
        width: 36px; height: 36px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 0.85rem; flex-shrink: 0;
    }
    .tools-item-title { font-weight: 700; font-size: 0.88rem; color: #09090B; line-height: 1.2; }
    .tools-item-desc  { font-size: 0.76rem; color: #A1A1AA; margin-top: 2px; }

    /* Ghost Sign In */
    .btn-nav-ghost {
        display: inline-flex; align-items: center;
        color: #4F46E5 !important; font-weight: 700; font-size: 0.9rem;
        border: 2px solid rgba(79,70,229,0.3);
        border-radius: 50px; padding: 8px 18px;
        text-decoration: none; transition: all 0.2s ease;
        white-space: nowrap;
    }
    .btn-nav-ghost:hover {
        border-color: #4F46E5;
        background: rgba(79,70,229,0.06);
    }

    /* CTA Button */
    .btn-nav-cta {
        display: inline-flex; align-items: center; gap: 7px;
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        color: white !important; border: none;
        border-radius: 50px; padding: 10px 20px;
        font-weight: 700; font-size: 0.9rem;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(108, 99, 255, 0.3);
        transition: all 0.3s ease; white-space: nowrap;
    }
    .btn-nav-cta:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(108, 99, 255, 0.45);
        color: white !important;
    }

    /* User Menu Button */
    .btn-user-menu {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(79,70,229,0.07);
        border: 1.5px solid rgba(79,70,229,0.18);
        border-radius: 50px; padding: 6px 12px 6px 6px;
        cursor: pointer; transition: all 0.2s ease;
        font-size: 0.9rem; font-weight: 600; color: #09090B;
    }
    .btn-user-menu:hover, .btn-user-menu.show {
        background: rgba(79,70,229,0.12);
        border-color: rgba(79,70,229,0.35);
    }
    .user-avatar {
        width: 30px; height: 30px; border-radius: 50%;
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 0.8rem; font-weight: 800; flex-shrink: 0;
    }
    .user-name-short { color: #09090B; font-weight: 700; font-size: 0.88rem; }

    /* Dropdown */
    .user-dropdown {
        border: 1px solid rgba(79,70,229,0.12);
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(79,70,229,0.15);
        padding: 8px; min-width: 210px;
        animation: fadeInUp 0.15s ease;
    }
    .dropdown-header-custom {
        padding: 10px 12px 8px;
    }
    .dd-name  { font-weight: 700; font-size: 0.9rem; color: #09090B; }
    .dd-email { font-size: 0.78rem; color: #A1A1AA; margin-top: 2px;
                overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 180px; }

    .dropdown-item-custom {
        display: flex; align-items: center; gap: 9px;
        padding: 9px 12px; border-radius: 10px;
        font-size: 0.88rem; font-weight: 600; color: #52525B;
        text-decoration: none; transition: all 0.15s ease; cursor: pointer;
    }
    .dropdown-item-custom:hover, .dropdown-item-custom.active {
        background: rgba(79,70,229,0.08); color: #4F46E5;
    }
    .dropdown-item-custom i { width: 16px; text-align: center; }

    /* Mobile Toggler */
    .navbar-toggler {
        border: none; background: none; padding: 6px;
        display: flex; flex-direction: column; gap: 5px; cursor: pointer;
    }
    .navbar-toggler:focus { box-shadow: none; }
    .toggler-bar {
        display: block; width: 24px; height: 2px;
        background: #4F46E5; border-radius: 2px; transition: all 0.3s ease;
    }

    /* Mobile */
    @media (max-width: 991.98px) {
        .navbar-nav { padding: 12px 0; gap: 4px; }
        .navbar-nav .nav-link { padding: 10px 12px !important; }
        .nav-cta { padding: 12px 0 4px; flex-wrap: wrap; }
        .btn-nav-ghost, .btn-nav-cta { flex: 1; justify-content: center; }

        .tools-dropdown {
            position: static !important;
            transform: none !important;
            box-shadow: none;
            border: none;
            border-radius: 0;
            padding: 0 0 4px 16px;
            min-width: unset;
            margin-top: 0;
            background: transparent;
        }
        .tools-item { padding: 8px 10px; }
        .tools-item-icon { width: 30px; height: 30px; font-size: 0.78rem; }
    }
</style>

<script>
    window.addEventListener('scroll', function() {
        const nav = document.getElementById('mainNav');
        if (nav) nav.classList.toggle('scrolled', window.scrollY > 20);
    });

    /* ── Hover-open dropdowns on desktop ── */
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('#mainNav .dropdown').forEach(function (wrap) {
            var toggle = wrap.querySelector('[data-bs-toggle="dropdown"]');
            if (!toggle) return;

            wrap.addEventListener('mouseenter', function () {
                if (window.innerWidth < 992) return;
                bootstrap.Dropdown.getOrCreateInstance(toggle).show();
            });
            wrap.addEventListener('mouseleave', function () {
                if (window.innerWidth < 992) return;
                bootstrap.Dropdown.getOrCreateInstance(toggle).hide();
            });
        });
    });
</script>
