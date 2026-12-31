@extends('layouts.master', ['suppressAds' => $card !== null])
@php
    $editing = $card !== null;
    $catalogue = config('cards');
    $canUpload = \App\Support\ToolAccess::canSave();
    $guest = !$canUpload;
    $value = fn (string $field, $default = '') => old($field, $card?->$field ?? $default);
    $prefill = fn (string $key) => is_string(request()->query($key)) ? mb_substr(\App\Rules\PlainWords::clean(request()->query($key)), 0, $catalogue['limits']['name']) : '';
    $scene = array_key_exists($value('scene', 'midnight'), $catalogue['scenes']) ? $value('scene', 'midnight') : 'midnight';
    $music = $value('music', $catalogue['scenes'][$scene]['music']);
    $occasion = $value('occasion', 'new-year');
    $questions = [
        ['question' => 'Do they need an app to open the card?', 'answer' => 'No. The card is a web page. It opens from WhatsApp, Instagram, SMS or email on any recent phone or computer.'],
        ['question' => 'Is it free?', 'answer' => 'Yes. Writing and sending cards is free, and no account is needed. A free account lets you add a photo and your voice, and keeps your cards for good. Cards made without one stay up for ' . $catalogue['guest_days'] . ' days.'],
        ['question' => 'Who can see my card?', 'answer' => 'Only people who have its link. Cards are kept out of search engines, the names and your message are stored encrypted, and location data is removed from photos. You can delete a card at any time.'],
        ['question' => 'Can it open exactly at midnight?', 'answer' => 'Yes. Choose “Keep it sealed until midnight” and send the link early. They see the envelope and a countdown, and nobody can read the message before then.'],
        ['question' => 'Will I know when they open it?', 'answer' => 'Yes. Your card’s page shows it the moment they open it or react. You can also leave an email address there and we will tell you, with no account needed.'],
        ['question' => 'Can I write in Hindi or another language?', 'answer' => 'Yes. Write in any language your keyboard can type, and their name appears in lights in the same script. Ready-made New Year wishes come in ' . count($catalogue['languages']) . ' languages.'],
        ['question' => 'Where does the music come from?', 'answer' => 'We made it. “Auld Lang Syne” is a traditional melody, and the other five pieces were written for these cards, so nothing gets muted for copyright.'],
    ];
@endphp
@section('title', $editing ? "Edit the card for {$card->to_name} | TinyUrls" : "New Year $year Greeting Cards with Music and Their Name | TinyUrls")
@section('meta_description', "Make a free New Year $year greeting card with music, fireworks that spell their name, a photo and your voice. Share it on WhatsApp in a minute. No sign-up.")
@if(!$editing)@section('social_image', \App\Support\Seo::baseUrl() . '/images/cards/social.jpg')@section('social_image_alt', "A New Year $year greeting card: fireworks over a city spell out a name")@endif
@section('body_class', 'cards-studio')
@section('styles')<link rel="stylesheet" href="{{ \App\Support\Asset::url('css/cards.css') }}"><link rel="stylesheet" href="{{ \App\Support\Asset::url('css/cards-studio.css') }}">@endsection
@section('content')
@unless($editing)
<section class="card-hero" data-hero>
    <canvas aria-hidden="true"></canvas>
    <div class="container">
        <h1>Write their name in fireworks</h1>
        <p>Make a New Year {{ $year }} card with music, a sky that spells their name, and words from you. Ready for WhatsApp in a minute.</p>
        <form class="card-hero-form" data-hero-form><label class="sr-only" for="hero-name">Who is the card for?</label><input id="hero-name" type="text" maxlength="{{ $catalogue['limits']['name'] }}" placeholder="Who is it for?" value="{{ $prefill('to') }}" autocomplete="off" enterkeyhint="go"><button class="btn lg" type="submit">Make their card</button></form>
        <p class="card-hero-foot">Free. No sign-up needed.</p>
    </div>
</section>
@endunless

