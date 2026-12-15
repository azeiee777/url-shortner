@extends('layouts.master')
@section('title', 'Free QR Code Generator with Logo and Colours | TinyUrls')
@section('meta_description', 'Make a free QR code for any website. Choose colours, dots and a logo, then download a PNG or print-ready SVG. Track scans with a short link.')
@php
    $canSave = \App\Support\ToolAccess::canSave();
    $open = \App\Support\ToolAccess::open();
    $logos = ['none' => 'No logo', 'link' => 'Link', 'globe' => 'Website', 'map-pin' => 'Location', 'utensils' => 'Menu', 'heart' => 'Heart', 'star' => 'Star', 'upload' => 'Your own'];
    $icons = collect($logos)->keys()->diff(['none', 'upload'])->mapWithKeys(fn ($name) => [$name => preg_replace('~^<svg[^>]*>|</svg>$~', '', \App\Support\Asset::icon($name))]);
    $questions = [
        ['question' => 'Do these QR codes expire?', 'answer' => 'A code that holds the web address itself never expires. A trackable code uses a TinyUrls short link, which keeps working for as long as you keep that link in your account.'],
        ['question' => 'What is a trackable QR code?', 'answer' => 'It contains a short link instead of the full address. That makes the pattern simpler and easier to scan, and lets you count scans. With Pro you can also send a printed code somewhere new.'],
        ['question' => 'Which format should I print?', 'answer' => 'Use SVG for anything a designer or printer will handle, because it stays sharp at every size. Use PNG for documents, slides and social posts.'],
        ['question' => 'How big should a printed code be?', 'answer' => 'At least 2 cm wide for something held in the hand. For a poster, make it about one tenth of the distance people scan from, so 20 cm wide for two metres away.'],
        ['question' => 'Will a logo stop it scanning?', 'answer' => 'Not at this size. Codes made here can lose about 30% of their pattern and still work, and the logo covers much less. Always test with a couple of phones before printing.'],
    ];
@endphp
@section('content')
<div class="container">
    <div class="page-intro"><x-breadcrumbs :trail="['Home' => route('home'), 'Free tools' => route('tools.index'), 'QR code generator' => null]"/><h1>Free QR code generator</h1><p>Paste an address, make it yours, and download it ready for print.</p></div>
    <div class="designer" data-designer data-can-save="{{ $canSave ? 'true' : 'false' }}" data-open="{{ $open ? 'true' : 'false' }}" data-sign-in="{{ \App\Support\ToolAccess::signInUrl() }}" data-action="{{ route('tools.qr-code.generate') }}" data-text="{{ $saved }}" data-icons="{{ json_encode($icons) }}">
        <div class="frame"><div class="card"><form class="stack" style="--gap:24px" novalidate>
            <div class="field"><label for="qr-url">Web address</label><input class="input" id="qr-url" name="url" type="url" value="{{ $saved }}" placeholder="https://example.com/menu" maxlength="2048" autocomplete="url" required></div>
            <label class="check"><input type="checkbox" name="trackable" value="1" @checked($canSave && !$saved) @disabled(!$canSave)><span>Count scans with a short link</span><small>{{ $canSave ? 'Creates one short link in your workspace. The code is also simpler to scan.' : 'Needs a free account. Without one, the code holds the address itself.' }}</small></label>
            <fieldset><legend>Colours</legend><div class="choice">@foreach(['#101014,#ffffff' => 'Ink', '#4329d0,#ffffff' => 'Violet', '#08704b,#ffffff' => 'Green', '#9c2a14,#fff7f2' => 'Brick', '#0b3a6f,#eef6ff' => 'Navy'] as $theme => $name)<label><input type="radio" name="theme" value="{{ $theme }}" @checked($loop->first)><span><i class="swatch" style="background:{{ explode(',', $theme)[0] }}"></i>{{ $name }}</span></label>@endforeach</div>
                <div class="row" style="margin-top:14px;--gap:22px"><label class="color-field"><input type="color" name="dark" value="#101014"> Code</label><label class="color-field"><input type="color" name="light" value="#ffffff"> Background</label></div></fieldset>
            <fieldset><legend>Shape</legend><div class="choice"><label><input type="radio" name="shape" value="squares" checked><span>Squares</span></label><label><input type="radio" name="shape" value="dots"><span>Dots</span></label></div></fieldset>
            <fieldset><legend>Centre</legend><div class="choice">@foreach($logos as $logo => $name)<label><input type="radio" name="logo" value="{{ $logo }}" @checked($logo === 'none')><span>@unless(in_array($logo, ['none'], true))<x-icon :name="$logo"/>@endunless {{ $name }}</span></label>@endforeach</div>
                <div class="field" data-upload hidden style="margin-top:14px"><label for="qr-logo">Choose an image</label><input class="input" id="qr-logo" type="file" accept="image/png,image/jpeg,image/webp,image/svg+xml"><p class="hint">It stays on your device.</p></div></fieldset>
            <fieldset><legend>PNG size</legend><div class="choice">@foreach(['sm' => '512 px', 'md' => '1024 px', 'lg' => '2048 px'] as $preset => $name)<label><input type="radio" name="preset" value="{{ $preset }}" @checked($preset === 'md')><span>{{ $name }}</span></label>@endforeach</div></fieldset>
            <button class="btn iris lg" type="submit">{{ $open ? 'Create QR code' : 'Sign up free to create it' }}</button>
        </form></div></div>
        <div class="designer-preview frame"><div class="card stack">
            <div class="qr-stage" data-stage></div>
            <p class="hint" data-status role="status">This is a sample. Enter an address and create your code.</p>
            <div class="result-line" data-result hidden><a class="mono" href="#" target="_blank" rel="noopener"></a><button type="button" class="icon-btn" data-copy="" aria-label="Copy short link"><x-icon name="copy"/></button></div>
            <div class="row" style="--gap:8px"><button type="button" class="btn grow" data-download="png" disabled><x-icon name="download"/> PNG</button><button type="button" class="btn quiet grow" data-download="svg" disabled><x-icon name="download"/> SVG for print</button></div>
        </div></div>
    </div>
    <noscript><p class="notice warn">The designer needs JavaScript. Please switch it on to make a QR code.</p></noscript>
</div>
<section class="section"><div class="container"><div class="section-head"><h2>Make a QR code that scans first time</h2></div><ol class="steps"><li><h3>Keep the contrast strong</h3><p>Dark code, light background. Phones struggle with the reverse.</p></li><li><h3>Leave a quiet border</h3><p>The empty margin is part of the code. Do not let text or pictures touch it.</p></li><li><h3>Say what it does</h3><p>“Scan for the menu” gets more scans than a bare square.</p></li><li><h3>Test on paper</h3><p>Print one copy, then try an old phone in poor light before you print hundreds.</p></li></ol></div></section>
<section class="section white"><div class="container narrow"><div class="section-head"><h2>QR code questions</h2></div><x-faq :items="$questions"/></div></section>
<section class="section tight"><div class="container"><div class="section-head"><h2>More free tools</h2></div>@include('partials.tool-tiles')</div></section>
@endsection
@section('scripts')<script src="{{ \App\Support\Asset::url('vendor/qrcode/qrcode.js') }}" defer></script><script src="{{ \App\Support\Asset::url('js/qr-designer.js') }}" defer></script>@endsection
