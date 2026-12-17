@extends('layouts.master', ['suppressAds' => true])
@section('content')
<section class="lost"><h1>{{ $heading }}</h1><p>{{ $copy }}</p>
    <div class="row" style="justify-content:center"><a class="btn lg" href="{{ route('home') }}">Go to TinyUrls</a><a class="btn quiet lg" href="{{ route('contact') }}">Contact support</a></div>
    <x-buddy :who="['shield' => 'shield', 'lock' => 'shield', 'search' => 'qr', 'clock' => 'chart'][$icon] ?? 'link'"/>
</section>
@endsection
