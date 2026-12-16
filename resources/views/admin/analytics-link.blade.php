@extends('layouts.workspace')
@section('title', 'Link record | TinyUrls admin')
@section('heading', '/' . $link->shortened_url)
@section('lead', 'Everything recorded about this link. Times are UTC.')
@section('head-actions')<x-visit-link :url="$link->url" :risky="$link->blocked_at || $link->risk_score >= \App\Services\LinkRisk::REVIEW" label="Visit link"/>@if($link->blocked_at)<form method="POST" action="{{ route('admin.link.unblock', $link->id) }}">@csrf<button class="btn quiet sm" type="submit"><x-icon name="lock-open"/> Unblock</button></form>@endif<a class="btn quiet sm" href="{{ route('admin.links') }}"><x-icon name="arrow-left"/> Links</a>@endsection
@section('content')
@if($link->blocked_at)<x-notice tone="bad">Blocked {{ $link->blocked_at->diffForHumans() }}. {{ $link->blocked_reason }}</x-notice>@endif
<div class="stat-strip">
    <div class="stat"><span>All-time clicks</span><strong>{{ number_format($stats['lifetime']) }}</strong></div>
    <div class="stat"><span>Clicks in range</span><strong>{{ number_format($stats['recorded']) }}</strong><small>{{ number_format($stats['bots']) }} from bots</small></div>
    <div class="stat"><span>Different networks</span><strong>{{ number_format($stats['ips']) }}</strong><small>Not the same as people</small></div>
    <div class="stat"><span>Continued to website</span><strong>{{ number_format($stats['outbound']) }}</strong></div>
    <div class="stat"><span>Risk score</span><strong>{{ $link->risk_score }}</strong><small>Out of 100</small></div>
</div>
<div class="split">
    <section class="panel" aria-labelledby="section-link"><div class="panel-head"><h2 id="section-link">Link</h2></div><dl class="panel-body detail-grid">
        <div style="grid-column:1/-1"><dt>Goes to</dt><dd>{{ $link->url }}</dd></div>
        <div><dt>Owner</dt><dd>@if($link->user)<a href="{{ route('admin.user.links', $link->user_id) }}">{{ $link->user->name }}</a>@else Guest, or owner no longer known @endif</dd></div>
        <div><dt>Created</dt><dd>{{ $link->created_at->utc()->format('d M Y, H:i:s') }}</dd></div>
        <div><dt>Limits</dt><dd>{{ $link->expires_at ? 'Ends ' . $link->expires_at->utc()->format('d M Y, H:i') : 'No end date' }}{{ $link->password_hash ? ', password set' : '' }}</dd></div>
        <div><dt>Campaign</dt><dd>{{ $link->campaign ?: 'None' }}</dd></div>
    </dl></section>
    <section class="panel" aria-labelledby="section-who-created-it"><div class="panel-head"><div><h2 id="section-who-created-it">Who created it</h2><p>Visible to admins only</p></div></div><dl class="panel-body detail-grid">
        <div><dt>IP address</dt><dd class="mono">{{ \App\Support\Pii::reveal($creator?->ip_address) ?? 'Historical creation IP unavailable' }}</dd></div>
        <div><dt>Location</dt><dd>{{ implode(', ', array_filter([$creator?->city, $creator?->country])) ?: 'Unknown' }}</dd></div>
        <div><dt>Signed in as</dt><dd>{{ $creator ? ($creator->user_id ? 'User #' . $creator->user_id : 'Guest') : 'Not recorded' }}</dd></div>
        @if($creator)<div><dt>Recorded</dt><dd>{{ \Carbon\Carbon::parse($creator->created_at)->utc()->format('d M Y, H:i:s') }}</dd></div><div style="grid-column:1/-1"><dt>Browser</dt><dd class="small">{{ $creator->user_agent ?: 'Not recorded' }}</dd></div>@endif
    </dl></section>
