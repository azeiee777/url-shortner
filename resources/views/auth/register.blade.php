@extends('layouts.master')

@section('title', 'Create Free Account — TinyUrls.in')
@section('meta_description', 'Create a free TinyUrls account to save, manage, and track all your shortened links in one place.')
@section('robots', 'noindex, nofollow')

@section('styles')
<style>
.auth-hero {
    background: linear-gradient(135deg, #07070F 0%, #1a1040 100%);
    padding: 60px 0 40px;
    position: relative;
    overflow: hidden;
}
.auth-hero::before {
    content: '';
    position: absolute; inset: 0;
    background-image: radial-gradient(rgba(79,70,229,0.15) 1px, transparent 1px);
    background-size: 28px 28px;
}
.auth-orb { position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.25; }
.auth-orb-1 { width: 300px; height: 300px; background: #7C3AED; top: -80px; left: 10%; }
.auth-orb-2 { width: 200px; height: 200px; background: #4F46E5; bottom: -60px; right: 5%; }

.auth-hero-title { font-size: clamp(1.8rem, 4vw, 2.4rem); font-weight: 800; color: #fff; line-height: 1.2; position: relative; }
.auth-hero-sub   { color: rgba(255,255,255,0.6); font-size: 1rem; position: relative; }

.auth-card {
    background: #fff;
    border: 1px solid rgba(79,70,229,0.1);
    border-radius: 24px;
    padding: 40px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 24px 64px rgba(79,70,229,0.14);
    margin-top: -20px; position: relative; z-index: 2;
}

.form-label { font-weight: 600; font-size: 0.9rem; color: #09090B; margin-bottom: 6px; }
.form-control-premium {
    border: 1.5px solid rgba(79,70,229,0.2); border-radius: 12px;
    padding: 12px 16px; font-size: 0.95rem; color: #09090B;
    background: #FAFAF8; transition: all 0.2s ease; width: 100%;
}
.form-control-premium:focus {
    outline: none; border-color: #4F46E5; background: #fff;
    box-shadow: 0 0 0 3px rgba(79,70,229,0.12);
}
.form-control-premium.is-invalid { border-color: #E11D48; background: #fff5f7; }
.form-control-premium::placeholder { color: #A1A1AA; }
.input-icon-wrap { position: relative; }
.input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #A1A1AA; font-size: 0.9rem; pointer-events: none; }
.input-icon-wrap .form-control-premium { padding-left: 40px; }

.btn-auth {
    width: 100%;
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    color: #fff; border: none; border-radius: 50px; padding: 14px;
    font-weight: 700; font-size: 1rem; cursor: pointer;
    box-shadow: 0 4px 20px rgba(79,70,229,0.35); transition: all 0.3s ease;
}
.btn-auth:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(79,70,229,0.5); }
.btn-auth:active { transform: translateY(0); }

.auth-link { color: #4F46E5; font-weight: 600; text-decoration: none; transition: color 0.2s; }
.auth-link:hover { color: #7C3AED; text-decoration: underline; }
.error-msg { color: #E11D48; font-size: 0.82rem; margin-top: 5px; display: flex; align-items: center; gap: 5px; }

.password-strength { height: 4px; border-radius: 2px; margin-top: 8px; background: #eee; overflow: hidden; }
.password-strength-bar { height: 100%; border-radius: 2px; transition: all 0.3s ease; width: 0; }

.benefit-pill {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(79,70,229,0.08); border: 1px solid rgba(79,70,229,0.15);
    border-radius: 50px; padding: 5px 12px; font-size: 0.78rem; font-weight: 600; color: #4F46E5;
}

.perks-list { list-style: none; padding: 0; margin: 0; }
.perks-list li { display: flex; align-items: center; gap: 10px; padding: 8px 0; font-size: 0.9rem; color: #52525B; border-bottom: 1px solid rgba(0,0,0,0.05); }
.perks-list li:last-child { border-bottom: none; }
.perk-icon { width: 28px; height: 28px; border-radius: 8px; background: linear-gradient(135deg,#4F46E5,#7C3AED); display:flex;align-items:center;justify-content:center; color:#fff; font-size:0.75rem; flex-shrink:0; }
</style>
@endsection

@section('content')
<!-- Hero -->
<div class="auth-hero">
    <div class="auth-orb auth-orb-1"></div>
    <div class="auth-orb auth-orb-2"></div>
    <div class="container text-center" style="position:relative;">
        <div class="section-label mb-3">
            <i class="fas fa-wand-magic-sparkles" aria-hidden="true"></i> Free Forever
        </div>
        <h1 class="auth-hero-title">Create your free account</h1>
        <p class="auth-hero-sub mt-2">Create your account, verify your email, and start managing your links.</p>
        <div class="d-flex justify-content-center flex-wrap gap-2 mt-3">
            <span class="benefit-pill"><i class="fas fa-bolt"></i> 30 seconds to sign up</span>
            <span class="benefit-pill"><i class="fas fa-infinity"></i> Unlimited links</span>
            <span class="benefit-pill"><i class="fas fa-shield-halved"></i> No credit card</span>
        </div>
    </div>
</div>

<section class="section-pad" style="padding-top: 0; padding-bottom: 80px;">
    <div class="container">
        <div class="row justify-content-center g-4">

            <!-- Register Form -->
            <div class="col-12 col-md-8 col-lg-5">
                <div class="auth-card">
                    <h2 class="fw-800 text-dark mb-1" style="font-size:1.5rem;">Get started free</h2>
                    <p class="text-muted mb-4" style="font-size:0.9rem;">
                        Already have an account? <a href="{{ route('login') }}" class="auth-link">Sign in</a>
                    </p>

                    <form method="POST" action="{{ route('register') }}" novalidate>
                        @csrf

                        <!-- Name -->
                        <div class="mb-4">
                            <label class="form-label" for="name">Full name</label>
                            <div class="input-icon-wrap">
                                <i class="fas fa-user input-icon"></i>
                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="form-control-premium @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}"
                                    placeholder="Your name"
                                    autocomplete="name"
                                    required
                                >
                            </div>
                            @error('name')
                                <p class="error-msg"><i class="fas fa-circle-exclamation"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label class="form-label" for="email">Email address</label>
                            <div class="input-icon-wrap">
                                <i class="fas fa-envelope input-icon"></i>
                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="form-control-premium @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}"
                                    placeholder="you@example.com"
                                    autocomplete="email"
                                    required
                                >
                            </div>
                            @error('email')
                                <p class="error-msg"><i class="fas fa-circle-exclamation"></i> {{ $message }}</p>
                            @enderror
                            <p class="small text-muted mt-2">Use an email you can access. You can start using your workspace immediately; verify within one month to avoid account removal.</p>
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <label class="form-label" for="password">Password</label>
                            <div class="input-icon-wrap" style="position:relative;">
                                <i class="fas fa-lock input-icon"></i>
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control-premium @error('password') is-invalid @enderror"
                                    placeholder="Minimum 8 characters"
                                    autocomplete="new-password"
                                    required
                                    oninput="checkStrength(this.value)"
                                    style="padding-right: 44px;"
                                >
                                <button type="button" onclick="togglePw('password', this)" aria-label="Toggle password" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#A1A1AA;cursor:pointer;padding:4px;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength">
                                <div class="password-strength-bar" id="strengthBar"></div>
                            </div>
                            <p id="strengthText" style="font-size:0.78rem; margin-top:4px; color:#A1A1AA;"></p>
                            @error('password')
                                <p class="error-msg"><i class="fas fa-circle-exclamation"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-5">
                            <label class="form-label" for="password_confirmation">Confirm password</label>
                            <div class="input-icon-wrap" style="position:relative;">
                                <i class="fas fa-lock input-icon"></i>
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    id="password_confirmation"
                                    class="form-control-premium"
                                    placeholder="Repeat your password"
                                    autocomplete="new-password"
                                    required
                                    style="padding-right: 44px;"
                                >
                                <button type="button" onclick="togglePw('password_confirmation', this)" aria-label="Toggle password" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#A1A1AA;cursor:pointer;padding:4px;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn-auth">
                            <i class="fas fa-user-plus me-2"></i> Create Free Account
                        </button>

                        <p class="text-center mt-3" style="font-size:0.8rem; color:#A1A1AA;">
                            By signing up you agree to our
                            <a href="{{ route('privacy') }}" class="auth-link" style="font-size:0.8rem;">Privacy Policy</a>
                        </p>
                    </form>
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('home') }}" style="color:#A1A1AA; font-size:0.85rem; text-decoration:none;">
                        <i class="fas fa-arrow-left me-1"></i> Continue without signing in
                    </a>
                </div>
            </div>

            <!-- Benefits sidebar -->
            <div class="col-12 col-md-8 col-lg-4 d-flex flex-column justify-content-start">
                <div class="auth-card" style="margin-top: -20px;">
                    <div class="section-label mb-3">
                        <i class="fas fa-star"></i> Why sign up?
                    </div>
                    <ul class="perks-list">
                        <li>
                            <div class="perk-icon"><i class="fas fa-history"></i></div>
                            <div><strong>Full link history</strong> — see every URL you've shortened</div>
                        </li>
                        <li>
                            <div class="perk-icon"><i class="fas fa-trash-alt"></i></div>
                            <div><strong>Delete links</strong> — remove any link from your dashboard</div>
                        </li>
                        <li>
                            <div class="perk-icon"><i class="fas fa-copy"></i></div>
                            <div><strong>One-click copy</strong> — copy any saved link instantly</div>
                        </li>
                        <li>
                            <div class="perk-icon"><i class="fas fa-shield-halved"></i></div>
                            <div><strong>Safe links only</strong> — every URL is scanned before saving</div>
                        </li>
                        <li>
                            <div class="perk-icon"><i class="fas fa-infinity"></i></div>
                            <div><strong>Free forever</strong> — free essentials, with optional paid upgrades</div>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
function togglePw(id, btn) {
    const input = document.getElementById(id);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

function checkStrength(val) {
    const bar  = document.getElementById('strengthBar');
    const text = document.getElementById('strengthText');
    let score  = 0;
    if (val.length >= 8)  score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        { color: '#E11D48', label: 'Weak',      w: '25%'  },
        { color: '#D97706', label: 'Fair',      w: '50%'  },
        { color: '#059669', label: 'Good',      w: '75%'  },
        { color: '#059669', label: 'Strong',    w: '100%' },
    ];
    const l = levels[Math.max(0, score - 1)];
    if (val.length === 0) {
        bar.style.width = '0'; text.textContent = '';
    } else {
        bar.style.width      = l.w;
        bar.style.background = l.color;
        text.textContent     = l.label;
        text.style.color     = l.color;
    }
}
</script>
@endsection
