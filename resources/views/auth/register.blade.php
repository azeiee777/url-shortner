@extends('layouts.master', ['suppressAds' => true])
@section('title', 'Create a free account | TinyUrls')
@section('meta_description', 'Create a free TinyUrls account to shorten links, make QR codes and see your clicks. No card needed.')
@section('content')
<div class="auth">
    <div class="auth-form"><div class="stack" style="--gap:20px">
        <h1>{{ session('pending_link') ? 'One step from your short link' : 'Create your free account' }}</h1>
        <x-flash/>
        @if(session('pending_link'))<x-notice icon="link">We saved <strong class="break">{{ \Illuminate\Support\Str::limit(preg_replace('~^https?://~', '', session('pending_link')), 60) }}</strong>. It will be waiting in your workspace.</x-notice>@endif
        <div class="frame"><div class="card">
            <form method="POST" action="{{ route('register') }}" class="stack" style="--gap:18px">
                @csrf
                <div class="hp" aria-hidden="true"><label for="company_website">Leave this empty</label><input id="company_website" name="company_website" type="text" tabindex="-1" autocomplete="off"></div>
                <x-field name="name" label="Your name" autocomplete="name" maxlength="100" required/>
                <x-field name="email" type="email" label="Email address" autocomplete="username" maxlength="255" hint="We send a code here to confirm it is yours." required/>
                <div class="stack" style="--gap:8px">
                    <x-field name="password" type="password" label="Password" autocomplete="new-password" minlength="8" maxlength="4096" hint="At least 8 characters. A short phrase works well." required/>
                    <div class="strength" data-strength="password"><i></i></div>
                    <p class="hint" id="password-strength" role="status"></p>
                </div>
                <x-field name="password_confirmation" type="password" label="Repeat password" autocomplete="new-password" minlength="8" maxlength="4096" required/>
                <button type="submit" class="btn iris lg" data-busy="Creating your account…"><span>Create account</span></button>
                <p class="hint">By continuing you agree to our <a href="{{ route('terms') }}">terms</a> and <a href="{{ route('privacy') }}">privacy policy</a>.</p>
            </form>
        </div></div>
        <p class="muted">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
    </div></div>
    <div class="auth-side"><div><h2>Free, and useful from the first link.</h2><ul class="ticks">
            <li><x-icon name="check"/><span>Short links with names you choose</span></li>
            <li><x-icon name="check"/><span>QR codes with your colours and logo</span></li>
            <li><x-icon name="check"/><span>30 days of click analytics</span></li>
            <li><x-icon name="check"/><span>Your name and email are stored encrypted</span></li>
        </ul></div><div class="cast" aria-hidden="true">@foreach(['link', 'shield', 'qr', 'share'] as $who)<x-buddy :who="$who"/>@endforeach</div></div>
</div>
@endsection
