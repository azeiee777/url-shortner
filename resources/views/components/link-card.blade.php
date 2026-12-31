{{-- A short link and the four things people do with it next. --}}
@props(['link', 'fresh' => false])
@php
    $short = url($link->shortened_url);
    $label = preg_replace('~^https?://~', '', $short);
    $host = $link->host();
@endphp
<article {{ $attributes->class(['link-card', 'fresh' => $fresh]) }}>
    <span class="site-mark" style="--hue:{{ crc32($host) % 360 }}" aria-hidden="true">{{ mb_strtoupper(mb_substr($host, 0, 1)) }}</span>
    <div class="link-text">
        <a class="link-short" href="{{ $short }}" target="_blank" rel="noopener">{{ $label }}</a>
        <span class="link-long" title="{{ $link->url }}">{{ preg_replace('~^https?://(www\.)?~', '', $link->url) }}</span>
    </div>
    <div class="link-tools">
        <a class="btn quiet sm" href="{{ $short }}" target="_blank" rel="noopener"><x-icon name="external-link"/> Visit</a>
        <button type="button" class="btn quiet sm" data-link-qr="{{ $short }}"><x-icon name="qr-code"/> QR</button>
        <button type="button" class="btn quiet sm" data-link-share="{{ $short }}"><x-icon name="share-2"/> Share</button>
        <button type="button" class="btn sm" data-copy="{{ $short }}"><x-icon name="copy"/> <span data-copy-label>Copy</span></button>
    </div>
</article>
