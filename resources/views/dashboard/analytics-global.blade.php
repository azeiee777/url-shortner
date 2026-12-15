@extends('layouts.workspace')
@section('title', 'Analytics | TinyUrls')
@section('heading', 'Analytics')
@section('lead', 'Clicks across all your links.')
@section('content')
@include('dashboard.partials.analytics-filters')
@include('components.analytics-dashboard')
@endsection
