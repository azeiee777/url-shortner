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
    @include('partials.icons')
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('css/pager.css') }}?v=20261001-3">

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
            min-width: 0;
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

        .admin-content { width: 100%; max-width: 1680px; padding: 28px 32px; margin: 0 auto; }

        /* ── Stat Cards ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }
        .stat-card {
            min-width: 0;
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
            min-width: 0;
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

        .admin-table-responsive { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .admin-table { width: 100%; border-collapse: collapse; }
        .admin-table-modern { min-width: 1120px; }
        .admin-table th, .admin-table td { white-space: nowrap; }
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
        .btn-admin-lg { padding: 10px 16px; border-radius: 12px; font-size: 0.86rem; }
        .btn-admin:focus-visible, .sidebar-link:focus-visible, .sort-link:focus-visible,
        .admin-icon-action:focus-visible {
            outline: 3px solid #a78bfa;
            outline-offset: 2px;
        }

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
        .admin-pagination nav { width: 100%; display: flex; align-items: center; justify-content: space-between; }
        .admin-pagination .tiny-pager { padding: 0; border: 0; border-radius: 0; box-shadow: none; }
        .admin-pagination .pagination { display: flex; gap: 6px; list-style: none; margin: 0; padding: 0; align-items: center; flex-wrap: wrap; justify-content: center; }
        .admin-pagination .page-link {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 34px; height: 34px; padding: 6px 12px; border-radius: 10px;
            font-size: 0.82rem; color: #4F46E5;
            text-decoration: none; border: 1px solid #e8eaf0;
            background: #fff;
        }
        .admin-pagination .page-item.disabled .page-link { color: #a1a1aa; background: #f8fafc; }
        .admin-pagination .page-item.active .page-link {
            background: #4F46E5; color: #fff; border-color: #4F46E5;
        }
        .admin-pagination .page-link:hover { background: rgba(79,70,229,0.06); }
        .admin-pagination svg { width: 16px !important; height: 16px !important; }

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
            display: flex; align-items: center; gap: 16px; flex-wrap: wrap;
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
        .user-info-stats { margin-left: auto; display: flex; gap: 24px; flex-wrap: wrap; }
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

        /* ── Modern Admin Utilities ── */
        .admin-page-hero {
            background: radial-gradient(circle at top left, rgba(124,58,237,0.16), transparent 38%), linear-gradient(135deg, #111827 0%, #241447 100%);
            border: 1px solid rgba(255,255,255,0.08);
            color: #fff;
            border-radius: 22px;
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 18px;
            box-shadow: 0 24px 60px rgba(15,23,42,0.18);
        }
        .admin-page-hero h2 { font-size: 1.45rem; margin: 4px 0 6px; }
        .admin-page-hero p { max-width: 760px; color: rgba(255,255,255,0.72); font-size: 0.92rem; line-height: 1.55; }
        .admin-kicker { color: #c4b5fd; font-size: 0.74rem; font-weight: 800; letter-spacing: 0.14em; text-transform: uppercase; }
        .admin-metric-row {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }
        .admin-mini-stat {
            min-width: 0;
            background: #fff;
            border: 1px solid #e8eaf0;
            border-radius: 16px;
            padding: 16px;
            text-decoration: none;
            color: #111827;
            box-shadow: 0 12px 28px rgba(15,23,42,0.04);
            transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease;
        }
        .admin-mini-stat:hover, .admin-mini-stat.active {
            transform: translateY(-2px);
            border-color: rgba(79,70,229,0.32);
            box-shadow: 0 18px 36px rgba(79,70,229,0.10);
        }
        .admin-mini-stat span { display: block; color: #71717a; font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; }
        .admin-mini-stat strong { display: block; margin-top: 8px; font-size: 1.5rem; }
        .admin-filter-card, .admin-form-card {
            background: #fff;
            border: 1px solid #e8eaf0;
            border-radius: 18px;
            padding: 18px;
            margin-bottom: 18px;
            box-shadow: 0 12px 28px rgba(15,23,42,0.04);
        }
        .admin-filter-grid, .admin-form-grid {
            display: grid;
            grid-template-columns: minmax(220px, 1fr) minmax(170px, 240px) auto;
            gap: 14px;
            align-items: end;
        }
        .admin-form-grid.two { grid-template-columns: repeat(2, minmax(0, 1fr)); margin-bottom: 16px; }
        .admin-filter-grid label span, .admin-form label span {
            display: block;
            margin-bottom: 6px;
            font-size: 0.78rem;
            color: #71717a;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .04em;
        }
        .admin-input {
            width: 100%;
            height: 42px;
            border: 1px solid #dfe3ee;
            border-radius: 12px;
            padding: 0 13px;
            font: inherit;
            color: #111827;
            background: #fff;
            outline: none;
            transition: border-color .18s, box-shadow .18s;
        }
        .admin-input:focus {
            border-color: #7c3aed;
            box-shadow: 0 0 0 4px rgba(124,58,237,0.10);
        }
        .admin-filter-actions, .admin-form-actions, .admin-chip-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .admin-action-cluster { display: flex; align-items: center; gap: 6px; flex-wrap: nowrap; }
        .admin-action-cluster form { display: inline-flex; margin: 0; }
        .admin-actions-cell { width: 252px; }
        .admin-icon-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 36px;
            width: 36px;
            height: 36px;
            padding: 0;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: .88rem;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .16s, border-color .16s, transform .16s;
        }
        .admin-icon-action:hover { transform: translateY(-1px); }
        .admin-icon-action:active { transform: translateY(0); }
        .admin-icon-action.links { color: #4f46e5; background: #eef2ff; }
        .admin-icon-action.links:hover { background: #e0e7ff; border-color: #c7d2fe; }
        .admin-icon-action.analytics { color: #7c3aed; background: #f3e8ff; }
        .admin-icon-action.analytics:hover { background: #ede9fe; border-color: #ddd6fe; }
        .admin-icon-action.edit { color: #047857; background: #ecfdf5; }
        .admin-icon-action.edit:hover { background: #d1fae5; border-color: #a7f3d0; }
        .admin-icon-action.role { color: #a16207; background: #fffbeb; }
        .admin-icon-action.role:hover { background: #fef3c7; border-color: #fde68a; }
        .admin-icon-action.ban { color: #b45309; background: #fff7ed; }
        .admin-icon-action.ban:hover { background: #ffedd5; border-color: #fed7aa; }
        .admin-icon-action.delete { color: #dc2626; background: #fef2f2; }
        .admin-icon-action.delete:hover { background: #fee2e2; border-color: #fecaca; }
        .admin-current-user { color: #71717a; font-size: .74rem; white-space: nowrap; }
        .admin-dashboard-panels { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; align-items: start; }
        .admin-dashboard-panels > * { min-width: 0; }
        .admin-section-heading { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; }
        .admin-section-heading h2 { font-size: 1.15rem; font-weight: 800; }
        .admin-section-heading p { font-size: .82rem; color: #71717a; margin-top: 4px; }
        .admin-search { flex-wrap: wrap; align-items: center; }
        .admin-search input { min-width: min(260px, 100%); flex: 1 1 220px; }
        .admin-mobile-menu { display: none; background: none; border: 0; font-size: 1.2rem; cursor: pointer; color: #6b7280; margin-right: 10px; }
        .admin-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f5f3ff;
            color: #5b21b6;
            border: 1px solid #ddd6fe;
            border-radius: 999px;
            padding: 5px 10px;
            font-size: .74rem;
            font-weight: 800;
        }
        .sort-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: inherit;
            text-decoration: none;
        }
        .sort-link:hover { color: #4F46E5; }
        .admin-user-cell { display: flex; align-items: center; gap: 12px; min-width: 210px; }
        .admin-avatar {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: linear-gradient(135deg,#4F46E5,#9333ea);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 900;
            box-shadow: 0 10px 24px rgba(79,70,229,0.22);
            flex: 0 0 auto;
        }
        .admin-user-name { font-weight: 800; color: #18181b; }
        .admin-user-meta, .admin-muted { color: #71717a; font-size: .8rem; }
        .admin-email-cell { display:flex; align-items:center; gap:9px; }
        .admin-email-cell > span:last-child { overflow-wrap:anywhere; min-width:0; }
        .admin-verification-icon { display:inline-grid; place-items:center; width:28px; height:28px; border-radius:9px; flex-shrink:0; }
        .admin-verification-icon.verified { background:#e6f7ef; color:#087a50; }
        .admin-verification-icon.unverified { background:#fff0ed; color:#b63e2d; }
        .admin-verification-icon:focus-visible { outline:2px solid #7353cd; outline-offset:2px; }
        @media(min-width:901px) { .admin-filter-grid.admin-users-filters { grid-template-columns:minmax(0,1.5fr) minmax(0,1fr) minmax(0,1fr) auto; } }
        .metric-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 42px;
            border-radius: 999px;
            padding: 5px 10px;
            font-weight: 900;
            font-size: .8rem;
        }
        .metric-pill.purple { color: #4F46E5; background: rgba(79,70,229,0.10); }
        .metric-pill.green { color: #059669; background: rgba(5,150,105,0.10); }
        .admin-empty-state {
            min-height: 180px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #71717a;
        }
        .admin-empty-state i { font-size: 2rem; color: #c4b5fd; }
        .admin-role-panel {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin: 18px 0;
        }
        .admin-check-row {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            border: 1px solid #e8eaf0;
            border-radius: 16px;
            padding: 16px;
            background: #fafbff;
        }
        .admin-check-row input { margin-top: 3px; accent-color: #6d28d9; }
        .admin-check-row strong { display: block; color: #18181b; }
        .admin-check-row small, .admin-help { display: block; margin-top: 4px; color: #71717a; font-size: .78rem; line-height: 1.45; }
        .admin-field-error { color: #dc2626; display: block; margin-top: 5px; font-size: .78rem; }
        .admin-note {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            border-radius: 14px;
            padding: 12px 14px;
            margin-bottom: 18px;
            font-size: .86rem;
            font-weight: 600;
        }

        .admin-sidebar-backdrop { display: none; }
        .admin-sidebar-close { display: none; }
        .sidebar-brand-icon { color: #fff; }
        .admin-skip-link { position:fixed; left:16px; top:-100px; z-index:1100; background:#fff; padding:12px; border-radius:8px; }
        .admin-skip-link:focus { top:12px; }
        .admin-section-heading > .admin-filter-actions { flex: 0 1 660px; min-width: 0; }
        .admin-search { flex: 1 1 350px; flex-wrap: nowrap; min-width: 0; }
        .admin-search input:not([type="hidden"]) { min-width: 0; width: auto; flex: 1 1 180px; height: 42px; }
        .admin-search button { flex-shrink: 0; height: 42px; white-space: nowrap; }
        .admin-page-hero .btn-admin { background: #ede6ff; color: #462579; min-height: 42px; }
        .admin-page-hero .btn-admin:hover { background: #fff; color: #341660; }
        .admin-mobile-menu { min-width: 40px; min-height: 40px; align-items: center; justify-content: center; margin-right: 0; }
        .admin-topbar-heading { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .admin-topbar-heading > div, .sidebar-user > div:last-child { min-width: 0; }
        .sidebar-avatar, .sidebar-brand-icon { flex-shrink: 0; }
        .sidebar-username, .user-info-name, .user-info-email { overflow-wrap: anywhere; }
        .stat-label, .admin-table-sub, .admin-table th, .user-info-email { color: #626b7d; }
        .admin-table-responsive:focus-visible, a:focus-visible, button:focus-visible, summary:focus-visible {
            outline: 3px solid #8b5cf6; outline-offset: 3px;
        }
        .admin-filter-grid > *, .admin-form-grid > * { min-width: 0; }
        .admin-filter-actions .btn-admin, .admin-form-actions .btn-admin { min-height: 42px; justify-content: center; }
        @media (min-width: 769px) and (max-width: 1100px) {
            .admin-filter-grid { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); }
            .admin-filter-actions { grid-column: 1 / -1; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }

        /* ── Mobile ── */
        @media (max-width: 1200px) {
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .admin-dashboard-panels { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.open { transform: translateX(0); }
            .admin-sidebar-close { display: inline-flex; align-items:center; justify-content:center; position:absolute; right:10px; top:10px; width:32px; height:32px; border:0; border-radius:8px; background:#ffffff1f; color:white; cursor:pointer; }
            .admin-sidebar:not(.open) { visibility: hidden; }
            .admin-sidebar-backdrop.open { display: block; position: fixed; inset: 0; z-index: 90; border: 0; background: #0f0f1a99; }
            body.admin-nav-open { overflow: hidden; }
            .admin-main { margin-left: 0; }
            .admin-topbar { padding: 14px 16px; }
            .admin-content { padding: 16px; }
            .admin-mobile-menu { display: inline-flex; }
            .admin-table { font-size: 0.8rem; }
            .admin-table th, .admin-table td { padding: 8px 12px; }
            .user-info-stats { width: 100%; margin-left: 0; padding-top: 12px; border-top: 1px solid #e8eaf0; }
            .admin-page-hero { flex-direction: column; align-items: flex-start; }
            .admin-metric-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .admin-filter-grid, .admin-form-grid.two, .admin-role-panel { grid-template-columns: 1fr; }
        }
        @media (max-width: 460px) {
            .stats-grid { grid-template-columns: 1fr; }
            .admin-metric-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .admin-mini-stat { padding: 12px; }
            .topbar-title { font-size: 1rem; }
            .topbar-breadcrumb { display: none; }
            .btn-back-site { padding: 8px 10px; font-size: .76rem; }
        }

    </style>
    @yield('styles')
    <link rel="stylesheet" href="{{ asset('css/verification-reminder.css') }}?v=20261003-1">
</head>
<body>
<a class="admin-skip-link" href="#admin-content">Skip to content</a>
<button type="button" class="admin-sidebar-backdrop" id="adminNavBackdrop" aria-label="Close admin navigation" tabindex="-1"></button>

<!-- Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <button type="button" class="admin-sidebar-close" id="adminNavClose" aria-label="Close admin navigation"><i class="fas fa-xmark" aria-hidden="true"></i></button>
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
        <a href="{{ route('admin.growth') }}" class="sidebar-link {{ request()->routeIs('admin.growth') ? 'active' : '' }}"><i class="fas fa-arrow-trend-up" aria-hidden="true"></i> Website Growth</a>
        @if(config('account_security.audit_enabled') || config('account_security.link_audit_enabled', true))
        <a href="{{ route('admin.security-events') }}" class="sidebar-link {{ request()->routeIs('admin.security-events') ? 'active' : '' }}"><i class="fas fa-shield-halved" aria-hidden="true"></i> Security records</a>
        @endif
        <a href="{{ route('admin.deleted-records') }}" class="sidebar-link {{ request()->routeIs('admin.deleted-records*') ? 'active' : '' }}"><i class="fas fa-trash" aria-hidden="true"></i> Deleted records</a>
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
        <div class="admin-topbar-heading">
            <button type="button" class="admin-mobile-menu" id="mobileMenuBtn" aria-label="Open admin navigation" aria-controls="adminSidebar" aria-expanded="false">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </button>
            <div>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            <div class="topbar-breadcrumb">@yield('breadcrumb', 'Admin / Dashboard')</div>
            </div>
        </div>
        <div class="topbar-actions">
            <a href="{{ route('home') }}" class="btn-back-site">
                <i class="fas fa-external-link-alt"></i> View Site
            </a>
        </div>
    </header>

    <main class="admin-content" id="admin-content" tabindex="-1">
        @include('partials.verification-reminder')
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

<script src="{{ asset('js/admin-navigation.js') }}?v=20260928-1" defer></script>
<script src="{{ asset('js/table-controls.js') }}?v=20261001-4" defer></script>
@yield('scripts')
@include('partials.session-idle')
</body>
</html>
