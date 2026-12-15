@extends('layouts.master')
@section('title', ($guide['seo_title'] ?? $guide['title']) . ' | TinyUrls')
@section('meta_description', $guide['description'])
@push('schema')
<script type="application/ld+json">{!! \App\Support\Seo::jsonLd(['@type' => 'Article', 'headline' => $guide['title'], 'description' => $guide['description'], 'dateModified' => $guide['updated'], 'datePublished' => $guide['published'] ?? $guide['updated'], 'mainEntityOfPage' => \App\Support\Seo::canonical(), 'image' => \App\Support\Seo::baseUrl() . '/images/tinyurls-social.png', 'author' => ['@type' => 'Organization', 'name' => config('brand.company'), 'url' => \App\Support\Seo::baseUrl() . '/about'], 'publisher' => ['@id' => \App\Support\Seo::baseUrl() . '/#organization']]) !!}</script>
@endpush
@section('content')
<div class="container">
    <div class="page-intro">
        <x-breadcrumbs :trail="['Home' => route('home'), 'Guides' => route('guides.index'), ($guide['short'] ?? $guide['title']) => null]"/>
        <h1 style="max-width:22ch">{{ $guide['title'] }}</h1>
        <p>{{ $guide['summary'] }}</p>
        <p class="small faint">Updated {{ $guide['updated_label'] }} · {{ $guide['minutes'] }} min read</p>
    </div>
    <div class="reading">
        <article class="prose">
            {!! $guide['html'] !!}
            @if($guide['faq'])<h2 id="questions">Common questions</h2><x-faq :items="$guide['faq']"/>@endif
        </article>
        <aside>
            <nav class="toc" aria-label="On this page"><strong>On this page</strong>@foreach($guide['sections'] as $id => $title)<a href="#{{ $id }}">{{ $title }}</a>@endforeach @if($guide['faq'])<a href="#questions">Common questions</a>@endif</nav>
            <div class="card stack"><strong>{{ $guide['cta'] ?? 'Shorten your first link' }}</strong><p class="small muted">{{ $guide['cta_note'] ?? 'Free, and you can try it without an account.' }}</p><a class="btn iris" href="{{ route($guide['cta_route'] ?? 'home') }}">{{ $guide['cta_label'] ?? 'Open the shortener' }}</a></div>
        </aside>
    </div>
</div>
@include('components.ad-slot', ['placement' => 'inline'])
<section class="section tight"><div class="container"><div class="section-head"><h2>Read next</h2></div><div class="tiles">@foreach($related as $guide)@include('partials.guide-card')@endforeach</div></div></section>
@endsection
