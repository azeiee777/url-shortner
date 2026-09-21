<style>
    /* Analytics Dashboard Styles */
    .analytics-dashboard {
        --primary: #4F46E5;
        --primary-light: rgba(79,70,229,.10);
        --secondary: #7C3AED;
        --secondary-light: rgba(124,58,237,.10);
        --success: #059669;
        --success-light: rgba(5,150,105,.10);
        --text-dark: #09090B;
        --text-muted: #71717A;
        --bg-card: #ffffff;
        --border-light: rgba(79,70,229,.12);
        --shadow-soft: 0 1px 3px rgba(0,0,0,.04), 0 14px 40px rgba(79,70,229,.09);
        --shadow-hover: 0 5px 12px rgba(0,0,0,.06), 0 20px 48px rgba(79,70,229,.16);
        
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .analytics-dashboard * {
        box-sizing: border-box;
    }

    /* Top Stats Grid */
    .stats-header-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr));
        gap: 18px;
        margin-bottom: 20px;
    }

    .stat-box {
        background: var(--bg-card);
        border-radius: 20px;
        padding: 22px;
        box-shadow: var(--shadow-soft);
        border: 1px solid var(--border-light);
        display: flex;
        align-items: center;
        gap: 16px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-box:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }

    .stat-box::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 4px; height: 100%;
        background: var(--primary);
        border-radius: 20px 0 0 20px;
    }

    .stat-box:nth-child(2)::before { background: var(--secondary); }
    .stat-box:nth-child(3)::before { background: var(--success); }

    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    
    .stat-icon.primary { background: var(--primary-light); color: var(--primary); }
    .stat-icon.secondary { background: var(--secondary-light); color: var(--secondary); }
    .stat-icon.success { background: var(--success-light); color: var(--success); }

    .stat-content {
        flex: 1;
        min-width: 0;
    }

    .stat-title {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 6px;
    }

    .stat-value {
        font-size: 1.65rem;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1.2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .stat-subtitle {
        font-size: 0.8rem;
        color: var(--text-muted);
        margin-top: 6px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    .stat-subtitle.positive {
        color: var(--success);
    }

    /* Chart Cards */
    .chart-container {
        background: var(--bg-card);
        border-radius: 24px;
        padding: 28px;
        box-shadow: var(--shadow-soft);
        border: 1px solid var(--border-light);
        margin-bottom: 20px;
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-title i {
        color: var(--primary);
    }

    /* Breakdown Grid */
    .breakdown-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 290px), 1fr));
        gap: 18px;
    }

    .breakdown-card {
        background: var(--bg-card);
        border-radius: 20px;
        padding: 26px;
        box-shadow: var(--shadow-soft);
        border: 1px solid var(--border-light);
        display: flex;
        flex-direction: column;
    }

    /* Custom Table */
    .data-list {
        list-style: none;
        padding: 0;
        margin: 0;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .data-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        background: #FAFAFC;
        border: 1px solid rgba(79,70,229,.06);
        border-radius: 12px;
        transition: background 0.2s;
    }

    .data-item:hover {
        background: rgba(79,70,229,.06);
    }

    .item-label {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .item-label span.text {
        max-width: 180px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: inline-block;
    }

    .item-label a {
        color: var(--primary);
        text-decoration: none;
        transition: color 0.2s;
    }
    
    .item-label a:hover {
        color: #4f46e5;
        text-decoration: underline;
    }

    .item-value {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--primary);
        background: var(--primary-light);
        padding: 4px 12px;
        border-radius: 20px;
    }

    .item-icon {
        width: 24px;
        text-align: center;
        color: var(--text-muted);
    }
    
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: var(--text-muted);
        font-weight: 500;
        font-size: 0.95rem;
        background: #FAFAFC;
        border-radius: 12px;
        border: 1px dashed #d1d5db;
    }

    .empty-state i {
        font-size: 2rem;
        margin-bottom: 12px;
        color: #d1d5db;
        display: block;
    }
</style>

