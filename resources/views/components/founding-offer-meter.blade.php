@php($offer = $offer ?? ['known' => false])
<div class="founder-meter" role="status">
    @if($offer['known'])
        <strong>{{ number_format($offer['remaining']) }} of {{ number_format($offer['capacity']) }} founding spots remaining</strong>
        <span class="bar" aria-hidden="true"><i style="width:{{ $offer['capacity'] ? round(100 * $offer['purchased'] / $offer['capacity'], 1) : 0 }}%"></i></span>
    @else
        <strong>Checking live availability</strong>
    @endif
</div>
