{{-- One section of a public page: its own colour, heading on the left, explanation on the right.
     "who" puts a character on the top edge; it lands there as the section scrolls in. --}}
@props(['tone' => 'white', 'title' => null, 'lead' => null, 'who' => null, 'side' => 'right'])
<section {{ $attributes->class(['room', $tone]) }}>
    @if($who)<div class="perch {{ $side }}" data-perch aria-hidden="true"><x-buddy :who="$who"/></div>@endif
    <div class="container">
        @if($title)<header class="room-head {{ $lead || isset($aside) ? '' : 'solo' }}"><h2>{{ $title }}</h2>@if($lead || isset($aside))<div>@if($lead)<p>{{ $lead }}</p>@endif{{ $aside ?? '' }}</div>@endif</header>@endif
        {{ $slot }}
    </div>
</section>