<section class="studio" id="studio" aria-labelledby="studio-title"><div class="container">
    <header class="studio-head"><{{ $editing ? 'h1' : 'h2' }} id="studio-title">{{ $editing ? "Edit the card for {$card->to_name}" : 'Make the card' }}</{{ $editing ? 'h1' : 'h2' }}><p>{{ $editing ? 'The link stays the same, so anyone who has it sees the new version.' : 'Preview it whenever you like. It plays exactly as they will see it.' }}</p></header>
    <x-flash/>
    <form method="POST" action="{{ $editing ? route('cards.update', $card->slug) : route('cards.store') }}" enctype="multipart/form-data" class="studio-form" data-studio novalidate>
        @csrf @if($editing)@method('PUT')@endif

        <fieldset class="studio-block who"><legend>Who is it for?</legend>
            <div class="form-grid">
                <x-field name="to_name" label="Their name" :value="$value('to_name', $prefill('to'))" placeholder="Aziz, Maa, Team Sunrise" :maxlength="$catalogue['limits']['name']" autocomplete="off" hint="This is what the sky spells." required/>
                <x-field name="from_name" label="Your name" :value="$value('from_name', $prefill('from'))" placeholder="Rahul" :maxlength="$catalogue['limits']['name']" autocomplete="name" required/>
            </div>
            <div class="field"><span class="label" id="occasion-label">What is it for?</span><div class="chips" role="radiogroup" aria-labelledby="occasion-label">@foreach($catalogue['occasions'] as $key => $item)<label><input type="radio" name="occasion" value="{{ $key }}" @checked($occasion === $key)><span>{{ $item['name'] }}</span></label>@endforeach</div></div>
        </fieldset>

        <fieldset class="studio-block words"><legend>What do you want to say?</legend>
            <div class="form-grid" data-language>
                <div class="field"><label for="language">Language for the greeting</label><select class="input" id="language">@foreach($catalogue['languages'] as $code => [$name, $greeting])<option value="{{ $code }}">{{ $name }}</option>@endforeach</select></div>
                <x-field name="headline" label="Greeting" :value="$value('headline', 'Happy New Year')" :maxlength="$catalogue['limits']['headline']" autocomplete="off" required/>
            </div>
            <div class="field"><span class="label" id="ideas-label">Start from a wish, then make it yours</span><div class="chips ideas" data-ideas role="group" aria-labelledby="ideas-label"></div></div>
            <div class="field"><label for="message">Your message</label><textarea class="input" id="message" name="message" maxlength="{{ $catalogue['limits']['message'] }}" rows="6" placeholder="The words you would say if you were there." dir="auto" required aria-describedby="message-count">{{ $value('message') }}</textarea><p class="hint row between"><span>One real memory beats ten good wishes.</span><span class="num" id="message-count" data-count>0 of {{ $catalogue['limits']['message'] }}</span></p>@error('message')<p class="error"><x-icon name="circle-alert"/> {{ $message }}</p>@enderror</div>
            <div class="field"><span class="label" id="lettering-label">Lettering</span><div class="letterings" role="radiogroup" aria-labelledby="lettering-label">@foreach($catalogue['lettering'] as $key => $item)<label class="lettering-{{ $key }}"><input type="radio" name="lettering" value="{{ $key }}" @checked($value('lettering', 'hand') === $key)><span><b>{{ $item['sample'] }}</b><small>{{ $item['name'] }}</small></span></label>@endforeach</div></div>
        </fieldset>

        <fieldset class="studio-block scenes"><legend>Where does it happen?</legend>
            <div class="scene-grid">@foreach($catalogue['scenes'] as $key => $item)<label style="--c:{{ $item['colour'] }}"><input type="radio" name="scene" value="{{ $key }}" data-song="{{ $item['music'] }}" @checked($scene === $key)><span><img src="{{ \App\Support\Asset::url("images/cards/$key-tall.jpg") }}" alt="" width="360" height="480" loading="lazy"><b>{{ $item['name'] }}</b><small>{{ $item['copy'] }}</small></span></label>@endforeach</div>
            <div class="field"><span class="label" id="colour-label">Colours for the envelope, the card and their name</span><div class="swatches" role="radiogroup" aria-labelledby="colour-label">
                <label><input type="radio" name="colour" value="match" @checked($value('colour', 'match') === 'match')><span><i data-own-colours style="--e:{{ $catalogue['scenes'][$scene]['look']['env'] }};--p:{{ $catalogue['scenes'][$scene]['look']['paper'] }};--w:{{ $catalogue['scenes'][$scene]['look']['wax'] }}"></i>Match the scene</span></label>
                @foreach($catalogue['colours'] as $key => $item)<label><input type="radio" name="colour" value="{{ $key }}" @checked($value('colour', 'match') === $key)><span><i style="--e:{{ $item['env'] }};--p:{{ $item['paper'] }};--w:{{ $item['wax'] }}"></i>{{ $item['title'] }}</span></label>@endforeach
            </div></div>
        </fieldset>

        <fieldset class="studio-block songs"><legend>What is playing?</legend>
            <div class="song-list">@foreach($catalogue['music'] as $key => $item)<div class="song"><label><input type="radio" name="music" value="{{ $key }}" @checked($music === $key)><span><b>{{ $item['name'] }}</b><small>{{ $item['copy'] }}</small></span></label>@if($key !== 'none')<button type="button" class="song-play" data-play="{{ $key }}" aria-pressed="false" aria-label="Listen to {{ $item['name'] }}"><x-icon name="play"/><x-icon name="pause"/></button>@endif</div>@endforeach</div>
        </fieldset>

        <fieldset class="studio-block personal"><legend>Add your face and your voice</legend>
            @if($canUpload)
            <div class="personal-grid">
                <div class="photo-box" data-photo><div class="photo-frame"><img data-photo-image alt="Your photo" @if($card?->photo_path) src="{{ route('cards.media', [$card->slug, 'photo']) }}?v={{ $card->updated_at->timestamp }}" @else hidden @endif><x-icon name="image"/></div><div class="stack" style="--gap:10px"><b>A photo of you two</b><p class="hint">It goes at the top of the letter. We remove location data.</p><div class="row" style="--gap:8px"><label class="btn quiet sm" for="photo">Choose a photo</label><input class="sr-only" type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp,image/gif"><button type="button" class="btn ghost sm" data-photo-remove @unless($card?->photo_path) hidden @endunless>Remove</button></div><p class="error" data-error="photo" hidden></p>@error('photo')<p class="error">{{ $message }}</p>@enderror</div></div>
                <div class="voice-box" data-voice data-limit="{{ $catalogue['limits']['voice_seconds'] }}"><button type="button" class="voice-record" data-record aria-label="Record your voice"><x-icon name="mic"/><x-icon name="square"/></button><div class="stack" style="--gap:10px"><b>A voice note</b><p class="hint" data-voice-status role="status">{{ $card?->voice_path ? 'Your voice note is ' . $card->voice_seconds . ' seconds long.' : 'Up to ' . $catalogue['limits']['voice_seconds'] . ' seconds. The music goes quiet while you speak.' }}</p><div class="row" style="--gap:8px"><button type="button" class="btn quiet sm" data-voice-play @unless($card?->voice_path) hidden @endunless>Listen</button><button type="button" class="btn ghost sm" data-voice-remove @unless($card?->voice_path) hidden @endunless>Remove</button></div><p class="error" data-error="voice" hidden></p></div></div>
            </div>
            @else
            <div class="personal-gate"><p>Put a photo of you two on the letter and record a voice note they can keep. Both need a free account, so nobody can upload something in your name. What you have written so far will be waiting here.</p><div class="row"><a class="btn iris" href="{{ \App\Support\ToolAccess::signInUrl() }}">{{ auth()->check() ? 'Verify your email' : 'Create a free account' }}</a>@guest<a class="btn quiet" href="{{ route('login') }}">Sign in</a>@endguest</div></div>
            @endif
        </fieldset>

        <fieldset class="studio-block when"><legend>When can they open it?</legend>
            <div class="when-list">
                <label><input type="radio" name="when" value="now" @checked(!$card?->sealed())><span><b>As soon as they get it</b></span></label>
                <label data-midnight hidden><input type="radio" name="when" value="midnight"><span><b>Keep it sealed until midnight</b><small data-midnight-copy>It opens on 1 January at 12:00 am, your time.</small></span></label>
                <label><input type="radio" name="when" value="later" @checked($card?->sealed())><span><b>On a date you choose</b></span></label>
            </div>
            <div class="field" data-later hidden><label for="later">Date and time</label><input class="input" type="datetime-local" id="later" style="max-width:300px"></div>
            <input type="hidden" name="opens_at" value="{{ $card?->opens_at?->toIso8601String() }}"><p class="error" data-error="opens_at" hidden></p>
        </fieldset>

        <div class="studio-send">
            <p class="error" data-error="limit" role="alert" hidden></p>
            <div class="row" style="--gap:10px"><button type="button" class="btn quiet lg" data-preview><x-icon name="play"/> Preview</button><button type="submit" class="btn iris lg grow" data-send><span>{{ $editing ? 'Save changes' : 'Get the link' }}</span> <x-icon name="arrow-right"/></button></div>
        </div>
    </form>
