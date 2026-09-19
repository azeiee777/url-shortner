@extends('layouts.master')

@section('page-title', 'Link Analytics')

@section('content')
<div class="dashboard-header" style="margin-bottom: 20px;">
    <h2><i class="fas fa-chart-line" style="color: #8b5cf6;"></i> Link Analytics</h2>
    <p>
        Detailed analytics for 
        <a href="{{ $data['link']->url }}" target="_blank" style="color:#3b82f6; text-decoration:none;">{{ Str::limit($data['link']->url, 40) }}</a>
    </p>
    <div style="margin-top:10px;">
        <span class="badge" style="background:#f3f4f6; color:#4b5563; border:1px solid #e5e7eb; padding:5px 10px;">
            <i class="fas fa-link"></i> {{ url($data['link']->shortened_url) }}
        </span>
    </div>
</div>

<div style="margin-bottom: 20px;">
    <a href="{{ route('dashboard') }}" class="btn" style="background:#f3f4f6; color:#4b5563; padding: 8px 16px;">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</div>

@include('components.analytics-dashboard', ['data' => $data])

@endsection
