<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>!function(){var t=localStorage.getItem('ql_theme')||'dark';'light'===t&&document.documentElement.setAttribute('data-theme','light')}();</script>
    <title>@yield('title', 'QuickLend') — QuickLend</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            /* ── FLUID Palette ── */
            --bg-base:     #171a27;   /* page background — deep navy */
            --bg-surface:  #1c1f30;   /* sidebar / topbar */
            --bg-card:     #21253a;   /* cards */
            --bg-card2:    #252940;   /* slightly lighter card */
            --bg-hover:    #2a2f48;   /* hover state */
            --bg-input:    #1a1d2c;   /* form inputs */

            --border:      rgba(255,255,255,0.06);
            --border-md:   rgba(255,255,255,0.1);
            --border-hover:rgba(255,255,255,0.16);

            --text-1: #f0f2f8;        /* primary text */
            --text-2: #8d93ad;        /* secondary text */
            --text-3: #555c78;        /* muted / labels */

            /* Gradient — FLUID warm peach → rose */
            --grad: linear-gradient(90deg, #f5c5a0 0%, #d96b95 100%);
            --grad-v: linear-gradient(135deg, #f5c5a0 0%, #d96b95 100%);

            /* Status colours */
            --green:  #3ecf8e;
            --red:    #e05c5c;
            --yellow: #f0c040;
            --blue:   #5a9cf5;
            --purple: #9b7ef8;

            --radius:    14px;
            --radius-sm: 9px;
            --radius-xs: 6px;

            --bg-thead:     rgba(255,255,255,0.025);
            --bg-row-hover: rgba(255,255,255,0.025);
        }

        /* ─── LIGHT MODE ─── */
        [data-theme="light"] {
            --bg-base:      #f2f3f8;
            --bg-surface:   #ffffff;
            --bg-card:      #ffffff;
            --bg-card2:     #f7f8fc;
            --bg-hover:     #eef0f7;
            --bg-input:     #f2f3f8;
            --border:       rgba(0,0,0,0.07);
            --border-md:    rgba(0,0,0,0.10);
            --border-hover: rgba(0,0,0,0.18);
            --text-1: #1a1d2e;
            --text-2: #4e546e;
            --text-3: #9198b4;
            --bg-thead:     rgba(0,0,0,0.03);
            --bg-row-hover: rgba(0,0,0,0.025);
        }

        [data-theme="light"] .stat-icon-wrap {
            background: rgba(0,0,0,0.05);
            border-color: rgba(0,0,0,0.09);
        }

        [data-theme="light"] .stat-card::after {
            background:
                radial-gradient(ellipse at 80% 20%, rgba(0,0,0,0.012) 0%, transparent 60%),
                radial-gradient(ellipse at 20% 80%, rgba(0,0,0,0.008) 0%, transparent 50%);
        }

        [data-theme="light"] .feature-card::before {
            background:
                radial-gradient(ellipse at 90% 10%, rgba(0,0,0,0.015) 0%, transparent 50%),
                radial-gradient(ellipse at 10% 90%, rgba(0,0,0,0.01) 0%, transparent 50%),
                linear-gradient(135deg, rgba(255,255,255,0.7) 0%, rgba(247,248,252,0.95) 100%);
        }

        [data-theme="light"] .feature-card .arrow-btn {
            background: rgba(255,255,255,0.9);
            border-color: rgba(0,0,0,0.12);
            color: var(--text-2);
        }

        [data-theme="light"] .feature-card:hover .arrow-btn {
            background: rgba(245,197,160,0.2);
        }

        [data-theme="light"] select option {
            background: #ffffff;
            color: #1a1d2e;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-base);
            color: var(--text-1);
            min-height: 100vh;
            display: flex;
            font-size: 14px;
        }

        /* ─────────────────────────────────────────
           SIDEBAR
        ───────────────────────────────────────── */
        .sidebar {
            width: 228px;
            min-height: 100vh;
            background: var(--bg-surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 20px 18px;
            border-bottom: 1px solid var(--border);
        }

        .logo-icon {
            width: 34px; height: 34px;
            border-radius: 9px;
            background: var(--grad-v);
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; font-weight: 800; color: #fff;
            flex-shrink: 0;
        }

        .logo-text { font-size: 16px; font-weight: 700; color: var(--text-1); letter-spacing: -0.3px; }
        .logo-sub  { font-size: 10px; color: var(--text-3); letter-spacing: 0.8px; text-transform: uppercase; margin-top: 1px; }

        .sidebar-nav { flex: 1; padding: 14px 10px; }

        .nav-label {
            font-size: 10px;
            font-weight: 600;
            color: var(--text-3);
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 10px 10px 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: var(--radius-sm);
            color: var(--text-2);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.15s;
            margin-bottom: 1px;
        }

        .nav-link:hover { background: var(--bg-hover); color: var(--text-1); }

        .nav-link.active {
            background: rgba(245, 197, 160, 0.1);
            color: #f5c5a0;
        }

        .nav-link .nav-icon {
            width: 20px; height: 20px;
            display: flex; align-items: center; justify-content: center;
            opacity: 0.8;
            font-style: normal;
            font-size: 15px;
        }

        .sidebar-footer {
            padding: 12px 10px;
            border-top: 1px solid var(--border);
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: var(--radius-sm);
            background: var(--bg-card);
            border: 1px solid var(--border);
            margin-bottom: 6px;
        }

        .user-avatar {
            width: 30px; height: 30px;
            border-radius: 50%;
            background: var(--grad-v);
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; color: #fff;
            flex-shrink: 0;
        }

        .user-name { font-size: 13px; font-weight: 600; color: var(--text-1); }
        .user-role { font-size: 11px; color: var(--text-3); }

        .logout-btn {
            display: flex; align-items: center; gap: 8px;
            width: 100%; padding: 9px 12px;
            border-radius: var(--radius-sm);
            color: var(--text-2);
            background: none; border: none;
            font-family: 'Inter', sans-serif;
            font-size: 13px; font-weight: 500;
            cursor: pointer;
            transition: all 0.15s;
        }
        .logout-btn:hover { background: rgba(224,92,92,0.1); color: var(--red); }

        /* ─────────────────────────────────────────
           MAIN
        ───────────────────────────────────────── */
        .main-wrap {
            margin-left: 228px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            height: 58px;
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            position: sticky; top: 0; z-index: 50;
        }

        .topbar-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-1);
        }

        .topbar-right { display: flex; align-items: center; gap: 10px; }

        .content { padding: 24px; flex: 1; }

        /* ─────────────────────────────────────────
           BUTTONS — matching FLUID exactly
        ───────────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all 0.18s;
            white-space: nowrap;
        }

        /* Primary — FLUID peach-to-rose gradient */
        .btn-primary {
            background: var(--grad);
            color: #fff;
            box-shadow: 0 2px 12px rgba(217,107,149,0.3);
        }
        .btn-primary:hover {
            box-shadow: 0 4px 20px rgba(217,107,149,0.45);
            transform: translateY(-1px);
            filter: brightness(1.05);
        }

        /* Ghost — FLUID inactive tab style */
        .btn-ghost {
            background: transparent;
            color: var(--text-2);
            border: 1px solid var(--border-md);
        }
        .btn-ghost:hover {
            background: var(--bg-hover);
            color: var(--text-1);
            border-color: var(--border-hover);
        }

        /* Secondary — slightly filled */
        .btn-secondary {
            background: var(--bg-card2);
            color: var(--text-2);
            border: 1px solid var(--border-md);
        }
        .btn-secondary:hover {
            background: var(--bg-hover);
            color: var(--text-1);
            border-color: var(--border-hover);
        }

        .btn-danger {
            background: rgba(224,92,92,0.12);
            color: var(--red);
            border: 1px solid rgba(224,92,92,0.25);
        }
        .btn-danger:hover { background: rgba(224,92,92,0.22); }

        .btn-success {
            background: rgba(62,207,142,0.12);
            color: var(--green);
            border: 1px solid rgba(62,207,142,0.25);
        }
        .btn-success:hover { background: rgba(62,207,142,0.22); }

        .btn-sm { padding: 5px 12px; font-size: 12px; border-radius: var(--radius-xs); }

        /* ─────────────────────────────────────────
           FLUID-STYLE TAB BUTTONS
        ───────────────────────────────────────── */
        .tab-bar {
            display: flex;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 4px;
            gap: 2px;
            margin-bottom: 20px;
        }

        .tab-btn {
            flex: 1;
            padding: 10px;
            border-radius: var(--radius-sm);
            border: none;
            background: transparent;
            color: var(--text-2);
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.18s;
            text-align: center;
            text-decoration: none;
            display: flex; align-items: center; justify-content: center;
        }

        .tab-btn:hover { color: var(--text-1); background: var(--bg-hover); }

        .tab-btn.active {
            background: var(--grad);
            color: #fff;
            font-weight: 600;
            box-shadow: 0 2px 10px rgba(217,107,149,0.3);
        }

        /* ─────────────────────────────────────────
           CARDS
        ───────────────────────────────────────── */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .card-title { font-size: 14px; font-weight: 600; color: var(--text-1); }

        /* ─────────────────────────────────────────
           FLUID-STYLE STAT CARDS (top 4)
        ───────────────────────────────────────── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Subtle stone/marble texture overlay */
        .stat-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at 80% 20%, rgba(255,255,255,0.03) 0%, transparent 60%),
                radial-gradient(ellipse at 20% 80%, rgba(255,255,255,0.02) 0%, transparent 50%);
            pointer-events: none;
        }

        .stat-icon-wrap {
            position: absolute;
            top: 16px; right: 16px;
            width: 36px; height: 36px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        }

        .stat-label {
            font-size: 11px;
            color: var(--text-3);
            font-weight: 500;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .stat-value {
            font-size: 26px;
            font-weight: 700;
            color: var(--text-1);
            letter-spacing: -0.5px;
            line-height: 1;
        }

        .stat-sub {
            font-size: 11px;
            color: var(--text-3);
            margin-top: 6px;
        }

        /* ─────────────────────────────────────────
           FLUID-STYLE FEATURE CARDS (with arrow)
        ───────────────────────────────────────── */
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .feature-card {
            background: var(--bg-card2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px 20px 20px;
            position: relative;
            overflow: hidden;
            min-height: 130px;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            transition: border-color 0.2s, transform 0.2s;
            cursor: pointer;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at 90% 10%, rgba(255,255,255,0.04) 0%, transparent 50%),
                radial-gradient(ellipse at 10% 90%, rgba(255,255,255,0.025) 0%, transparent 50%),
                linear-gradient(135deg, rgba(30,35,60,0.5) 0%, rgba(20,24,42,0.8) 100%);
        }

        .feature-card:hover {
            border-color: rgba(245,197,160,0.25);
            transform: translateY(-2px);
        }

        .feature-card .arrow-btn {
            position: absolute;
            top: 14px; right: 14px;
            width: 32px; height: 32px;
            border-radius: 50%;
            background: rgba(10,12,22,0.7);
            border: 1px solid rgba(255,255,255,0.12);
            display: flex; align-items: center; justify-content: center;
            color: var(--text-1);
            font-size: 14px;
            z-index: 2;
            transition: background 0.2s;
        }

        .feature-card:hover .arrow-btn {
            background: rgba(245,197,160,0.2);
            border-color: rgba(245,197,160,0.4);
        }

        .feature-card .f-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-1);
            position: relative;
            z-index: 2;
            margin-bottom: 4px;
        }

        .feature-card .f-desc {
            font-size: 11px;
            color: var(--text-3);
            position: relative;
            z-index: 2;
            line-height: 1.4;
        }

        /* ─────────────────────────────────────────
           TABLE
        ───────────────────────────────────────── */
        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; }

        thead th {
            background: var(--bg-thead);
            color: var(--text-3);
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            padding: 11px 14px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.12s;
        }

        tbody tr:hover { background: var(--bg-row-hover); }
        tbody tr:last-child { border-bottom: none; }

        tbody td {
            padding: 13px 14px;
            font-size: 13px;
            color: var(--text-1);
            vertical-align: middle;
        }

        /* ─────────────────────────────────────────
           BADGES
        ───────────────────────────────────────── */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .badge-green  { background: rgba(62,207,142,0.12);  color: var(--green);  }
        .badge-red    { background: rgba(224,92,92,0.12);   color: var(--red);    }
        .badge-yellow { background: rgba(240,192,64,0.12);  color: var(--yellow); }
        .badge-blue   { background: rgba(90,156,245,0.12);  color: var(--blue);   }
        .badge-purple { background: rgba(155,126,248,0.12); color: var(--purple); }
        .badge-gray   { background: rgba(141,147,173,0.12); color: var(--text-2); }

        /* ─────────────────────────────────────────
           FORMS
        ───────────────────────────────────────── */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .form-full { grid-column: 1 / -1; }

        .form-group { display: flex; flex-direction: column; gap: 7px; }

        label {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-3);
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        input, select, textarea {
            background: var(--bg-input);
            border: 1px solid var(--border-md);
            border-radius: var(--radius-sm);
            color: var(--text-1);
            font-size: 13.5px;
            font-family: 'Inter', sans-serif;
            padding: 10px 14px;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
            width: 100%;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #d96b95;
            box-shadow: 0 0 0 3px rgba(217,107,149,0.12);
        }

        input::placeholder, textarea::placeholder { color: var(--text-3); }
        select option { background: var(--bg-surface); }
        textarea { resize: vertical; min-height: 80px; }

        .form-error { font-size: 11.5px; color: var(--red); }

        /* ─────────────────────────────────────────
           ALERTS
        ───────────────────────────────────────── */
        .alert {
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 18px;
            display: flex; align-items: flex-start; gap: 8px;
        }

        .alert-success { background: rgba(62,207,142,0.08);  color: var(--green);  border: 1px solid rgba(62,207,142,0.2);  }
        .alert-error   { background: rgba(224,92,92,0.08);   color: var(--red);    border: 1px solid rgba(224,92,92,0.2);   }
        .alert-warning { background: rgba(240,192,64,0.08);  color: var(--yellow); border: 1px solid rgba(240,192,64,0.2); }

        /* ─────────────────────────────────────────
           SEARCH BAR
        ───────────────────────────────────────── */
        .search-bar {
            display: flex; gap: 8px;
            margin-bottom: 18px;
            flex-wrap: wrap; align-items: center;
        }

        .search-wrap { position: relative; flex: 1; min-width: 200px; }
        .search-wrap input { padding-left: 36px; }
        .search-icon {
            position: absolute; left: 12px; top: 50%;
            transform: translateY(-50%);
            color: var(--text-3); font-size: 14px; pointer-events: none;
        }

        /* ─────────────────────────────────────────
           PAGINATION
        ───────────────────────────────────────── */
        .pagination {
            display: flex; gap: 4px;
            margin-top: 18px; justify-content: center;
            flex-wrap: wrap;
        }

        .pagination a, .pagination span {
            padding: 6px 12px;
            border-radius: var(--radius-xs);
            font-size: 12.5px;
            color: var(--text-2);
            background: var(--bg-card2);
            border: 1px solid var(--border-md);
            text-decoration: none;
            transition: all 0.15s;
        }

        .pagination .active span,
        .pagination a:hover {
            background: var(--grad);
            color: #fff;
            border-color: transparent;
        }

        /* ─────────────────────────────────────────
           MISC UTILITIES
        ───────────────────────────────────────── */
        .breadcrumb {
            display: flex; align-items: center; gap: 6px;
            font-size: 12.5px; color: var(--text-3);
            margin-bottom: 18px;
        }
        .breadcrumb a { color: var(--text-2); text-decoration: none; transition: color 0.15s; }
        .breadcrumb a:hover { color: #f5c5a0; }

        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        .detail-item label {
            font-size: 10.5px; color: var(--text-3);
            text-transform: uppercase; letter-spacing: 0.6px;
            margin-bottom: 4px; display: block;
        }

        .detail-item .value { font-size: 14px; color: var(--text-1); font-weight: 500; }

        .progress-bar {
            height: 5px; background: var(--border-md);
            border-radius: 3px; overflow: hidden; margin-top: 6px;
        }
        .progress-fill { height: 100%; border-radius: 3px; background: var(--grad); }

        .action-buttons { display: flex; gap: 5px; flex-wrap: wrap; }

        .empty-state {
            text-align: center; padding: 48px;
            color: var(--text-3); font-size: 13px;
        }
        .empty-state .ei { font-size: 36px; margin-bottom: 10px; opacity: 0.5; }

        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .flex-between { display: flex; justify-content: space-between; align-items: center; }
        .gap-10 { display: flex; gap: 10px; }
        .mt-4 { margin-top: 16px; }
        .mb-4 { margin-bottom: 16px; }

        /* ─────────────────────────────────────────
           RATIO BAR (FLUID style)
        ───────────────────────────────────────── */
        .ratio-bar-wrap {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 14px 20px;
            margin-bottom: 14px;
        }
        .ratio-track {
            height: 4px; background: var(--border-md);
            border-radius: 2px; overflow: hidden; margin: 8px 0;
        }
        .ratio-fill { height: 100%; background: var(--grad); border-radius: 2px; }
    </style>
</head>
<body>

<!-- ── Sidebar ── -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">Q</div>
        <div>
            <div class="logo-text">QuickLend</div>
            <div class="logo-sub">Lending System</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Overview</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="nav-icon">⊞</i> Dashboard
        </a>

        <div class="nav-label">Manage</div>
        <a href="{{ route('borrowers.index') }}" class="nav-link {{ request()->routeIs('borrowers.*') ? 'active' : '' }}">
            <i class="nav-icon">◉</i> Borrowers
        </a>
        <a href="{{ route('loans.index') }}" class="nav-link {{ request()->routeIs('loans.*') ? 'active' : '' }}">
            <i class="nav-icon">◈</i> Loans
        </a>
        <a href="{{ route('payments.index') }}" class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
            <i class="nav-icon">◎</i> Payments
        </a>

        <div class="nav-label">Settings</div>
        <a href="{{ route('loan-types.index') }}" class="nav-link {{ request()->routeIs('loan-types.*') ? 'active' : '' }}">
            <i class="nav-icon">◧</i> Loan Types
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
        <button type="button" class="logout-btn" onclick="document.getElementById('signoutModal').style.display='flex'">
            <span style="font-size:15px">⎋</span> Sign Out
        </button>
    </div>
</aside>

<!-- Sign Out Confirmation Modal -->
<div id="signoutModal" style="display:none;position:fixed;inset:0;z-index:9999;align-items:center;justify-content:center;background:rgba(0,0,0,0.55);backdrop-filter:blur(4px)">
    <div style="background:var(--bg-card);border:1px solid var(--border-md);border-radius:16px;padding:32px 28px;width:100%;max-width:360px;text-align:center;box-shadow:0 24px 60px rgba(0,0,0,0.5)">
        <div style="width:52px;height:52px;border-radius:50%;background:rgba(224,92,92,0.12);display:flex;align-items:center;justify-content:center;margin:0 auto 18px">
            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#e05c5c" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        </div>
        <div style="font-size:17px;font-weight:700;color:var(--text-1);margin-bottom:8px">Sign out?</div>
        <div style="font-size:13.5px;color:var(--text-2);margin-bottom:24px">You will be returned to the login screen.</div>
        <div style="display:flex;gap:10px;justify-content:center">
            <button onclick="document.getElementById('signoutModal').style.display='none'" class="btn btn-ghost" style="flex:1">Cancel</button>
            <form method="POST" action="{{ route('logout') }}" style="flex:1">
                @csrf
                <button type="submit" class="btn btn-danger" style="width:100%">Sign Out</button>
            </form>
        </div>
    </div>
</div>

<!-- ── Main ── -->
<div class="main-wrap">
    <header class="topbar">
        <div class="topbar-title">@yield('title', 'Dashboard')</div>
        <div class="topbar-right">
            @yield('topbar-actions')
            <button id="themeToggle" onclick="toggleTheme()" class="btn btn-ghost btn-sm" style="padding:6px 10px;gap:0" title="Switch to Light Mode">
                <svg class="ti-sun" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="4.5"/>
                    <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
                </svg>
                <svg class="ti-moon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:none">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                </svg>
            </button>
        </div>
    </header>

    <main class="content">
        @if (session('success'))
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">✕ {{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error">
                <div>@foreach ($errors->all() as $e)<div>✕ {{ $e }}</div>@endforeach</div>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<!-- Global Delete Confirmation Modal -->
<div id="deleteModal" style="display:none;position:fixed;inset:0;z-index:9999;align-items:center;justify-content:center;background:rgba(0,0,0,0.6);backdrop-filter:blur(5px)">
    <div style="background:var(--bg-card);border:1px solid rgba(224,92,92,0.25);border-radius:18px;padding:36px 32px;width:100%;max-width:390px;text-align:center;box-shadow:0 30px 70px rgba(0,0,0,0.55);animation:dmIn .18s ease">
        <div style="width:56px;height:56px;border-radius:50%;background:rgba(224,92,92,0.1);border:1px solid rgba(224,92,92,0.22);display:flex;align-items:center;justify-content:center;margin:0 auto 20px">
            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#e05c5c" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </div>
        <div id="dmTitle" style="font-size:18px;font-weight:700;color:var(--text-1);margin-bottom:10px">Confirm Action</div>
        <div id="dmMsg" style="font-size:13.5px;color:var(--text-2);margin-bottom:28px;line-height:1.6">This action cannot be undone.</div>
        <div style="display:flex;gap:10px">
            <button onclick="closeDM()" class="btn btn-ghost" style="flex:1;justify-content:center">Cancel</button>
            <button id="dmConfirm" onclick="confirmDM()" class="btn btn-danger" style="flex:1;justify-content:center">Delete</button>
        </div>
    </div>
</div>

<style>
@keyframes dmIn {
    from { opacity:0; transform:scale(.94) translateY(8px); }
    to   { opacity:1; transform:scale(1)   translateY(0);   }
}
</style>

<script>
let _dmFormId = null;

function openDM(formId, title, message, btnLabel) {
    _dmFormId = formId;
    document.getElementById('dmTitle').textContent   = title;
    document.getElementById('dmMsg').textContent     = message;
    document.getElementById('dmConfirm').textContent = btnLabel || 'Delete';
    document.getElementById('deleteModal').style.display = 'flex';
}

function closeDM() {
    document.getElementById('deleteModal').style.display = 'none';
    _dmFormId = null;
}

function confirmDM() {
    if (_dmFormId) document.getElementById(_dmFormId).submit();
}

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDM();
});

function toggleTheme() {
    var html = document.documentElement;
    var next = html.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
    if (next === 'light') {
        html.setAttribute('data-theme', 'light');
    } else {
        html.removeAttribute('data-theme');
    }
    localStorage.setItem('ql_theme', next);
    _applyThemeIcon(next);
}

function _applyThemeIcon(t) {
    var btn = document.getElementById('themeToggle');
    if (!btn) return;
    var isLight = t === 'light';
    btn.querySelector('.ti-sun').style.display  = isLight ? 'none' : '';
    btn.querySelector('.ti-moon').style.display = isLight ? '' : 'none';
    btn.title = isLight ? 'Switch to Dark Mode' : 'Switch to Light Mode';
}

document.addEventListener('DOMContentLoaded', function() {
    _applyThemeIcon(localStorage.getItem('ql_theme') || 'dark');
});
</script>

</body>
</html>
