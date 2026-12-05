@extends('admin.layout')

@section('page-title', 'Dashboard')
@section('breadcrumb', 'Admin / Dashboard')

@section('content')
@include('partials.dashboard-date-filter')
<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon-wrap" style="background:rgba(79,70,229,0.1); color:#4F46E5;">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-num">{{ number_format($stats['total_users']) }}</div>
        <div class="stat-label">Total Users</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon-wrap" style="background:rgba(5,150,105,0.1); color:#059669;">
            <i class="fas fa-link"></i>
        </div>
        <div class="stat-num">{{ number_format($stats['total_links']) }}</div>
        <div class="stat-label">Total Links</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon-wrap" style="background:rgba(245,158,11,0.1); color:#d97706;">
            <i class="fas fa-eye"></i>
        </div>
        <div class="stat-num">{{ number_format($stats['total_visits']) }}</div>
        <div class="stat-label">Unique Visitors</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon-wrap" style="background:rgba(239,68,68,0.1); color:#ef4444;">
            <i class="fas fa-shield-halved"></i>
        </div>
        <div class="stat-num">{{ number_format($stats['total_unsafe']) }}</div>
        <div class="stat-label">Blocked URLs</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon-wrap" style="background:rgba(16,185,129,0.1); color:#10b981;">
            <i class="fas fa-calendar-day"></i>
        </div>
        <div class="stat-num">{{ $stats['links_today'] }}</div>
        <div class="stat-label">Links Today</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon-wrap" style="background:rgba(99,102,241,0.1); color:#6366f1;">
            <i class="fas fa-calendar-week"></i>
        </div>
        <div class="stat-num">{{ $stats['links_this_week'] }}</div>
        <div class="stat-label">Links This Week</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon-wrap" style="background:rgba(139,92,246,0.1); color:#8b5cf6;">
            <i class="fas fa-user-plus"></i>
        </div>
        <div class="stat-num">{{ $stats['users_this_week'] }}</div>
        <div class="stat-label">New Users This Week</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon-wrap" style="background:rgba(239,68,68,0.1); color:#ef4444;">
            <i class="fas fa-user-slash"></i>
        </div>
        <div class="stat-num">{{ $stats['banned_users'] }}</div>
        <div class="stat-label">Banned Users</div>
    </div>
</div>

<!-- Chart -->
<div class="chart-card">
    <h3><i class="fas fa-chart-area" style="color:#4F46E5; margin-right:8px;"></i> Links Created ({{ $dateRange['label'] }})</h3>
    <p class="admin-muted">{{ number_format($chartData->sum('count')) }} links in this range · {{ $chartIntervalDays === 1 ? 'Daily totals' : 'Totals per '.$chartIntervalDays.' days' }} · {{ config('app.timezone') }}</p>
    @if($chartData->sum('count') === 0)<p role="status" class="admin-muted">No links were created in this date range.</p>@endif
    <div style="height:280px;position:relative"><canvas id="linksChart" aria-label="Links created for {{ $dateRange['label'] }}" role="img"></canvas></div>
</div>

