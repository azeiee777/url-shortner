<form method="GET" action="{{ url()->current() }}" class="dashboard-date-filter">
    @foreach(request()->only(['tab', 'q', 'campaign']) as $key => $value)
        @if(is_string($value))<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
    @endforeach
    <label for="dashboard-period">Created
        <select id="dashboard-period" name="period" class="input">
            <option value="custom" hidden @selected($dateRange['period'] === 'custom')>Selected dates</option>
            @foreach(['all' => 'Any time', 'today' => 'Today', 'last7' => 'Last 7 days', 'last30' => 'Last 30 days', 'week' => 'This week', 'month' => 'This month'] as $value => $label)
                <option value="{{ $value }}" data-start="{{ match($value) { 'today' => today()->toDateString(), 'last7' => today()->subDays(6)->toDateString(), 'last30' => today()->subDays(29)->toDateString(), 'week' => today()->startOfWeek(\Carbon\Carbon::MONDAY)->toDateString(), 'month' => today()->startOfMonth()->toDateString(), default => '' } }}" data-end="{{ today()->toDateString() }}" @selected($dateRange['period'] === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label for="dashboard-start">From<input class="input" id="dashboard-start" type="date" name="start_date" value="{{ $dateRange['start'] ? $dateRange['start']->toDateString() : '' }}"></label>
    <label for="dashboard-end">To<input class="input" id="dashboard-end" type="date" name="end_date" value="{{ $dateRange['start'] ? $dateRange['end']->copy()->subDay()->toDateString() : '' }}"></label>
    <div class="dashboard-date-actions"><button type="submit" class="btn sm">Apply filters</button><a class="btn quiet sm" href="{{ url()->current() }}">Reset</a></div>
    <p>Presets update automatically. Dates are when something was created, in {{ config('app.timezone') }}.</p>
</form>
@if($errors->hasAny(['period', 'start_date', 'end_date']))<p class="error" role="alert"><x-icon name="circle-alert"/> {{ $errors->first() }}</p>@endif
