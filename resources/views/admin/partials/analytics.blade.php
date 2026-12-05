@php
    $total = (int) $data['totalClicks'];
    $denominator = max(1, $total);
    $countries = $data['countries'];
    $leadingCountry = $countries->first();
    $percent = fn ($count) => number_format(100 * $count / $denominator, 1);
    $sourceName = function ($source) {
        if (trim((string) $source) === '') return 'Direct / unreported';
        $host = parse_url($source, PHP_URL_HOST);
        return $host ? preg_replace('/^www\./i', '', $host) : $source;
    };
    $activeFilters = collect($filters)->except('days')->filter(fn ($value) => $value !== '');
    $peakIndex = $data['chartClicks']->search($data['chartClicks']->max());
@endphp
<link rel="stylesheet" href="{{ asset('css/admin-analytics.css') }}?v=20261108-1">
<section class="aa" aria-label="Traffic analytics">
    <header class="aa-heading">
        <div><div class="aa-eyebrow"><span></span>{{ $scopeLabel }}</div><h1>{{ $scopeTitle }}</h1><p>{{ $scopeDescription }}</p></div>
        <div class="aa-heading-actions">
            @isset($user)<a class="aa-button aa-secondary" href="{{ route('admin.user.links', $user->id) }}"><i class="fas fa-link" aria-hidden="true"></i> View user links</a>@endisset
            <a class="aa-button aa-secondary" href="{{ url()->full() }}"><i class="fas fa-arrow-rotate-right" aria-hidden="true"></i> Refresh</a>
        </div>
    </header>

    <form method="GET" class="analytics-filter-panel">
        <div class="aa-filter-top"><span><i class="fas fa-sliders" aria-hidden="true"></i> Refine your view</span><span class="aa-muted">{{ $data['rangeLabel'] }} · {{ $data['timezone'] }}</span></div>
        <div class="aa-filters">
            <label>Reporting window<select name="days">@foreach([7,30,90,180,365] as $days)<option value="{{ $days }}" @selected($filters['days'] === $days)>Last {{ $days }} days</option>@endforeach</select></label>
            <label>Country<select name="country"><option value="">All countries</option>@foreach($filterOptions['countries'] as $country)<option value="{{ $country }}" @selected($filters['country'] === $country)>{{ $country }}</option>@endforeach</select></label>
            <label>Device<select name="device"><option value="">All devices</option>@foreach($filterOptions['devices'] as $device)<option value="{{ $device }}" @selected($filters['device'] === $device)>{{ ucfirst($device) }}</option>@endforeach</select></label>
            <label>Browser<select name="browser"><option value="">All browsers</option>@foreach($filterOptions['browsers'] as $browser)<option value="{{ $browser }}" @selected($filters['browser'] === $browser)>{{ $browser }}</option>@endforeach</select></label>
            <label>Traffic source<select name="referrer"><option value="">All sources</option><option value="__direct__" @selected($filters['referrer'] === '__direct__')>Direct / unreported</option>@foreach($filterOptions['referrers']->filter(fn ($value) => trim($value) !== '') as $referrer)<option value="{{ $referrer }}" @selected($filters['referrer'] === $referrer)>{{ $referrer }}</option>@endforeach</select></label>
            <button class="aa-button aa-primary" type="submit"><i class="fas fa-filter" aria-hidden="true"></i> Apply</button>
        </div>
        @if($activeFilters->isNotEmpty())<div class="aa-applied"><span>Active filters</span>@foreach($activeFilters as $key => $value)<a href="{{ request()->fullUrlWithoutQuery($key) }}" class="aa-chip" aria-label="Remove {{ $key }} filter">{{ ucfirst($key) }}: {{ $value === '__direct__' ? 'Direct / unreported' : \Illuminate\Support\Str::limit($value, 40) }} <i class="fas fa-xmark" aria-hidden="true"></i></a>@endforeach<a href="{{ url()->current() }}" class="aa-text-link">Clear all</a></div>@endif
    </form>

    <div class="aa-metrics">
        <article class="aa-metric"><div class="aa-metric-label">Total clicks <i class="fas fa-arrow-pointer" aria-hidden="true"></i></div><strong>{{ number_format($total) }}</strong><p>Recorded in this reporting window</p></article>
        <article class="aa-metric"><div class="aa-metric-label">Links with activity <i class="fas fa-link" aria-hidden="true"></i></div><strong>{{ number_format($data['activeLinks']) }}</strong><p>Distinct links receiving clicks</p></article>
        <article class="aa-metric"><div class="aa-metric-label">Countries reached <i class="fas fa-earth-americas" aria-hidden="true"></i></div><strong>{{ number_format($countries->count()) }}</strong><p>{{ number_format(max(0, $total - $countries->sum('count'))) }} clicks without country data</p></article>
        <article class="aa-metric aa-metric-featured"><div class="aa-metric-label">Leading country <i class="fas fa-location-dot" aria-hidden="true"></i></div><div class="aa-leading">@include('admin.partials.country-flag', ['country' => $leadingCountry->country ?? null])<strong>{{ $leadingCountry->country ?? 'No data yet' }}</strong></div><p>{{ $leadingCountry ? $percent($leadingCountry->count) . '% of filtered clicks' : 'Insights appear after the first clicks' }}</p></article>
    </div>

    @if(!$total)<div class="aa-empty-banner"><i class="fas fa-chart-line" aria-hidden="true"></i><div><strong>No clicks in this view yet</strong><p>Try a longer reporting window or clear a filter. Existing links and their data are unchanged.</p></div><a class="aa-button aa-secondary" href="{{ url()->current() }}">Reset view</a></div>@endif

    <section class="aa-panel aa-trend" aria-labelledby="aa-trend-title">
        <div class="aa-panel-heading"><div><h2 id="aa-trend-title">Click activity</h2><p>Daily clicks across the selected window, including today.</p></div><div class="aa-trend-summary"><span><i class="aa-dot" aria-hidden="true"></i> Recorded clicks</span><strong>{{ number_format($total / $data['rangeDays'], 1) }} <small>/ day on average</small></strong></div></div>
        <div class="aa-chart-wrap"><canvas id="adminTrafficChart" role="img" aria-label="Daily recorded clicks; exact values are in the table below." data-series="{{ json_encode(['labels' => $data['chartDates'], 'counts' => $data['chartClicks']]) }}"></canvas><p id="aa-chart-fallback" hidden>The chart could not load. All daily values are available below.</p></div>
        <div class="aa-trend-footer"><span>@if($total)<i class="fas fa-arrow-trend-up" aria-hidden="true"></i> Busiest day: <strong>{{ $data['chartDates'][$peakIndex] }}</strong> · {{ number_format($data['chartClicks'][$peakIndex]) }} clicks @else Waiting for activity @endif</span><details><summary>View daily data <i class="fas fa-chevron-down" aria-hidden="true"></i></summary><div class="aa-daily-table"><table data-table-pager><caption class="aa-sr-only">Daily click counts</caption><thead><tr><th scope="col">Date</th><th scope="col">Clicks</th></tr></thead><tbody>@foreach($data['chartDates'] as $index => $date)<tr><td>{{ $date }}</td><td>{{ number_format($data['chartClicks'][$index]) }}</td></tr>@endforeach</tbody></table></div></details></div>
    </section>

    <div class="aa-explore-grid">
        <section class="aa-panel aa-countries" aria-labelledby="aa-countries-title" data-explorer data-kind="countries" data-page-size="8">
            <div class="aa-panel-heading"><div><div class="aa-eyebrow">Audience</div><h2 id="aa-countries-title">Where clicks come from</h2><p>Explore all {{ number_format($countries->count()) }} {{ \Illuminate\Support\Str::plural('country', $countries->count()) }}. Share is based on all filtered clicks.</p></div><span class="aa-count">{{ number_format($countries->count()) }}</span></div>
            <div class="aa-table-tools"><label class="aa-search"><i class="fas fa-magnifying-glass" aria-hidden="true"></i><input type="search" data-search aria-label="Search countries" placeholder="Find a country…"></label><select data-sort aria-label="Sort countries"><option value="count-desc">Most clicks</option><option value="count-asc">Fewest clicks</option><option value="name">Country A–Z</option></select></div>
            <div class="aa-table-scroll" tabindex="0" role="region" aria-label="Country click distribution"><table><thead><tr><th scope="col">Country</th><th scope="col" class="aa-number">Clicks</th><th scope="col" class="aa-share">Share of traffic</th><th scope="col"><span class="aa-sr-only">Filter</span></th></tr></thead><tbody>
                @foreach($countries as $country)<tr data-row data-name="{{ mb_strtolower($country->country) }}" data-count="{{ $country->count }}"><td><span class="aa-country-name">@include('admin.partials.country-flag', ['country' => $country->country])<span>{{ $country->country }}</span></span></td><td class="aa-number">{{ number_format($country->count) }}</td><td><div class="aa-share-value"><span>{{ $percent($country->count) }}%</span><div class="aa-bar" aria-hidden="true"><span style="width:{{ min(100, 100 * $country->count / $denominator) }}%"></span></div></div></td><td><a class="aa-drill" href="{{ request()->fullUrlWithQuery(['country' => $country->country]) }}" aria-label="Filter analytics to {{ $country->country }}" title="Explore this country"><i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></a></td></tr>@endforeach
            </tbody></table></div>
            <p class="aa-table-empty" data-empty @if($countries->isNotEmpty()) hidden @endif>No countries match this view.</p>
            @include('admin.partials.analytics-pager', ['kind' => 'countries'])
        </section>

        <section class="aa-panel aa-technology" aria-labelledby="aa-tech-title">
            <div class="aa-panel-heading"><div><div class="aa-eyebrow">Technology</div><h2 id="aa-tech-title">How people arrive</h2><p>Click distribution, not unique visitors.</p></div><i class="fas fa-laptop" aria-hidden="true"></i></div>
            <div class="aa-tech-tabs" role="tablist" aria-label="Technology breakdown">
                @foreach(['devices' => 'Devices', 'browsers' => 'Browsers', 'os' => 'Systems'] as $key => $label)<button type="button" role="tab" id="aa-tab-{{ $key }}" aria-controls="aa-tech-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? '0' : '-1' }}">{{ $label }}</button>@endforeach
            </div>
            @foreach(['devices' => 'device', 'browsers' => 'browser', 'os' => 'os'] as $key => $field)<div class="aa-tech-panel" id="aa-tech-{{ $key }}" role="tabpanel" aria-labelledby="aa-tab-{{ $key }}" tabindex="0">
                @forelse($data[$key] as $item)<div class="aa-tech-row"><div><span class="aa-tech-label"><span class="aa-tech-icon" aria-hidden="true"><i class="{{ \App\Support\TechnologyIcons::for($key, $item->$field) }}"></i></span><span>{{ ucfirst($item->$field ?: 'Unreported') }}</span></span><strong>{{ number_format($item->count) }} <small>{{ $percent($item->count) }}%</small></strong></div><div class="aa-bar" aria-hidden="true"><span style="width:{{ min(100, 100 * $item->count / $denominator) }}%"></span></div></div>@empty<p class="aa-table-empty">No {{ $key === 'os' ? 'operating system' : $key }} data for this view.</p>@endforelse
                @if($total > $data[$key]->sum('count'))<p class="aa-note">{{ number_format($total - $data[$key]->sum('count')) }} clicks have no {{ $field }} information.</p>@endif
            </div>@endforeach
            <p class="aa-note aa-tech-note"><i class="fas fa-circle-info" aria-hidden="true"></i> Device detection can include bots. These are not verified human-visitor counts.</p>
        </section>
    </div>

    <section class="aa-panel" aria-labelledby="aa-sources-title" data-explorer data-kind="sources" data-page-size="6">
        <div class="aa-panel-heading"><div><div class="aa-eyebrow">Acquisition</div><h2 id="aa-sources-title">Traffic sources</h2><p>Up to 100 leading recorded referrers. Direct traffic includes clicks without a referrer.</p></div><span class="aa-count">{{ number_format($data['referrers']->count()) }}</span></div>
        <div class="aa-table-tools"><label class="aa-search"><i class="fas fa-magnifying-glass" aria-hidden="true"></i><input type="search" data-search aria-label="Search traffic sources" placeholder="Find a referrer…"></label><select data-sort aria-label="Sort traffic sources"><option value="count-desc">Most clicks</option><option value="count-asc">Fewest clicks</option><option value="name">Source A–Z</option></select></div>
        <div class="aa-table-scroll" tabindex="0" role="region" aria-label="Traffic sources"><table><thead><tr><th scope="col">Source / referral URL</th><th scope="col" class="aa-number">Clicks</th><th scope="col" class="aa-share">Share of traffic</th></tr></thead><tbody>
            @foreach($data['referrers'] as $source)<tr data-row data-name="{{ mb_strtolower($sourceName($source->referrer) . ' ' . $source->referrer) }}" data-count="{{ $source->count }}"><td><div class="aa-source"><span class="aa-source-icon"><i class="fas {{ $source->referrer ? 'fa-arrow-up-right-from-square' : 'fa-arrow-pointer' }}" aria-hidden="true"></i></span><div><strong>{{ $sourceName($source->referrer) }}</strong><span title="{{ $source->referrer }}">{{ $source->referrer ?: 'No referrer was reported by the browser' }}</span></div></div></td><td class="aa-number">{{ number_format($source->count) }}</td><td><div class="aa-share-value"><span>{{ $percent($source->count) }}%</span><div class="aa-bar aa-bar-mint" aria-hidden="true"><span style="width:{{ min(100, 100 * $source->count / $denominator) }}%"></span></div></div></td></tr>@endforeach
        </tbody></table></div><p class="aa-table-empty" data-empty @if($data['referrers']->isNotEmpty()) hidden @endif>No sources match this view.</p>
        @include('admin.partials.analytics-pager', ['kind' => 'sources'])
    </section>
    <p class="aa-footnote"><i class="fas fa-shield-halved" aria-hidden="true"></i> Admin-only reporting · Totals reflect your filters · Geographic estimates may be unavailable or imprecise.</p>
</section>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js" defer></script>
<script src="{{ asset('js/admin-analytics.js') }}?v=20260929-1" defer></script>
