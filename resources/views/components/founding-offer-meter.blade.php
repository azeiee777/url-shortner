@php($offer = $offer ?? ['known' => false])
<div class="founder-meter" role="status">
    @if($offer['known'])
        <strong>{{ number_format($offer['remaining']) }} of {{ number_format($offer['capacity']) }} founding spots remaining</strong>
        <span>Based on {{ number_format($offer['purchased']) }} confirmed {{ \Illuminate\Support\Str::plural('purchase', $offer['purchased']) }}. Checkouts in progress may reserve spots.</span>
    @else
        <strong>Live availability is being checked</strong>
        <span>We only show spot counts when verified purchase data is available.</span>
    @endif
</div>
