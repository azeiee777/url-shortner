@php
    $placement = in_array($placement ?? '', ['inline', 'bottom'], true) ? $placement : 'inline';
    $suppressed = (bool) ($suppressAds ?? false);
    $slot = \App\Support\Advertising::providerActive($suppressed) ? \App\Support\Advertising::slot($placement) : null;
    $visible = \App\Support\Advertising::eligible($suppressed) && \App\Support\Advertising::placementAllowed($placement, (bool) $slot)
        && ($slot || \App\Support\Advertising::settings()['house']);
@endphp
@if($visible)
<aside class="ad-placement ad-placement-{{ $placement }}" aria-label="{{ $slot ? 'Advertisement' : 'TinyUrls promotion' }}" data-ad-placement="{{ $placement }}">
    <div class="container">
        @if($slot)
            <div class="ad-caption"><span>Advertisement</span><a href="{{ route('pricing') }}">Go ad-free</a></div>
            <div class="ad-inventory"><ins class="adsbygoogle" style="display:block" data-ad-client="{{ config('ads.client') }}" data-ad-slot="{{ $slot }}" data-ad-format="horizontal" data-full-width-responsive="true" @if(!app()->environment('production')) data-adtest="on" @endif></ins></div>
            <script nonce="{{ app(\App\Support\Csp::class)->nonce() }}">(window.adsbygoogle = window.adsbygoogle || []).push({});</script>
        @else
            <a class="house-ad" href="{{ route('pricing') }}"><x-sticker icon="pencil" tone="marigold" class="lg"/><span class="grow"><strong>Shared a link, then spotted a mistake?</strong><span class="muted">Pro lets you change where a link goes without changing the link. ${{ config('plans.tiers.pro.monthly') }} a month, or ${{ config('plans.tiers.pro.lifetime') }} once.</span></span><x-icon name="arrow-right"/></a>
        @endif
    </div>
</aside>
@endif
