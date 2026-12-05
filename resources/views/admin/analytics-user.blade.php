@extends('admin.layout')

@section('page-title', 'User Analytics')
@section('breadcrumb', 'Admin / Users / Analytics')

@section('content')
@include('admin.partials.analytics', ['scopeTitle' => $user->name . '’s analytics', 'scopeDescription' => 'Traffic across this account’s links. Filters and totals stay scoped to this user.', 'scopeLabel' => 'Account overview'])

@endsection
