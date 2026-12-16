{{-- Questions and answers with a heading that stays in view. --}}
@props(['items', 'title', 'tone' => 'iris', 'who' => null])
<section class="room {{ $tone }}">
    @if($who)<div class="perch" data-perch aria-hidden="true"><x-buddy :who="$who"/></div>@endif
    <div class="container ask">
        <header><h2>{{ $title }}</h2><p>{{ $slot->isNotEmpty() ? $slot : 'Something else?' }} <a href="{{ route('contact') }}">Ask us</a></p></header>
        <x-faq :items="$items"/>
    </div>
</section>
