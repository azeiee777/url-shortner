@extends('admin.layout')

@section('page-title', 'System Analytics')
@section('breadcrumb', 'Admin / Analytics / System')

@section('content')
@include('admin.partials.analytics', ['scopeTitle' => 'Traffic intelligence', 'scopeDescription' => 'Understand where your audience comes from and how your links perform.', 'scopeLabel' => 'Platform overview'])

@endsection
