@extends('layouts.master')

@section('page-title', 'My Analytics')

@section('content')
<div class="dashboard-header" style="margin-bottom: 20px;">
    <h2><i class="fas fa-chart-pie" style="color: #8b5cf6;"></i> Global Analytics</h2>
    <p>Performance across all your links</p>
</div>

<div style="margin-bottom: 20px;">
    <a href="{{ route('dashboard') }}" class="btn" style="background:#f3f4f6; color:#4b5563; padding: 8px 16px;">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</div>

@include('components.analytics-dashboard', ['data' => $data])

@endsection
