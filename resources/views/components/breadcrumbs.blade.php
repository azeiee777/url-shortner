@props(['trail'])
<nav class="crumbs" aria-label="Breadcrumb"><ol>
    @foreach($trail as $label => $url)
        <li>@if($url)<a href="{{ $url }}">{{ $label }}</a>@else<span aria-current="page">{{ $label }}</span>@endif</li>
    @endforeach
</ol></nav>
@push('schema')
<script type="application/ld+json">{!! \App\Support\Seo::jsonLd(['@type' => 'BreadcrumbList', 'itemListElement' => collect($trail)->map(fn ($url, $label) => ['@type' => 'ListItem', 'name' => $label, 'item' => $url ?: \App\Support\Seo::canonical()])->values()->map(fn ($item, $index) => $item + ['position' => $index + 1])->all()]) !!}</script>
@endpush
