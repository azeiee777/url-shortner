@extends('layouts.master', ['suppressAds' => true])
@section('title', 'Sign in | TinyUrls')
@section('meta_description', 'Sign in to manage your short links, QR codes and click analytics.')
@section('content')
<div class="auth">
    <div class="auth-form"><div class="stack" style="--gap:20px">
        <h1>Welcome back</h1>
        <x-flash/>
        @if(session('pending_link'))<x-notice icon="link">Your link is saved. Sign in to finish shortening it.</x-notice>@endif
        <div class="frame"><div class="card">
            <form method="POST" action="{{ route('login') }}" class="stack" style="--gap:18px">
                @csrf
                <x-field name="email" type="email" label="Email address" autocomplete="username" maxlength="255" required autofocus/>
                <x-field name="password" type="password" label="Password" autocomplete="current-password" maxlength="4096" required/>
                <div class="row between small"><span class="faint">Signs out when inactive</span><a href="{{ route('password.request') }}">Forgot password?</a></div>
                <button type="submit" class="btn iris lg" data-busy="Signing in…"><span>Sign in</span></button>
            </form>
        </div></div>
        <p class="muted">New here? <a href="{{ route('register') }}">Create a free account</a></p>
    </div></div>
    <div class="auth-side"><div><h2>Your links, codes and clicks, right where you left them.</h2></div><div class="cast" aria-hidden="true">@foreach(['link', 'shield', 'qr', 'share'] as $who)<x-buddy :who="$who"/>@endforeach</div></div>
</div>
@endsection
