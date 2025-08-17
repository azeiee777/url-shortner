<!-- Modern Header -->
<nav class="navbar navbar-expand-lg navbar-light shadow-sm"
    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); backdrop-filter: blur(10px);">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-white" href="{{ url('/') }}"
            style="position: relative; z-index: 1000; font-size: 1.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">
            <span
                style="background: linear-gradient(45deg, #ff6b6b, #4ecdc4); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Tiny</span>
            Urls
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation" style="box-shadow: none;">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link text-white fw-medium px-3 py-2 rounded-pill transition-all"
                        href="{{ route('about') }}"
                        style="transition: all 0.3s ease; background: {{ request()->routeIs('about') ? 'rgba(255,255,255,0.2)' : 'transparent' }};"
                        onmouseover="if(!this.classList.contains('active-page')) this.style.background='rgba(255,255,255,0.2)'"
                        onmouseout="if(!this.classList.contains('active-page')) this.style.background='transparent'"
                        @if (request()->routeIs('about')) class="active-page" @endif>
                        About
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-medium px-3 py-2 rounded-pill transition-all"
                        href="{{ route('privacy') }}"
                        style="transition: all 0.3s ease; background: {{ request()->routeIs('privacy') ? 'rgba(255,255,255,0.2)' : 'transparent' }};"
                        onmouseover="if(!this.classList.contains('active-page')) this.style.background='rgba(255,255,255,0.2)'"
                        onmouseout="if(!this.classList.contains('active-page')) this.style.background='transparent'"
                        @if (request()->routeIs('privacy')) class="active-page" @endif>
                        Privacy
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-medium px-3 py-2 rounded-pill transition-all"
                        href="{{ route('contact') }}"
                        style="transition: all 0.3s ease; background: {{ request()->routeIs('contact') ? 'rgba(255,255,255,0.2)' : 'transparent' }};"
                        onmouseover="if(!this.classList.contains('active-page')) this.style.background='rgba(255,255,255,0.2)'"
                        onmouseout="if(!this.classList.contains('active-page')) this.style.background='transparent'"
                        @if (request()->routeIs('contact')) class="active-page" @endif>
                        Contact
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
