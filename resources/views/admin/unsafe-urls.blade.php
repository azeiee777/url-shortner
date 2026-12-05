@extends('admin.layout')
@section('page-title', 'URL Moderation')
@section('breadcrumb', 'Admin / Security / URL Moderation')
@section('content')
<div class="admin-section-heading"><div><h2>{{ $status === 'blocked' ? 'Blocked URL Attempts' : 'Approved URLs' }}</h2><p>{{ $unsafeUrls->total() }} {{ $status === 'blocked' ? 'blocked attempts awaiting review' : 'approved attempts' }}. Approval restores a short link for the original user or guest.</p></div></div>
<nav class="moderation-tabs" aria-label="Moderation status"><a href="{{ route('admin.unsafe-urls') }}" @if($status === 'blocked') aria-current="page" @endif>Blocked</a><a href="{{ route('admin.unsafe-urls', ['status' => 'unblocked']) }}" @if($status === 'unblocked') aria-current="page" @endif>Approval history</a></nav>
<div class="admin-table-card"><div class="admin-table-responsive"><table class="admin-table moderation-table">
<thead><tr><th>Destination</th><th>Reason</th><th>Source</th><th>Submitted by</th><th>IP address</th><th>Submitted</th><th>Actions</th></tr></thead>
<tbody>@forelse($unsafeUrls as $unsafe)
@php $canOpen = filter_var($unsafe->url, FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($unsafe->url, PHP_URL_SCHEME) ?? ''), ['http', 'https'], true); @endphp
<tr><td class="moderation-url"><span title="{{ $unsafe->url }}">{{ $unsafe->url }}</span></td><td class="moderation-reason">{{ $unsafe->reason }}</td>
<td><span class="badge-admin"><i class="{{ $unsafe->source === 'google' ? 'fab fa-google' : 'fas fa-shield-halved' }}" aria-hidden="true"></i> {{ $unsafe->source === 'google' ? 'Google' : 'Local' }}</span></td>
<td>@if($unsafe->user)<a href="{{ route('admin.user.links', $unsafe->user_id) }}">{{ $unsafe->user->name }}</a>@else Guest @endif</td><td class="moderation-ip">{{ $unsafe->ip_address }}</td><td class="moderation-time">{{ $unsafe->created_at->format('d M Y') }}<small>{{ $unsafe->created_at->format('H:i') }}</small></td>
<td><div class="admin-action-cluster">
@if($canOpen)<a href="{{ $unsafe->url }}" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer" class="admin-icon-action links" title="Open destination" aria-label="Open destination"><i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></a>@endif
<form method="POST" action="{{ route('admin.unsafe-urls.status', $unsafe) }}" onsubmit="return confirm(this.dataset.confirm)" data-confirm="{{ $status === 'blocked' ? 'Approve this exact URL and restore a short link to the original user or guest? Review the destination before approving.' : 'Revoke approval for this exact URL? Existing links remain in their owners’ accounts.' }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $status === 'blocked' ? 'unblocked' : 'blocked' }}"><button type="submit" class="admin-icon-action {{ $status === 'blocked' ? 'edit' : 'delete' }}" title="{{ $status === 'blocked' ? 'Unblock URL' : 'Revoke approval' }}" aria-label="{{ $status === 'blocked' ? 'Unblock URL' : 'Revoke approval' }}"><i class="fas {{ $status === 'blocked' ? 'fa-unlock' : 'fa-ban' }}" aria-hidden="true"></i></button></form>
</div></td></tr>
@empty<tr><td colspan="7" class="moderation-empty"><i class="fas fa-shield-halved" aria-hidden="true"></i> {{ $status === 'blocked' ? 'No blocked URLs awaiting review.' : 'No approved URLs yet.' }}</td></tr>@endforelse</tbody></table></div>
@if ($unsafeUrls->total() > 0)<div class="admin-pagination">{{ $unsafeUrls->links() }}</div>@endif</div>
<style>
.moderation-tabs { display:flex; gap:8px; margin:0 0 20px; }.moderation-tabs a { padding:9px 14px; border-radius:9px; text-decoration:none; color:#655b78; background:#fff; border:1px solid #e4deee; font-size:13px; }.moderation-tabs a[aria-current] { background:#ece4fb; color:#6741b0; }
.moderation-table { table-layout:fixed; min-width:1000px; }.moderation-table th:nth-child(1) { width:25%; }.moderation-table th:nth-child(2) { width:23%; }.moderation-table th:nth-child(3) { width:9%; }.moderation-table th:nth-child(4) { width:12%; }.moderation-table th:nth-child(5) { width:13%; }.moderation-table th:nth-child(6) { width:10%; }.moderation-table th:nth-child(7) { width:8%; }
.moderation-table td { white-space:normal; overflow-wrap:anywhere; vertical-align:middle; font-size:13px; }.moderation-url > span { display:block; overflow-wrap:anywhere; color:#5b43a5; line-height:1.7; }.moderation-reason { line-height:1.7; }.moderation-table .badge-admin { white-space:nowrap; display:inline-flex; gap:5px; align-items:center; padding:4px 7px; }.moderation-ip { font-family:monospace; font-size:12px!important; }.moderation-time small { display:block; color:#81768e; margin-top:5px; }.moderation-table td:last-child,.moderation-table th:last-child { padding-inline:10px; width:94px; }.moderation-empty { text-align:center; padding:40px!important; color:#766a84; }.moderation-empty i { display:block; margin-bottom:12px; font-size:24px; color:#30937c; }
</style>
<style>.moderation-table { min-width:950px; }.moderation-table td:nth-child(3),.moderation-table th:nth-child(3) { padding-inline:10px; }</style>
@endsection
