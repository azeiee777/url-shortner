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
            <div class="nav-cta">
                <a href="{{ route('home') }}#shorten-form" class="btn-nav-cta">
                    <i class="fas fa-magic" aria-hidden="true"></i>
                    Shorten URL
                </a>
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
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
    }
    .brand-icon {
        width: 38px; height: 38px;
        background: linear-gradient(135deg, #6C63FF, #a855f7);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: white;
        font-size: 1rem;
        box-shadow: 0 4px 12px rgba(108, 99, 255, 0.3);
    }
    .brand-name {
        font-size: 1.35rem;
        font-weight: 800;
        line-height: 1;
    }
    .brand-tiny {
        color: #6C63FF;
    }
    .brand-urls {
        color: #1a1a2e;
    }

    /* Nav Links */
    .navbar-nav .nav-link {
        color: #4a4a6a !important;
        font-weight: 600;
        font-size: 0.95rem;
        padding: 8px 16px !important;
        border-radius: 8px;
        transition: all 0.2s ease;
        position: relative;
    }
    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
        color: #6C63FF !important;
        background: rgba(108, 99, 255, 0.08);
    }
    .navbar-nav .nav-link.active {
        font-weight: 700;
    }

    /* CTA Button */
    .btn-nav-cta {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: linear-gradient(135deg, #6C63FF, #a855f7);
        color: white !important;
        border: none;
        border-radius: 50px;
        padding: 10px 22px;
        font-weight: 700;
        font-size: 0.9rem;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(108, 99, 255, 0.3);
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    .btn-nav-cta:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(108, 99, 255, 0.45);
        color: white !important;
    }

    /* Mobile Toggler */
    .navbar-toggler {
        border: none;
        background: none;
        padding: 6px;
        display: flex;
        flex-direction: column;
        gap: 5px;
        cursor: pointer;
    }
    .navbar-toggler:focus { box-shadow: none; }
    .toggler-bar {
        display: block;
        width: 24px; height: 2px;
        background: #6C63FF;
        border-radius: 2px;
        transition: all 0.3s ease;
    }

    /* Mobile collapse */
    @media (max-width: 991.98px) {
        .navbar-nav {
            padding: 12px 0;
            gap: 4px;
        }
        .navbar-nav .nav-link {
            padding: 10px 12px !important;
        }
        .nav-cta {
            padding: 12px 0 4px;
        }
        .btn-nav-cta {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<script>
    // Sticky nav shadow on scroll
    window.addEventListener('scroll', function() {
        const nav = document.getElementById('mainNav');
        if (nav) {
            nav.classList.toggle('scrolled', window.scrollY > 20);
        }
    });
</script>
