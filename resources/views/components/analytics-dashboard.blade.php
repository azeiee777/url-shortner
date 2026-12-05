@php
    $filters = $filters ?? ['days' => $data['rangeDays'] ?? 30, 'country' => '', 'device' => '', 'browser' => '', 'referrer' => ''];
    $showAnalyticsFilters = isset($filterOptions);
    $filterOptions = $filterOptions ?? ['countries' => collect(), 'devices' => collect(), 'browsers' => collect(), 'referrers' => collect()];
    $totalClicks = max((int) ($data['totalClicks'] ?? 0), 1);
    $countryCodes = [
        'india' => 'IN', 'pakistan' => 'PK', 'united states' => 'US', 'united states of america' => 'US',
        'bangladesh' => 'BD', 'poland' => 'PL', 'romania' => 'RO', 'united kingdom' => 'GB',
        'canada' => 'CA', 'australia' => 'AU', 'germany' => 'DE', 'france' => 'FR',
        'uae' => 'AE', 'united arab emirates' => 'AE', 'saudi arabia' => 'SA', 'nepal' => 'NP',
        'sri lanka' => 'LK', 'indonesia' => 'ID', 'philippines' => 'PH', 'brazil' => 'BR',
        'mexico' => 'MX', 'spain' => 'ES', 'italy' => 'IT', 'netherlands' => 'NL',
    ];
    $flagForCountry = function (?string $country) use ($countryCodes) {
        $country = trim((string) $country);
        if ($country === '') {
            return '🌐';
        }
        $code = $countryCodes[strtolower($country)] ?? null;
        if (!$code && preg_match('/^[A-Z]{2}$/', $country)) {
            $code = $country;
        }
        if (!$code) {
            return '📍';
        }
        return collect(str_split(strtoupper($code)))->map(fn ($letter) => mb_chr(0x1F1E6 + ord($letter) - ord('A')))->implode('');
    };
    $percentage = fn ($count) => min(100, round(((int) $count / $totalClicks) * 100));
    $referrerLabel = function (?string $referrer) {
        $referrer = trim((string) $referrer);
        if ($referrer === '' || !in_array(strtolower((string) parse_url($referrer, PHP_URL_SCHEME)), ['http', 'https'], true)) {
            return 'Direct / Unknown';
        }
        return str_replace(['http://', 'https://', 'www.'], '', $referrer);
    };
@endphp

