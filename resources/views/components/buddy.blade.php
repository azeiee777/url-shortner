{{-- The TinyUrls crew: each one stands for a feature. Bodies are rendered by scripts/render-crew.mjs, which also
     prints the eye positions below. Pupils follow the pointer and lids blink (see ui.js). --}}
@props(['who' => 'link', 'eager' => false])
@php
    [$left, $right, $lid] = [
        'link' => [[40.4, 48, 14.5, 15.3], [69.6, 52.6, 14.5, 15.1], '#5233e6'],
        'shield' => [[41.2, 40, 17.5, 17.8], [78.8, 40, 17.5, 17.8], '#119a6a'],
        'qr' => [[33.1, 43.1, 16.9, 16.7], [86.9, 43.1, 16.9, 16.7], '#34324a'],
        'chart' => [[59.1, 50.1, 14.8, 14.8], [95.3, 50.1, 14.8, 14.8], '#f7a81c'],
        'share' => [[40, 53.3, 18.2, 19.7], [80, 53.3, 18.2, 19.7], '#f25a3c'],
    ][$who];
    $pupil = $left[2] * .52;
@endphp
<svg {{ $attributes->class(['buddy', "buddy-$who"]) }} viewBox="0 0 120 120" aria-hidden="true" focusable="false" data-buddy="{{ $who }}">
    <image href="{{ \App\Support\Asset::url("images/crew/$who.webp") }}" width="120" height="120"/>
    <g class="pupils">@foreach([$left, $right] as [$x, $y])<circle cx="{{ $x }}" cy="{{ $y }}" r="{{ $pupil }}" fill="#0e0d14"/><circle cx="{{ $x + $pupil * .34 }}" cy="{{ $y - $pupil * .36 }}" r="{{ $pupil * .3 }}" fill="#fff"/>@endforeach</g>
    <g class="lids" fill="{{ $lid }}">@foreach([$left, $right] as [$x, $y, $rx, $ry])@if($who === 'qr')<rect x="{{ $x - $rx - .6 }}" y="{{ $y - $ry - .6 }}" width="{{ 2 * $rx + 1.2 }}" height="{{ 2 * $ry + 1.2 }}" rx="5"/>@else<ellipse cx="{{ $x }}" cy="{{ $y }}" rx="{{ $rx + .7 }}" ry="{{ $ry + .7 }}"/>@endif @endforeach</g>
</svg>
