@extends('layouts.master')
@section('title', 'Verify your email — TinyUrls')
@section('meta_description', 'Confirm or update your email to securely access your TinyUrls workspace.')
@section('styles')
<style>
.verification-wrap{max-width:720px;margin:48px auto 72px;padding:0 16px}.verification-card{background:#fff;border:1px solid #e5e1f0;border-radius:24px;padding:clamp(22px,4vw,40px);box-shadow:0 16px 45px #25134d08}.verification-icon{display:grid;place-items:center;width:56px;height:56px;background:#eee9ff;color:#6242db;border-radius:16px;margin-bottom:22px;font-size:24px}.verification-card h1{font-size:clamp(24px,4vw,32px);font-weight:800}.verification-card p{color:#69647a;line-height:1.7}.verification-address{overflow-wrap:anywhere;font-weight:700;color:#282137}.verification-actions{display:flex;gap:12px;flex-wrap:wrap;margin:24px 0}.verification-deadline{background:#f6f4fc;border-radius:14px;padding:16px;font-size:14px}.verification-change{border-top:1px solid #eee8f6;margin-top:26px;padding-top:24px}.verification-change summary{cursor:pointer;font-weight:700;color:#533bb6}.verification-change form{margin-top:20px}.verification-change label{display:block;font-weight:600;margin:16px 0 8px}.verification-change input{width:100%;min-height:48px;border:1px solid #ddd6ee;border-radius:12px;padding:12px}.verification-change button{margin-top:20px}.verification-card .alert{overflow-wrap:anywhere}.verification-card button:focus-visible,.verification-change summary:focus-visible{outline:3px solid #9f89ed;outline-offset:3px}
</style>
<style>.verification-card .btn{min-height:46px;border-radius:12px;padding:11px 18px;font-weight:700}.verification-card .btn-primary{background:#6845dc;border-color:#6845dc}.verification-card .btn-primary:hover{background:#5734c8;border-color:#5734c8}</style>
@endsection
@section('content')
<main class="verification-wrap">
    <div class="verification-card">
        <div class="verification-icon"><i class="fas fa-envelope" aria-hidden="true"></i></div>
        <h1>{{ $user->hasVerifiedEmail() ? 'Your email is verified' : 'One last step: verify your email' }}</h1>
        <p>{{ $user->hasVerifiedEmail() ? 'Your account is ready. You can also update your email below.' : (config('account_security.enforce_verified') ? 'Confirm your email to unlock your workspace and account tools.' : 'Confirm your email before the account deadline to keep access and make account recovery reliable.') }}</p>
        <div class="verification-address">{{ $user->email }}</div>
        @if(session('status'))<div class="alert alert-success mt-3" role="status">{{ session('status') }}</div>@endif
        @if(session('error'))<div class="alert alert-warning mt-3" role="alert">{{ session('error') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger mt-3" role="alert"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @if(!$user->hasVerifiedEmail())
            @if(config('account_security.otp_enabled'))
                <p class="mt-3">Enter the six-digit code sent to your email. Codes expire after 10 minutes. Check your spam folder too.</p>
                <form method="POST" action="{{ route('verification.code') }}">
                    @csrf
                    <label for="verification-code">Verification code</label>
                    <input id="verification-code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required style="display:block;width:100%;min-height:52px;border:1px solid #ddd6ee;border-radius:12px;padding:12px;letter-spacing:.3em;margin:10px 0 16px;">
                    <button class="btn btn-primary" type="submit">Confirm email</button>
                </form>
            @else
                <p class="mt-3">Open the verification email and select “Verify email address.” Check your spam folder too. Each link expires in 60 minutes.</p>
            @endif
            <div class="verification-actions">
                @unless(config('account_security.enforce_verified'))
                    <a class="btn btn-outline-secondary" href="{{ route('dashboard') }}">Continue to workspace</a>
                @endunless
                <form method="POST" action="{{ route('verification.send') }}">@csrf<button class="btn btn-primary" type="submit">Resend verification email</button></form>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-secondary" type="submit">Sign out</button></form>
            </div>
            <div class="verification-deadline">
                @if($user->verification_due_at)
                    Verify by <strong>{{ $user->verification_due_at->format('j M Y, H:i') }} UTC</strong>.
                @endif
                Unverified accounts are scheduled for removal after one month. Changing your email does not extend this deadline. Public links are preserved. Admin and billing-linked accounts require manual review before removal.
            </div>
        @else
            <a class="btn btn-primary mt-3" href="{{ route('dashboard') }}">Open workspace</a>
        @endif
        <details class="verification-change" @if($errors->any()) open @endif>
            <summary>Wrong or unused email? Use another address</summary>
            <p class="mt-3">Enter an email you can access and your current TinyUrls password. You’ll need to verify the new address. API tokens will be revoked for security.</p>
            <form method="POST" action="{{ route('verification.email') }}">
                @csrf @method('PUT')
                <label for="verification-email">New email address</label>
                <input id="verification-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
                <label for="verification-password">Current password</label>
                <input id="verification-password" type="password" name="password" autocomplete="current-password" maxlength="4096" required>
                <button class="btn btn-primary" type="submit">Update email and verify</button>
            </form>
        </details>
        <p class="mt-4 mb-0 small">Need help? <a href="mailto:zehntechnology@gmail.com">Contact TinyUrls support</a>.</p>
    </div>
</main>
@endsection
