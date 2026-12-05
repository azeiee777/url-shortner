@extends('layouts.master', ['suppressAds' => true])
@section('title', 'Preview destination — TinyUrls')
@section('meta_description', 'Check where a TinyUrls short link leads before you open it.')
@section('robots', 'noindex, nofollow')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/link-preview.css') }}?v=20261009-1">
@endsection
@section('content')
<section class="destination-preview">
    <div class="container destination-preview-wrap">
        <div class="destination-preview-intro">
            <span class="destination-preview-eyebrow"><i class="fas fa-eye" aria-hidden="true"></i> Link preview</span>
            <h1>{{ $blocked ? 'This destination is blocked.' : 'Know where you’re going.' }}</h1>
            <p>Review the website and complete URL before continuing. Blocked destinations cannot be opened through TinyUrls.</p>
        </div>
        <div class="destination-preview-card {{ $warning ? 'destination-preview-danger' : '' }}">
            <div class="destination-preview-icon"><i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></div>
            <div class="destination-preview-info">
                <span class="destination-preview-label">Destination website</span>
                <h2>{{ $destinationHost }}</h2>
                <span class="destination-preview-label destination-preview-url-label">Full destination URL</span>
                <p class="destination-preview-url">{{ $displayedDestination }}</p>
            </div>
            <div class="destination-preview-actions">
                @if($safetyReason)<p class="destination-preview-alert" role="alert">{{ $blocked ? 'Blocked: ' : 'Caution: ' }}{{ $safetyReason }}</p>@endif
                @if(session('error'))<p role="alert">{{ session('error') }}</p>@endif
                @unless($blocked)
                <form method="POST" action="{{ route('link.continue', $link->shortened_url) }}">
                    @csrf<input type="hidden" name="preview_token" value="{{ $continueToken }}">
                    <button class="destination-preview-primary" type="submit">Continue to website <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                </form>
                @endunless
                <a class="destination-preview-secondary" href="{{ route('home') }}">Back to TinyUrls</a>
            </div>
        </div>
        <p class="destination-preview-note"><i class="fas fa-shield-halved" aria-hidden="true"></i> A preview shows the link’s address, not a safety guarantee. Only continue if you trust the source. <a href="{{ route('contact') }}">Report a suspicious link</a>.</p>
    </div>
</section>
@endsection
