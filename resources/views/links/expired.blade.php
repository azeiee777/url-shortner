@extends('layouts.master', ['suppressAds' => true])
@section('title', 'This link has expired | TinyUrls')
@section('content')
<section class="lost"><h1>This link has expired</h1><p>Its owner set an end date. Ask them for an updated link.</p><a class="btn lg" href="{{ route('home') }}">Go to TinyUrls</a><x-buddy who="link"/></section>
@endsection
