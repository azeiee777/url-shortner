@php
    $total = (int) $data['totalClicks'];
    $countries = $data['countries'];
    $top = $countries->first();
    $active = collect($filters)->except('days')->filter(fn ($value) => $value !== '');
@endphp
<form method="GET" class="analytics-filter-panel panel"><div class="panel-body filter-grid">
    <label>Period<select class="input" name="days" data-autosubmit>@foreach([7, 30, 90, 180, 365] as $days)<option value="{{ $days }}" @selected($filters['days'] === $days)>Last {{ $days }} days</option>@endforeach</select></label>
    @foreach(['country' => ['Country', 'countries'], 'device' => ['Device', 'devices'], 'browser' => ['Browser', 'browsers']] as $field => [$label, $options])<label>{{ $label }}<select class="input" name="{{ $field }}" data-autosubmit><option value="">All</option>@foreach($filterOptions[$options] as $option)<option value="{{ $option }}" @selected($filters[$field] === $option)>{{ ucfirst($option) }}</option>@endforeach</select></label>@endforeach
    <label>Source<select class="input" name="referrer" data-autosubmit><option value="">All</option><option value="__direct__" @selected($filters['referrer'] === '__direct__')>Direct or unknown</option>@foreach($filterOptions['referrers']->filter(fn ($value) => trim($value) !== '') as $option)<option value="{{ $option }}" @selected($filters['referrer'] === $option)>{{ \Illuminate\Support\Str::limit($option, 60) }}</option>@endforeach</select></label>
    @if($active->isNotEmpty())<div class="dashboard-date-actions"><a class="btn quiet sm" href="{{ url()->current() }}">Clear filters</a></div>@endif
    <noscript><button class="btn sm">Apply</button></noscript>
</div></form>
@if(!$total)<x-notice><strong>No clicks in this view yet</strong>. Try a longer period or clear a filter.</x-notice>@endif
<div class="stat-strip">
    <div class="stat"><span>Clicks</span><strong>{{ number_format($total) }}</strong><small>{{ $data['rangeLabel'] }}</small></div>
    <div class="stat"><span>Links with clicks</span><strong>{{ number_format($data['activeLinks']) }}</strong></div>
    <div class="stat"><span>Countries</span><strong>{{ number_format($countries->count()) }}</strong></div>
    <div class="stat"><span>Top country</span><strong>{{ $top->country ?? 'None yet' }}</strong>@if($top)<small>{{ number_format(100 * $top->count / max(1, $total), 1) }}% of clicks</small>@endif</div>
</div>
<section class="panel"><div class="panel-head"><h2>Clicks by day</h2></div><div class="panel-body"><x-line-chart title="Clicks by day" :labels="$data['chartDates']" :values="$data['chartClicks']"/></div></section>
<div class="split">
    <section class="panel"><div class="panel-head"><h2>Countries</h2></div><div class="panel-body stack"><x-bar-list :items="$countries" field="country" kind="countries" :total="$total"/>
        @if($countries->count() > 8)<details><summary>Explore all {{ number_format($countries->count()) }} {{ \Illuminate\Support\Str::plural('country', $countries->count()) }}</summary><div class="stack" style="margin-top:12px"><input class="input" id="admin-country-search" type="search" placeholder="Search countries" aria-label="Search countries" autocomplete="off"><div class="table-wrap"><table class="table" data-table-pager data-search="admin-country-search"><thead><tr><th scope="col">Country</th><th scope="col" class="right">Clicks</th></tr></thead><tbody>@foreach($countries as $country)<tr><td><a href="{{ request()->fullUrlWithQuery(['country' => $country->country]) }}">{{ $country->country }}</a></td><td class="right num">{{ number_format($country->count) }}</td></tr>@endforeach</tbody></table></div></div></details>@endif
    </div></section>
    <section class="panel"><div class="panel-head"><h2>Technology</h2></div><div class="panel-body stack">
        <div class="tabs" role="tablist" aria-label="Technology">@foreach(['devices' => 'Devices', 'browsers' => 'Browsers', 'os' => 'Systems'] as $key => $label)<button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $label }}</button>@endforeach</div>
        @foreach(['devices' => 'device', 'browsers' => 'browser', 'os' => 'os'] as $key => $field)<div role="tabpanel" id="panel-{{ $key }}" aria-labelledby="tab-{{ $key }}" tabindex="0"><x-bar-list :items="$data[$key]" :field="$field" :kind="$key" :total="$total"/></div>@endforeach
        <p class="hint">Includes bots. These are clicks, not people.</p>
    </div></section>
</div>
<section class="panel"><div class="panel-head"><div><h2>Sources</h2><p>Up to 100, most clicks first</p></div></div><div class="table-wrap"><table class="table" data-table-pager><thead><tr><th scope="col">Source</th><th scope="col" class="right">Clicks</th><th scope="col" class="right">Share</th></tr></thead><tbody>@forelse($data['referrers'] as $source)<tr><td class="break">{{ trim($source->referrer) === '' ? 'Direct or unknown' : $source->referrer }}</td><td class="right num">{{ number_format($source->count) }}</td><td class="right num">{{ number_format(100 * $source->count / max(1, $total), 1) }}%</td></tr>@empty<tr><td colspan="3" class="muted">No sources yet</td></tr>@endforelse</tbody></table></div></section>
