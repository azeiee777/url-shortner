@extends('layouts.master')

@section('title', 'Set New Password — TinyUrls.in')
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
.auth-orb-1 { width: 250px; height: 250px; background: #7C3AED; top: -60px; left: 15%; }
.auth-card {
    background: #fff; border: 1px solid rgba(79,70,229,0.1);
    border-radius: 24px; padding: 40px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 24px 64px rgba(79,70,229,0.14);
    margin-top: -20px; position: relative; z-index: 2;
}
.form-label { font-weight: 600; font-size: 0.9rem; color: #09090B; margin-bottom: 6px; }
.form-control-premium {
    border: 1.5px solid rgba(79,70,229,0.2); border-radius: 12px;
    padding: 12px 44px 12px 40px; font-size: 0.95rem; color: #09090B;
    background: #FAFAF8; transition: all 0.2s ease; width: 100%;
}
.form-control-premium:focus { outline: none; border-color: #4F46E5; background: #fff; box-shadow: 0 0 0 3px rgba(79,70,229,0.12); }
.form-control-premium.is-invalid { border-color: #E11D48; background: #fff5f7; }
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
.error-msg { color: #E11D48; font-size: 0.82rem; margin-top: 5px; }
.auth-link { color: #4F46E5; font-weight: 600; text-decoration: none; }
.auth-link:hover { color: #7C3AED; text-decoration: underline; }
</style>
@endsection

@section('content')
<div class="auth-hero">
    <div class="auth-orb auth-orb-1"></div>
    <div class="container text-center" style="position:relative;">
        <div class="section-label mb-3"><i class="fas fa-shield-halved"></i> Secure Reset</div>
        <h1 style="font-size:clamp(1.8rem,4vw,2.4rem);font-weight:800;color:#fff;">Set a new password</h1>
        <p style="color:rgba(255,255,255,0.6);font-size:1rem;margin-top:8px;">Choose a strong password for your account</p>
    </div>
</div>

<section class="section-pad" style="padding-top:0; padding-bottom:80px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5">
                <div class="auth-card">
                    <h2 class="fw-800 text-dark mb-1" style="font-size:1.4rem;">Create new password</h2>
                    <p class="text-muted mb-4" style="font-size:0.9rem;">Your new password must be at least 8 characters long.</p>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="mb-4">
                            <label class="form-label" for="email">Email address</label>
                            <div class="input-icon-wrap">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" name="email" id="email"
                                    class="form-control-premium @error('email') is-invalid @enderror"
                                    value="{{ old('email', $email ?? '') }}"
                                    placeholder="your@email.com" required
                                    style="padding-right:16px;">
                            </div>
                            @error('email')
                                <p class="error-msg"><i class="fas fa-circle-exclamation me-1"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="password">New password</label>
                            <div class="input-icon-wrap" style="position:relative;">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" name="password" id="password"
                                    class="form-control-premium @error('password') is-invalid @enderror"
                                    placeholder="Minimum 8 characters" required autocomplete="new-password">
                                <button type="button" onclick="togglePw('password', this)" aria-label="Toggle password visibility" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#A1A1AA;cursor:pointer;padding:4px;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="error-msg"><i class="fas fa-circle-exclamation me-1"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <label class="form-label" for="password_confirmation">Confirm new password</label>
                            <div class="input-icon-wrap" style="position:relative;">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="form-control-premium"
                                    placeholder="Repeat your new password" required autocomplete="new-password">
                                <button type="button" onclick="togglePw('password_confirmation', this)" aria-label="Toggle confirmation password visibility" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#A1A1AA;cursor:pointer;padding:4px;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn-auth">
                            <i class="fas fa-check me-2"></i> Reset Password
                        </button>
                    </form>

                    <div class="text-center mt-4" style="font-size:0.9rem; color:#52525B;">
                        <a href="{{ route('login') }}" class="auth-link">Back to sign in</a>
                    </div>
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
