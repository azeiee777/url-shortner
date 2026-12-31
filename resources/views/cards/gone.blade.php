@extends('layouts.master', ['suppressAds' => true])
@section('title', 'This card is no longer here | TinyUrls')
@section('meta_description', 'The sender may have removed this card, or its time is up.')
@section('content')
<x-page-hero tone="ink" who="share" title="This card is no longer here" lead="The sender may have removed it, or it was made without an account and its {{ config('cards.guest_days') }} days are up. Ask them to send it again."><div class="row"><a class="btn iris lg" href="{{ route('cards.index') }}">Make a card of your own</a></div></x-page-hero>
@endsection
