@extends('layouts.master', ['suppressAds' => true])
@section('title', 'Reset your password | TinyUrls')
@section('meta_description', 'Get a link to choose a new TinyUrls password.')
@section('content')
<div class="auth single"><div class="auth-form"><div class="stack" style="--gap:20px">
    <div><h1>Reset your password</h1><p class="muted" style="margin-top:10px">Enter your account email. We will send a link to choose a new password.</p></div>
    <x-flash/>
    @unless(session('status'))
    <div class="frame guarded"><x-buddy who="link"/><div class="card"><form method="POST" action="{{ route('password.email') }}" class="stack" style="--gap:18px">
        @csrf
        <x-field name="email" type="email" label="Email address" autocomplete="username" maxlength="255" required autofocus/>
        <button type="submit" class="btn iris lg" data-busy="Sending…"><span>Send reset link</span></button>
    </form></div></div>
    @endunless
    <p class="muted"><a href="{{ route('login') }}">Back to sign in</a></p>
</div></div></div>
@endsection
