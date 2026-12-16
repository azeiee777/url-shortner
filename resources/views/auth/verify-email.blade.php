@extends('layouts.master', ['suppressAds' => true])
@section('title', 'Confirm your email | TinyUrls')
@section('meta_description', 'Confirm or change the email address on your TinyUrls account.')
@php($verified = $user->hasVerifiedEmail())
@section('content')
<div class="auth single"><div class="auth-form"><div class="stack" style="--gap:20px">
    <div>
        <h1>{{ $verified ? 'Your email is confirmed' : 'Confirm your email' }}</h1>
        <p class="muted break" style="margin-top:10px">{{ $verified ? 'You can use every tool on your plan with' : (config('account_security.otp_enabled') ? 'Enter the six-digit code we sent to' : 'Open the link we sent to') }} <strong>{{ $user->email }}</strong></p>
    </div>
    <x-flash/>
    @unless($verified)
    <div class="frame guarded"><x-buddy who="share"/><div class="card stack" style="--gap:18px">
        @if(config('account_security.otp_enabled'))
            <form method="POST" action="{{ route('verification.code') }}" class="stack">
                @csrf
                <div class="field"><label for="verification-code">Verification code</label><input class="input code-input" id="verification-code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required autofocus @error('code') aria-invalid="true" aria-describedby="code-error" @enderror>@error('code')<p class="error" id="code-error"><x-icon name="circle-alert"/> {{ $message }}</p>@enderror</div>
                <button class="btn iris lg" type="submit" data-busy="Checking…"><span>Confirm email</span></button>
            </form>
            <p class="hint">Codes last 10 minutes. Check your spam folder too.</p>
        @else
            <p class="muted">The link lasts 60 minutes. Check your spam folder too.</p>
        @endif
        <div class="row">
            <form method="POST" action="{{ route('verification.send') }}">@csrf<button class="btn quiet" type="submit">{{ config('account_security.otp_enabled') ? 'Send a new code' : 'Send a new link' }}</button></form>
            @unless(config('account_security.enforce_verified'))<a class="btn quiet" href="{{ route('dashboard') }}">Continue to workspace</a>@endunless
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn ghost" type="submit">Sign out</button></form>
        </div>
        <p class="hint">@if($user->verification_due_at)Please confirm by <strong>{{ $user->verification_due_at->format('j M Y, H:i') }} UTC</strong>. @endif Accounts that stay unconfirmed for one month are closed. Changing your address does not extend this, and your public links keep working.</p>
    </div></div>
    @else
    <a class="btn iris lg" href="{{ route('dashboard') }}">Open workspace</a>
    @endunless
    <details class="card" @if($errors->hasAny(['email', 'password'])) open @endif>
        <summary><strong>Use another address</strong></summary>
        <form method="POST" action="{{ route('verification.email') }}" class="stack" style="--gap:16px;margin-top:16px">
            @csrf @method('PUT')
            <p class="small muted">You will confirm the new address next. API keys are revoked for safety.</p>
            <x-field name="email" id="verification-email" type="email" label="New email address" autocomplete="email" maxlength="255" required/>
            <x-field name="password" id="verification-password" type="password" label="Current password" autocomplete="current-password" maxlength="4096" required/>
            <button class="btn" type="submit" data-busy="Saving…"><span>Change email</span></button>
        </form>
    </details>
    <p class="small muted">Stuck? Email <a href="mailto:{{ config('brand.support_email') }}">{{ config('brand.support_email') }}</a>.</p>
</div></div></div>
@endsection
