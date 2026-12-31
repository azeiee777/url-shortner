@extends('layouts.workspace')
@section('title', 'Link analytics | TinyUrls')
@section('heading', '/' . $data['link']->shortened_url)
@section('lead', \Illuminate\Support\Str::limit($data['link']->url, 140))
@section('head-actions')<a class="btn quiet sm" href="{{ url($data['link']->shortened_url) }}" target="_blank" rel="noopener" title="Visit" ><x-icon name="external-link"/> Visit</a><button type="button" class="btn quiet sm" data-copy="{{ url($data['link']->shortened_url) }}"><x-icon name="copy"/> <span data-copy-label>Copy link</span></button><a class="btn quiet sm" href="{{ route('dashboard') }}"><x-icon name="arrow-left"/> Your links</a>@endsection
@section('content')
@include('dashboard.partials.analytics-filters')
@include('components.analytics-dashboard')
@endsection
