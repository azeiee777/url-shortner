{{-- The coloured heading block at the top of every public page. --}}
@props(['title', 'lead' => null, 'tone' => 'iris', 'who' => null, 'trail' => null, 'small' => false])
@php($cast = array_filter((array) $who))
<section {{ $attributes->class(['page-hero', $tone, 'small' => $small]) }}>
    <div class="container">
        <div>
            @if($trail)<x-breadcrumbs :trail="$trail"/>@endif
            <h1>{{ $title }}</h1>
            @if($lead)<p class="lead">{{ $lead }}</p>@endif
            {{ $slot }}
        </div>
        @if($cast)<div class="cast {{ count($cast) > 1 ? 'two' : '' }}" data-recede aria-hidden="true">@foreach($cast as $name)<x-buddy :who="$name"/>@endforeach</div>@endif
    </div>
    {{ $below ?? '' }}
</section>