<div class="admin-dashboard-panels">

    <!-- Recent Links -->
    <div class="admin-table-card">
        <div class="admin-table-header">
            <div>
                <div class="admin-table-title"><i class="fas fa-clock" style="color:#4F46E5;"></i> Recent Links</div>
                <div class="admin-table-sub">Shortened URLs in the selected period</div>
            </div>
            <a href="{{ route('admin.links') }}" class="btn-admin btn-admin-primary">View All <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="admin-table-responsive">
        <table class="admin-table" data-server-paged>
            <thead>
                <tr>
                    <th>Short URL</th>
                    <th>Owner</th>
                    <th>Created</th>
                    <th>Analytics</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentLinks as $link)
                <tr>
                    <td>
                        <a href="{{ url($link->shortened_url) }}" target="_blank" class="link-short">
                            /{{ $link->shortened_url }}
                        </a>
                    </td>
                    <td>
                        @if($link->user)
                            <a href="{{ route('admin.user.links', $link->user_id) }}" style="color:#374151; text-decoration:none; font-weight:500;">
                                {{ $link->user->name }}
                            </a>
                        @else
                            <span style="color:#9ca3af;">Guest</span>
                        @endif
                    </td>
                    <td style="font-size:0.8rem; color:#9ca3af;">{{ $link->created_at->diffForHumans() }}</td>
                    <td>@include('admin.partials.link-analytics-action')</td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center; color:#9ca3af; padding:24px;">No links yet</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <div class="admin-pagination">{{ $recentLinks->links() }}</div>
    </div>

    <!-- Top Clicked -->
    <div class="admin-table-card">
        <div class="admin-table-header">
            <div>
                <div class="admin-table-title"><i class="fas fa-fire" style="color:#ef4444;"></i> Top Clicked Links</div>
                <div class="admin-table-sub">Lifetime clicks for links created in the selected period</div>
            </div>
        </div>
        <div class="admin-table-responsive">
        <table class="admin-table" data-server-paged>
            <thead>
                <tr>
                    <th>Short URL</th>
                    <th>Clicks</th>
                    <th>Original</th>
                    <th>Analytics</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topLinks as $link)
                <tr>
                    <td><a href="{{ url($link->shortened_url) }}" target="_blank" class="link-short">/{{ $link->shortened_url }}</a></td>
                    <td><span class="badge-clicks"><i class="fas fa-chart-line" style="font-size:0.7rem;"></i> {{ number_format($link->click_count ?? 0) }}</span></td>
                    <td><span class="link-original" title="{{ $link->url }}">{{ $link->url }}</span></td>
                    <td>@include('admin.partials.link-analytics-action')</td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center; color:#9ca3af; padding:24px;">No clicks recorded yet</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <div class="admin-pagination">{{ $topLinks->links() }}</div>
    </div>
</div>

<!-- Recent Unsafe URLs -->
@if($recentUnsafe->count() > 0)
<div class="admin-table-card" style="margin-top:24px;">
    <div class="admin-table-header">
        <div>
            <div class="admin-table-title"><i class="fas fa-shield-halved" style="color:#ef4444;"></i> Recent Blocked URLs</div>
            <div class="admin-table-sub">Latest unsafe URL attempts</div>
        </div>
        <a href="{{ route('admin.unsafe-urls') }}" class="btn-admin btn-admin-danger">View All <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="admin-table-responsive">
    <table class="admin-table" data-server-paged>
        <thead>
            <tr>
                <th>URL</th>
                <th>Reason</th>
                <th>Source</th>
                <th>IP</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentUnsafe as $unsafe)
            <tr>
                <td><span class="link-original" style="max-width:200px;" title="{{ $unsafe->url }}">{{ $unsafe->url }}</span></td>
                <td style="font-size:0.82rem;">{{ $unsafe->reason }}</td>
                <td><span class="badge-admin">{{ $unsafe->source }}</span></td>
                <td style="font-family:monospace; font-size:0.8rem;">{{ $unsafe->ip_address }}</td>
                <td style="font-size:0.8rem; color:#9ca3af;">{{ $unsafe->created_at->diffForHumans() }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
        <div class="admin-pagination">{{ $recentUnsafe->links() }}</div>
</div>
@endif
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('linksChart').getContext('2d');
    const chartData = @json($chartData);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.map(d => d.label),
            datasets: [{
                label: 'Links Created',
                data: chartData.map(d => d.count),
                borderColor: '#4F46E5',
                backgroundColor: 'rgba(79,70,229,0.08)',
                borderWidth: 2.5,
                tension: 0,
                fill: true,
                pointBackgroundColor: '#4F46E5',
                pointRadius: chartData.length > 30 ? 0 : 3,
                pointHoverRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
            },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
                x: { grid: { display: false }, ticks: { maxTicksLimit: 8, maxRotation: 0 } }
            }
        }
    });
</script>
@endsection