<div class="analytics-dashboard">
    <!-- Top Stats -->
    <div class="stats-header-grid">
        <div class="stat-box">
            <div class="stat-icon primary">
                <i class="fas fa-mouse-pointer"></i>
            </div>
            <div class="stat-content">
                <div class="stat-title">Total Clicks</div>
                <div class="stat-value">{{ number_format($data['totalClicks']) }}</div>
                <div class="stat-subtitle"><i class="far fa-calendar"></i> Last {{ $data['rangeDays'] ?? 30 }} days</div>
            </div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon secondary">
                <i class="fas fa-globe-americas"></i>
            </div>
            <div class="stat-content">
                <div class="stat-title">Top Country</div>
                <div class="stat-value">{{ $data['countries']->first()->country ?? 'N/A' }}</div>
                <div class="stat-subtitle"><i class="fas fa-users"></i> {{ $data['countries']->first()->count ?? 0 }} clicks</div>
            </div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon success">
                <i class="fas fa-link"></i>
            </div>
            <div class="stat-content">
                <div class="stat-title">Top Referrer</div>
                <div class="stat-value" title="{{ $data['referrers']->first()->referrer ?? 'Direct' }}">
                    {{ $data['referrers']->first()->referrer ?? 'Direct' }}
                </div>
                <div class="stat-subtitle"><i class="fas fa-chart-line"></i> {{ $data['referrers']->first()->count ?? 0 }} clicks</div>
            </div>
        </div>
    </div>

    <!-- Main Chart -->
    <div class="chart-container">
        <h3 class="card-title"><i class="fas fa-chart-area"></i> Clicks Over Time</h3>
        <div style="position: relative; height: 350px; width: 100%;">
            <canvas id="clicksChart" role="img" aria-label="Clicks over the selected reporting window"></canvas>
        </div>
    </div>

    <details class="mb-4"><summary class="small ui-muted">View chart data as a table</summary><div class="table-responsive mt-3"><table class="table table-sm"><thead><tr><th scope="col">Period starting</th><th scope="col">Clicks</th></tr></thead><tbody>@foreach($data['chartDates'] ?? [] as $index => $date)<tr><td>{{ $date }}</td><td>{{ $data['chartClicks'][$index] ?? 0 }}</td></tr>@endforeach</tbody></table></div></details>
    <!-- Breakdown Grid -->
    <div class="breakdown-grid">
        
        <!-- Countries -->
        <div class="breakdown-card">
            <h3 class="card-title"><i class="fas fa-map-marker-alt"></i> Top Locations</h3>
            @if($data['countries']->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-globe"></i>
                    No geographic data available yet.
                </div>
            @else
                <ul class="data-list">
                    @foreach($data['countries']->take(6) as $country)
                    <li class="data-item">
                        <div class="item-label">
                            <i class="fas fa-map-pin item-icon" style="color:var(--secondary)"></i>
                            <span class="text">{{ $country->country }}</span>
                        </div>
                        <div class="item-value">{{ number_format($country->count) }}</div>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Devices & Browsers -->
        <div class="breakdown-card">
            <h3 class="card-title"><i class="fas fa-laptop-house"></i> Technology</h3>
            @if($data['devices']->isEmpty() && $data['browsers']->isEmpty())
                <div class="empty-state" style="flex:1; display:flex; flex-direction:column; justify-content:center;">
                    <i class="fas fa-mobile-alt"></i>
                    No technology data available yet.
                </div>
            @else
                <div style="display:flex; flex-direction:column; gap:30px; flex:1; justify-content:center;">
                    <div style="position: relative; height: 180px;">
                        <canvas id="deviceChart"></canvas>
                    </div>
                    <div style="position: relative; height: 180px;">
                        <canvas id="browserChart"></canvas>
                    </div>
                </div>
            @endif
        </div>

        <!-- Referrers -->
        <div class="breakdown-card">
            <h3 class="card-title"><i class="fas fa-share-alt"></i> Traffic Sources</h3>
            @if($data['referrers']->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-compass"></i>
                    No referrer data available yet.
                </div>
            @else
                <ul class="data-list">
                    @foreach($data['referrers']->take(6) as $ref)
                    <li class="data-item">
                        <div class="item-label">
                            <i class="fas fa-external-link-alt item-icon" style="color:var(--success)"></i>
                            <span class="text">
                                @if(in_array(strtolower((string) parse_url($ref->referrer, PHP_URL_SCHEME)), ['http', 'https'], true))
                                    <a href="{{ $ref->referrer }}" target="_blank" rel="noopener noreferrer" title="{{ $ref->referrer }}">{{ str_replace(['http://', 'https://', 'www.'], '', $ref->referrer) }}</a>
                                @else
                                    Direct / Unknown
                                @endif
                            </span>
                        </div>
                        <div class="item-value" style="color:var(--success); background:var(--success-light);">
                            {{ number_format($ref->count) }}
                        </div>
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
    // Elegant Colors
    const primaryColor = '#6366f1';
    const secondaryColor = '#ec4899';
    const successColor = '#10b981';
    
    // Gradient Palette for Doughnuts
    const modernPalette = ['#6366f1', '#ec4899', '#3b82f6', '#10b981', '#f59e0b', '#8b5cf6'];
    const modernPalette2 = ['#3b82f6', '#f59e0b', '#ef4444', '#10b981', '#8b5cf6', '#14b8a6'];

    // Common Chart Options
    if (typeof Chart === 'undefined') return;
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = '#6b7280';
    
    // Ensure canvas exists before initializing
    const clicksCanvas = document.getElementById('clicksChart');
    if (clicksCanvas) {
        const ctx = clicksCanvas.getContext('2d');
        
        // Create smooth gradient for line chart
        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(99, 102, 241, 0.4)');
        gradient.addColorStop(1, 'rgba(99, 102, 241, 0.02)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($data['chartDates'] ?? []),
                datasets: [{
                    label: 'Clicks',
                    data: @json($data['chartClicks'] ?? []),
                    borderColor: primaryColor,
                    backgroundColor: gradient,
                    borderWidth: 3,
                    tension: 0.4, // smooth curves
                    fill: true,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: primaryColor,
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 7,
                    pointHoverBackgroundColor: primaryColor,
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#111827',
                        titleFont: { size: 13, weight: '600' },
                        bodyFont: { size: 14, weight: '700' },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' Clicks';
                            }
                        }
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        grid: { borderDash: [4, 4], color: '#f3f4f6', drawBorder: false }, 
                        ticks: { stepSize: 1, padding: 10, color: '#9ca3af', font: { weight: '500' } },
                        border: { display: false }
                    },
                    x: { 
                        grid: { display: false, drawBorder: false },
                        ticks: { padding: 10, color: '#9ca3af', font: { weight: '500' }, maxRotation: 45, minRotation: 45 },
                        border: { display: false }
                    }
                },
                interaction: { intersect: false, mode: 'index' }
            }
        });
    }

    // Device Doughnut Chart
    const deviceCanvas = document.getElementById('deviceChart');
    if (deviceCanvas) {
        new Chart(deviceCanvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: @json(collect($data['devices'] ?? [])->pluck('device')).map(d => d.charAt(0).toUpperCase() + d.slice(1)),
                datasets: [{
                    data: @json(collect($data['devices'] ?? [])->pluck('count')),
                    backgroundColor: modernPalette,
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                layout: { padding: 10 },
                plugins: { 
                    legend: { position: 'right', labels: { boxWidth: 12, font: { size: 12, weight: '500' }, padding: 15, usePointStyle: true } },
                    tooltip: {
                        backgroundColor: '#111827',
                        padding: 12,
                        cornerRadius: 8,
                        bodyFont: { size: 14, weight: '600' }
                    }
                }
            }
        });
    }

    // Browser Doughnut Chart
    const browserCanvas = document.getElementById('browserChart');
    if (browserCanvas) {
        new Chart(browserCanvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: @json(collect($data['browsers'] ?? [])->pluck('browser')),
                datasets: [{
                    data: @json(collect($data['browsers'] ?? [])->pluck('count')),
                    backgroundColor: modernPalette2,
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                layout: { padding: 10 },
                plugins: { 
                    legend: { position: 'right', labels: { boxWidth: 12, font: { size: 12, weight: '500' }, padding: 15, usePointStyle: true } },
                    tooltip: {
                        backgroundColor: '#111827',
                        padding: 12,
                        cornerRadius: 8,
                        bodyFont: { size: 14, weight: '600' }
                    }
                }
            }
        });
    }
});
</script>
