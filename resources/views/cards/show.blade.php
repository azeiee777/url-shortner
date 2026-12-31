@php
    $sealed = $card->sealed();
    $wait = $sealed ? max(1, (int) ceil(now()->diffInSeconds($card->opens_at, true))) : null;
    $again = route('cards.index', ['to' => $card->from_name, 'from' => $card->to_name]) . '#studio';
@endphp
@section('title', "A card for {$card->to_name}, from {$card->from_name}")
@section('meta_description', $sealed ? 'It is sealed for now, and opens by itself when the time comes.' : 'Tap to open it. There is music, so turn your sound on.')
@section('social_image', route('cards.cover', $card->slug) . '?v=' . $card->updated_at->timestamp)
@section('social_image_alt', "A greeting card for {$card->to_name}")
@section('social_url', $card->url())
<!DOCTYPE html>
<html lang="en-IN" prefix="og: https://ogp.me/ns#">
<head>
    @include('partials.head')
    <link rel="preload" href="{{ asset('fonts/rozha.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('css/cards.css') }}">
</head>
<body class="card-page scene-{{ $card->scene }}">
<main>
    <x-card-player data-card-page :scene="$card->scene" :to="$card->to_name" :from="$card->from_name" :wait="$wait" :look="$card->look()">
        @unless($mine)
        <section class="gc-reply" data-reply aria-label="Reply to {{ $card->from_name }}">
            <h2>Send {{ $card->from_name }} a reaction</h2>
            <div class="gc-reactions">@foreach(\App\Models\GreetingCardReply::REACTIONS as $key => $emoji)<button type="button" data-reaction="{{ $key }}" aria-pressed="false" aria-label="{{ ucfirst($key) }}">{{ $emoji }}</button>@endforeach</div>
            <form data-note hidden><label class="sr-only" for="reply-note">A few words back</label><input id="reply-note" type="text" maxlength="{{ config('cards.limits.note') }}" placeholder="Write a few words back" autocomplete="off"><button type="submit" aria-label="Send your words"><x-icon name="send"/></button></form>
            <p role="status"></p>
        </section>
        <a class="gc-make" href="{{ $again }}"><strong>Make one for {{ $card->from_name }}</strong><span>It takes a minute, and it is free</span></a>
        @else
        <a class="gc-make" href="{{ route('cards.share', $card->slug) }}"><strong>This is your card</strong><span>See replies and share it</span></a>
        @endunless
        <p class="gc-foot"><a href="{{ route('home') }}">Made with TinyUrls</a>@unless($mine)<button type="button" data-report>Report this card</button>@endunless</p>
    </x-card-player>
    @unless($sealed)<noscript><div class="gc-plain"><p>Dear {{ $card->to_name }},</p><h2>{{ $card->headline }}</h2><p>{!! nl2br(e($card->message)) !!}</p><p>{{ $card->from_name }}</p></div></noscript>@endunless
</main>
<dialog class="dialog" id="report-card" aria-labelledby="report-title"><div class="stack">
    <div class="dialog-head"><h2 id="report-title">Report this card</h2><form method="dialog"><button class="icon-btn" aria-label="Close"><x-icon name="x"/></button></form></div>
    <form class="stack" data-report-form><fieldset class="gc-reasons"><legend class="label">What is wrong with it?</legend>@foreach(\App\Http\Controllers\GreetingCardController::REPORT_REASONS as $key => $label)<label><input type="radio" name="reason" value="{{ $key }}" required> {{ $label }}</label>@endforeach</fieldset>
    <div class="field"><label for="report-details">Anything else? (optional)</label><textarea class="input" id="report-details" name="details" maxlength="500"></textarea></div><button class="btn danger" type="submit">Send report</button></form>
</div></dialog>
<script type="application/json" id="card-data">{!! json_encode(['card' => $sealed ? null : $card->toPlayer(), 'wait' => $wait, 'ink' => $card->look()['name'], 'urls' => ['opened' => route('cards.opened', $card->slug), 'reply' => route('cards.reply', $card->slug), 'report' => route('cards.report', $card->slug)]], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) !!}</script>
<script type="application/json" id="card-music">{!! json_encode(\App\Services\GreetingCards::tracks(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR) !!}</script>
@foreach(['scenes', 'sound', 'player'] as $script)<script nonce="{{ app(\App\Support\Csp::class)->nonce() }}" src="{{ \App\Support\Asset::url("js/cards-$script.js") }}" defer></script>
@endforeach
</body>
</html>
