<form method="GET" action="{{ url()->current() }}" class="dashboard-date-filter">
    @foreach(request()->only(['tab', 'q', 'campaign']) as $key => $value)
        @if(is_string($value))<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
    @endforeach
    <label for="dashboard-period">Date range
        <select id="dashboard-period" name="period">
            <option value="custom" hidden @selected($dateRange['period'] === 'custom')>Selected dates</option>
            @foreach(['all' => 'All Time', 'today' => 'Today', 'last7' => 'Last 7 Days', 'last30' => 'Last 30 Days', 'week' => 'This Week', 'month' => 'This Month'] as $value => $label)
                <option value="{{ $value }}" data-start="{{ match($value) { 'today' => today()->toDateString(), 'last7' => today()->subDays(6)->toDateString(), 'last30' => today()->subDays(29)->toDateString(), 'week' => today()->startOfWeek(\Carbon\Carbon::MONDAY)->toDateString(), 'month' => today()->startOfMonth()->toDateString(), default => '' } }}" data-end="{{ today()->toDateString() }}" @selected($dateRange['period'] === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label for="dashboard-start">From<input id="dashboard-start" type="date" name="start_date" value="{{ $dateRange['start'] ? $dateRange['start']->toDateString() : '' }}"></label>
    <label for="dashboard-end">To<input id="dashboard-end" type="date" name="end_date" value="{{ $dateRange['start'] ? $dateRange['end']->copy()->subDay()->toDateString() : '' }}"></label>
    <div class="dashboard-date-actions"><button type="submit">Apply filters</button>
    <a href="{{ url()->current() }}">Reset</a></div>
    <p>{{ $dateRange['label'] }} · {{ config('app.timezone') }} · Presets update automatically. For your own range, enter From and To, then select Apply filters. Filters record creation dates, not click dates. Weeks start Monday.</p>
</form>
<script src="{{ asset('js/dashboard-date-filter.js') }}?v=20261003-2" defer></script>
@if($errors->any())<p role="alert" style="color:#b91c1c;">{{ $errors->first() }}</p>@endif
<style>
    .dashboard-date-filter { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)) auto; align-items:end; gap:12px; padding:20px; margin:0 0 24px; background:#fff; color:#27272a; border:1px solid #e4e4ed; border-radius:16px; min-width:0; max-width:100%; box-sizing:border-box; }
    .dashboard-date-filter label { display:flex; min-width:0; margin:0; flex-direction:column; gap:8px; font-size:13px; font-weight:600; }
    .dashboard-date-filter input,.dashboard-date-filter select { box-sizing:border-box; width:100%; max-width:100%; min-width:0; height:44px; padding:9px 10px; border:1px solid #dcd9e6; border-radius:9px; background:#fff; color:#27272a; font:inherit; }
    .dashboard-date-actions { display:flex; gap:8px; min-width:0; }
    .dashboard-date-filter button,.dashboard-date-actions > a { display:flex; align-items:center; justify-content:center; min-height:44px; padding:10px 16px; border:1px solid transparent; border-radius:9px; font-family:inherit; font-size:13px; font-weight:600; text-decoration:none; box-sizing:border-box; white-space:normal; }
    .dashboard-date-filter button { background:#7353cd; color:white; font-weight:600; cursor:pointer; }
    .dashboard-date-actions > a { color:#6443b1; border-color:#e4e0ee; }
    .dashboard-date-filter p { grid-column:1/-1; margin:0; color:#676173; font-size:12px; line-height:1.7; }
    .dashboard-date-filter :focus-visible { outline:3px solid #b9a0ec; outline-offset:2px; }
    @media(max-width:1100px) { .dashboard-date-filter { grid-template-columns:repeat(2,minmax(0,1fr)); }.dashboard-date-filter label:first-of-type,.dashboard-date-actions { grid-column:1/-1; } }
    @media(max-width:600px) { .dashboard-date-filter { grid-template-columns:minmax(0,1fr); padding:16px; gap:14px; }.dashboard-date-filter input,.dashboard-date-filter select { font-size:16px; padding-inline:10px; display:block; -webkit-appearance:none; appearance:none; }.dashboard-date-filter input[type=date]::-webkit-date-and-time-value { text-align:left; min-width:0; }.dashboard-date-actions > * { flex:1; min-width:0; }.dashboard-date-filter p { overflow-wrap:anywhere; } }
</style>
