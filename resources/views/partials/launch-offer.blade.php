{{-- Numbers come from App\Support\LaunchOffer: real sales, real limit, real deadline. --}}
<dialog class="dialog offer" id="launch-offer" aria-labelledby="offer-title" data-offer>
    <form method="dialog"><button class="icon-btn offer-close" aria-label="Close offer"><x-icon name="x"/></button></form>
    <div class="offer-crew" aria-hidden="true">@foreach(['share', 'shield', 'link', 'chart', 'qr'] as $who)<x-buddy :who="$who"/>@endforeach</div>
    <div class="offer-body">
        <span class="badge ink">First {{ number_format($offer['places']) }} customers</span>
        <h2 id="offer-title">Every Pro tool, for life</h2>
        <p class="offer-price">${{ $offer['price'] }}</p>
        <p class="muted">One payment. The same as {{ intdiv($offer['price'], max(1, (int) config('plans.tiers.pro.monthly'))) }} months of monthly Pro.</p>
        <div class="offer-places">
            <p><strong>{{ $offer['left'] === 1 ? 'Last place' : ($offer['left'] <= 3 ? "Only {$offer['left']} places" : "{$offer['left']} places") }} left</strong> at ${{ $offer['price'] }}</p>
            <span class="bar" aria-hidden="true"><i style="width:{{ max(2, $offer['filled']) }}%"></i></span>
            <p class="small faint row between"><span>{{ $offer['taken'] ? "{$offer['taken']} of {$offer['places']} sold" : "Be the first of {$offer['places']}" }}</span>@if($offer['held'])<span>{{ $offer['held'] }} in checkout now</span>@endif</p>
        </div>
        @if($offer['ends_at'])<p class="offer-timer" data-countdown="{{ $offer['ends_at']->timestamp }}">Offer ends {{ $offer['ends_at']->format('j M, H:i') }} UTC</p>@endif
        <a class="btn lg block" href="{{ route('pricing') }}">Claim lifetime for ${{ $offer['price'] }}</a>
        <form method="dialog"><button class="btn ghost sm">Stay on Free for now</button></form>
        <p class="hint">In India you can pay in rupees by UPI.</p>
    </div>
</dialog>
