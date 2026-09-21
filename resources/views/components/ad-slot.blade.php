@php
    $placement = in_array($placement ?? '', ['top', 'inline', 'bottom'], true) ? $placement : 'inline';
    $slot = config('ads.slots.' . $placement);
    $providerAd = \App\Support\Advertising::providerEnabled() && preg_match('/^\d+$/D', (string) $slot);
    $eligible = \App\Support\Advertising::eligible((bool) ($suppressAds ?? false));
@endphp
@if($eligible && \App\Support\Advertising::placementAllowed($placement, (bool) $providerAd) && ($providerAd || config('ads.house_enabled')))
<aside class="ad-placement ad-placement-{{ $placement }}" aria-label="{{ $providerAd ? 'Advertisement' : 'TinyUrls promotion' }}" data-ad-placement="{{ $placement }}">
    <div class="container">
        @if($providerAd)
            <div class="ad-caption"><span>Advertisement</span><a href="{{ route('pricing') }}">Go ad-free <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></a></div>
            <div class="ad-inventory">
                <ins class="adsbygoogle" style="display:block" data-ad-client="{{ config('ads.client') }}" data-ad-slot="{{ $slot }}" data-ad-format="horizontal" data-full-width-responsive="true" @if(!app()->environment('production')) data-adtest="on" @endif></ins>
            </div>
            <script>(window.adsbygoogle = window.adsbygoogle || []).push({});</script>
        @else
            <a class="house-ad" href="{{ route('pricing') }}">
                <span class="house-ad-icon"><i class="fas fa-sliders" aria-hidden="true"></i></span>
                <span><span class="house-ad-label">WHEN YOUR LINKS BECOME YOUR WORK</span><strong>A little more control goes a long way.</strong><span>Edit destinations, protect links and go ad-free. Creator from ${{ config('plans.tiers.creator.monthly') }}/month.</span></span>
                <span class="house-ad-cta">Meet Creator <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
            </a>
        @endif
    </div>
</aside>
@endif