</div>
<form method="GET" action="{{ route('admin.link.analytics', $link->id) }}" class="panel"><div class="panel-body filter-grid">
    <label>Period<select class="input" name="days">@foreach(['all' => 'All time', '7' => 'Last 7 days', '30' => 'Last 30 days', '90' => 'Last 90 days', '365' => 'Last 365 days'] as $value => $label)<option value="{{ $value }}" @selected((string) $days === (string) $value)>{{ $label }}</option>@endforeach</select></label>
    <label>From<input class="input" type="date" name="start_date" value="{{ request('start_date') }}"></label>
    <label>To<input class="input" type="date" name="end_date" value="{{ request('end_date') }}"></label>
    <label>Country<select class="input" name="country"><option value="">All</option>@foreach($countryOptions as $country)<option value="{{ $country }}" @selected(request('country') === $country)>{{ $country }}</option>@endforeach</select></label>
    <label>IP address<input class="input" name="ip" value="{{ request('ip') }}" placeholder="IPv4 or IPv6"></label>
    <div class="dashboard-date-actions"><button type="submit" class="btn sm">Apply filters</button><a class="btn quiet sm" href="{{ route('admin.link.analytics', $link->id) }}">Reset</a></div>
</div><p class="panel-foot">{{ $rangeLabel }}. Country and IP narrow the click history only. @if($errors->any())<span class="error" role="alert">{{ $errors->first() }}</span>@endif</p></form>
<section class="panel" aria-labelledby="section-countries"><div class="panel-head"><h2 id="section-countries">Countries</h2></div>
    <div class="table-wrap"><table class="table"><thead><tr><th scope="col">Country</th><th scope="col" class="right">Clicks</th><th scope="col" class="right">Share</th></tr></thead><tbody>
        @forelse($countries as $country)<tr><td><span class="row" style="--gap:9px">@include('partials.country-flag', ['country' => $country->country_name]){{ $country->country_name }}</span></td><td class="right num">{{ number_format($country->clicks) }}</td><td class="right num">{{ number_format($stats['recorded'] ? 100 * $country->clicks / $stats['recorded'] : 0, 1) }}%</td></tr>@empty<tr><td colspan="3" class="muted">No recorded clicks in this date range.</td></tr>@endforelse
    </tbody></table></div>{{ $countries->links() }}
</section>
<section class="panel" aria-labelledby="section-click-history"><div class="panel-head"><div><h2 id="section-click-history">Click history</h2><p>{{ number_format($clicks->total()) }} matching</p></div><a class="text-link small" href="{{ route('admin.security-events', ['link_id' => $link->id]) }}">Related activity records <x-icon name="arrow-right"/></a></div>
    <div class="table-wrap" tabindex="0" role="region" aria-label="Click history, scroll sideways for every column"><table class="table security-table"><thead><tr><th scope="col" style="width:150px">Time</th><th scope="col" style="width:200px">IP address</th><th scope="col" style="width:170px">Location</th><th scope="col" style="width:230px">Device and source</th><th scope="col">Destination then</th></tr></thead><tbody>
        @forelse($clicks as $click)<tr>
            <td>{{ $click->created_at->utc()->format('d M Y') }}<span class="sub">{{ $click->created_at->utc()->format('H:i:s') }}{{ $click->viewer_user_id ? ', user #' . $click->viewer_user_id : '' }}</span></td>
            <td class="mono">{{ $click->ip_address ?: 'Not recorded' }}</td>
            <td>{{ $click->country ?: 'Unknown' }}<span class="sub">{{ $click->city }}</span></td>
            <td>{{ implode(', ', array_filter([ucfirst((string) $click->device), $click->browser, $click->os])) ?: 'Unknown device' }}<span class="sub">{{ parse_url((str_contains((string) $click->referrer, '://') ? '' : 'https://') . $click->referrer, PHP_URL_HOST) ?: 'Direct or unknown' }}</span>@if($click->user_agent)<details><summary class="small">Browser signature</summary><p class="small">{{ $click->user_agent }}</p></details>@endif</td>
            <td>{{ $click->destination_url ?: 'Not recorded' }} @if($click->destination_url)<x-visit-link :url="$click->destination_url" :risky="(bool) $link->blocked_at"/>@endif</td>
        </tr>@empty<tr><td colspan="5" class="muted">No clicks match these filters.</td></tr>@endforelse
    </tbody></table></div>{{ $clicks->links() }}
</section>
@endsection
