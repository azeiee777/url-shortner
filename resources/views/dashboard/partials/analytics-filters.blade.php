<form class="toolbar" method="GET" action="{{ url()->current() }}">
    <label class="sr-only" for="analytics-days">Reporting period</label>
    <select class="input" name="days" id="analytics-days" data-autosubmit>@foreach(collect([7, 30, 90, 365, 730, $data['rangeDays']])->unique()->sort() as $days)@if($days <= $user->analyticsRetentionDays())<option value="{{ $days }}" @selected($data['rangeDays'] === $days)>Last {{ $days }} days</option>@endif @endforeach</select>
    @if($user->hasFeature('campaigns') && !isset($data['link']) && $campaigns->isNotEmpty())<label class="sr-only" for="analytics-campaign">Campaign</label><select class="input" name="campaign" id="analytics-campaign" data-autosubmit><option value="">All campaigns</option>@foreach($campaigns as $campaign)<option value="{{ $campaign }}" @selected(request('campaign') === $campaign)>{{ $campaign }}</option>@endforeach</select>@endif
    <noscript><button class="btn sm" type="submit">Apply</button></noscript>
    @if($user->hasFeature('csv_export'))<a class="btn quiet sm" href="{{ route('dashboard.analytics.export', array_filter(['days' => $data['rangeDays'], 'campaign' => request('campaign'), 'link_id' => $data['link']->id ?? null])) }}"><x-icon name="download"/> Export CSV</a>
    @else<span class="small faint">Pro adds 730 days of history and CSV export. <a href="{{ route('pricing') }}">See Pro</a></span>@endif
</form>
@if($errors->any())<x-notice tone="bad">{{ $errors->first() }}</x-notice>@endif
