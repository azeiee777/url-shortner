@extends('layouts.master')

@section('title', 'My Dashboard — TinyUrls.in')
@section('meta_description', 'Manage all your shortened links and QR codes from your TinyUrls dashboard.')
@section('robots', 'noindex, nofollow')

@section('styles')
<style>
/* ── Hero ── */
.dash-hero {
    background: linear-gradient(135deg, #07070F 0%, #1a1040 100%);
    padding: 50px 0 60px; position: relative; overflow: hidden;
}
.dash-hero::before {
    content: ''; position: absolute; inset: 0;
    background-image: radial-gradient(rgba(79,70,229,0.15) 1px, transparent 1px);
    background-size: 28px 28px;
}
.dash-orb { position: absolute; border-radius: 50%; filter: blur(90px); opacity: 0.2; }
.dash-orb-1 { width: 320px; height: 320px; background: #4F46E5; top: -80px; right: -60px; }
.dash-orb-2 { width: 200px; height: 200px; background: #7C3AED; bottom: -60px; left: 5%; }

.dash-avatar {
    width: 56px; height: 56px; border-radius: 50%;
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 1.4rem; font-weight: 800; flex-shrink: 0;
    border: 3px solid rgba(255,255,255,0.15);
}
.dash-welcome { font-size: clamp(1.4rem, 3vw, 2rem); font-weight: 800; color: #fff; }
.dash-sub     { color: rgba(255,255,255,0.55); font-size: 0.9rem; }

/* ── Stats ── */
.stat-card {
    background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1);
    border-radius: 16px; padding: 18px 20px; text-align: center; transition: all 0.2s;
}
.stat-card:hover { background: rgba(255,255,255,0.1); }
.stat-num   { font-size: 1.9rem; font-weight: 800; color: #fff; line-height: 1; }
.stat-label { font-size: 0.75rem; color: rgba(255,255,255,0.5); margin-top: 4px;
              text-transform: uppercase; letter-spacing: 0.5px; }
.stat-icon  { font-size: 0.9rem; opacity: 0.5; margin-bottom: 6px; color: #fff; }

/* ── Body ── */
.dash-body { padding: 36px 0 80px; }
.dashboard-tools { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:24px; }
.dashboard-tools a { display:inline-flex; gap:8px; align-items:center; padding:10px 16px; border:1px solid #e4e4ed; border-radius:12px; background:#fff; color:#4F46E5; font-size:.85rem; font-weight:700; text-decoration:none; }
.dashboard-search { display:flex; gap:10px; flex-wrap:wrap; padding:20px 24px; border-bottom:1px solid #eee; }
.dashboard-search input { flex:1; min-width:160px; }
.dashboard-search select,.dashboard-search input { padding:9px 12px; border:1px solid #ddddeb; border-radius:10px; font-size:.85rem; max-width:100%; }
.dashboard-search button { padding:9px 16px; background:#4F46E5; color:#fff; border:0; border-radius:10px; font-weight:700; }
.link-actions { display:flex; gap:6px; }
.btn-icon { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border:1px solid #e1e1ef; background:#f7f7fc; border-radius:8px; color:#4F46E5; text-decoration:none; }
.link-state { display:inline-block; margin-top:5px; padding:2px 7px; border-radius:5px; background:#f1efff; font-size:.7rem; color:#5147a3; }

/* ── Flash ── */
.flash-success {
    background: #f0fdf4; border: 1px solid #86efac; color: #166534;
    border-radius: 14px; padding: 14px 18px;
    display: flex; align-items: center; gap: 10px; font-size: 0.9rem;
}
.flash-error {
    background: #fff1f2; border: 1px solid #fda4af; color: #9f1239;
    border-radius: 14px; padding: 14px 18px;
    display: flex; align-items: center; gap: 10px; font-size: 0.9rem;
}

/* ── Tab Bar ── */
.dash-tabs {
    display: flex; gap: 4px;
    background: rgba(79,70,229,0.06); border: 1px solid rgba(79,70,229,0.12);
    border-radius: 14px; padding: 5px; width: fit-content; margin-bottom: 24px;
}
.dash-tab {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 9px 20px; border-radius: 10px;
    font-size: 0.88rem; font-weight: 700; color: #71717A;
    text-decoration: none; transition: all 0.2s ease; border: none;
    background: transparent; cursor: pointer; white-space: nowrap;
}
.dash-tab .tab-count {
    background: rgba(79,70,229,0.12); color: #4F46E5;
    border-radius: 20px; padding: 1px 7px; font-size: 0.75rem; font-weight: 700;
}
.dash-tab:hover { color: #4F46E5; background: rgba(79,70,229,0.06); }
.dash-tab.active {
    background: #fff; color: #4F46E5;
    box-shadow: 0 2px 8px rgba(79,70,229,0.14);
}
.dash-tab.active .tab-count { background: rgba(79,70,229,0.1); }

/* ── Main card ── */
.panel-card {
    background: #fff; border: 1px solid rgba(79,70,229,0.1);
    border-radius: 24px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 12px 40px rgba(79,70,229,0.08);
    overflow: hidden;
}
.panel-card-header {
    padding: 22px 28px; border-bottom: 1px solid rgba(79,70,229,0.08);
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
}
.panel-card-title { font-size: 1.05rem; font-weight: 700; color: #09090B; }
.panel-card-sub   { font-size: 0.82rem; color: #A1A1AA; margin-top: 2px; }

/* ── Links table ── */
.table-links { margin: 0; }
.table-links th {
    padding: 12px 20px; font-size: 0.75rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.5px;
    color: #A1A1AA; background: #FAFAF8;
    border-bottom: 1px solid rgba(79,70,229,0.08); white-space: nowrap;
}
.table-links td {
    padding: 14px 20px; font-size: 0.9rem; vertical-align: middle;
    border-bottom: 1px solid rgba(0,0,0,0.04); color: #52525B;
}
.table-links tr:last-child td { border-bottom: none; }
.table-links tr:hover td { background: rgba(79,70,229,0.025); }

.link-short {
    display: inline-flex; align-items: center; gap: 6px;
    color: #4F46E5; font-weight: 700; font-size: 0.9rem; text-decoration: none;
}
.link-short:hover { color: #7C3AED; text-decoration: underline; }
.link-original {
    max-width: 240px; overflow: hidden; text-overflow: ellipsis;
    white-space: nowrap; display: block; color: #71717A; font-size: 0.83rem;
}
.badge-date {
    background: rgba(79,70,229,0.08); color: #4F46E5;
    border-radius: 6px; padding: 3px 8px; font-size: 0.76rem; font-weight: 600; white-space: nowrap;
}

/* ── QR grid ── */
.qr-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; padding: 24px; }
.qr-card {
    background: #FAFAF8; border: 1px solid rgba(79,70,229,0.1);
    border-radius: 18px; overflow: hidden; transition: all 0.2s;
}
.qr-card:hover { border-color: rgba(79,70,229,0.25); box-shadow: 0 6px 20px rgba(79,70,229,0.1); transform: translateY(-2px); }
.qr-preview {
    background: #fff; display: flex; align-items: center; justify-content: center;
    padding: 20px; border-bottom: 1px solid rgba(79,70,229,0.08); min-height: 130px;
}
.qr-preview canvas, .qr-preview img { display: block; }
.qr-card-body { padding: 14px 16px; }
.qr-url {
    font-size: 0.8rem; color: #52525B; font-weight: 600;
    overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    display: block; margin-bottom: 4px;
}
.qr-meta { font-size: 0.74rem; color: #A1A1AA; margin-bottom: 12px;
           display: flex; align-items: center; gap: 6px; }
.qr-preset-badge {
    background: rgba(5,150,105,0.1); color: #059669;
    border-radius: 4px; padding: 1px 6px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
}
.qr-actions { display: flex; gap: 6px; }

/* ── Shared action buttons ── */
.btn-copy {
    background: rgba(79,70,229,0.08); color: #4F46E5;
    border: 1px solid rgba(79,70,229,0.2); border-radius: 8px;
    padding: 6px 12px; font-size: 0.8rem; font-weight: 600;
    cursor: pointer; transition: all 0.2s; white-space: nowrap;
}
.btn-copy:hover  { background: #4F46E5; color: #fff; border-color: #4F46E5; }
.btn-copy.copied { background: #059669; color: #fff; border-color: #059669; }

.btn-regen {
    background: rgba(5,150,105,0.08); color: #059669;
    border: 1px solid rgba(5,150,105,0.2); border-radius: 8px;
    padding: 6px 10px; font-size: 0.8rem; font-weight: 600;
    cursor: pointer; transition: all 0.2s; text-decoration: none;
    display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;
}
.btn-regen:hover { background: #059669; color: #fff; border-color: #059669; }

.btn-delete {
    background: rgba(225,29,72,0.07); color: #E11D48;
    border: 1px solid rgba(225,29,72,0.2); border-radius: 8px;
    padding: 6px 10px; font-size: 0.8rem; cursor: pointer; transition: all 0.2s;
}
.btn-delete:hover { background: #E11D48; color: #fff; border-color: #E11D48; }

.btn-action-sm {
    flex: 1; border-radius: 8px; padding: 6px 8px; font-size: 0.78rem; font-weight: 600;
    border: none; cursor: pointer; transition: all 0.2s; text-align: center; text-decoration: none;
    display: inline-flex; align-items: center; justify-content: center; gap: 4px;
}

/* ── Empty State ── */
.empty-state { text-align: center; padding: 56px 20px; }
.empty-icon {
    width: 72px; height: 72px; border-radius: 50%;
    background: linear-gradient(135deg, rgba(79,70,229,0.1), rgba(124,58,237,0.1));
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 20px; font-size: 1.8rem; color: #4F46E5;
}
.empty-title { font-size: 1.15rem; font-weight: 700; color: #09090B; }
.empty-sub   { color: #A1A1AA; font-size: 0.88rem; margin-top: 6px; }

/* ── Sidebar cards ── */
.side-card {
    background: #fff; border: 1px solid rgba(79,70,229,0.1);
    border-radius: 20px; padding: 24px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 8px 24px rgba(79,70,229,0.07);
}
.quick-input {
    border: 1.5px solid rgba(79,70,229,0.2); border-radius: 12px;
    padding: 11px 14px; font-size: 0.92rem; color: #09090B;
    background: #FAFAF8; transition: all 0.2s; width: 100%;
}
.quick-input:focus { outline: none; border-color: #4F46E5; background: #fff; box-shadow: 0 0 0 3px rgba(79,70,229,0.12); }
.quick-input::placeholder { color: #A1A1AA; }
.btn-quick {
    width: 100%; background: linear-gradient(135deg, #4F46E5, #7C3AED); color: #fff;
    border: none; border-radius: 12px; padding: 11px;
    font-weight: 700; font-size: 0.88rem; cursor: pointer; transition: all 0.2s;
}
.btn-quick:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(79,70,229,0.4); }

/* ── Pagination ── */
.pagination .page-link { color: #4F46E5; border-radius: 8px; border: none; padding: 7px 12px; }
.pagination .page-item.active .page-link {
    background: linear-gradient(135deg,#4F46E5,#7C3AED); color: #fff;
    box-shadow: 0 4px 12px rgba(79,70,229,0.3);
}
.pagination .page-link:hover { background: rgba(79,70,229,0.08); color: #4F46E5; }

/* ── Mobile ── */
@media (max-width: 767px) {
    .table-links thead { display: none; }
    .table-links tr { display: block; border: 1px solid rgba(79,70,229,0.1); border-radius: 14px; margin: 10px; padding: 12px; }
    .table-links td { display: flex; justify-content: space-between; align-items: center; border: none; padding: 6px 0; }
    .table-links td::before { content: attr(data-label); font-weight: 700; font-size: 0.75rem; color: #A1A1AA; text-transform: uppercase; letter-spacing: 0.4px; flex-shrink: 0; margin-right: 8px; }
    .link-original { max-width: 140px; }
    .qr-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 12px; padding: 16px; }
    .dash-tabs { width: 100%; }
    .dash-tab  { flex: 1; justify-content: center; padding:9px 10px; font-size:.8rem; }
}
</style>
@endsection

@section('content')

<!-- Hero -->
<div class="dash-hero">
    <div class="dash-orb dash-orb-1"></div>
    <div class="dash-orb dash-orb-2"></div>
    <div class="container" style="position:relative;">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="dash-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <div>
                <div class="dash-welcome">Hi, {{ explode(' ', $user->name)[0] }} 👋</div>
                <div class="dash-sub">{{ $user->email }}</div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-link"></i></div>
                    <div class="stat-num">{{ $user->links()->count() }}</div>
                    <div class="stat-label">Short Links</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-qrcode"></i></div>
                    <div class="stat-num">{{ $user->qrCodes()->count() }}</div>
                    <div class="stat-label">QR Codes</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
                    <div class="stat-num">{{ $user->links()->whereDate('created_at', today())->count() + $user->qrCodes()->whereDate('created_at', today())->count() }}</div>
                    <div class="stat-label">Created Today</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-calendar-week"></i></div>
                    <div class="stat-num">{{ $user->links()->where('created_at', '>=', now()->subDays(7))->count() + $user->qrCodes()->where('created_at', '>=', now()->subDays(7))->count() }}</div>
                    <div class="stat-label">This Week</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Body -->
<div class="dash-body">
    <div class="container">
        <nav class="dashboard-tools" aria-label="Workspace tools">
            <a href="{{ route('dashboard') }}"><i class="fas fa-link" aria-hidden="true"></i> My links</a>
            <a href="{{ route('dashboard.analytics') }}"><i class="fas fa-chart-line" aria-hidden="true"></i> Analytics</a>
            @if($user->hasFeature('bulk_links'))
                <a href="{{ route('dashboard.bulk') }}"><i class="fas fa-layer-group" aria-hidden="true"></i> Bulk create</a>
            @endif
            <a href="{{ route('dashboard.api') }}"><i class="fas fa-code" aria-hidden="true"></i> API access</a>
            <a href="{{ route('billing.manage') }}"><i class="fas fa-credit-card" aria-hidden="true"></i> Plan &amp; billing</a>
        </nav>

        @if (session('success'))
            <div class="flash-success mb-4">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="flash-error mb-4">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <div class="row g-4">

            <!-- Main panel -->
            <div class="col-12 col-lg-8">

                <!-- Tab bar -->
                <div class="dash-tabs">
                    <a href="{{ route('dashboard', ['tab' => 'links']) }}"
                       class="dash-tab {{ $tab === 'links' ? 'active' : '' }}">
                        <i class="fas fa-link"></i> Links
                        <span class="tab-count">{{ $links->total() }}</span>
                    </a>
                    <a href="{{ route('dashboard', ['tab' => 'qr']) }}"
                       class="dash-tab {{ $tab === 'qr' ? 'active' : '' }}">
                        <i class="fas fa-qrcode"></i> QR Codes
                        <span class="tab-count">{{ $qrCodes->total() }}</span>
                    </a>
                    <a href="{{ route('dashboard.analytics') }}"
                       class="dash-tab" style="color:#8b5cf6;">
                        <i class="fas fa-chart-pie"></i> Analytics
                    </a>
                </div>

                <!-- ── Links Tab ── -->
                @if ($tab === 'links')
                <div class="panel-card">
                    <div class="panel-card-header">
                        <div>
                            <div class="panel-card-title">
                                <i class="fas fa-link me-2" style="color:#4F46E5;"></i> Shortened Links
                            </div>
                            <div class="panel-card-sub">{{ $links->total() }} link{{ $links->total() !== 1 ? 's' : '' }} total</div>
                        </div>
                        <a href="{{ route('home') }}#shorten-form"
                           style="background:linear-gradient(135deg,#4F46E5,#7C3AED); color:#fff; border-radius:50px; padding:8px 18px; font-size:0.83rem; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                            <i class="fas fa-plus"></i> New Link
                        </a>
                    </div>

                    <form method="GET" action="{{ route('dashboard') }}" class="dashboard-search" role="search">
                        <input type="hidden" name="tab" value="links">
                        <label for="link-search" class="sr-only">Search links</label>
                        <input id="link-search" type="search" name="q" value="{{ request('q') }}" maxlength="200" placeholder="Search a short link or destination">
                        @if($user->hasFeature('campaigns'))
                            <label for="campaign-filter" class="sr-only">Campaign</label>
                            <select id="campaign-filter" name="campaign"><option value="">All campaigns</option>
                                @foreach($campaigns as $campaign)<option value="{{ $campaign }}" {{ request('campaign') === $campaign ? 'selected' : '' }}>{{ $campaign }}</option>@endforeach
                            </select>
                        @endif
                        <button type="submit">Find links</button>
                    </form>
                    @if ($links->isEmpty())
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fas fa-link"></i></div>
                            <div class="empty-title">{{ request()->filled('q') || request()->filled('campaign') ? 'No matching links' : 'Your first link starts here' }}</div>
                            <p class="empty-sub">{{ request()->filled('q') || request()->filled('campaign') ? 'Try another search or clear the filters.' : 'Create a short link, share it, and watch the clicks arrive.' }}</p>
                            <a href="{{ route('home') }}#shorten-form" class="btn-brand mt-3" style="font-size:0.88rem; padding:10px 26px;">
                                <i class="fas fa-magic me-2"></i> Shorten a URL
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-links">
                                <thead>
                                    <tr>
                                        <th>Short Link</th>
                                        <th>Original URL</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($links as $link)
                                    <tr>
                                        <td data-label="Short Link">
                                            <a href="{{ url($link->shortened_url) }}" target="_blank" rel="noopener" class="link-short">
                                                <i class="fas fa-external-link-alt" style="font-size:0.7rem;"></i>
                                                {{ parse_url(url('/'), PHP_URL_HOST) }}/{{ $link->shortened_url }}
                                            </a>
                                            <div>
                                                @if($link->password_hash)<span class="link-state"><i class="fas fa-lock" aria-hidden="true"></i> Protected</span>@endif
                                                @if($link->expires_at)<span class="link-state">{{ $link->expires_at->isPast() ? 'Expired' : 'Expires ' . $link->expires_at->format('d M') }}</span>@endif
                                                @if($link->campaign)<span class="link-state">{{ $link->campaign }}</span>@endif
                                            </div>
                                        </td>
                                        <td data-label="Original URL">
                                            <span class="link-original" title="{{ $link->url }}">{{ $link->url }}</span>
                                        </td>
                                        <td data-label="Created">
                                            <span class="badge-date">{{ $link->created_at->format('d M Y') }}</span>
                                        </td>
                                        <td data-label="Actions">
                                            <div class="d-flex gap-2">
                                                <div class="link-actions">
                                                    @if($user->hasFeature('link_controls') || $link->password_hash || $link->expires_at)
                                                        <a href="{{ route('dashboard.link.edit', $link->id) }}" class="btn-icon" title="Edit link controls" aria-label="Edit link controls"><i class="fas fa-sliders" aria-hidden="true"></i></a>
                                                    @endif
                                                    <a href="{{ route('dashboard.link.analytics', $link->id) }}" class="btn-icon" title="View Analytics" style="color:#8b5cf6;">
                                                        <i class="fas fa-chart-pie"></i>
                                                    </a>
                                                    <button data-copy="{{ url($link->shortened_url) }}" onclick="copyText(this.dataset.copy, this)" class="btn-icon" title="Copy" aria-label="Copy short link">
                                                        <i class="far fa-copy"></i>
                                                    </button>
                                                </div>
                                                <form method="POST" action="{{ route('dashboard.link.delete', $link->id) }}"
                                                    onsubmit="return confirm('Delete this link?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn-delete" title="Delete">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($links->hasPages())
                            <div class="d-flex justify-content-center py-4">
                                {{ $links->appends(['tab' => 'links'])->links() }}
                            </div>
                        @endif
                    @endif
                </div>
                @endif

                <!-- ── QR Tab ── -->
                @if ($tab === 'qr')
                <div class="panel-card">
                    <div class="panel-card-header">
                        <div>
                            <div class="panel-card-title">
                                <i class="fas fa-qrcode me-2" style="color:#059669;"></i> QR Code History
                            </div>
                            <div class="panel-card-sub">{{ $qrCodes->total() }} QR code{{ $qrCodes->total() !== 1 ? 's' : '' }} generated</div>
                        </div>
                        <a href="{{ route('tools.qr-code') }}"
                           style="background:linear-gradient(135deg,#059669,#10B981); color:#fff; border-radius:50px; padding:8px 18px; font-size:0.83rem; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                            <i class="fas fa-plus"></i> New QR
                        </a>
                    </div>

                    @if ($qrCodes->isEmpty())
                        <div class="empty-state">
                            <div class="empty-icon" style="background:linear-gradient(135deg,rgba(5,150,105,0.1),rgba(16,185,129,0.1)); color:#059669;">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <div class="empty-title">No QR codes yet</div>
                            <p class="empty-sub">Generate your first QR code and it'll appear here.</p>
                            <a href="{{ route('tools.qr-code') }}" class="btn-brand mt-3" style="font-size:0.88rem; padding:10px 26px; background:linear-gradient(135deg,#059669,#10B981); box-shadow:0 4px 16px rgba(5,150,105,0.3);">
                                <i class="fas fa-qrcode me-2"></i> Generate a QR Code
                            </a>
                        </div>
                    @else
                        <div class="qr-grid" id="qrGrid">
                            @foreach ($qrCodes as $qr)
                            <div class="qr-card">
                                <div class="qr-preview">
                                    <div id="qr-canvas-{{ $qr->id }}" data-url="{{ $qr->url }}" data-preset="{{ $qr->preset }}"></div>
                                </div>
                                <div class="qr-card-body">
                                    <span class="qr-url" title="{{ $qr->url }}">{{ $qr->url }}</span>
                                    <div class="qr-meta">
                                        <span class="qr-preset-badge">{{ strtoupper($qr->preset) }}</span>
                                        {{ $qr->created_at->format('d M Y') }}
                                    </div>
                                    <div class="qr-actions">
                                        <button class="btn-action-sm btn-copy"
                                            data-copy="{{ $qr->url }}" onclick="copyText(this.dataset.copy, this)"
                                            style="background:rgba(79,70,229,0.08);color:#4F46E5;border:1px solid rgba(79,70,229,0.2);">
                                            <i class="fas fa-copy"></i> Copy URL
                                        </button>
                                        <a href="{{ route('tools.qr-code') }}?url={{ urlencode($qr->url) }}&preset={{ $qr->preset }}"
                                           class="btn-action-sm btn-regen"
                                           style="background:rgba(5,150,105,0.08);color:#059669;border:1px solid rgba(5,150,105,0.2);">
                                            <i class="fas fa-redo"></i> Regen
                                        </a>
                                        <form method="POST" action="{{ route('dashboard.qr.delete', $qr->id) }}"
                                            onsubmit="return confirm('Delete this QR code?')" style="display:contents;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-action-sm btn-delete"
                                                style="flex:0; padding:6px 9px;">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @if ($qrCodes->hasPages())
                            <div class="d-flex justify-content-center py-4">
                                {{ $qrCodes->appends(['tab' => 'qr'])->links() }}
                            </div>
                        @endif
                    @endif
                </div>
                @endif

            </div>

            <!-- Sidebar -->
            <div class="col-12 col-lg-4">

                <!-- Plan / upgrade -->
                <div class="side-card mb-4" style="background:{{ $user->isPro() ? 'linear-gradient(135deg,#17103D,#4F46E5)' : '#fff' }}; color:{{ $user->isPro() ? '#fff' : '#09090B' }};">
                    <div class="section-label mb-3" style="font-size:0.72rem; {{ $user->isPro() ? 'background:rgba(255,255,255,.12);color:#EDE9FE;border-color:rgba(255,255,255,.2);' : '' }}">
                        <i class="fas {{ $user->isPro() ? 'fa-star' : 'fa-rocket' }}"></i> {{ config('plans.tiers.' . $user->plan() . '.name') }} plan
                    </div>
                    @if($user->isPro())
                        <div style="font-weight:800; font-size:1rem;">Your workspace is ad-free.</div>
                        <p style="color:rgba(255,255,255,.72); font-size:.82rem; line-height:1.65; margin:7px 0 15px;">Edit destinations, protect links, and explore up to {{ $user->analyticsRetentionDays() }} days of available analytics.</p>
                        <a href="{{ route('billing.manage') }}" style="color:#fff; font-size:.82rem; font-weight:800; text-decoration:none;">Manage plan <i class="fas fa-arrow-right ms-1"></i></a>
                    @else
                        <div style="font-weight:800; font-size:1rem;">Turn clicks into decisions.</div>
                        <p style="color:#71717A; font-size:.82rem; line-height:1.65; margin:7px 0 15px;">Edit shared destinations, add passwords and expiry dates, and work ad-free from ${{ config('plans.tiers.creator.monthly') }}/month.</p>
                        <a href="{{ route('pricing') }}" style="color:#4F46E5; font-size:.82rem; font-weight:800; text-decoration:none;">Compare plans <i class="fas fa-arrow-right ms-1"></i></a>
                    @endif
                </div>

                <!-- Quick Shorten -->
                <div class="side-card mb-4">
                    <div class="section-label mb-3" style="font-size:0.72rem;">
                        <i class="fas fa-magic"></i> Quick Shorten
                    </div>
                    <form method="POST" action="{{ route('shorten') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="quick-url" class="sr-only">Destination URL</label>
                            <input id="quick-url" type="url" name="url" class="quick-input" placeholder="https://your-long-url.com" required>
                        </div>
                        @if(session('shortened'))
                            <div class="flash-success mb-3" style="font-size:0.83rem; flex-wrap:wrap; gap:6px;">
                                <i class="fas fa-check-circle"></i>
                                <div>
                                    <strong>Done!</strong>
                                    <a href="{{ session('shortened') }}" target="_blank" class="ms-1" style="color:#059669; font-size:0.8rem; word-break:break-all;">{{ session('shortened') }}</a>
                                    <button type="button" class="btn-copy ms-1" data-copy="{{ session('shortened') }}" onclick="copyText(this.dataset.copy, this)" style="padding:2px 7px; font-size:0.72rem;">Copy</button>
                                </div>
                            </div>
                        @endif
                        <button type="submit" class="btn-quick">
                            <i class="fas fa-bolt me-2"></i> Shorten URL
                        </button>
                    </form>
                </div>

                <!-- Quick QR -->
                <div class="side-card mb-4">
                    <div class="section-label mb-3" style="font-size:0.72rem; background:rgba(5,150,105,0.08); color:#059669; border-color:rgba(5,150,105,0.2);">
                        <i class="fas fa-qrcode"></i> Quick QR
                    </div>
                    <a href="{{ route('tools.qr-code') }}"
                       style="display:flex; align-items:center; gap:12px; padding:14px 16px; background:rgba(5,150,105,0.06); border:1.5px solid rgba(5,150,105,0.15); border-radius:14px; text-decoration:none; color:#09090B; transition:all 0.2s;"
                       onmouseover="this.style.background='rgba(5,150,105,0.1)'" onmouseout="this.style.background='rgba(5,150,105,0.06)'">
                        <div style="width:40px;height:40px;background:linear-gradient(135deg,#059669,#10B981);border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;flex-shrink:0;">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <div>
                            <div style="font-weight:700; font-size:0.88rem;">Open QR Generator</div>
                            <div style="font-size:0.77rem; color:#A1A1AA; margin-top:2px;">Create a new QR code</div>
                        </div>
                        <i class="fas fa-arrow-right ms-auto" style="color:#A1A1AA; font-size:0.8rem;"></i>
                    </a>
                </div>

                <!-- Account -->
                <div class="side-card mb-4">
                    <div class="section-label mb-3" style="font-size:0.72rem;">
                        <i class="fas fa-user-circle"></i> Account
                    </div>
                    <div style="font-size:0.88rem; color:#52525B;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-user" style="color:#4F46E5; width:15px;"></i>
                            <span>{{ $user->name }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-envelope" style="color:#4F46E5; width:15px;"></i>
                            <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $user->email }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <i class="fas fa-calendar" style="color:#4F46E5; width:15px;"></i>
                            <span>Joined {{ $user->created_at->format('M Y') }}</span>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            style="width:100%;background:rgba(225,29,72,0.07);color:#E11D48;border:1px solid rgba(225,29,72,0.2);border-radius:50px;padding:10px;font-weight:700;font-size:0.83rem;cursor:pointer;transition:all 0.2s;"
                            onmouseover="this.style.background='#E11D48';this.style.color='#fff'"
                            onmouseout="this.style.background='rgba(225,29,72,0.07)';this.style.color='#E11D48'">
                            <i class="fas fa-sign-out-alt me-2"></i> Sign Out
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
/* ── Copy helper ── */
function copyText(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check me-1"></i> Copied!';
        btn.classList.add('copied');
        setTimeout(() => { btn.innerHTML = orig; btn.classList.remove('copied'); }, 2000);
    });
}

/* ── Render inline QR previews ── */
const PRESET_SIZE = { sm: 100, md: 120, lg: 140 };

document.querySelectorAll('[id^="qr-canvas-"]').forEach(function(el) {
    const url    = el.dataset.url;
    const preset = el.dataset.preset || 'md';
    const size   = PRESET_SIZE[preset] || 120;
    new QRCode(el, {
        text:         url,
        width:        size,
        height:       size,
        colorDark:    '#09090B',
        colorLight:   '#FFFFFF',
        correctLevel: QRCode.CorrectLevel.H,
    });
});
</script>
@endsection
