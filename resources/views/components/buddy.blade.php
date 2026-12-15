{{-- The TinyUrls crew: each one is a feature. Eyes follow the pointer (see ui.js). --}}
@props(['who' => 'link'])
@php
    $id = 'b' . substr(md5($who . uniqid('', true)), 0, 6);
    $crew = [
        'link' => ['#5a3ff0', '#9c8bff', '#3a22b8'], 'qr' => ['#2d2d3a', '#6b6b80', '#101014'], 'shield' => ['#12a672', '#62dcb0', '#08704b'],
        'chart' => ['#ffb31a', '#ffdb8a', '#d98500'], 'share' => ['#ff6a4d', '#ffab98', '#cf3d20'],
    ];
    [$main, $light, $dark] = $crew[$who];
@endphp
<svg {{ $attributes->class('buddy') }} viewBox="0 0 120 120" aria-hidden="true" focusable="false" data-buddy>
    <defs><radialGradient id="{{ $id }}" cx=".32" cy=".2" r=".95"><stop offset="0" stop-color="{{ $light }}"/><stop offset=".5" stop-color="{{ $main }}"/><stop offset="1" stop-color="{{ $dark }}"/></radialGradient></defs>
    <g fill="url(#{{ $id }})">
    @switch($who)
        @case('link')
            <path d="M34 20h52a28 28 0 0 1 28 28v24a28 28 0 0 1-28 28H34A28 28 0 0 1 6 72V48a28 28 0 0 1 28-28Z"/>
            <path d="M42 84h36" stroke="{{ $dark }}" stroke-opacity=".55" stroke-width="9" stroke-linecap="round" fill="none"/>
            @break
        @case('qr')
            <rect x="10" y="12" width="100" height="96" rx="26"/>
            <g fill="#fff" fill-opacity=".2"><rect x="24" y="84" width="12" height="12" rx="4"/><rect x="42" y="84" width="12" height="12" rx="4"/><rect x="72" y="84" width="12" height="12" rx="4"/><rect x="84" y="22" width="12" height="12" rx="4"/><rect x="24" y="22" width="12" height="12" rx="4"/></g>
            @break
        @case('shield')
            <path d="M60 6c12 9 26 14 40 15 5 0 8 4 8 9 0 42-14 68-42 82a14 14 0 0 1-12 0C26 98 12 72 12 30c0-5 3-9 8-9 14-1 28-6 40-15Z"/>
            @break
        @case('chart')
            <path d="M24 58c8 0 12 4 13 9V36c0-9 6-15 15-15h14c9 0 15 6 15 15v-4c0-12 8-20 17-20s16 8 16 18v58c0 13-9 22-22 22H30c-13 0-22-9-22-22V76c0-11 7-18 16-18Z"/>
            @break
        @case('share')
            <path d="M60 8c9 0 15 6 18 13 7-4 17-3 23 4s6 17 1 23c8 3 12 10 12 18s-5 15-13 17c4 7 3 17-4 23s-17 6-23 1c-3 5-8 9-14 9s-11-4-14-9c-6 5-16 5-23-1s-8-16-4-23c-8-2-13-9-13-17s4-15 12-18c-5-6-5-16 1-23s16-8 23-4C45 14 51 8 60 8Z"/>
            @break
    @endswitch
    </g>
    @php($y = ['link' => 52, 'qr' => 54, 'shield' => 50, 'chart' => 62, 'share' => 58][$who])
    @if($who === 'qr')<g><rect x="24" y="{{ $y - 15 }}" width="34" height="28" rx="11" fill="#0b0b0f"/><rect x="62" y="{{ $y - 15 }}" width="34" height="28" rx="11" fill="#0b0b0f"/><path d="M56 {{ $y - 6 }}h8" stroke="#0b0b0f" stroke-width="5"/></g>@endif
    <g><circle cx="42" cy="{{ $y }}" r="{{ $who === 'qr' ? 9 : 14 }}" fill="#fff"/><circle cx="78" cy="{{ $y }}" r="{{ $who === 'qr' ? 9 : 14 }}" fill="#fff"/></g>
    <g class="pupils"><circle cx="42" cy="{{ $y }}" r="{{ $who === 'qr' ? 4.6 : 7 }}" fill="#101014"/><circle cx="78" cy="{{ $y }}" r="{{ $who === 'qr' ? 4.6 : 7 }}" fill="#101014"/><circle cx="44.5" cy="{{ $y - 2.5 }}" r="2" fill="#fff"/><circle cx="80.5" cy="{{ $y - 2.5 }}" r="2" fill="#fff"/></g>
    @if($who === 'shield')<path d="M47 76c8 7 18 7 26 0" fill="none" stroke="#064a32" stroke-width="5" stroke-linecap="round"/>@endif
    @if($who === 'chart')<path d="M50 88c6 5 14 5 20 0" fill="none" stroke="#7a4a00" stroke-width="5" stroke-linecap="round"/>@endif
    @if($who === 'share')<path d="M50 80a10 9 0 0 0 20 0Z" fill="#6d1806"/>@endif
</svg>
