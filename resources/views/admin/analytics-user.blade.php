@extends('admin.layout')

@section('page-title', 'User Analytics')
@section('breadcrumb', 'Admin / Users / Analytics')

@section('content')
<div style="margin-bottom:20px; display:flex; justify-content:space-between; align-items:center;">
    <div>
        <h2 style="font-size:1.15rem; font-weight:700;">Analytics for {{ $user->name }}</h2>
        <p style="font-size:0.82rem; color:#9ca3af;">Aggregated click data for all links owned by this user</p>
    </div>
    <a href="{{ route('admin.users') }}" class="btn-admin" style="background:#f3f4f6; color:#4b5563;">
        <i class="fas fa-arrow-left"></i> Back to Users
    </a>
</div>

@include('components.analytics-dashboard', ['data' => $data])

@endsection
