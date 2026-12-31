{{-- Ranked share of a total. $kind picks the icon: countries, devices, browsers, os or sources. --}}
@props(['items', 'field', 'kind', 'total', 'limit' => 8, 'empty' => 'No data for this period yet.'])
@if($items->isEmpty())
    <p class="muted small">{{ $empty }}</p>
@else
    <ul class="bars">
        @foreach($items->take($limit) as $item)
            @php($label = trim((string) $item->$field))
            <li>
                <span class="name">
                    @if($kind === 'countries')@include('partials.country-flag', ['country' => $label])
                    @elseif($kind === 'sources')<x-icon :name="$label === '' || $label === 'Direct' ? 'mouse-pointer-click' : 'globe'"/>
                    @else<x-icon :name="\App\Support\TechnologyIcons::for($kind, $label)"/>@endif
                    <span title="{{ $label }}">{{ $label === '' ? 'Direct or unknown' : ($label === 'Direct' ? 'Direct or unknown' : ucfirst($label)) }}</span>
                </span>
                <span class="value">{{ number_format($item->count) }}<small>{{ number_format($total ? 100 * $item->count / $total : 0, 1) }}%</small></span>
                <span class="bar" aria-hidden="true"><i style="width:{{ min(100, $total ? 100 * $item->count / $total : 0) }}%"></i></span>
            </li>
        @endforeach
    </ul>
@endif
