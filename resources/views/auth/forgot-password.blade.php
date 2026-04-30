@extends('layouts.master')

@section('title', 'Reset Password — TinyUrls.in')
@section('robots', 'noindex, nofollow')

@section('styles')
<style>
.auth-hero {
    background: linear-gradient(135deg, #07070F 0%, #1a1040 100%);
    padding: 60px 0 40px; position: relative; overflow: hidden;
}
.auth-hero::before {
    content: ''; position: absolute; inset: 0;
    background-image: radial-gradient(rgba(79,70,229,0.15) 1px, transparent 1px);
    background-size: 28px 28px;
}
.auth-orb { position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.25; }
.auth-orb-1 { width: 250px; height: 250px; background: #4F46E5; top: -60px; right: 15%; }
.auth-card {
    background: #fff; border: 1px solid rgba(79,70,229,0.1);
    border-radius: 24px; padding: 40px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 24px 64px rgba(79,70,229,0.14);
    margin-top: -20px; position: relative; z-index: 2;
}
.form-label { font-weight: 600; font-size: 0.9rem; color: #09090B; margin-bottom: 6px; }
.form-control-premium {
    border: 1.5px solid rgba(79,70,229,0.2); border-radius: 12px;
    padding: 12px 16px 12px 40px; font-size: 0.95rem; color: #09090B;
    background: #FAFAF8; transition: all 0.2s ease; width: 100%;
}
.form-control-premium:focus { outline: none; border-color: #4F46E5; background: #fff; box-shadow: 0 0 0 3px rgba(79,70,229,0.12); }
.form-control-premium::placeholder { color: #A1A1AA; }
.input-icon-wrap { position: relative; }
.input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #A1A1AA; font-size: 0.9rem; pointer-events: none; }
.btn-auth {
    width: 100%; background: linear-gradient(135deg, #4F46E5, #7C3AED);
    color: #fff; border: none; border-radius: 50px; padding: 14px;
    font-weight: 700; font-size: 1rem; cursor: pointer;
    box-shadow: 0 4px 20px rgba(79,70,229,0.35); transition: all 0.3s ease;
}
.btn-auth:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(79,70,229,0.5); }
.auth-link { color: #4F46E5; font-weight: 600; text-decoration: none; }
.auth-link:hover { color: #7C3AED; text-decoration: underline; }
.alert-success-custom { background: #f0fdf4; border: 1px solid #86efac; color: #166534; border-radius: 12px; padding: 14px 16px; font-size: 0.9rem; }
.error-msg { color: #E11D48; font-size: 0.82rem; margin-top: 5px; }
</style>
@endsection

@section('content')
<div class="auth-hero">
    <div class="auth-orb auth-orb-1"></div>
    <div class="container text-center" style="position:relative;">
        <div class="section-label mb-3"><i class="fas fa-key"></i> Password Reset</div>
        <h1 style="font-size:clamp(1.8rem,4vw,2.4rem);font-weight:800;color:#fff;">Forgot your password?</h1>
        <p style="color:rgba(255,255,255,0.6);font-size:1rem;margin-top:8px;">No worries — we'll send a reset link to your email</p>
    </div>
</div>

<section class="section-pad" style="padding-top:0; padding-bottom:80px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5">
                <div class="auth-card">
                    <h2 class="fw-800 text-dark mb-1" style="font-size:1.4rem;">Reset your password</h2>
                    <p class="text-muted mb-4" style="font-size:0.9rem;">Enter your account email and we'll send you a reset link.</p>

                    @if (session('status'))
                        <div class="alert-success-custom mb-4">
                            <i class="fas fa-check-circle me-2 text-success"></i> {{ session('status') }}
                        </div>
                    @else
                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <div class="mb-4">
                                <label class="form-label" for="email">Email address</label>
                                <div class="input-icon-wrap">
                                    <i class="fas fa-envelope input-icon"></i>
                                    <input type="email" name="email" id="email"
                                        class="form-control-premium @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}" placeholder="you@example.com" required>
                                </div>
                                @error('email')
                                    <p class="error-msg mt-1"><i class="fas fa-circle-exclamation me-1"></i> {{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" class="btn-auth">
                                <i class="fas fa-paper-plane me-2"></i> Send Reset Link
                            </button>
                        </form>
                    @endif

                    <div class="text-center mt-4" style="font-size:0.9rem; color:#52525B;">
                        Remembered it? <a href="{{ route('login') }}" class="auth-link">Back to sign in</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
