@extends('layouts.master')
@section('title', 'Link not found | TinyUrls')
@section('meta_description', 'This TinyUrls link could not be found. Check the address or return to the free link shortener.')
@section('content')
<section class="ui-section"><div class="container"><article class="ui-card ui-prose mx-auto text-center">
    <span class="ui-badge mb-4">404 · Link not found</span>
    <h1 class="h2">This link took a wrong turn.</h1>
    <p class="my-4">The address may be mistyped, or its owner may have removed it. Check the link with the person who shared it.</p>
    <a class="ui-btn ui-btn-primary" href="{{ route('home') }}">Back to TinyUrls</a>
    <a class="ui-btn ui-btn-secondary" href="{{ route('contact') }}">Contact support</a>
</article></div></section>
@endsection
