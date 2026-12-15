@extends('layouts.workspace')
@section('title', 'User links | TinyUrls admin')
@section('heading', $user->name)
@section('lead', $user->email . ' · joined ' . $user->created_at->format('d M Y'))
@section('head-actions')<a class="btn quiet sm" href="{{ route('admin.analytics.user', $user->id) }}"><x-icon name="chart-column"/> Analytics</a><a class="btn quiet sm" href="{{ route('admin.users.edit', $user->id) }}"><x-icon name="pencil"/> Edit user</a>@endsection
@section('content')
@if($user->is_banned)<x-notice tone="bad">This account is suspended, so none of its links open.</x-notice>@endif
<div class="stat-strip"><div class="stat"><span>Links</span><strong>{{ number_format($user->links_count) }}</strong></div><div class="stat"><span>QR codes</span><strong>{{ number_format($user->qr_codes_count) }}</strong></div><div class="stat"><span>Plan</span><strong>{{ ucfirst($user->plan()) }}</strong></div><div class="stat"><span>Role</span><strong>{{ $user->is_admin ? 'Admin' : 'Member' }}</strong></div></div>
<section class="panel"><div class="panel-head"><h2>Links</h2></div>@include('admin.partials.links-table', ['showOwner' => false]){{ $links->links() }}</section>
@endsection
