@extends('admin.layout')

@section('page-title', 'System Analytics')
@section('breadcrumb', 'Admin / Analytics / System')

@section('content')
<div style="margin-bottom:20px;">
    <h2 style="font-size:1.15rem; font-weight:700;">Platform-Wide Analytics</h2>
    <p style="font-size:0.82rem; color:#9ca3af;">Aggregated click data across all users and links</p>
</div>

@include('components.analytics-dashboard', ['data' => $data])

@endsection