<style>
    .analytics-dashboard {
        --primary: #4F46E5;
        --primary-soft: rgba(79,70,229,.10);
        --violet: #7C3AED;
        --pink: #ec4899;
        --blue: #3b82f6;
        --success: #059669;
        --success-soft: rgba(5,150,105,.10);
        --warning-soft: rgba(245,158,11,.12);
        --ink: #09090B;
        --muted: #71717A;
        --line: rgba(79,70,229,.12);
        --card: #ffffff;
        --surface: #f8f7ff;
        --shadow: 0 1px 3px rgba(0,0,0,.04), 0 16px 42px rgba(79,70,229,.10);
        font-family: 'Inter', 'Plus Jakarta Sans', sans-serif;
        min-width: 0;
    }
    .analytics-dashboard * { box-sizing: border-box; }
    .analytics-filter-panel {
        background: linear-gradient(135deg, #fff, #faf9ff);
        border: 1px solid var(--line);
        border-radius: 22px;
        padding: 18px;
        margin-bottom: 18px;
        box-shadow: var(--shadow);
    }
    .analytics-filter-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr)) auto;
        gap: 12px;
        align-items: end;
    }
    .analytics-filter-grid label span {
        display: block;
        margin-bottom: 6px;
        color: var(--muted);
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .06em;
        text-transform: uppercase;
    }
    .analytics-filter-grid select {
        width: 100%;
        height: 42px;
        border: 1px solid #e4e4ef;
        border-radius: 12px;
        padding: 0 12px;
        background: #fff;
        color: var(--ink);
        font: inherit;
        outline: none;
    }
    .analytics-filter-actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: end; }
    .analytics-btn {
        height: 42px;
        border: 0;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0 14px;
        background: var(--primary);
        color: #fff;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
    }
    .analytics-btn.secondary { background: #f4f1ff; color: #5b21b6; border: 1px solid #ddd6fe; }
    .stats-header-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 20px;
    }
    .stat-box {
        min-width: 0;
        background: var(--card);
        border-radius: 22px;
        padding: 22px;
        box-shadow: var(--shadow);
        border: 1px solid var(--line);
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
        overflow: hidden;
    }
    .stat-box::after {
        content: '';
        position: absolute;
        inset: auto -40px -56px auto;
        width: 120px;
        height: 120px;
        border-radius: 999px;
        background: var(--primary-soft);
    }
    .stat-icon {
        width: 54px;
        height: 54px;
        border-radius: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
        background: var(--primary-soft);
        color: var(--primary);
    }
    .stat-icon.secondary { background: rgba(124,58,237,.10); color: var(--violet); }
    .stat-icon.success { background: var(--success-soft); color: var(--success); }
    .stat-content { min-width: 0; flex: 1; position: relative; z-index: 1; }
    .stat-title { font-size: .78rem; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; margin-bottom: 7px; }
    .stat-value { font-size: 1.55rem; font-weight: 900; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 100%; }
    .stat-subtitle { font-size: .8rem; color: var(--muted); margin-top: 5px; font-weight: 600; }
    .chart-container, .breakdown-card {
        background: var(--card);
        border-radius: 24px;
        padding: 26px;
        box-shadow: var(--shadow);
        border: 1px solid var(--line);
        margin-bottom: 20px;
    }
    .card-title {
        font-size: 1.08rem;
        font-weight: 900;
        color: var(--ink);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .card-title i { color: var(--primary); }
    .chart-data-toggle {
        margin-bottom: 20px;
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 26px rgba(15,23,42,.04);
    }
    .chart-data-toggle summary {
        list-style: none;
        cursor: pointer;
        padding: 14px 18px;
        font-size: .86rem;
        font-weight: 800;
        color: #4c1d95;
        background: #f7f3ff;
    }
    .chart-data-toggle summary::-webkit-details-marker { display: none; }
    .chart-data-table { width: 100%; border-collapse: collapse; }
    .chart-data-table th, .chart-data-table td { padding: 10px 14px; border-top: 1px solid #eeeaf8; text-align: left; font-size: .86rem; }
    .chart-data-table th { color: var(--muted); text-transform: uppercase; font-size: .72rem; letter-spacing: .06em; }
    .analytics-country-explorer { margin-top: 16px; border: 1px solid #e6e2f5; border-radius: 14px; overflow: hidden; background: #fff; }
    .analytics-country-explorer summary { list-style: none; display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 13px 15px; background: #f8f6ff; color: #4c35b9; font-size: .83rem; font-weight: 800; cursor: pointer; }
    .analytics-country-explorer summary::-webkit-details-marker { display: none; }
    .analytics-country-explorer summary::after { content: '⌄'; font-size: 1.2rem; line-height: 1; transition: transform .2s ease; }
    .analytics-country-explorer[open] summary::after { transform: rotate(180deg); }
    .analytics-country-explorer summary:hover { background: #f0ecff; }
    .analytics-country-explorer summary:focus-visible, .analytics-country-search:focus-visible { outline: 3px solid #9d8afa; outline-offset: -3px; }
    .analytics-country-tools { padding: 13px 14px 8px; }
    .analytics-country-tools label { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; }
    .analytics-country-search { width: 100%; height: 40px; padding: 0 12px; border: 1px solid #ddd9ed; border-radius: 10px; color: var(--ink); background: #fff; font: inherit; font-size: .85rem; }
    .analytics-country-scroll { max-height: 340px; overflow: auto; }
    .analytics-country-table { width: 100%; border-collapse: collapse; font-size: .82rem; }
    .analytics-country-table th { position: sticky; top: 0; z-index: 1; background: #fff; color: #747187; font-size: .68rem; letter-spacing: .06em; text-transform: uppercase; }
    .analytics-country-table th, .analytics-country-table td { padding: 10px 14px; border-bottom: 1px solid #f0eef6; text-align: left; }
    .analytics-country-table th:nth-child(n+3), .analytics-country-table td:nth-child(n+3) { text-align: right; white-space: nowrap; }
    .analytics-country-table tbody tr:hover { background: #faf9ff; }
    .analytics-country-name { display: inline-flex; align-items: center; gap: 8px; }
    .analytics-country-count { padding: 0 14px 12px; color: var(--muted); font-size: .75rem; }
    .analytics-country-empty { padding: 16px 14px; color: var(--muted); font-size: .82rem; }
    .breakdown-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }
    .breakdown-card { min-width: 0; margin-bottom: 0; }
    .data-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 12px; }
    .data-item {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 12px;
        align-items: center;
        padding: 13px 14px;
        background: #fbfbff;
        border: 1px solid rgba(79,70,229,.08);
        border-radius: 16px;
    }
    .item-main { min-width: 0; }
    .item-label {
        font-size: .92rem;
        font-weight: 850;
        color: var(--ink);
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .item-label .text { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block; min-width: 0; }
    .item-label a { color: var(--primary); text-decoration: none; }
    .item-label a:hover { text-decoration: underline; }
    .flag-bubble {
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        background: #f2edff;
        font-size: 1rem;
        flex: 0 0 auto;
    }
    .item-value {
        font-size: .9rem;
        font-weight: 900;
        color: var(--primary);
        background: var(--primary-soft);
        padding: 6px 12px;
        border-radius: 999px;
    }
    .item-progress {
        height: 7px;
        background: #f0eef8;
        border-radius: 999px;
        overflow: hidden;
        margin-top: 10px;
    }
    .item-progress span {
        display: block;
        height: 100%;
        width: var(--w);
        background: linear-gradient(90deg, var(--primary), var(--pink));
        border-radius: inherit;
    }
    .item-icon { width: 30px; height: 30px; border-radius: 999px; display: inline-flex; align-items: center; justify-content: center; background: var(--success-soft); color: var(--success); flex: 0 0 auto; }
    .empty-state {
        text-align: center;
        padding: 42px 20px;
        color: var(--muted);
        font-weight: 650;
        background: #fafaff;
        border-radius: 16px;
        border: 1px dashed #d8d5ea;
    }
    .empty-state i { font-size: 2rem; margin-bottom: 12px; color: #c4b5fd; display: block; }
    @media (max-width: 1280px) {
        .stats-header-grid, .breakdown-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .breakdown-card:last-child { grid-column: 1 / -1; }
    }
    @media (max-width: 980px) {
        .analytics-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 680px) {
        .stats-header-grid, .breakdown-grid { grid-template-columns: 1fr; }
        .breakdown-card:last-child { grid-column: auto; }
    }
    @media (max-width: 560px) {
        .analytics-filter-grid { grid-template-columns: 1fr; }
        .analytics-filter-actions { grid-column: auto; }
        .stat-box, .chart-container, .breakdown-card { padding: 18px; }
    }
</style>

<div class="analytics-dashboard">
    @if($showAnalyticsFilters)
    <form method="GET" class="analytics-filter-panel">
        <div class="analytics-filter-grid">
            <label>
                <span>Window</span>
                <select name="days">
                    @foreach([7 => '7 days', 30 => '30 days', 90 => '90 days', 180 => '180 days', 365 => '365 days'] as $days => $label)
                        <option value="{{ $days }}" @selected((int) ($filters['days'] ?? 30) === $days)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Country</span>
                <select name="country">
                    <option value="">All countries</option>
                    @foreach($filterOptions['countries'] ?? [] as $country)
                        <option value="{{ $country }}" @selected(($filters['country'] ?? '') === $country)>{{ $flagForCountry($country) }} {{ $country }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Device</span>
                <select name="device">
                    <option value="">All devices</option>
                    @foreach($filterOptions['devices'] ?? [] as $device)
                        <option value="{{ $device }}" @selected(($filters['device'] ?? '') === $device)>{{ ucfirst($device) }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Browser</span>
                <select name="browser">
                    <option value="">All browsers</option>
                    @foreach($filterOptions['browsers'] ?? [] as $browser)
                        <option value="{{ $browser }}" @selected(($filters['browser'] ?? '') === $browser)>{{ $browser }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Source</span>
                <select name="referrer">
                    <option value="">All sources</option>
                    @foreach($filterOptions['referrers'] ?? [] as $referrer)
                        <option value="{{ $referrer }}" @selected(($filters['referrer'] ?? '') === $referrer)>{{ $referrerLabel($referrer) }}</option>
                    @endforeach
                </select>
            </label>
            <div class="analytics-filter-actions">
                <button type="submit" class="analytics-btn"><i class="fas fa-filter"></i> Filter</button>
                <a href="{{ url()->current() }}" class="analytics-btn secondary">Reset</a>
            </div>
        </div>
    </form>
    @endif

    <div class="stats-header-grid">
        <div class="stat-box">
            <div class="stat-icon"><i class="fas fa-mouse-pointer"></i></div>
            <div class="stat-content">
                <div class="stat-title">Total Clicks</div>
                <div class="stat-value">{{ number_format($data['totalClicks']) }}</div>
                <div class="stat-subtitle"><i class="far fa-calendar"></i> Last {{ $data['rangeDays'] ?? 30 }} days</div>
            </div>
        </div>
        <div class="stat-box">
            <div class="stat-icon secondary"><i class="fas fa-globe-americas"></i></div>
            <div class="stat-content">
                <div class="stat-title">Top Country</div>
                <div class="stat-value">{{ $flagForCountry($data['countries']->first()->country ?? '') }} {{ $data['countries']->first()->country ?? 'N/A' }}</div>
                <div class="stat-subtitle"><i class="fas fa-users"></i> {{ number_format($data['countries']->first()->count ?? 0) }} clicks</div>
            </div>
        </div>
        <div class="stat-box">
            <div class="stat-icon success"><i class="fas fa-link"></i></div>
            <div class="stat-content">
                <div class="stat-title">Top Referrer</div>
                <div class="stat-value" title="{{ $data['referrers']->first()->referrer ?? 'Direct' }}">{{ $referrerLabel($data['referrers']->first()->referrer ?? '') }}</div>
                <div class="stat-subtitle"><i class="fas fa-chart-line"></i> {{ number_format($data['referrers']->first()->count ?? 0) }} clicks</div>
            </div>
        </div>
    </div>

    <div class="chart-container">
        <h3 class="card-title"><i class="fas fa-chart-area"></i> Clicks Over Time</h3>
        <div style="position: relative; height: 350px; width: 100%;">
            <canvas id="clicksChart" role="img" aria-label="Clicks over the selected reporting window"></canvas>
        </div>
    </div>

    <details class="chart-data-toggle">
        <summary><i class="fas fa-table"></i> View chart data as a table</summary>
        <div style="overflow-x:auto;">
            <table data-table-pager class="chart-data-table">
                <thead><tr><th scope="col">Period starting</th><th scope="col">Clicks</th></tr></thead>
                <tbody>
                    @foreach($data['chartDates'] ?? [] as $index => $date)
                        <tr><td>{{ $date }}</td><td>{{ number_format($data['chartClicks'][$index] ?? 0) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </details>

    <div class="breakdown-grid">
        <div class="breakdown-card">
            <h3 class="card-title"><i class="fas fa-map-marker-alt"></i> Top Locations</h3>
            @if($data['countries']->isEmpty())
                <div class="empty-state"><i class="fas fa-globe"></i>No geographic data available yet.</div>
            @else
                <ul class="data-list">
                    @foreach($data['countries']->take(8) as $country)
                    <li class="data-item">
                        <div class="item-main">
                            <div class="item-label"><span class="flag-bubble">{{ $flagForCountry($country->country) }}</span><span class="text">{{ $country->country }}</span></div>
                            <div class="item-progress"><span style="--w: {{ $percentage($country->count) }}%;"></span></div>
                        </div>
                        <div class="item-value">{{ number_format($country->count) }}</div>
                    </li>
                    @endforeach
                </ul>
                <details class="analytics-country-explorer">
                    <summary>Explore all {{ number_format($data['countries']->count()) }} {{ \Illuminate\Support\Str::plural('country', $data['countries']->count()) }}</summary>
                    <div class="analytics-country-tools">
                        <label class="visually-hidden" for="analytics-country-search">Search countries</label>
                        <input id="analytics-country-search" class="analytics-country-search" type="search" placeholder="Search countries…" autocomplete="off">
                    </div>
                    <div class="analytics-country-scroll">
                        <table data-table-pager class="analytics-country-table">
                            <thead><tr><th scope="col">#</th><th scope="col">Country</th><th scope="col">Clicks</th><th scope="col">Share</th></tr></thead>
                            <tbody>
                                @foreach($data['countries'] as $country)
                                    <tr data-country="{{ mb_strtolower((string) $country->country) }}">
                                        <td>{{ $loop->iteration }}</td>
                                        <td><span class="analytics-country-name"><span aria-hidden="true">{{ $flagForCountry($country->country) }}</span>{{ $country->country ?: 'Unknown' }}</span></td>
                                        <td>{{ number_format($country->count) }}</td>
                                        <td>{{ number_format(($country->count / $totalClicks) * 100, 1) }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="analytics-country-empty" hidden>No countries match your search.</p>
                    <p class="analytics-country-count" role="status" aria-live="polite">{{ number_format($data['countries']->count()) }} countries available</p>
                </details>
            @endif
        </div>

        <div class="breakdown-card">
            <h3 class="card-title"><i class="fas fa-laptop-house"></i> Technology</h3>
            @if($data['devices']->isEmpty() && $data['browsers']->isEmpty())
                <div class="empty-state"><i class="fas fa-mobile-alt"></i>No technology data available yet.</div>
            @else
                <div style="display:flex; flex-direction:column; gap:28px;">
                    <div style="position: relative; height: 190px;"><canvas id="deviceChart"></canvas></div>
                    <div style="position: relative; height: 190px;"><canvas id="browserChart"></canvas></div>
                </div>
            @endif
        </div>

        <div class="breakdown-card">
            <h3 class="card-title"><i class="fas fa-share-alt"></i> Traffic Sources</h3>
            @if($data['referrers']->isEmpty())
                <div class="empty-state"><i class="fas fa-compass"></i>No referrer data available yet.</div>
            @else
                <ul class="data-list">
                    @foreach($data['referrers']->take(8) as $ref)
                    <li class="data-item">
                        <div class="item-main">
                            <div class="item-label">
                                <span class="item-icon"><i class="fas fa-arrow-up-right-from-square"></i></span>
                                <span class="text">
                                    @if(in_array(strtolower((string) parse_url($ref->referrer, PHP_URL_SCHEME)), ['http', 'https'], true))
                                        <a href="{{ $ref->referrer }}" target="_blank" rel="noopener noreferrer" title="{{ $ref->referrer }}">{{ $referrerLabel($ref->referrer) }}</a>
                                    @else
                                        Direct / Unknown
                                    @endif
                                </span>
                            </div>
                            <div class="item-progress"><span style="--w: {{ $percentage($ref->count) }}%; background:linear-gradient(90deg,#059669,#14b8a6);"></span></div>
                        </div>
                        <div class="item-value" style="color:var(--success); background:var(--success-soft);">{{ number_format($ref->count) }}</div>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.analytics-country-explorer').forEach(function(explorer) {
        const search = explorer.querySelector('.analytics-country-search');
        const rows = [...explorer.querySelectorAll('tbody tr')];
        const status = explorer.querySelector('.analytics-country-count');
        const empty = explorer.querySelector('.analytics-country-empty');
        search.addEventListener('input', function() {
            const term = search.value.trim().toLocaleLowerCase();
            let shown = 0;
            rows.forEach(function(row) {
                const matches = row.dataset.country.includes(term);
                row.hidden = !matches;
                if (matches) shown++;
            });
            empty.hidden = shown !== 0;
            status.textContent = shown + (shown === 1 ? ' matching country' : ' matching countries');
        });
    });
    if (typeof Chart === 'undefined') return;

    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = '#71717A';

    const modernPalette = ['#6366f1', '#ec4899', '#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#14b8a6', '#ef4444'];
    const clicksCanvas = document.getElementById('clicksChart');
    if (clicksCanvas) {
        const ctx = clicksCanvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(99, 102, 241, 0.36)');
        gradient.addColorStop(1, 'rgba(99, 102, 241, 0.02)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($data['chartDates'] ?? []),
                datasets: [{
                    label: 'Clicks',
                    data: @json($data['chartClicks'] ?? []),
                    borderColor: '#6366f1',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    tension: 0.42,
                    fill: true,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#6366f1',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { backgroundColor: '#111827', padding: 12, cornerRadius: 10, displayColors: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f0eef8' }, border: { display: false }, ticks: { precision: 0 } },
                    x: { grid: { display: false }, border: { display: false }, ticks: { maxRotation: 45, minRotation: 0 } }
                },
                interaction: { intersect: false, mode: 'index' }
            }
        });
    }

    const doughnutOptions = {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '72%',
        plugins: { legend: { position: 'right', labels: { boxWidth: 12, usePointStyle: true, padding: 14 } }, tooltip: { backgroundColor: '#111827', padding: 12, cornerRadius: 10 } }
    };

    const deviceCanvas = document.getElementById('deviceChart');
    if (deviceCanvas) {
        new Chart(deviceCanvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: @json(collect($data['devices'] ?? [])->pluck('device')->map(fn($value) => ucfirst((string) $value))->values()),
                datasets: [{ data: @json(collect($data['devices'] ?? [])->pluck('count')->values()), backgroundColor: modernPalette, borderWidth: 0, hoverOffset: 5 }]
            },
            options: doughnutOptions
        });
    }

    const browserCanvas = document.getElementById('browserChart');
    if (browserCanvas) {
        new Chart(browserCanvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: @json(collect($data['browsers'] ?? [])->pluck('browser')->values()),
                datasets: [{ data: @json(collect($data['browsers'] ?? [])->pluck('count')->values()), backgroundColor: modernPalette.slice().reverse(), borderWidth: 0, hoverOffset: 5 }]
            },
            options: doughnutOptions
        });
    }
});
</script>