</div></section>

@if($mine->isNotEmpty())
<div id="yours"></div><x-room tone="white" class="snug" title="Cards you made"><div class="my-cards">@foreach($mine as $made)<a href="{{ route('cards.share', $made->slug) }}"><img src="{{ \App\Support\Asset::url("images/cards/{$made->scene}-tall.jpg") }}" alt="" width="90" height="120" loading="lazy"><span><b>{{ $made->to_name }}</b><small>{{ $made->sealed() ? 'Sealed until ' . $made->opens_at->timezone('Asia/Kolkata')->format('j M, g:i a') . ' IST' : ($made->opens ? 'Opened' : 'Not opened yet') }}{{ $made->replies_count ? ', ' . $made->replies_count . ' ' . \Illuminate\Support\Str::plural('reply', $made->replies_count) : '' }}@if($made->fresh_count) <em class="nav-news">{{ $made->fresh_count }} new</em>@endif</small></span><x-icon name="arrow-right"/></a>@endforeach</div></x-room>
@endif

@unless($editing)
<x-room tone="ink" class="story" title="What happens when they tap" lead="Around thirty seconds they will want to show someone.">
    <ol class="story-row">
        <li><img src="{{ \App\Support\Asset::url('images/cards/story-1.jpg') }}" alt="A sealed envelope with a wax seal and the name Aziz above it" width="360" height="640" loading="lazy"><b>An envelope with their name</b><span>Sealed in wax with your initial.</span></li>
        <li><img src="{{ \App\Support\Asset::url('images/cards/story-2.jpg') }}" alt="A large number three over a city skyline" width="360" height="640" loading="lazy"><b>Three, two, one</b><span>The music builds to midnight.</span></li>
        <li><img src="{{ \App\Support\Asset::url('images/cards/story-3.jpg') }}" alt="Golden lights spelling Aziz among fireworks" width="360" height="640" loading="lazy"><b>The sky says their name</b><span>They can tap to set off more.</span></li>
        <li><img src="{{ \App\Support\Asset::url('images/cards/story-4.jpg') }}" alt="An open letter under the fireworks" width="360" height="640" loading="lazy"><b>Then your letter opens</b><span>With your photo and your voice.</span></li>
    </ol>
