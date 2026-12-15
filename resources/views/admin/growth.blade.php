@extends('layouts.workspace')
@php($target = 10000)
@php($visitors = (int) ($today->visitors ?? 0))
@php($byDay = $daily->sortBy('day')->values())
@section('title', 'Website growth | TinyUrls admin')
@section('heading', 'Website growth')
@section('lead', 'People visiting the website itself. Clicks on short links are counted separately.')
@section('head-actions')<form method="GET"><label for="growth-days" class="sr-only">Period</label><select id="growth-days" name="days" class="input" data-autosubmit>@foreach([7, 30, 90] as $option)<option value="{{ $option }}" @selected($option === $days)>Last {{ $option }} days</option>@endforeach</select><noscript><button class="btn sm">Apply</button></noscript></form>@endsection
@section('content')
<section class="panel"><div class="panel-body stack" style="--gap:10px">
    <div class="row between"><strong>Today: {{ number_format($visitors) }} of {{ number_format($target) }} visitors</strong><span class="faint small">{{ number_format(min(100, $visitors / $target * 100), 1) }}% of your daily goal</span></div>
    <span class="bar" style="display:block;height:8px"><i style="width:{{ min(100, $visitors / $target * 100) }}%"></i></span>
</div></section>
<div class="stat-strip">
    <div class="stat"><span>Page views today</span><strong>{{ number_format($today->pageviews ?? 0) }}</strong></div>
    <div class="stat"><span>Page views, {{ $days }} days</span><strong>{{ number_format($daily->sum('pageviews')) }}</strong></div>
    <div class="stat"><span>New accounts</span><strong>{{ number_format($activity['signups']) }}</strong></div>
    <div class="stat"><span>Links created</span><strong>{{ number_format($activity['links']) }}</strong></div>
    <div class="stat"><span>Checkouts started</span><strong>{{ number_format($activity['checkouts']) }}</strong></div>
    <div class="stat"><span>Confirmed purchases</span><strong>{{ number_format($activity['purchases']) }}</strong></div>
</div>
<section class="panel"><div class="panel-head"><h2>Daily visitors</h2></div><div class="panel-body">@if($byDay->isEmpty())<p class="muted">No visits recorded yet.</p>@else<x-line-chart title="Daily visitors" :labels="$byDay->map(fn ($row) => \Carbon\Carbon::parse($row->day)->format('d M Y'))" :values="$byDay->pluck('visitors')" unit="visitors" period="Day"/>@endif</div></section>
<div class="split">
    @foreach([['Popular pages', $pages, 'page'], ['Where visits start', $sources, 'source']] as [$title, $rows, $column])
    <section class="panel"><div class="panel-head"><h2>{{ $title }}</h2></div><div class="table-wrap"><table class="table" data-table-pager><thead><tr><th scope="col">{{ $column === 'page' ? 'Page' : 'Source' }}</th><th scope="col" class="right">Views</th></tr></thead><tbody>@forelse($rows as $row)<tr><td>{{ $row->$column }}</td><td class="right num">{{ number_format($row->views) }}</td></tr>@empty<tr><td colspan="2" class="muted">No data yet</td></tr>@endforelse</tbody></table></div></section>
    @endforeach
</div>
<form method="POST" action="{{ route('admin.growth.tools') }}" class="panel setting-list">@csrf @method('PUT')
    <label class="switch"><span><b>Let visitors try TinyUrls without an account</b><small>Visitors can make up to {{ \App\Services\TrialLinks::PER_DAY }} links a day from the homepage and use the QR tools. Trial links stop after {{ \App\Services\TrialLinks::DAYS }} days unless the visitor signs up. Anything that looks risky is refused, and every trial link is recorded like any other.</small></span><input type="checkbox" role="switch" name="guest_access" value="1" @checked($guestTools)></label>
    <div><button class="btn" type="submit">Save</button></div>
</form>
<p class="small faint">Tracking started {{ $trackingSince ?? 'with the first visit' }}. Visitors are estimated from daily sessions and leave out known bots, admins, and browsers that ask not to be tracked. These figures are not a user-attributed conversion funnel.</p>
@endsection
