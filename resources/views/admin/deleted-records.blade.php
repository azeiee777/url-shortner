@extends('admin.layout')
@section('page-title', 'Deleted records')
@section('breadcrumb', 'Admin / Deleted records')
@section('content')
<div class="admin-section-heading"><div><h2>Deleted records</h2><p>Recover records without losing ownership or history. Previously permanently deleted records cannot be recovered here.</p></div></div>
<form method="GET" class="admin-search" style="margin-bottom:20px;flex-wrap:wrap">
    <label for="deleted-type">Record type</label>
    <select id="deleted-type" name="type" style="max-width:100%;padding:12px;border:1px solid #ddddeb;border-radius:12px">
        @foreach($counts as $name => $count)<option value="{{ $name }}" @selected($type === $name)>{{ ucwords(str_replace('_', ' ', $name)) }} ({{ $count }})</option>@endforeach
    </select>
    <input name="q" value="{{ request('q') }}" placeholder="Search deleted records" aria-label="Search deleted records">
    <button type="submit">Filter</button>
</form>
<div class="admin-table-card"><div class="admin-table-responsive" tabindex="0" aria-label="Deleted records table">
<table class="admin-table" style="table-layout:fixed;min-width:850px"><thead><tr><th style="width:80px">ID</th><th>Record</th><th style="width:170px">Deleted (UTC)</th><th>Deletion history</th><th style="width:115px">Actions</th></tr></thead><tbody>
@forelse($records as $record)
<tr><td>#{{ $record->id }}</td><td style="white-space:normal;overflow-wrap:anywhere">
    @if($type === 'users')<strong>{{ $record->name }}</strong><br>{{ $record->email }}
    @elseif($type === 'celebrations'){{ $record->name }}<br>{{ $record->slug }}
    @else @if($type === 'links')<strong>/{{ $record->shortened_url }}</strong><br>@endif {{ $record->url }}
    @if($record->user_id)<br><small>Owner ID #{{ $record->user_id }}</small>@endif @endif
</td><td>{{ $record->deleted_at->utc()->format('d M Y') }}<br><small>{{ $record->deleted_at->utc()->format('H:i:s') }}</small></td>
<td style="white-space:normal;overflow-wrap:anywhere"><details><summary>View history</summary>
@forelse($events->get($record->id, collect()) as $event)<p style="margin:8px 0">{{ ucfirst($event->action) }} · {{ $event->created_at }} UTC<br>{{ $event->actor_id ? 'Actor #'.$event->actor_id : 'System' }} @if($event->reason)<br>{{ $event->reason }}@endif</p>@empty<p>No earlier audit event was captured.</p>@endforelse
</details></td><td><div class="admin-row-actions">
@if($type === 'links')<a class="admin-icon-action analytics" href="{{ route('admin.link.analytics', $record->id) }}" title="View analytics and evidence" aria-label="View analytics and evidence"><i class="fas fa-chart-pie" aria-hidden="true"></i></a>@endif
<form method="POST" action="{{ route('admin.deleted-records.restore', [$type, $record->id]) }}" onsubmit="return confirm('Restore this record? Existing bans, verification and link safety rules remain in place.')">@csrf<button class="admin-icon-action" type="submit" title="Restore record" aria-label="Restore record"><i class="fas fa-rotate-left" aria-hidden="true"></i></button></form>
</div></td></tr>
@empty<tr><td colspan="5" style="text-align:center;padding:32px">No deleted records match these filters.</td></tr>@endforelse
</tbody></table></div>{{ $records->links() }}</div>
<p style="margin-top:16px;color:#64748b;font-size:.85rem">Deleting an account disables access; its existing public links remain available and retain their owner ID. Deleting a link disables its public address. Restoring does not restore revoked API tokens, bypass safety checks, or cancel/change billing.</p>
@endsection