</x-room>
<x-ask :items="$questions" title="Questions about cards" tone="marigold"/>
<x-room tone="paper" title="More free tools">@include('partials.tool-tiles')</x-room>
@endunless

<dialog class="card-stage" id="card-preview" aria-label="Card preview"><x-card-player preview/></dialog>
<script type="application/json" id="card-music">{!! json_encode(\App\Services\GreetingCards::tracks(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR) !!}</script>
<script type="application/json" id="studio-data">{!! json_encode(['looks' => array_map(fn ($item) => $item['look'], $catalogue['scenes']), 'day' => array_filter(array_map(fn ($item) => $item['day'] ?? false, $catalogue['scenes'])), 'colours' => $catalogue['colours'], 'year' => $year, 'languages' => $catalogue['languages'], 'occasions' => $catalogue['occasions'], 'editing' => $editing, 'replyTo' => $prefill('to') !== '', 'photo' => $card?->toPlayer()['photo'], 'voice' => $card?->toPlayer()['voice'], 'voiceSeconds' => $card?->voice_seconds, 'opensAt' => $card?->opens_at?->toIso8601String()], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_THROW_ON_ERROR) !!}</script>
@endsection
@section('scripts')@foreach(['scenes', 'sound', 'player', 'studio'] as $script)<script nonce="{{ app(\App\Support\Csp::class)->nonce() }}" src="{{ \App\Support\Asset::url("js/cards-$script.js") }}" defer></script>
@endforeach @endsection
