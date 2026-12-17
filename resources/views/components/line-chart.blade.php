{{-- One measure over time, drawn on the server. The script adds the hover readout; the table holds exact values. --}}
@props(['labels', 'values', 'unit' => 'clicks', 'title', 'height' => 240, 'period' => 'Date'])
@php
    $values = collect($values)->map(fn ($value) => (int) $value)->values();
    $labels = collect($labels)->values();
    $peak = max(1, (int) $values->max());
    $power = 10 ** floor(log10($peak));
    $top = (int) max(4, collect([1, 2, 4, 5, 10])->map(fn ($step) => $step * $power)->first(fn ($candidate) => $candidate >= $peak));
    $count = max(1, $values->count() - 1);
    $points = $values->map(fn ($value, $index) => round($values->count() === 1 ? 500 : $index / $count * 1000, 2) . ',' . round(100 - $value / $top * 100, 2));
    $short = fn ($number) => $number >= 1000 ? rtrim(rtrim(number_format($number / 1000, 1), '0'), '.') . 'k' : (string) $number;
    $marks = $labels->count() > 2 ? [0, intdiv($labels->count() - 1, 2), $labels->count() - 1] : array_keys($labels->all());
@endphp
<figure {{ $attributes->class('chart') }} style="--h:{{ $height }}px" data-chart="{{ json_encode(['labels' => $labels, 'values' => $values, 'top' => $top, 'unit' => $unit]) }}">
    <div class="chart-plot">
        @foreach([1, .5, 0] as $share)<span class="y" style="bottom:{{ $share * 100 }}%" aria-hidden="true">{{ $short($top * $share) }}</span>@endforeach
        <svg viewBox="0 0 1000 100" preserveAspectRatio="none" role="img" aria-label="{{ $title }}. {{ number_format($values->sum()) }} {{ $unit }} in total; exact values are in the table below.">
            <g class="grid"><line x1="0" x2="1000" y1="0" y2="0"/><line x1="0" x2="1000" y1="50" y2="50"/><line x1="0" x2="1000" y1="100" y2="100"/></g>
            @if($points->isNotEmpty())
                <polygon class="area" points="{{ explode(',', $points->first())[0] }},100 {{ $points->implode(' ') }} {{ explode(',', $points->last())[0] }},100"/>
                <polyline class="line" points="{{ $points->implode(' ') }}"/>
            @endif
        </svg>
        @if($values->count() === 1)<span class="chart-dot" style="left:50%;top:{{ 100 - $values[0] / $top * 100 }}%"></span>@endif
    </div>
    <div class="x chart-plot" aria-hidden="true">@foreach($marks as $mark)<span>{{ $labels[$mark] }}</span>@endforeach</div>
</figure>
<details class="chart-data"><summary>View as a table</summary>
    <div class="table-wrap"><table class="table" data-table-pager><thead><tr><th scope="col">{{ $period }}</th><th scope="col" class="right">{{ ucfirst($unit) }}</th></tr></thead><tbody>
        @foreach($labels as $index => $label)<tr><td>{{ $label }}</td><td class="right num">{{ number_format($values[$index] ?? 0) }}</td></tr>@endforeach
    </tbody></table></div>
</details>
