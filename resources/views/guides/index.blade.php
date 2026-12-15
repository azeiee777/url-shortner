@extends('layouts.master')
@section('title', 'Guides to Short Links, QR Codes and Link Safety | TinyUrls')
@section('meta_description', 'Practical guides on shortening URLs, making QR codes that scan, WhatsApp links, UTM tags, and checking whether a short link is safe to open.')
@section('content')
<div class="container">
    <div class="page-intro"><h1>Guides to links that work</h1><p>Short, practical answers about sharing links, printing QR codes, measuring campaigns and spotting scams.</p></div>
    @foreach($guides->groupBy('topic') as $topic => $items)
        <section style="padding-bottom:44px"><h2 style="font-size:1.4rem;margin-bottom:16px">{{ $topic }}</h2><div class="tiles">@foreach($items as $guide)@include('partials.guide-card')@endforeach</div></section>
    @endforeach
</div>
@endsection
