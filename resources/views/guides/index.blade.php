@extends('layouts.master')
@section('title', 'Guides to Short Links, QR Codes and Link Safety | TinyUrls')
@section('meta_description', 'Practical guides on shortening URLs, making QR codes that scan, WhatsApp links, UTM tags, and checking whether a short link is safe to open.')
@section('content')
<x-page-hero tone="coral" :who="['qr', 'chart']" title="Guides to links that work" lead="Short, practical answers about sharing links, printing QR codes, measuring campaigns and spotting scams."/>
@foreach($guides->groupBy('topic') as $topic => $items)
<x-room :tone="$loop->odd ? 'white' : 'paper'" class="snug" :title="$topic"><div class="tiles">@foreach($items as $guide)@include('partials.guide-card')@endforeach</div></x-room>
@endforeach
<x-finale/>
@endsection
