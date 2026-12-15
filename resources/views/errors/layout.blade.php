@extends('layouts.master', ['suppressAds' => true])
@section('content')
<div class="container"><div class="destination stack center" style="--gap:18px;justify-items:center">
    <x-sticker :icon="$icon" tone="marigold" class="lg"/><h1>{{ $heading }}</h1><p class="muted">{{ $copy }}</p>
    <div class="row" style="justify-content:center"><a class="btn" href="{{ route('home') }}">Go to TinyUrls</a><a class="btn quiet" href="{{ route('contact') }}">Contact support</a></div>
</div></div>
@endsection
