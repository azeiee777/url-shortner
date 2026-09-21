@extends('layouts.master', ['suppressAds' => true])
@section('title', 'Protected link — TinyUrls')
@section('robots', 'noindex, nofollow')
@section('styles')
@include('dashboard.partials.link-tools-style')
@endsection
@section('content')
<section class="tools-page"><div class="container"><div class="tools-wrap" style="max-width:500px;padding-top:28px">
    <div class="tools-hero text-center"><span class="tools-eyebrow"><i class="fas fa-lock me-2" aria-hidden="true"></i> Private link</span><h1>A little extra protection.</h1><p>This link is password protected. Enter the password shared with you to continue.</p></div>
    <div class="tools-panel"><form method="POST" action="{{ route('link.unlock', $link->shortened_url) }}">@csrf
        <label for="link-password" class="tools-label">Link password</label><input class="tools-input" id="link-password" type="password" name="password" autocomplete="current-password" maxlength="100" required autofocus @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
        @error('password')<p id="password-error" class="tools-invalid" role="alert">{{ $message }}</p>@enderror
        <button class="btn-brand w-100 mt-4 justify-content-center" type="submit">Unlock link <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
    </form><p class="tools-help text-center mt-3 mb-0">Need the password? Ask the person who shared this link.</p></div>
</div></div></section>
@endsection
