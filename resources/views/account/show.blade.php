@extends('layouts.workspace', ['suppressAds' => true])
@section('title', 'Account settings | TinyUrls')
@section('heading', 'Account settings')
@section('content')
<div class="split">
    <section class="panel">
        <div class="panel-head"><h2>Profile</h2></div>
        <form method="POST" action="{{ route('account.update') }}" class="panel-body stack">@csrf @method('PUT')
            <x-field name="name" label="Your name" :value="$user->name" autocomplete="name" maxlength="100" required/>
            <div class="field"><span class="label">Email address</span><p class="break">{{ $user->email }} @if($user->hasVerifiedEmail())<span class="badge good"><x-icon name="check"/> Confirmed</span>@else<span class="badge warn">Not confirmed</span>@endif</p><a class="small" href="{{ route('verification.notice') }}">{{ $user->hasVerifiedEmail() ? 'Change email address' : 'Confirm or change email address' }}</a></div>
            <div><button class="btn" type="submit">Save profile</button></div>
        </form>
        <p class="panel-foot">Your name and email are stored encrypted.</p>
    </section>
    <section class="panel">
        <div class="panel-head"><h2>Password</h2></div>
        <form method="POST" action="{{ route('account.password') }}" class="panel-body stack">@csrf @method('PUT')
            <x-field name="current_password" type="password" label="Current password" autocomplete="current-password" maxlength="4096" required/>
            <x-field name="password" type="password" label="New password" autocomplete="new-password" minlength="8" maxlength="4096" hint="At least 8 characters." required/>
            <x-field name="password_confirmation" type="password" label="Repeat new password" autocomplete="new-password" minlength="8" maxlength="4096" required/>
            <div><button class="btn" type="submit">Change password</button></div>
        </form>
        <p class="panel-foot">Changing it signs out your other devices.</p>
    </section>
</div>
<section class="panel">
    <div class="panel-head"><div><h2>Close account</h2><p>You will no longer be able to sign in. Links you already shared keep working; delete them first if you want them gone.</p></div></div>
    <form method="POST" action="{{ route('account.destroy') }}" class="panel-body stack" style="max-width:420px" data-confirm="You will be signed out and your API keys will stop working. Your shared links stay online." data-confirm-title="Close your account?" data-confirm-label="Close account">@csrf @method('DELETE')
        <x-field name="password" id="close-password" type="password" label="Confirm with your password" autocomplete="current-password" maxlength="4096" required/>
        <div><button class="btn danger-quiet" type="submit">Close account</button></div>
    </form>
</section>
@endsection
