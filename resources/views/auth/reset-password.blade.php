@extends('layouts.master', ['suppressAds' => true])
@section('title', 'Choose a new password | TinyUrls')
@section('meta_description', 'Choose a new password for your TinyUrls account.')
@section('content')
<div class="auth single"><div class="auth-form"><div class="stack" style="--gap:20px">
    <div><h1>Choose a new password</h1><p class="muted" style="margin-top:10px">This signs out every device and revokes your API keys.</p></div>
    <x-flash/>
    <div class="frame guarded"><x-buddy who="shield"/><div class="card"><form method="POST" action="{{ route('password.update') }}" class="stack" style="--gap:18px">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-field name="email" type="email" label="Email address" :value="$email" autocomplete="username" maxlength="255" required/>
        <div class="stack" style="--gap:8px">
            <x-field name="password" type="password" label="New password" autocomplete="new-password" minlength="8" maxlength="4096" hint="At least 8 characters." required/>
            <div class="strength" data-strength="password"><i></i></div><p class="hint" id="password-strength" role="status"></p>
        </div>
        <x-field name="password_confirmation" type="password" label="Repeat new password" autocomplete="new-password" minlength="8" maxlength="4096" required/>
        <button type="submit" class="btn iris lg" data-busy="Saving…"><span>Save new password</span></button>
    </form></div></div>
</div></div></div>
@endsection
