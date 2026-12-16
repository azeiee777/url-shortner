@extends('layouts.workspace')
@section('title', 'Dashboard | TinyUrls admin')
@section('heading', 'Dashboard')
@section('lead', $dateRange['period'] === 'all' ? 'Everything since launch.' : $dateRange['label'])
@section('content')
@if($alertCount = \App\Services\SecurityAlerts::openCount())
<x-notice tone="{{ $highAlerts ? 'bad' : 'warn' }}" icon="shield-alert"><strong>{{ number_format($alertCount) }} {{ \Illuminate\Support\Str::plural('alert', $alertCount) }} to review</strong>{{ $highAlerts ? ', ' . number_format($highAlerts) . ' high risk' : '' }}. <a href="{{ route('admin.alerts') }}">Review suspicious links</a></x-notice>
@endif
<details class="filters" @if($dateRange['period'] !== 'all') open @endif><summary><x-icon name="calendar"/> {{ $dateRange['period'] === 'all' ? 'Any date' : $dateRange['label'] }}</summary>@include('partials.dashboard-date-filter')</details>
<div class="stat-strip">
    @foreach([['Users', 'total_users', 'admin.users'], ['Links', 'total_links', 'admin.links'], ['First-time visitors', 'total_visits', 'admin.growth'], ['Blocked URLs', 'total_unsafe', 'admin.unsafe-urls'], ['Links today', 'links_today', 'admin.links'], ['Links this week', 'links_this_week', 'admin.links'], ['New users this week', 'users_this_week', 'admin.users'], ['Suspended users', 'banned_users', 'admin.users']] as [$label, $key, $route])<a class="stat" href="{{ route($route) }}"><span>{{ $label }}</span><strong>{{ number_format($stats[$key]) }}</strong></a>@endforeach
</div>
<section class="panel">
    <div class="panel-head"><div><h2>Links created</h2><p>{{ number_format($chartData->sum('count')) }} in this range, {{ $chartIntervalDays === 1 ? 'by day' : "grouped by $chartIntervalDays days" }}</p></div></div>
    <div class="panel-body">@if($chartData->sum('count') === 0)<p class="muted" role="status">No links were created in this date range.</p>@else<x-line-chart title="Links created" :labels="$chartData->pluck('label')" :values="$chartData->pluck('count')" unit="links" period="Period"/>@endif</div>
</section>
<div class="split">
    <section class="panel">
        <div class="panel-head"><h2>Latest links</h2><a class="text-link small" href="{{ route('admin.links') }}">All links <x-icon name="arrow-right"/></a></div>
        <div class="table-wrap"><table class="table"><thead><tr><th scope="col">Link</th><th scope="col">Owner</th><th scope="col">Created</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead><tbody>
            @forelse($recentLinks as $link)<tr><td><a class="short-link" href="{{ route('admin.link.analytics', $link->id) }}">/{{ $link->shortened_url }}</a></td><td>@if($link->user)<a href="{{ route('admin.user.links', $link->user_id) }}" class="truncate" style="--max:150px">{{ $link->user->name }}</a>@else<span class="faint">Guest</span>@endif</td><td class="faint num">{{ $link->created_at->diffForHumans(short: true) }}</td><td>@include('admin.partials.link-actions')</td></tr>@empty<tr><td colspan="4" class="muted">No links yet</td></tr>@endforelse
        </tbody></table></div>
        {{ $recentLinks->links() }}
    </section>
    <section class="panel">
        <div class="panel-head"><div><h2>Most clicked</h2><p>All-time clicks for links created in this range</p></div></div>
        <div class="table-wrap"><table class="table"><thead><tr><th scope="col">Link</th><th scope="col" class="right">Clicks</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead><tbody>
            @forelse($topLinks as $link)<tr><td><a class="short-link" href="{{ route('admin.link.analytics', $link->id) }}">/{{ $link->shortened_url }}</a><span class="sub truncate" style="--max:240px">{{ $link->url }}</span></td><td class="right num">{{ number_format($link->click_count) }}</td><td>@include('admin.partials.link-actions')</td></tr>@empty<tr><td colspan="3" class="muted">No clicks recorded yet</td></tr>@endforelse
        </tbody></table></div>
        {{ $topLinks->links() }}
    </section>
</div>
@if($recentUnsafe->total() > 0)
<section class="panel">
    <div class="panel-head"><div><h2>Blocked attempts</h2><p>Destinations our checks refused</p></div><a class="text-link small" href="{{ route('admin.unsafe-urls') }}">Review all <x-icon name="arrow-right"/></a></div>
    <div class="table-wrap"><table class="table cards"><thead><tr><th scope="col">Destination</th><th scope="col">Why</th><th scope="col">When</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead><tbody>
        @foreach($recentUnsafe as $unsafe)<tr><td data-label="Destination"><span class="truncate" title="{{ $unsafe->url }}">{{ $unsafe->url }}</span></td><td data-label="Why">{{ $unsafe->reason }}</td><td data-label="When" class="faint num">{{ $unsafe->created_at->diffForHumans() }}</td><td data-label=""><div class="actions"><x-visit-link :url="$unsafe->url" :risky="true"/></div></td></tr>@endforeach
    </tbody></table></div>
    {{ $recentUnsafe->links() }}
</section>
@endif
@endsection
