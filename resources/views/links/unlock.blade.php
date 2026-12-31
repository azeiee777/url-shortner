@extends('layouts.master', ['suppressAds' => true])
@section('title', 'Protected link | TinyUrls')
@section('content')
<section class="page-hero marigold gate"><div class="destination stack" style="--gap:22px;max-width:480px">
    <div><h1>This link is password protected</h1><p class="muted" style="margin-top:10px">Enter the password you were given to continue.</p></div>
    <div class="frame guarded"><x-buddy who="shield"/><div class="card"><form method="POST" action="{{ route('link.unlock', $link->shortened_url) }}" class="stack" style="--gap:16px">@csrf
        <x-field name="password" id="link-password" type="password" label="Link password" autocomplete="off" maxlength="100" required autofocus/>
        <button class="btn iris lg" type="submit" data-busy="Checking…"><span>Unlock link</span></button>
    </form></div></div>
    <p class="small muted">Don’t have it? Ask the person who shared this link.</p>
</div></section>
@endsection
