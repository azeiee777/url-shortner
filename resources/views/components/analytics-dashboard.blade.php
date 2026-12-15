{{-- Click report shared by the workspace pages. Expects $data from DashboardController. --}}
@php
    $total = (int) $data['totalClicks'];
    $topCountry = $data['countries']->first();
    $topSource = $data['referrers']->first();
@endphp
<div class="stat-strip">
    <div class="stat"><span>Clicks</span><strong>{{ number_format($total) }}</strong><small>Last {{ $data['rangeDays'] }} days</small></div>
    <div class="stat"><span>Average per day</span><strong>{{ number_format($total / max(1, $data['rangeDays']), 1) }}</strong></div>
    <div class="stat"><span>Top country</span><strong>{{ $topCountry->country ?? 'None yet' }}</strong>@if($topCountry)<small>{{ number_format($topCountry->count) }} clicks</small>@endif</div>
    <div class="stat"><span>Top source</span><strong>{{ $topSource ? ($topSource->referrer === 'Direct' ? 'Direct' : preg_replace('~^(https?://)?(www\.)?|/.*$~i', '', $topSource->referrer)) : 'None yet' }}</strong>@if($topSource)<small>{{ number_format($topSource->count) }} clicks</small>@endif</div>
</div>
<section class="panel">
    <div class="panel-head"><div><h2>Clicks over time</h2><p>{{ $data['chartInterval'] }}</p></div></div>
    <div class="panel-body"><x-line-chart title="Clicks over time" :labels="$data['chartDates']" :values="$data['chartClicks']" period="Starting"/></div>
</section>
<div class="split">
    <section class="panel">
        <div class="panel-head"><h2>Countries</h2></div>
        <div class="panel-body stack"><x-bar-list :items="$data['countries']" field="country" kind="countries" :total="$total"/>
            @if($data['countries']->count() > 8)
            <details><summary>Explore all {{ number_format($data['countries']->count()) }} {{ \Illuminate\Support\Str::plural('country', $data['countries']->count()) }}</summary>
                <div class="stack" style="margin-top:12px"><label class="sr-only" for="country-search">Search countries</label><input class="input" id="country-search" type="search" placeholder="Search countries" autocomplete="off">
                <div class="table-wrap"><table class="table" data-table-pager data-search="country-search"><thead><tr><th scope="col">Country</th><th scope="col" class="right">Clicks</th><th scope="col" class="right">Share</th></tr></thead><tbody>@foreach($data['countries'] as $country)<tr><td>{{ $country->country }}</td><td class="right num">{{ number_format($country->count) }}</td><td class="right num">{{ number_format($total ? 100 * $country->count / $total : 0, 1) }}%</td></tr>@endforeach</tbody></table></div></div>
            </details>
            @endif
        </div>
    </section>
    <section class="panel">
        <div class="panel-head"><h2>Sources</h2></div>
        <div class="panel-body"><x-bar-list :items="$data['referrers']" field="referrer" kind="sources" :total="$total"/></div>
    </section>
    <section class="panel">
        <div class="panel-head"><h2>Technology</h2></div>
        <div class="panel-body stack">
            <div class="tabs" role="tablist" aria-label="Technology">@foreach(['devices' => 'Devices', 'browsers' => 'Browsers', 'os' => 'Systems'] as $key => $label)<button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $label }}</button>@endforeach</div>
            @foreach(['devices' => 'device', 'browsers' => 'browser', 'os' => 'os'] as $key => $field)<div role="tabpanel" id="panel-{{ $key }}" aria-labelledby="tab-{{ $key }}" tabindex="0"><x-bar-list :items="$data[$key]" :field="$field" :kind="$key" :total="$total"/></div>@endforeach
        </div>
    </section>
</div>
<p class="small faint">Clicks include repeat visits and link previews, so they are higher than the number of people. Locations are approximate.</p>
