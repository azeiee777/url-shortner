@extends('layouts.master', ['suppressAds' => true])
@section('title', 'Check this link before you open it | TinyUrls')
@section('meta_description', 'See where a TinyUrls short link leads before you open it.')
@section('content')
<section class="page-hero {{ $blocked || $safetyReason ? 'coral' : 'mint' }} gate"><div class="destination stack" style="--gap:22px">
    <h1>{{ $blocked ? 'This destination is blocked.' : ($safetyReason ? 'Take care with this link' : 'This link goes to') }}</h1>
    <div class="frame guarded"><x-buddy who="shield"/><div class="card {{ $warning ? 'destination-preview-danger' : '' }}">
        <p class="destination-host">{{ $destinationHost }}</p>
        <div><p class="small faint" style="margin-bottom:6px">Full address</p><p class="destination-url">{{ $displayedDestination }}</p></div>
        @if($safetyReason)<x-notice :tone="$blocked ? 'bad' : 'warn'">{{ $safetyReason }}</x-notice>@endif
        <x-flash/>
        <div class="row">
            @if($warning)<a class="btn lg grow" href="{{ route('home') }}">{{ $blocked ? 'Go to TinyUrls' : 'Do not open it' }}</a>@endif
            @unless($blocked)
            <form method="POST" action="{{ route('link.continue', $link->shortened_url) }}" class="{{ $warning ? '' : 'grow' }}">@csrf<input type="hidden" name="preview_token" value="{{ $continueToken }}"><button class="btn {{ $warning ? 'ghost' : 'iris' }} lg block" type="submit">Continue to website <x-icon name="arrow-right"/></button></form>
            @endunless
            @unless($warning)<a class="btn quiet lg" href="{{ route('home') }}">Go back</a>@endunless
        </div>
    </div></div>
    <p class="small muted">A preview shows the address, not a promise that the website is safe. Only continue if you trust whoever sent it. <a href="{{ route('report', ['link' => $link->shortened_url]) }}" rel="nofollow">Report this link</a></p>
</div></section>
@endsection
