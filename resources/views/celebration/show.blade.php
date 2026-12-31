@extends('layouts.master', ['suppressAds' => true])
@php($score = rtrim(rtrim(number_format($celebration->score, 2), '0'), '.'))
@section('title', "{$celebration->name} scored {$score}% in {$celebration->class_name}")
@section('meta_description', "Congratulations to {$celebration->name} on {$score}% in {$celebration->class_name}.")
@section('content')
<section class="celebrate" style="min-height:78vh;display:grid;align-items:center"><canvas class="confetti" aria-hidden="true"></canvas>
    <div class="container" style="position:relative">
        @if($celebration->photo_path)<img class="celebrate-photo" src="{{ asset($celebration->photo_path) }}" alt="{{ $celebration->name }}">@endif
        <h1 style="font-size:clamp(1.8rem,1.3rem + 2vw,3rem)">Congratulations, {{ $celebration->name }}</h1>
        <p class="celebrate-score" style="margin:26px 0 18px">{{ $score }}<small>%</small></p>
        <p class="muted" style="font-size:1.2rem">{{ $celebration->class_name }}</p>
        <div class="row" style="justify-content:center;margin-top:34px"><button type="button" class="btn iris lg" data-link-share="{{ url()->current() }}"><x-icon name="share-2"/> Share this</button><a class="btn quiet lg" href="{{ route('celebration.index') }}">Make your own</a></div>
        <p class="small faint" style="margin-top:22px"><a href="{{ route('contact') }}">Ask us to remove this page</a></p>
    </div>
</section>
@include('partials.link-dialogs')
@endsection
