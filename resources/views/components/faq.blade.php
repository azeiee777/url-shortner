{{-- Visible questions and the matching structured data, from one list. --}}
@props(['items'])
<div class="faq">
    @foreach($items as $item)
        <details><summary>{{ $item['question'] }}<x-icon name="plus"/></summary><div>{!! $item['html'] ?? e($item['answer']) !!}</div></details>
    @endforeach
</div>
@push('schema')
<script type="application/ld+json">{!! \App\Support\Seo::jsonLd(['@type' => 'FAQPage', 'mainEntity' => array_map(fn ($item) => ['@type' => 'Question', 'name' => $item['question'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(strip_tags($item['html'] ?? $item['answer']))]], $items)]) !!}</script>
@endpush
