@extends('layouts.master')
@section('title', 'Free WhatsApp Link and QR Code Generator | TinyUrls')
@section('meta_description', 'Make a WhatsApp click-to-chat link and QR code with an optional message. Your number stays in your browser. Download the code as a PNG.')
@php
    $open = \App\Support\ToolAccess::open();
    $questions = [
        ['question' => 'Does scanning send a message by itself?', 'answer' => 'No. It opens a chat with your message typed in. The person still has to press send.'],
        ['question' => 'Do I need WhatsApp Business?', 'answer' => 'No. It works with any number registered on WhatsApp. A business number is a good idea if you do not want to share your personal one.'],
        ['question' => 'Can I change the number later?', 'answer' => 'Not in a printed code that holds the chat link directly. Shorten the chat link first and make a QR code of the short link; with Pro you can then change where it goes.'],
        ['question' => 'Do you store my number?', 'answer' => 'No. The link and the QR code are made in your browser and your number is not sent to TinyUrls. Anyone who scans the code can see it.'],
    ];
@endphp
@section('content')
<div class="container">
    <div class="page-intro"><x-breadcrumbs :trail="['Home' => route('home'), 'Free tools' => route('tools.index'), 'WhatsApp link and QR' => null]"/><h1>WhatsApp link and QR code generator</h1><p>Let customers message you from a counter, a parcel or an Instagram bio, without saving your number first.</p></div>
    <div class="designer" data-whatsapp data-open="{{ $open ? 'true' : 'false' }}" data-sign-in="{{ \App\Support\ToolAccess::signInUrl() }}">
        <div class="frame"><div class="card"><form class="stack" style="--gap:20px" novalidate>
            <div class="field"><label for="wa-phone">WhatsApp number with country code</label><input class="input" id="wa-phone" name="phone" type="tel" inputmode="tel" autocomplete="off" placeholder="91 98765 43210" maxlength="26" required aria-describedby="wa-phone-help"><p class="hint" id="wa-phone-help">Use 91 for India. Leave out the zero at the start.</p></div>
            <div class="field"><label for="wa-message">Message to start with (optional)</label><textarea class="input" id="wa-message" name="message" maxlength="500" placeholder="Hi, I would like to know more about…"></textarea></div>
            <button class="btn iris lg" type="submit">{{ $open ? 'Create link and QR code' : 'Sign up free to create it' }}</button>
            <p class="hint" data-status role="status">Your number stays in this browser.</p>
        </form></div></div>
        <div class="designer-preview frame"><div class="card stack">
            <div class="qr-stage" data-stage></div>
            <div class="stack" data-result hidden>
                <div class="input-group"><input class="input mono" data-link readonly aria-label="WhatsApp chat link"><button type="button" class="icon-btn" data-copy="" aria-label="Copy chat link"><x-icon name="copy"/></button></div>
                <div class="row" style="--gap:8px"><button type="button" class="btn grow" data-download><x-icon name="download"/> Download PNG</button><a class="btn quiet" data-open-chat target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer">Test the chat</a></div>
            </div>
        </div></div>
    </div>
</div>
<section class="section"><div class="container"><div class="reading" style="grid-template-columns:minmax(0,1fr);padding:0"><article class="prose">
    <h2>How a WhatsApp link works</h2><p>WhatsApp opens a chat with any number when someone visits <code>https://wa.me/</code> followed by the full number, with the country code and no plus sign, spaces or leading zero. Adding <code>?text=</code> fills in the first message. This tool builds that address for you and draws it as a QR code.</p>
    <h2>Where to put it</h2><ul><li><strong>Shop counter:</strong> “Scan to ask if your size is in stock.”</li><li><strong>Parcel insert:</strong> “Problem with your order? Message us.”</li><li><strong>Visiting card:</strong> saves people typing ten digits.</li><li><strong>Instagram bio:</strong> use the link instead of the code, and shorten it so it looks tidy.</li></ul>
    <p>This tool uses WhatsApp’s public click-to-chat format and is not connected with WhatsApp. <a href="https://faq.whatsapp.com/5913398998672934/" target="_blank" rel="noopener noreferrer">Read their instructions</a>.</p>
</article></div></div></section>
<section class="section white"><div class="container narrow"><div class="section-head"><h2>WhatsApp QR questions</h2></div><x-faq :items="$questions"/></div></section>
<section class="section tight"><div class="container"><div class="section-head"><h2>More free tools</h2></div>@include('partials.tool-tiles')</div></section>
@endsection
@section('scripts')<script src="{{ \App\Support\Asset::url('vendor/qrcode/qrcode.js') }}" defer></script><script src="{{ \App\Support\Asset::url('js/whatsapp-qr.js') }}" defer></script>@endsection
