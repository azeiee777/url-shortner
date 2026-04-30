@extends('layouts.master')

@section('title', 'Sign In — TinyUrls.in')
@section('meta_description', 'Sign in to your TinyUrls account to manage your short links, view history, and track your URLs.')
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
.auth-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.25;
}
.auth-orb-1 { width: 300px; height: 300px; background: #4F46E5; top: -80px; right: 10%; }
.auth-orb-2 { width: 200px; height: 200px; background: #7C3AED; bottom: -60px; left: 5%; }

.auth-hero-title {
    font-size: clamp(1.8rem, 4vw, 2.4rem);
    font-weight: 800;
    color: #fff;
    line-height: 1.2;
    position: relative;
}
.auth-hero-sub {
    color: rgba(255,255,255,0.6);
    font-size: 1rem;
    position: relative;
}

.auth-card {
    background: #fff;
    border: 1px solid rgba(79,70,229,0.1);
    border-radius: 24px;
    padding: 40px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 24px 64px rgba(79,70,229,0.14);
    margin-top: -20px;
    position: relative;
    z-index: 2;
}

.form-label {
    font-weight: 600;
    font-size: 0.9rem;
    color: #09090B;
    margin-bottom: 6px;
}
.form-control-premium {
    border: 1.5px solid rgba(79,70,229,0.2);
    border-radius: 12px;
    padding: 12px 16px;
    font-size: 0.95rem;
    color: #09090B;
    background: #FAFAF8;
    transition: all 0.2s ease;
    width: 100%;
}
.form-control-premium:focus {
    outline: none;
    border-color: #4F46E5;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(79,70,229,0.12);
}
.form-control-premium.is-invalid {
    border-color: #E11D48;
    background: #fff5f7;
}
.form-control-premium::placeholder { color: #A1A1AA; }

.input-icon-wrap { position: relative; }
.input-icon {
    position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
    color: #A1A1AA; font-size: 0.9rem; pointer-events: none;
}
.input-icon-wrap .form-control-premium { padding-left: 40px; }

.btn-auth {
    width: 100%;
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    color: #fff;
    border: none;
    border-radius: 50px;
    padding: 14px;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    box-shadow: 0 4px 20px rgba(79,70,229,0.35);
    transition: all 0.3s ease;
}
.btn-auth:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(79,70,229,0.5);
}
.btn-auth:active { transform: translateY(0); }

.auth-divider {
    display: flex; align-items: center; gap: 12px;
    color: #A1A1AA; font-size: 0.85rem; margin: 20px 0;
}
.auth-divider::before, .auth-divider::after {
    content: ''; flex: 1; height: 1px; background: rgba(0,0,0,0.08);
}

.auth-link {
    color: #4F46E5; font-weight: 600; text-decoration: none;
    transition: color 0.2s;
}
.auth-link:hover { color: #7C3AED; text-decoration: underline; }

.error-msg {
    color: #E11D48; font-size: 0.82rem; margin-top: 5px;
    display: flex; align-items: center; gap: 5px;
}

.remember-row {
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;
}
.form-check-input:checked { background-color: #4F46E5; border-color: #4F46E5; }

.benefit-pill {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(79,70,229,0.08);
    border: 1px solid rgba(79,70,229,0.15);
    border-radius: 50px;
    padding: 5px 12px;
    font-size: 0.78rem; font-weight: 600; color: #4F46E5;
}

.alert-success-custom {
    background: #f0fdf4; border: 1px solid #86efac;
    color: #166534; border-radius: 12px; padding: 12px 16px;
    font-size: 0.9rem; display: flex; align-items: center; gap: 8px;
}
.alert-error-custom {
    background: #fff1f2; border: 1px solid #fda4af;
    color: #9f1239; border-radius: 12px; padding: 12px 16px;
    font-size: 0.9rem; display: flex; align-items: center; gap: 8px;
}
</style>
@endsection

@section('content')
<!-- Hero -->
<div class="auth-hero">
    <div class="auth-orb auth-orb-1"></div>
    <div class="auth-orb auth-orb-2"></div>
    <div class="container text-center" style="position:relative;">
        <div class="section-label mb-3">
            <i class="fas fa-lock"></i> Member Area
        </div>
        <h1 class="auth-hero-title">Welcome back</h1>
        <p class="auth-hero-sub mt-2">Sign in to manage your short links & track your history</p>
        <div class="d-flex justify-content-center flex-wrap gap-2 mt-3">
            <span class="benefit-pill"><i class="fas fa-chart-line"></i> Track all your links</span>
            <span class="benefit-pill"><i class="fas fa-history"></i> Full link history</span>
            <span class="benefit-pill"><i class="fas fa-trash-alt"></i> Delete anytime</span>
        </div>
    </div>
</div>

<section class="section-pad" style="padding-top: 0; padding-bottom: 80px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-8 col-lg-5">

                <div class="auth-card">
                    <h2 class="fw-800 text-dark mb-1" style="font-size:1.5rem;">Sign In</h2>
                    <p class="text-muted mb-4" style="font-size:0.9rem;">
                        Don't have an account? <a href="{{ route('register') }}" class="auth-link">Create one free</a>
                    </p>

                    @if (session('status'))
                        <div class="alert-success-custom mb-4">
                            <i class="fas fa-check-circle"></i> {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->has('email') && !$errors->has('password'))
                        <div class="alert-error-custom mb-4">
                            <i class="fas fa-exclamation-circle"></i> {{ $errors->first('email') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" novalidate>
                        @csrf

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
                                    placeholder="Your password"
                                    autocomplete="current-password"
                                    required
                                    style="padding-right: 44px;"
                                >
                                <button type="button" class="btn-toggle-pw" onclick="togglePw('password', this)" aria-label="Toggle password visibility" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#A1A1AA;cursor:pointer;padding:4px;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="error-msg"><i class="fas fa-circle-exclamation"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Remember + Forgot -->
                        <div class="remember-row mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" for="remember" style="font-size:0.9rem; color:#52525B;">
                                    Remember me
                                </label>
                            </div>
                            <a href="{{ route('password.request') }}" class="auth-link" style="font-size:0.9rem;">
                                Forgot password?
                            </a>
                        </div>

                        <button type="submit" class="btn-auth">
                            <i class="fas fa-sign-in-alt me-2"></i> Sign In
                        </button>
                    </form>

                    <div class="auth-divider">or</div>

                    <div class="text-center">
                        <p style="font-size:0.9rem; color:#52525B;">
                            New to TinyUrls?
                            <a href="{{ route('register') }}" class="auth-link">Create a free account</a>
                        </p>
                    </div>
                </div>

                <!-- Guest nudge -->
                <div class="text-center mt-4">
                    <a href="{{ route('home') }}" style="color:#A1A1AA; font-size:0.85rem; text-decoration:none;">
                        <i class="fas fa-arrow-left me-1"></i> Continue without signing in
                    </a>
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
</script>
@endsection
