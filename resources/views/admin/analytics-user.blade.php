@extends('layouts.workspace')
@section('title', 'User analytics | TinyUrls admin')
@section('heading', $user->name)
@section('lead', 'Clicks on links owned by this account.')
@section('head-actions')<a class="btn quiet sm" href="{{ route('admin.user.links', $user->id) }}"><x-icon name="link"/> Their links</a>@endsection
@section('content')@include('admin.partials.analytics')@endsection
