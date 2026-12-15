@extends('layouts.master', ['suppressAds' => true])
@section('title', 'This link has expired | TinyUrls')
@section('content')
<div class="container"><div class="destination stack center" style="--gap:18px;justify-items:center">
    <x-sticker icon="hourglass" tone="marigold" class="lg"/><h1>This link has expired</h1>
    <p class="muted">Its owner set an end date. Ask them for an updated link.</p><a class="btn" href="{{ route('home') }}">Go to TinyUrls</a>
</div></div>
@endsection
