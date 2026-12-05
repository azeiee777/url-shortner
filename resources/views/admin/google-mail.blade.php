@extends('admin.layout')
@section('page-title', 'Verification Email')
@section('breadcrumb', 'Admin / Verification Email')
@section('content')
<div class="admin-page-hero"><div><span class="admin-kicker">Zehn Technology · Owner-only integration</span><h2>Verification email</h2><p>A private Google connection to send TinyUrls account emails.</p></div></div>
@if(session('success'))<div class="admin-flash" role="status">{{ session('success') }}</div>@endif
@if(session('error'))<div class="admin-flash" role="alert">{{ session('error') }}</div>@endif
<div class="admin-table-card" style="padding:24px;max-width:780px">
    <h3>{{ $connected ? 'Sender connected' : 'Connect your sender' }}</h3>
    <p style="margin:12px 0;line-height:1.7">Sender: <strong>{{ config('gmail.sender') }}</strong>. Access is limited to sending mail and checking the account’s email identity. TinyUrls does not request permission to read or delete mailbox messages.</p>
    <p style="margin:12px 0;line-height:1.7">Connect only this sender account. Customers do not need to connect Google or grant mailbox access. No credentials are displayed here.</p>
    <form method="POST" action="{{ route('admin.mail.google.connect') }}" style="display:grid;gap:12px;margin:20px 0">
        @csrf
        <label for="mail-current-password">Confirm your TinyUrls password</label>
        <input id="mail-current-password" name="current_password" type="password" autocomplete="current-password" required class="admin-input" style="width:100%;min-width:0">
        @error('current_password')<p role="alert">{{ $message }}</p>@enderror
        <button class="admin-btn admin-btn-primary" type="submit" @disabled(!$configured)>{{ $connected ? 'Reconnect Google sender' : 'Connect Google sender' }}</button>
    </form>
    @if($connected)<form method="POST" action="{{ route('admin.mail.google.test') }}">@csrf<button class="admin-btn admin-btn-primary" type="submit">Send a test to Zehn inbox</button></form>@endif
    <p style="margin-top:20px;line-height:1.7">Account verification is {{ config('services.email_verification.enabled') ? 'enabled' : 'not enabled yet' }}. Confirm inbox delivery before activating it. Google OAuth testing-mode tokens can expire after seven days; production readiness must be checked before relying on unattended mail.</p>
</div>
@endsection
