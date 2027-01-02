<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SIMAK-Lite</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet" />

    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --primary-soft: #eef2ff;
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --bg-body: #f1f5f9;
            --bg-card: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --radius: 14px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; }
        body { background-color: var(--bg-body); color: var(--text-main); min-height: 100vh; display: flex; }
        .app-wrapper { display: flex; width: 100%; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 270px; background: var(--sidebar-bg); color: #cbd5e1;
            padding: 24px 16px; display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0; bottom: 0; z-index: 120;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            transition: transform 0.25s ease;
        }
        .sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); z-index: 110; }
        .sidebar-brand {
            display: flex; align-items: center; gap: 12px;
            padding: 4px 12px 24px 12px; margin-bottom: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08); text-decoration: none;
        }
        .brand-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: linear-gradient(135deg, #6366f1 0%, #3b82f6 100%);
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 20px; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.4);
        }
        .brand-text h2 { color: #fff; font-size: 18px; font-weight: 800; letter-spacing: -0.5px; line-height: 1.2; }
        .brand-text span { color: #94a3b8; font-size: 11px; font-weight: 500; }
        .sidebar-menu-title { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b; letter-spacing: 1px; margin: 14px 0 8px 12px; }
        .sidebar a.nav-link {
            display: flex; align-items: center; gap: 12px; padding: 11px 14px;
            color: #94a3b8; text-decoration: none; border-radius: 10px; margin-bottom: 4px;
            font-weight: 500; font-size: 14px; transition: all 0.2s ease;
        }
        .sidebar a.nav-link i { font-size: 18px; }
        .sidebar a.nav-link:hover { background-color: var(--sidebar-hover); color: #f8fafc; transform: translateX(3px); }
        .sidebar a.nav-link.active {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            color: #fff; font-weight: 600; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.35);
        }
        .sidebar-footer {
            margin-top: auto; padding: 14px; background: rgba(255, 255, 255, 0.04);
            border-radius: 12px; border: 1px solid rgba(255, 255, 255, 0.06);
            font-size: 12px; color: #94a3b8;
        }
        .sidebar-footer strong { color: #e2e8f0; display: block; margin-bottom: 2px; }

        /* Main Panel */
        .main-panel { flex: 1; margin-left: 270px; display: flex; flex-direction: column; min-height: 100vh; min-width: 0; }
        .navbar {
            position: sticky; top: 0; z-index: 50;
            background: rgba(255, 255, 255, 0.88); backdrop-filter: blur(12px);
            padding: 14px 32px; border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
        }
        .navbar-left { display: flex; align-items: center; gap: 10px; font-size: 14px; color: var(--text-muted); font-weight: 500; }
        .mobile-menu-btn {
            display: none; background: #f8fafc; border: 1px solid var(--border);
            border-radius: 10px; padding: 8px 10px; cursor: pointer; font-size: 18px; color: var(--text-main);
        }
        .badge-semester {
            background: var(--primary-soft); color: var(--primary);
            padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 700;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .navbar-right { display: flex; align-items: center; gap: 10px; }
        .user-pill { display: flex; align-items: center; gap: 10px; padding: 5px 12px 5px 6px; background: #f8fafc; border: 1px solid var(--border); border-radius: 999px; }
        .user-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #06b6d4); color: white;
            display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 12px;
        }
        .user-info { line-height: 1.2; }
        .user-info strong { display: block; font-size: 13px; color: var(--text-main); }
        .user-info span { font-size: 11px; color: var(--text-muted); }

        .content { flex: 1; padding: 28px 32px; max-width: 1320px; width: 100%; margin: 0 auto; }
        .page-header { margin-bottom: 22px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; }
        .page-title { font-size: 25px; font-weight: 800; color: var(--text-main); letter-spacing: -0.6px; }
        .page-subtitle { font-size: 14px; color: var(--text-muted); margin-top: 4px; }

        /* Hero */
        .hero-banner {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 45%, #2563eb 100%);
            border-radius: 18px; padding: 28px 32px; color: white;
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px;
            margin-bottom: 26px; position: relative; overflow: hidden;
            box-shadow: 0 12px 28px rgba(49, 46, 129, 0.22);
        }
        .hero-text h1 { font-size: 24px; font-weight: 800; letter-spacing: -0.5px; margin-bottom: 6px; }
        .hero-text p { color: #c7d2fe; font-size: 14px; max-width: 540px; line-height: 1.5; }
        .hero-actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn-hero-light {
            background: #fff; color: #312e81; padding: 10px 16px; border-radius: 10px;
            font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-hero-glass {
            background: rgba(255, 255, 255, 0.14); color: #fff; border: 1px solid rgba(255, 255, 255, 0.25);
            padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600;
            text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
        }

        /* Cards */
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 20px; margin-bottom: 24px; }
        .card {
            background: var(--bg-card); padding: 22px; border-radius: var(--radius);
            border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .stat-card-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; }
        .stat-icon { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; }
        .stat-icon.indigo { background: #eef2ff; color: #4f46e5; }
        .stat-icon.emerald { background: #ecfdf5; color: #059669; }
        .stat-icon.amber { background: #fffbeb; color: #d97706; }
        .stat-icon.sky { background: #f0f9ff; color: #0284c7; }
        .card h3 { font-size: 13px; font-weight: 600; color: var(--text-muted); margin-bottom: 4px; }
        .card h2 { font-size: 30px; font-weight: 800; color: var(--text-main); letter-spacing: -1px; }
        .stat-footer {
            margin-top: 12px; padding-top: 10px; border-top: 1px solid #f1f5f9;
            font-size: 12px; color: var(--text-muted); display: flex; align-items: center; justify-content: space-between;
        }
        .stat-footer a { color: var(--primary); font-weight: 600; text-decoration: none; }

        /* Table */
        .table-container {
            background: var(--bg-card); border-radius: var(--radius);
            border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th {
            background-color: #f8fafc; padding: 13px 18px; font-size: 11px; font-weight: 700;
            color: #475569; text-transform: uppercase; letter-spacing: 0.7px; border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        td { padding: 14px 18px; font-size: 14px; color: #334155; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background-color: #f8fafc; }
        .table-state { text-align: center; padding: 34px 16px; color: #475569; font-weight: 500; }
        .text-muted { color: #94a3b8; }

        /* Forms */
        .form-card {
            background: var(--bg-card); padding: 26px; border-radius: var(--radius);
            border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); max-width: 680px;
        }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 6px; }
        input[type="text"], input[type="email"], input[type="password"], input[type="number"], select {
            width: 100%; padding: 10px 13px; border: 1px solid #cbd5e1; border-radius: 10px;
            font-size: 14px; color: var(--text-main); background: #fff; outline: none; transition: all 0.2s;
        }
        input:focus, select:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.12); }

        /* Buttons */
        .btn-primary, .btn-danger, .btn-outline, .btn-soft-indigo, .btn-soft-amber, .btn-soft-red {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            padding: 9px 15px; border-radius: 10px; font-size: 13px; font-weight: 600;
            cursor: pointer; text-decoration: none; border: none; transition: all 0.2s; white-space: nowrap;
        }
        .btn-primary { background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%); color: #fff; box-shadow: 0 4px 10px rgba(79, 70, 229, 0.22); }
        .btn-primary:hover { filter: brightness(1.06); transform: translateY(-1px); }
        .btn-primary:disabled, .btn-outline:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
        .btn-outline { background: #fff; color: #334155; border: 1px solid #cbd5e1; }
        .btn-outline:hover { background: #f8fafc; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-soft-indigo { background: #eef2ff; color: #4f46e5; padding: 6px 10px; font-size: 12px; border-radius: 8px; }
        .btn-soft-amber { background: #fffbeb; color: #d97706; padding: 6px 10px; font-size: 12px; border-radius: 8px; }
        .btn-soft-red { background: #fef2f2; color: #dc2626; padding: 6px 10px; font-size: 12px; border-radius: 8px; }
        .btn-sm { padding: 6px 12px; font-size: 12px; }
        .actions-row { display: flex; gap: 6px; justify-content: center; flex-wrap: wrap; }

        /* Badges */
        .badge { padding: 4px 10px; border-radius: 999px; font-weight: 700; font-size: 12px; display: inline-block; }
        .badge-green { background: #dcfce7; color: #15803d; }
        .badge-red { background: #fee2e2; color: #b91c1c; }
        .badge-indigo { background: #eef2ff; color: #4f46e5; }

        /* Alerts & Errors */
        .alert-box { padding: 14px 16px; border-radius: 12px; margin-bottom: 18px; font-size: 13px; line-height: 1.5; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
        .alert-head { display: flex; align-items: flex-start; gap: 10px; }
        .alert-head i { font-size: 18px; margin-top: 1px; }
        .alert-code { display: inline-block; font-size: 11px; font-weight: 800; background: #fee2e2; color: #991b1b; padding: 2px 8px; border-radius: 999px; margin-bottom: 4px; }
        .alert-msg { font-weight: 600; }
        .alert-list { margin: 8px 0 0 28px; }

        /* Filter Bar & Pagination */
        .filter-bar { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .filter-bar .search-input { flex: 1; min-width: 220px; }
        .filter-bar .filter-select { width: auto; min-width: 150px; }
        .pagination-bar {
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;
            padding: 14px 18px; background: #fff; border: 1px solid var(--border);
            border-top: none; border-radius: 0 0 var(--radius) var(--radius); font-size: 13px; color: var(--text-muted);
        }
        .pagination-btns { display: flex; gap: 8px; }

        /* Spinner & Toast */
        .spinner {
            display: inline-block; width: 15px; height: 15px; border: 2px solid #cbd5e1;
            border-top-color: var(--primary); border-radius: 50%; animation: spin 0.7s linear infinite; vertical-align: middle; margin-right: 6px;
        }
        .spinner-light { border-color: rgba(255,255,255,0.35); border-top-color: #fff; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .toast-wrap { position: fixed; right: 20px; bottom: 20px; z-index: 200; display: flex; flex-direction: column; gap: 10px; }
        .toast-item {
            display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: 12px;
            background: #0f172a; color: #fff; font-size: 13px; font-weight: 600;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.25); transition: all 0.25s ease;
        }
        .toast-success i { color: #34d399; font-size: 18px; }
        .toast-error i { color: #f87171; font-size: 18px; }
        .toast-warning i { color: #fbbf24; font-size: 18px; }

        @media (max-width: 960px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-backdrop.open { display: block; }
            .main-panel { margin-left: 0; }
            .mobile-menu-btn { display: inline-flex; }
            .navbar { padding: 12px 16px; }
            .content { padding: 20px 16px; }
            .user-info { display: none; }
        }
    </style>
</head>
<body>
    <div class="app-wrapper">
        <div class="sidebar-backdrop" id="sidebar-backdrop"></div>
        @include('components.sidebar')

        <div class="main-panel">
            @include('components.navbar')

            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="/js/simak-api.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('mobile-menu-btn');
            const sidebar = document.querySelector('.sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (btn && sidebar && backdrop) {
                const close = () => { sidebar.classList.remove('open'); backdrop.classList.remove('open'); };
                btn.addEventListener('click', () => { sidebar.classList.toggle('open'); backdrop.classList.toggle('open'); });
                backdrop.addEventListener('click', close);
            }

            const logoutBtn = document.getElementById('btn-logout');
            if (logoutBtn) {
                logoutBtn.addEventListener('click', () => SimakApi.logout());
            }

            SimakApi.requireAuth();
        });
    </script>
    @stack('scripts')
</body>
</html>
