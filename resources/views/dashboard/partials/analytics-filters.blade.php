<div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-4"><a href="{{ route('dashboard') }}" class="ui-btn ui-btn-secondary"><i class="fas fa-arrow-left" aria-hidden="true"></i> Your links</a><span class="ui-badge">{{ config('plans.tiers.' . $user->plan() . '.name') }} workspace</span></div>
@if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
<form class="analytics-filters" method="GET" action="{{ url()->current() }}">
    <div><label for="analytics-days">Reporting window</label><select name="days" id="analytics-days">
        @foreach(collect([7,30,90,365,730,$data['rangeDays']])->unique()->sort() as $days)
            @if($days <= $user->analyticsRetentionDays())<option value="{{ $days }}" @if($data['rangeDays'] === $days) selected @endif>Last {{ $days }} days</option>@endif
        @endforeach
    </select></div>
    @if($user->hasFeature('campaigns') && !isset($data['link']))<div><label for="analytics-campaign">Campaign</label><select name="campaign" id="analytics-campaign"><option value="">All campaigns</option>@foreach($campaigns as $campaign)<option value="{{ $campaign }}" @if(request('campaign') === $campaign) selected @endif>{{ $campaign }}</option>@endforeach</select></div>@endif
    <button class="ui-btn ui-btn-primary" type="submit">Apply filters</button>
    <div class="ms-sm-auto">
        @if($user->hasFeature('csv_export'))<a class="ui-btn ui-btn-secondary" href="{{ route('dashboard.analytics.export', array_filter(['days' => $data['rangeDays'], 'campaign' => request('campaign'), 'link_id' => $data['link']->id ?? null])) }}"><i class="fas fa-download" aria-hidden="true"></i> Export this report</a>
        @else<a class="ui-btn ui-btn-secondary" href="{{ route('pricing') }}"><i class="fas fa-lock" aria-hidden="true"></i> CSV exports on Creator</a>@endif
    </div>
</form>
<p class="analytics-period-note">{{ $data['chartInterval'] }} · UTC · Last {{ $data['rangeDays'] }} days, including today. Recorded clicks can include repeat visits and bots.</p>
