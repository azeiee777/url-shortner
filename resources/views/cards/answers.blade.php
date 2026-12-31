@extends('layouts.master', ['suppressAds' => true])
@section('title', "Answers to your card for {$card->to_name} | TinyUrls")
@section('meta_description', 'What people sent back after opening your card.')
@section('styles')<meta name="robots" content="noindex, nofollow"><link rel="stylesheet" href="{{ \App\Support\Asset::url('css/cards-studio.css') }}">@endsection
@section('content')
<section class="answers" style="{{ \App\Services\GreetingCards::style($card->look()) }}">
    <h1>Your card for {{ $card->to_name }}</h1>
    <x-flash/>
    <div class="answers-paper">@include('cards.answers-list')</div>
    <div class="row"><a class="btn iris lg" href="{{ $card->url() }}">Open the card</a><a class="btn quiet lg" href="{{ route('cards.index') }}#studio">Make another</a></div>
    <div id="alerts">@if($on)<form method="POST" action="{{ $stop }}">@csrf<button class="btn ghost" type="submit">Stop emails about this card</button></form>@else<p class="faint">Emails about this card are off.</p>@endif</div>
</section>
@endsection
