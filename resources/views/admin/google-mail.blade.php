@extends('layouts.workspace')
@section('title', 'Email sender | TinyUrls admin')
@section('heading', 'Email sender')
@section('lead', 'The Google account that sends verification codes and other account emails.')
@section('content')
<section class="panel" style="max-width:640px">
    <div class="panel-head"><div><h2>{{ config('gmail.sender') }}</h2><p>Can send mail and confirm its own address. It cannot read your inbox.</p></div><span class="badge {{ $connected ? 'good' : 'warn' }}">{{ $connected ? 'Connected' : 'Not connected' }}</span></div>
    <form method="POST" action="{{ route('admin.mail.google.connect') }}" class="panel-body stack">@csrf
        <x-field name="current_password" id="mail-current-password" type="password" label="Confirm your TinyUrls password" autocomplete="current-password" required/>
        <div><button class="btn" type="submit" @disabled(!$configured)>{{ $connected ? 'Reconnect' : 'Connect Google account' }}</button></div>
    </form>
    @if($connected)<form method="POST" action="{{ route('admin.mail.google.test') }}" class="panel-foot row between">@csrf<span>Check that mail still arrives.</span><button class="btn quiet sm" type="submit">Send a test</button></form>@endif
</section>
<p class="small faint">Email verification is {{ config('services.email_verification.enabled') ? 'on' : 'off' }}.</p>
@endsection
