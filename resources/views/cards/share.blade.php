@extends('layouts.master', ['suppressAds' => true])
@section('title', "The card for {$card->to_name} is ready | TinyUrls")
@section('meta_description', 'Share your card, save it for your status, and see who opened it.')
@section('styles')<link rel="stylesheet" href="{{ \App\Support\Asset::url('css/cards.css') }}"><link rel="stylesheet" href="{{ \App\Support\Asset::url('css/cards-studio.css') }}">@endsection
@php($text = $card->shareText() . "\n" . $card->url())
@section('content')
<section class="sent" data-sent>
    <div class="sent-art"><canvas width="540" height="960" role="img" aria-label="Picture of the card for {{ $card->to_name }}" data-poster></canvas></div>
    <div>
        <h1>The card for {{ $card->to_name }} is ready</h1>
        <p class="lead">@if($card->sealed())It opens on <span data-local="{{ $card->opens_at->toIso8601String() }}">{{ $card->opens_at->timezone('Asia/Kolkata')->format('j F, g:i a') }} IST</span>. Send it now and let them wonder.@else Send the link. Everything happens when they tap the envelope.@endif</p>
        <div class="sent-ways">
            <x-flash/>
            <a class="btn whatsapp lg" href="https://wa.me/?text={{ rawurlencode($text) }}" target="_blank" rel="noopener noreferrer"><x-icon name="brand-whatsapp"/> Send on WhatsApp</a>
            <div class="input-group"><input class="input mono" value="{{ $card->url() }}" readonly aria-label="Card link"><button type="button" class="icon-btn" data-copy="{{ $card->url() }}" aria-label="Copy link"><x-icon name="copy"/></button></div>
            <div class="sent-row"><button type="button" class="btn quiet" data-link-share="{{ $card->url() }}"><x-icon name="share-2"/> Share</button><button type="button" class="btn quiet" data-link-qr="{{ $card->url() }}"><x-icon name="qr-code"/> QR</button><a class="btn quiet" href="{{ $card->url() }}"><x-icon name="eye"/> Open</a></div>
            <div class="sent-video"><div class="row" style="--gap:8px"><button type="button" class="btn quiet grow" data-save-picture><x-icon name="image"/> <span>Picture for Status</span></button><button type="button" class="btn quiet grow" data-save-video hidden><x-icon name="play"/> <span>Video for Status</span></button></div><p class="sent-status" role="status" data-save-status>{{ $card->sealed() ? 'The picture and video show your message, so post them after it opens.' : '' }}</p></div>
        </div>
    </div>
</section>
<div class="sent-grid">
    <section style="background:var(--room-marigold)"><h2>Send it to someone else too</h2><p>Same card, their name in the sky. Each person gets their own link.</p>
        <form class="again-form" method="POST" action="{{ route('cards.copy', $card->slug) }}" data-again>@csrf<label class="sr-only" for="again-name">Another name</label><input class="input" id="again-name" name="to_name" maxlength="{{ config('cards.limits.name') }}" placeholder="Another name" autocomplete="off" required><button class="btn" type="submit">Make theirs</button></form>
        @error('to_name')<p class="error"><x-icon name="circle-alert"/> {{ $message }}</p>@enderror @error('limit')<p class="error"><x-icon name="circle-alert"/> {{ $message }}</p>@enderror
        <p class="error" data-again-error role="alert" hidden></p><div class="again-list" data-again-list aria-live="polite"></div>
    </section>
    <section style="background:var(--room-mint)" id="answers"><div data-answers="{{ route('cards.activity', $card->slug) }}" aria-live="polite">@include('cards.answers-list')</div>
        <form novalidate class="alert-form" method="POST" action="{{ route('cards.alerts', $card->slug) }}" data-alerts>@csrf
            <label for="alert-email"><b>{{ $alerts ? 'We email you when they answer' : 'Get an email when they answer' }}</b><span>No account needed. We use it only for this card.</span></label>
            <div class="again-form"><input class="input" type="email" id="alert-email" name="email" value="{{ old('email', $alerts) }}" maxlength="190" placeholder="Your email" autocomplete="email" inputmode="email"><button class="btn" type="submit">{{ $alerts ? 'Save' : 'Tell me' }}</button></div>
            <p class="hint" role="status" data-alerts-status>{{ $alerts ? 'Clear the box and save to stop.' : '' }}</p>@error('email')<p class="error"><x-icon name="circle-alert"/> {{ $message }}</p>@enderror
        </form>
    </section>
</div>
@if($card->expires_at)<div class="container narrow" style="padding-block:22px 0"><x-notice><strong>This card stays up until {{ $card->expires_at->format('j F Y') }}.</strong> Keep this browser to come back to it, or <a href="{{ \App\Support\ToolAccess::signInUrl() }}">{{ auth()->check() ? 'verify your email' : 'create a free account' }}</a> to keep it for good and see replies from any device.</x-notice></div>@endif
<div class="sent-manage"><a class="btn quiet" href="{{ route('cards.edit', $card->slug) }}"><x-icon name="pencil"/> Edit</a><a class="btn quiet" href="{{ route('cards.index') }}#studio"><x-icon name="plus"/> New card</a><form method="POST" action="{{ route('cards.destroy', $card->slug) }}" data-confirm="Anyone who opens its link will see that the card is gone." data-confirm-title="Delete this card?" data-confirm-label="Delete card">@csrf @method('DELETE')<button class="btn danger-quiet" type="submit"><x-icon name="trash-2"/> Delete</button></form></div>
@include('partials.link-dialogs')
<script type="application/json" id="card-data">{!! json_encode($card->toPlayer() + ['url' => preg_replace('~^https?://~', '', route('cards.index'))], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_THROW_ON_ERROR) !!}</script>
<script type="application/json" id="card-music">{!! json_encode(\App\Services\GreetingCards::tracks(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR) !!}</script>
@endsection
@section('scripts')<script nonce="{{ app(\App\Support\Csp::class)->nonce() }}" src="{{ \App\Support\Asset::url('vendor/qrcode/qrcode.js') }}" defer></script>@foreach(['scenes', 'sound', 'player', 'share'] as $script)<script nonce="{{ app(\App\Support\Csp::class)->nonce() }}" src="{{ \App\Support\Asset::url("js/cards-$script.js") }}" defer></script>
@endforeach @endsection
