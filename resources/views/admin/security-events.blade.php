@extends('layouts.workspace')
@section('title', 'Activity records | TinyUrls admin')
@section('heading', 'Activity records')
@section('lead', 'Who created, opened and continued through links. Times are UTC. A location shows the network, not the person.')
@section('content')
<form method="GET" action="{{ route('admin.security-events') }}" class="panel"><div class="panel-body filter-grid">
    <label>IP address<input class="input" name="ip" value="{{ request('ip') }}" placeholder="IPv4 or IPv6"></label>
    <label>User ID<input class="input" name="user_id" type="number" min="1" value="{{ request('user_id') }}" placeholder="Any"></label>
    <label>Link ID<input class="input" name="link_id" type="number" min="1" value="{{ request('link_id') }}" placeholder="Any"></label>
    <label>Event<select class="input" name="event"><option value="">Every event</option>@foreach(['link.visit' => 'Link opened', 'link.created' => 'Link created', 'link.continued' => 'Continued to website'] as $value => $label)<option value="{{ $value }}" @selected(request('event') === $value)>{{ $label }}</option>@endforeach</select></label>
    <div class="dashboard-date-actions"><button class="btn sm" type="submit">Apply filters</button><a class="btn quiet sm" href="{{ route('admin.security-events') }}">Reset</a></div>
</div></form>
@if($errors->any())<x-notice tone="bad">{{ $errors->first() }}</x-notice>@endif
<section class="panel">
    <div class="panel-head"><div><h2>Activity timeline</h2><p>{{ number_format($events->total()) }} records</p></div></div>
    <div class="table-wrap" tabindex="0" role="region" aria-label="Activity records, scroll sideways for every column"><table class="table security-table">
        <thead><tr><th scope="col" style="width:130px">Time</th><th scope="col" style="width:160px">Event</th><th scope="col" style="width:110px">User</th><th scope="col">Destination</th><th scope="col" style="width:210px">Network</th><th scope="col" style="width:170px">Browser</th></tr></thead>
        <tbody>
        @forelse($events as $record)
            @php($time = \Carbon\Carbon::parse($record->created_at))
            <tr>
                <td><time datetime="{{ $time->toIso8601String() }}">{{ $time->format('d M Y') }}<span class="sub">{{ $time->format('H:i:s') }}</span></time></td>
                <td><span class="badge {{ ['link.created' => 'good', 'link.continued' => 'iris'][$record->event] ?? '' }}">{{ ['link.created' => 'Link created', 'link.continued' => 'Continued', 'link.visit' => 'Link opened'][$record->event] ?? 'Page visit' }}</span>@if($record->link_id)<a class="sub" href="{{ route('admin.link.analytics', $record->link_id) }}">Link #{{ $record->link_id }}</a>@endif</td>
                <td>@if($record->user_id)<a href="{{ route('admin.user.links', $record->user_id) }}">#{{ $record->user_id }}</a>@else<span class="faint">Guest</span>@endif</td>
                <td>{{ $record->destination_url ?? 'Not recorded' }} @if($record->destination_url)<x-visit-link :url="$record->destination_url"/>@endif</td>
                <td><span class="mono">{{ \App\Support\Pii::reveal($record->ip_address) ?? 'Not recorded' }}</span><span class="sub">{{ implode(', ', array_filter([$record->city, $record->country])) ?: 'Unknown location' }}</span></td>
                <td>@if($record->user_agent)<details><summary class="small">Browser signature</summary><p class="small" style="margin-top:6px">{{ $record->user_agent }}</p></details>@else<span class="faint">Not recorded</span>@endif</td>
            </tr>
        @empty
            <tr><td colspan="6"><div class="empty"><x-sticker icon="fingerprint" tone="ink"/><strong>No matching records</strong><p>Try another filter.</p></div></td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $events->links() }}
</section>
@endsection
