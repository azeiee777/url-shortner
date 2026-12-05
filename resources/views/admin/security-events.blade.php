@extends('admin.layout')
@section('page-title', 'Security records')
@section('breadcrumb', 'Admin / Security / Records')
@section('styles')
<style>
    .security-filters { grid-template-columns:repeat(4,minmax(0,1fr)); }
    .security-filters .admin-filter-actions { grid-column:1/-1; justify-content:flex-end; }
    .security-reset { background:#f5f6fa; color:#596174; border:1px solid #e3e6ef; }
    .security-table { table-layout:fixed; min-width:1080px; }
    .security-table th,.security-table td { white-space:normal; overflow-wrap:anywhere; vertical-align:top; }
    .security-table .security-time { width:150px; }
    .security-table .security-event { width:150px; }
    .security-table .security-actor { width:140px; }
    .security-table .security-destination { width:30%; }
    .security-table .security-network { width:230px; }
    .security-table .security-context { width:180px; }
    .security-cell-title { display:block; font-weight:650; color:#27324a; line-height:1.6; }
    .security-cell-note { display:block; color:#697386; font-size:12px; line-height:1.6; margin-top:4px; }
    .security-url { display:block; max-height:100px; overflow:auto; line-height:1.65; font-size:13px; }
    .security-ip { font-family:ui-monospace,SFMono-Regular,Consolas,monospace; font-size:12px; }
    .security-badge { display:inline-flex; align-items:center; gap:6px; padding:6px 9px; border-radius:8px; background:#eef2ff; color:#4f46e5; font-size:12px; font-weight:650; }
    .security-badge.created { background:#e9f8f1; color:#087a52; }
    .security-badge.continued { background:#f1ebff; color:#7041b5; }
    .security-context details { margin-top:8px; font-size:12px; color:#697386; }
    .security-context summary { cursor:pointer; color:#4f46e5; font-weight:600; }
    .security-context details p { margin:8px 0 0; line-height:1.6; }
    .security-scroll-note { margin:0; padding:10px 18px; color:#697386; font-size:12px; border-top:1px solid #eef0f5; }
    @media(max-width:900px) { .security-filters { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media(max-width:600px) { .security-filters { grid-template-columns:minmax(0,1fr); }.security-filters .admin-filter-actions { justify-content:stretch; }.security-filters .admin-filter-actions > * { flex:1; }.security-table-header { align-items:flex-start; flex-direction:column; gap:12px; } }
</style>
@endsection
@section('content')
<div class="admin-page-hero"><div><span class="admin-kicker">Trust &amp; safety</span><h2>Security records</h2><p>Review link creation, preview clicks and outbound actions. Timestamps are UTC; IP locations are approximate, not proof of identity.</p></div></div>
<div class="admin-filter-card">
<form method="GET" action="{{ route('admin.security-events') }}" class="admin-filter-grid security-filters">
    <label><span>IP address</span><input class="admin-input" name="ip" value="{{ request('ip') }}" placeholder="IPv4 or IPv6 address" aria-label="IP address"></label>
    <label><span>User ID</span><input class="admin-input" name="user_id" type="number" min="1" value="{{ request('user_id') }}" placeholder="Any user" aria-label="User ID"></label>
    <label><span>Link ID</span><input class="admin-input" name="link_id" type="number" min="1" value="{{ request('link_id') }}" placeholder="Any link" aria-label="Link ID"></label>
    <label><span>Event type</span><select class="admin-input" name="event" aria-label="Event type"><option value="">All events</option><option value="link.visit" @selected(request('event') === 'link.visit')>Link clicks</option><option value="link.created" @selected(request('event') === 'link.created')>Link creation</option><option value="link.continued" @selected(request('event') === 'link.continued')>Outbound actions</option></select></label>
    <div class="admin-filter-actions"><button class="btn-admin btn-admin-primary" type="submit">Apply filters</button><a class="btn-admin security-reset" href="{{ route('admin.security-events') }}">Reset</a></div>
</form></div>
@if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
<div class="admin-table-card">
    <div class="admin-table-header security-table-header"><div><div class="admin-table-title">Activity timeline</div><div class="admin-table-sub">Showing {{ $events->firstItem() ?? 0 }}–{{ $events->lastItem() ?? 0 }} of {{ number_format($events->total()) }} records</div></div><span class="admin-chip"><i class="fas fa-shield-halved" aria-hidden="true"></i> Admin-only evidence</span></div>
    <div class="admin-table-responsive" tabindex="0" role="region" aria-label="Security activity table, scroll horizontally for all columns">
    <table class="admin-table security-table">
    <thead><tr><th scope="col" class="security-time">UTC time</th><th scope="col" class="security-event">Event</th><th scope="col" class="security-actor">User / Link</th><th scope="col" class="security-destination">Destination snapshot</th><th scope="col" class="security-network">IP &amp; location</th><th scope="col" class="security-context">Request details</th></tr></thead>
    <tbody>@forelse($events as $record)
    @php
        $kind = match($record->event) { 'link.created' => 'created', 'link.continued' => 'continued', default => 'visit' };
        $eventLabel = match($record->event) { 'link.created' => 'Link created', 'link.continued' => 'Outbound action', 'link.visit' => 'Preview click', default => 'Site visit' };
        $timestamp = \Carbon\Carbon::parse($record->created_at);
    @endphp
    <tr>
        <td><time datetime="{{ $timestamp->toIso8601String() }}"><span class="security-cell-title">{{ $timestamp->format('d M Y') }}</span><span class="security-cell-note">{{ $timestamp->format('H:i:s') }} UTC</span></time></td>
        <td><span class="security-badge {{ $kind }}">{{ $eventLabel }}</span></td>
        <td>@if($record->user_id)<a class="security-cell-title" href="{{ route('admin.user.links',$record->user_id) }}">User #{{ $record->user_id }}</a>@else<span class="security-cell-title">Guest</span>@endif<span class="security-cell-note">Link {{ $record->link_id ? '#'.$record->link_id : 'unavailable' }}</span></td>
        <td><span class="security-url">{{ $record->destination_url ?? 'Historical snapshot unavailable' }}</span></td>
        <td><span class="security-cell-title security-ip">{{ $record->ip_address ?? 'Unavailable' }}</span><span class="security-cell-note">{{ $record->country ?: 'Unknown location' }}{{ $record->city ? ' · '.$record->city : '' }}</span></td>
        <td class="security-context"><span class="security-cell-note">{{ $record->route ?: 'Public redirect' }}</span>@if($record->user_agent)<details><summary>Browser signature</summary><p>{{ $record->user_agent }}</p></details>@endif</td>
    </tr>
    @empty<tr><td colspan="6"><div class="admin-empty"><i class="fas fa-shield-halved" aria-hidden="true"></i><h3>No matching records</h3><p>Try another IP, user, link or event filter. Historical missing data cannot be recovered.</p></div></td></tr>@endforelse</tbody>
    </table></div>
    <p class="security-scroll-note">On smaller screens, swipe the table to explore every column. Expand browser signatures for more detail.</p>
</div>
{{ $events->links() }}
@endsection
