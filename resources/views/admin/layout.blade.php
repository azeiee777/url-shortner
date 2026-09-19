<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin Panel') — TinyUrls</title>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: #f4f6fb;
            color: #1e1e2d;
            min-height: 100vh;
            display: flex;
        }

        /* ── Sidebar ── */
        .admin-sidebar {
            width: 260px;
            background: linear-gradient(180deg, #0f0f1a 0%, #1a1040 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            transition: transform 0.3s;
        }
        .sidebar-brand {
            padding: 24px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .sidebar-brand-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, #4F46E5, #7C3AED);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
        }
        .sidebar-brand-text {
            font-size: 1.15rem; font-weight: 800; color: #fff;
        }
        .sidebar-brand-sub {
            font-size: 0.7rem; color: rgba(255,255,255,0.4);
            text-transform: uppercase; letter-spacing: 1px;
        }

        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
        .sidebar-section {
            font-size: 0.65rem; font-weight: 700; color: rgba(255,255,255,0.3);
            text-transform: uppercase; letter-spacing: 1.5px;
            padding: 12px 12px 6px; margin-top: 8px;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 14px; border-radius: 10px;
            color: rgba(255,255,255,0.6); text-decoration: none;
            font-size: 0.88rem; font-weight: 500;
            transition: all 0.15s; margin-bottom: 2px;
        }
        .sidebar-link:hover { color: #fff; background: rgba(255,255,255,0.06); }
        .sidebar-link.active {
            color: #fff; background: rgba(79,70,229,0.3);
            font-weight: 600;
        }
        .sidebar-link i { width: 20px; text-align: center; font-size: 0.9rem; }
        .sidebar-badge {
            margin-left: auto;
            background: rgba(239,68,68,0.2); color: #f87171;
            padding: 1px 8px; border-radius: 50px;
            font-size: 0.7rem; font-weight: 700;
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-user {
            display: flex; align-items: center; gap: 10px;
        }
        .sidebar-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, #4F46E5, #7C3AED);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem; font-weight: 700; color: #fff;
        }
        .sidebar-username { font-size: 0.85rem; font-weight: 600; color: #fff; }
        .sidebar-role { font-size: 0.7rem; color: rgba(255,255,255,0.4); }

        /* ── Main Content ── */
        .admin-main {
            flex: 1;
            margin-left: 260px;
            min-height: 100vh;
        }
        .admin-topbar {
            background: #fff;
            padding: 16px 32px;
            border-bottom: 1px solid #e8eaf0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-title { font-size: 1.25rem; font-weight: 800; color: #1e1e2d; }
        .topbar-breadcrumb { font-size: 0.82rem; color: #9ca3af; }
        .topbar-actions { display: flex; align-items: center; gap: 12px; }
        .btn-back-site {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 16px; border-radius: 8px;
            background: rgba(79,70,229,0.08); color: #4F46E5;
            font-size: 0.82rem; font-weight: 600;
            text-decoration: none; transition: all 0.15s;
        }
        .btn-back-site:hover { background: #4F46E5; color: #fff; }

        .admin-content { padding: 28px 32px; }

        /* ── Stat Cards ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }
        .stat-card {
            background: #fff;
            border: 1px solid #e8eaf0;
            border-radius: 16px;
            padding: 20px 22px;
            transition: all 0.2s;
        }
        .stat-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.06); transform: translateY(-1px); }
        .stat-icon-wrap {
            width: 42px; height: 42px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; margin-bottom: 12px;
        }
        .stat-num { font-size: 1.8rem; font-weight: 800; line-height: 1; }
        .stat-label { font-size: 0.78rem; color: #9ca3af; margin-top: 4px; font-weight: 500; }

        /* ── Tables ── */
        .admin-table-card {
            background: #fff;
            border: 1px solid #e8eaf0;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 24px;
        }
        .admin-table-header {
            padding: 18px 24px;
            border-bottom: 1px solid #e8eaf0;
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 12px;
        }
        .admin-table-title { font-size: 1rem; font-weight: 700; }
        .admin-table-sub { font-size: 0.8rem; color: #9ca3af; margin-top: 2px; }

        .admin-table { width: 100%; border-collapse: collapse; }
        .admin-table th {
            padding: 10px 20px; font-size: 0.72rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.5px;
            color: #9ca3af; background: #fafbfc;
            border-bottom: 1px solid #e8eaf0; text-align: left;
        }
        .admin-table td {
            padding: 12px 20px; font-size: 0.88rem;
            border-bottom: 1px solid #f3f4f6; color: #374151;
            vertical-align: middle;
        }
        .admin-table tr:last-child td { border-bottom: none; }
        .admin-table tr:hover td { background: rgba(79,70,229,0.02); }

        /* ── Badges ── */
        .badge-active {
            background: rgba(5,150,105,0.1); color: #059669;
            padding: 3px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;
        }
        .badge-banned {
            background: rgba(239,68,68,0.1); color: #ef4444;
            padding: 3px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;
        }
        .badge-admin {
            background: rgba(79,70,229,0.1); color: #4F46E5;
            padding: 3px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;
        }
        .badge-clicks {
            background: rgba(79,70,229,0.08); color: #4F46E5;
            padding: 3px 10px; border-radius: 8px; font-size: 0.8rem; font-weight: 700;
            display: inline-flex; align-items: center; gap: 4px;
        }

        /* ── Buttons ── */
        .btn-admin {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 6px 14px; border-radius: 8px;
            font-size: 0.8rem; font-weight: 600; border: none; cursor: pointer;
            text-decoration: none; transition: all 0.15s;
        }
        .btn-admin-primary { background: rgba(79,70,229,0.1); color: #4F46E5; }
        .btn-admin-primary:hover { background: #4F46E5; color: #fff; }
        .btn-admin-danger { background: rgba(239,68,68,0.08); color: #ef4444; }
        .btn-admin-danger:hover { background: #ef4444; color: #fff; }
        .btn-admin-warning { background: rgba(245,158,11,0.1); color: #d97706; }
        .btn-admin-warning:hover { background: #d97706; color: #fff; }
        .btn-admin-success { background: rgba(5,150,105,0.08); color: #059669; }
        .btn-admin-success:hover { background: #059669; color: #fff; }

        /* ── Search ── */
        .admin-search {
            display: flex; gap: 8px;
        }
        .admin-search input {
            padding: 8px 14px; border: 1.5px solid #e8eaf0; border-radius: 10px;
            font-size: 0.88rem; color: #1e1e2d; background: #fafbfc;
            min-width: 260px; transition: all 0.15s;
        }
        .admin-search input:focus {
            outline: none; border-color: #4F46E5; background: #fff;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
        }
        .admin-search button {
            padding: 8px 18px; border-radius: 10px; border: none;
            background: #4F46E5; color: #fff; font-weight: 600; font-size: 0.85rem;
            cursor: pointer; transition: all 0.15s;
        }
        .admin-search button:hover { background: #4338ca; }

        /* ── Flash ── */
        .admin-flash {
            padding: 12px 18px; border-radius: 12px;
            display: flex; align-items: center; gap: 10px;
            font-size: 0.88rem; font-weight: 500; margin-bottom: 20px;
        }
        .admin-flash-success { background: #f0fdf4; border: 1px solid #86efac; color: #166534; }
        .admin-flash-error { background: #fff1f2; border: 1px solid #fda4af; color: #9f1239; }

        /* ── Pagination ── */
        .admin-pagination {
            padding: 16px 24px;
            display: flex; justify-content: center;
            border-top: 1px solid #e8eaf0;
        }
        .admin-pagination .pagination { display: flex; gap: 4px; list-style: none; }
        .admin-pagination .page-link {
            padding: 6px 12px; border-radius: 8px;
            font-size: 0.82rem; color: #4F46E5;
            text-decoration: none; border: 1px solid #e8eaf0;
        }
        .admin-pagination .page-item.active .page-link {
            background: #4F46E5; color: #fff; border-color: #4F46E5;
        }
        .admin-pagination .page-link:hover { background: rgba(79,70,229,0.06); }

        /* ── Link styles ── */
        .link-short {
            color: #4F46E5; font-weight: 600; text-decoration: none; font-size: 0.85rem;
        }
        .link-short:hover { text-decoration: underline; }
        .link-original {
            max-width: 280px; overflow: hidden; text-overflow: ellipsis;
            white-space: nowrap; display: block; color: #6b7280; font-size: 0.82rem;
        }

        /* ── User info card ── */
        .user-info-card {
            background: #fff; border: 1px solid #e8eaf0;
            border-radius: 16px; padding: 24px;
            display: flex; align-items: center; gap: 16px;
            margin-bottom: 24px;
        }
        .user-info-avatar {
            width: 56px; height: 56px; border-radius: 50%;
            background: linear-gradient(135deg, #4F46E5, #7C3AED);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; font-weight: 800; color: #fff;
        }
        .user-info-name { font-size: 1.1rem; font-weight: 700; }
        .user-info-email { font-size: 0.85rem; color: #9ca3af; }
        .user-info-stats { margin-left: auto; display: flex; gap: 24px; }
        .user-info-stat-num { font-size: 1.3rem; font-weight: 800; color: #4F46E5; }
        .user-info-stat-label { font-size: 0.72rem; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; }

        /* ── Delete modal ── */
        .delete-modal-bg {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.4); z-index: 1000;
            align-items: center; justify-content: center;
        }
        .delete-modal-bg.show { display: flex; }
        .delete-modal {
            background: #fff; border-radius: 20px; padding: 28px;
            width: 90%; max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }
        .delete-modal h3 { font-size: 1.1rem; font-weight: 700; margin-bottom: 6px; }
        .delete-modal p { font-size: 0.88rem; color: #6b7280; margin-bottom: 16px; }
        .delete-modal textarea {
            width: 100%; padding: 10px 14px; border: 1.5px solid #e8eaf0;
            border-radius: 10px; font-size: 0.88rem; resize: vertical;
            min-height: 80px; margin-bottom: 16px;
        }
        .delete-modal textarea:focus { outline: none; border-color: #ef4444; box-shadow: 0 0 0 3px rgba(239,68,68,0.1); }
        .delete-modal-actions { display: flex; gap: 8px; justify-content: flex-end; }

        /* ── Chart ── */
        .chart-card {
            background: #fff; border: 1px solid #e8eaf0;
            border-radius: 16px; padding: 24px; margin-bottom: 24px;
        }
        .chart-card h3 { font-size: 1rem; font-weight: 700; margin-bottom: 16px; }

        /* ── Mobile ── */
        @media (max-width: 768px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.open { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            .admin-content { padding: 16px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .admin-table { font-size: 0.8rem; }
            .admin-table th, .admin-table td { padding: 8px 12px; }
            .user-info-stats { display: none; }
        }

        @yield('styles')
    </style>
</head>
<body>

<!-- Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <div class="sidebar-brand-icon"><i class="fas fa-link"></i></div>
        <div>
            <div class="sidebar-brand-text">TinyUrls</div>
            <div class="sidebar-brand-sub">Admin Panel</div>
        </div>
    </a>

    <nav class="sidebar-nav">
        <div class="sidebar-section">Overview</div>
        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>

        <div class="sidebar-section">Management</div>
        <a href="{{ route('admin.users') }}"
           class="sidebar-link {{ request()->routeIs('admin.users') || request()->routeIs('admin.user.links') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Users
            <span class="sidebar-badge">{{ \App\Models\User::count() }}</span>
        </a>
        <a href="{{ route('admin.links') }}"
           class="sidebar-link {{ request()->routeIs('admin.links') ? 'active' : '' }}">
            <i class="fas fa-link"></i> All Links
            <span class="sidebar-badge">{{ \App\Models\Link::count() }}</span>
        </a>
        <a href="{{ route('admin.analytics.system') }}"
           class="sidebar-link {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i> Analytics
        </a>

        <div class="sidebar-section">Security</div>
        <a href="{{ route('admin.unsafe-urls') }}"
           class="sidebar-link {{ request()->routeIs('admin.unsafe-urls') ? 'active' : '' }}">
            <i class="fas fa-shield-halved"></i> Blocked URLs
            <span class="sidebar-badge">{{ \App\Models\UnsafeUrl::count() }}</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <div class="sidebar-username">{{ auth()->user()->name }}</div>
                <div class="sidebar-role">Administrator</div>
            </div>
        </div>
    </div>
</aside>

<!-- Main -->
<div class="admin-main">
    <header class="admin-topbar">
        <div>
            <button onclick="document.getElementById('adminSidebar').classList.toggle('open')"
                    style="background:none;border:none;font-size:1.2rem;cursor:pointer;color:#6b7280;display:none;"
                    class="d-md-none" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            <div class="topbar-breadcrumb">@yield('breadcrumb', 'Admin / Dashboard')</div>
        </div>
        <div class="topbar-actions">
            <a href="{{ route('home') }}" class="btn-back-site">
                <i class="fas fa-external-link-alt"></i> View Site
            </a>
        </div>
    </header>

    <main class="admin-content">
        @if (session('success'))
            <div class="admin-flash admin-flash-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="admin-flash admin-flash-error">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    // Mobile sidebar toggle
    const mobileBtn = document.getElementById('mobileMenuBtn');
    if (window.innerWidth <= 768 && mobileBtn) {
        mobileBtn.style.display = 'inline-block';
    }
</script>
@yield('scripts')
</body>
</html>
