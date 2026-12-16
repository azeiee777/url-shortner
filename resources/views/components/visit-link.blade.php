{{-- Opens a destination in a new tab without telling it where the visit came from.
     Anything that looks risky asks first, and only web addresses are ever made clickable. --}}
@props(['url', 'risky' => false, 'label' => null])
@php
    $host = (string) parse_url((string) $url, PHP_URL_HOST);
    $web = $host !== '' && in_array(strtolower((string) parse_url((string) $url, PHP_URL_SCHEME)), ['http', 'https'], true);
    $ask = $web && ($risky || app(\App\Services\LinkRisk::class)->analyze((string) $url)['severity'] !== null);
@endphp
@if($web)<a {{ $attributes->class([$label ? 'btn quiet sm' : 'icon-btn']) }} href="{{ $url }}" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer" title="Visit {{ $host }}" @unless($label) aria-label="Visit {{ $host }}" @endunless @if($ask) data-confirm="This address looks risky. It may try to steal passwords or money, or download a harmful app. Do not sign in, pay or install anything there." data-confirm-title="Visit {{ $host }}?" data-confirm-label="Visit anyway" @endif><x-icon name="external-link"/>{{ $label ? ' ' . $label : '' }}</a>@endif
