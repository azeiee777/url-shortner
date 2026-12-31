{{-- The card itself. public/js/cards-player.js fills it in and plays it; "preview" adds a close button instead of replies. --}}
@props(['preview' => false, 'wait' => null, 'scene' => 'midnight', 'to' => '', 'from' => '', 'look' => null])
<div {{ $attributes->class(['gc', 'scene-' . $scene]) }} data-state="closed" data-scene="{{ $scene }}" style="{{ \App\Services\GreetingCards::style($look ?? \App\Services\GreetingCards::look($scene)) }}">
    <canvas class="gc-sky" data-gc="sky" aria-hidden="true"></canvas>

    <div class="gc-gate">
        <p class="gc-kicker">A card for</p>
        @if($preview)<p class="gc-name" data-gc="for"></p>@else<h1 class="gc-name" data-gc="for" dir="auto" style="--long:{{ max(array_map('mb_strlen', preg_split('/\s+/u', trim($to)) ?: [''])) ?: 1 }}">{{ $to }}</h1>@endif
        <button type="button" class="gc-envelope" data-gc="open" aria-label="{{ $wait === null ? 'Open the card' : 'This card is still sealed' }}">
            <span class="env-rays"></span><span class="env-back"></span><span class="env-paper"></span><span class="env-front"></span><span class="env-flap"></span><span class="env-seal"><i></i><i></i><b data-gc="initial">{{ mb_strtoupper(mb_substr($from, 0, 1)) }}</b></span>
        </button>
        @if($wait === null)
            <p class="gc-hint"><strong>Tap the envelope</strong><span>Turn your sound on first</span></p>
        @else
            <p class="gc-hint"><strong class="num" data-wait role="timer">Sealed</strong><span>{{ $from }} sealed this until <span data-when>the right moment</span></span></p>
        @endif
    </div>

    @if($wait === null)
    <p class="gc-line" data-gc="line" aria-live="polite"></p>
    <p class="gc-count" data-gc="count" aria-hidden="true"></p>

    <div class="gc-scroll" data-gc="scroll" tabindex="-1">
        <article class="gc-letter">
            <div class="gc-cover" aria-hidden="true"><div class="gc-cover-front"><img data-gc="art" alt=""><p><b data-gc="cover-title"></b><span data-gc="cover-for"></span></p></div><div class="gc-cover-back"></div></div>
            <figure class="gc-photo" data-gc="photo" hidden><img alt="Photo from the sender"></figure>
            <p class="gc-dear">Dear <span data-gc="dear"></span>,</p>
            <h2 data-gc="headline"></h2>
            <p class="gc-message" data-gc="message"></p>
            <p class="gc-from"><span>With love,</span><strong data-gc="from"></strong></p>
            <button type="button" class="gc-voice" data-gc="voice" hidden><span class="gc-voice-icon"><x-icon name="play"/><x-icon name="pause"/></span><span>Hear their voice</span><i aria-hidden="true">@for($bar = 0; $bar < 14; $bar++)<b style="--h:{{ [40, 70, 100, 55, 85, 35, 65, 95, 45, 75, 60, 90, 50, 30][$bar] }}%;--i:{{ $bar }}"></b>@endfor</i><span class="num" data-gc="voice-length"></span></button>
        </article>
        {{ $slot }}
        <button type="button" class="gc-again" data-gc="again"><x-icon name="rotate-ccw"/> Play it again</button>
    </div>

    <div class="gc-bar">
        @if($preview)<button type="button" data-gc="close" aria-label="Close the preview"><x-icon name="x"/></button>@endif
        <button type="button" data-gc="sound" aria-pressed="false" aria-label="Turn sound off"><x-icon name="volume-2"/><x-icon name="volume-x"/></button>
        <button type="button" class="gc-skip" data-gc="skip">Skip to the letter</button>
    </div>
    @endif
</div>
