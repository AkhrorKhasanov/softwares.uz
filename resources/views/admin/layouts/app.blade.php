<!DOCTYPE html>
<html lang="uz" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — SoftStore</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg-base:    #0a0a0f;
            --bg-card:    #12121a;
            --bg-hover:   #1a1a26;
            --bg-active:  #1e1e30;
            --border:     rgba(255,255,255,0.07);
            --border-glow:rgba(99,102,241,0.4);
            --text-1:     #f0f0ff;
            --text-2:     #9090b0;
            --accent:     #6366f1;
            --accent-dim: rgba(99,102,241,0.15);
            --accent-glow:rgba(99,102,241,0.3);
            --green:      #22c55e;
            --red:        #ef4444;
            --yellow:     #f59e0b;
            --sidebar-w:  260px;
            --header-h:   64px;
        }

        html, body { height: 100%; font-family: 'Inter', sans-serif; background: var(--bg-base); color: var(--text-1); font-size: 14px; }
        a { color: inherit; text-decoration: none; }
        button { cursor: pointer; border: none; background: none; font-family: inherit; }

        .admin-layout { display: flex; height: 100vh; overflow: hidden; }

        .sidebar {
            width: var(--sidebar-w); flex-shrink: 0;
            background: var(--bg-card); border-right: 1px solid var(--border);
            display: flex; flex-direction: column; overflow-y: auto;
        }
        .sidebar-logo { padding: 20px 20px 16px; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 10px; }
        .sidebar-logo .logo-icon {
            width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;
        }
        .sidebar-logo .logo-text { font-weight: 700; font-size: 16px; letter-spacing: -0.3px; }
        .sidebar-logo .logo-text span { color: var(--accent); }

        .sidebar-section { padding: 16px 12px 8px; }
        .sidebar-section-label {
            font-size: 10px; font-weight: 600; letter-spacing: 0.08em;
            text-transform: uppercase; color: var(--text-2); padding: 0 8px; margin-bottom: 6px;
        }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 8px;
            color: var(--text-2); font-weight: 500; transition: all 0.15s; margin-bottom: 2px;
        }
        .nav-item:hover { background: var(--bg-hover); color: var(--text-1); }
        .nav-item.active { background: var(--accent-dim); color: var(--accent); border: 1px solid var(--border-glow); }
        .nav-item .nav-icon { width: 18px; text-align: center; font-size: 16px; flex-shrink: 0; }
        .nav-item .nav-badge { margin-left: auto; background: var(--accent); color: #fff; font-size: 10px; font-weight: 700; padding: 2px 6px; border-radius: 20px; }

        .sidebar-footer { margin-top: auto; padding: 12px; border-top: 1px solid var(--border); }
        .sidebar-footer .user-info { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; transition: background 0.15s; }
        .sidebar-footer .user-info:hover { background: var(--bg-hover); }
        .user-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700; color: #fff; flex-shrink: 0;
        }
        .user-name { font-weight: 600; font-size: 13px; }
        .user-role { font-size: 11px; color: var(--text-2); }

        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .topbar {
            height: var(--header-h); flex-shrink: 0; border-bottom: 1px solid var(--border);
            background: var(--bg-card); display: flex; align-items: center; padding: 0 24px; gap: 16px;
        }
        .topbar-title { font-size: 16px; font-weight: 600; }
        .topbar-spacer { flex: 1; }
        .topbar-search { display: flex; align-items: center; gap: 8px; background: var(--bg-base); border: 1px solid var(--border); border-radius: 8px; padding: 7px 12px; }
        .topbar-search input { background: none; border: none; outline: none; color: var(--text-1); font-size: 13px; width: 200px; }
        .topbar-search input::placeholder { color: var(--text-2); }

        .page-content { flex: 1; overflow-y: auto; padding: 24px; }

        .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
        @media(max-width:1100px) { .stat-grid { grid-template-columns: repeat(2, 1fr); } }
        .stat-card { background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 20px; position: relative; overflow: hidden; }
        .stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: var(--accent-color, var(--accent)); }
        .stat-card .stat-label { font-size: 12px; color: var(--text-2); font-weight: 500; margin-bottom: 8px; }
        .stat-card .stat-value { font-size: 28px; font-weight: 700; letter-spacing: -1px; }
        .stat-card .stat-sub { font-size: 12px; color: var(--text-2); margin-top: 4px; }
        .stat-card .stat-icon { position: absolute; right: 16px; top: 50%; transform: translateY(-50%); font-size: 36px; opacity: 0.15; }
        .stat-green  { --accent-color: var(--green); }
        .stat-blue   { --accent-color: var(--accent); }
        .stat-yellow { --accent-color: var(--yellow); }
        .stat-red    { --accent-color: var(--red); }

        .card { background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; }
        .card-header { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 12px; }
        .card-title { font-weight: 600; font-size: 15px; }
        .card-actions { margin-left: auto; display: flex; gap: 8px; }

        table { width: 100%; border-collapse: collapse; }
        thead th { background: var(--bg-base); padding: 10px 16px; text-align: left; font-size: 11px; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-2); }
        tbody tr { border-bottom: 1px solid var(--border); transition: background 0.1s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--bg-hover); }
        tbody td { padding: 12px 16px; vertical-align: middle; }

        .badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 600; }
        .badge-green  { background: rgba(34,197,94,0.15);  color: #22c55e; }
        .badge-red    { background: rgba(239,68,68,0.15);   color: #ef4444; }
        .badge-blue   { background: rgba(99,102,241,0.15);  color: #818cf8; }
        .badge-yellow { background: rgba(245,158,11,0.15);  color: #f59e0b; }
        .badge-gray   { background: rgba(255,255,255,0.07); color: var(--text-2); }

        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 500; transition: all 0.15s; cursor: pointer; }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-primary:hover { background: #5254cc; }
        .btn-ghost { background: var(--bg-base); border: 1px solid var(--border); color: var(--text-1); }
        .btn-ghost:hover { border-color: var(--border-glow); background: var(--bg-hover); }
        .btn-danger { background: rgba(239,68,68,0.15); color: var(--red); border: 1px solid rgba(239,68,68,0.3); }
        .btn-danger:hover { background: rgba(239,68,68,0.25); }
        .btn-sm { padding: 5px 10px; font-size: 12px; }

        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 12px; font-weight: 500; color: var(--text-2); margin-bottom: 6px; }
        input[type=text], input[type=email], input[type=url], input[type=password],
        input[type=number], select, textarea, input[type=file] {
            width: 100%; background: var(--bg-base); border: 1px solid var(--border);
            border-radius: 8px; padding: 9px 12px; color: var(--text-1); font-size: 13px;
            font-family: inherit; outline: none; transition: border-color 0.15s;
        }
        input:focus, select:focus, textarea:focus { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-glow); }
        textarea { resize: vertical; min-height: 100px; }
        select option { background: var(--bg-card); }

        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }

        .upload-zone { border: 2px dashed var(--border); border-radius: 10px; padding: 32px; text-align: center; cursor: pointer; transition: all 0.2s; color: var(--text-2); }
        .upload-zone:hover { border-color: var(--accent); color: var(--text-1); }
        .upload-zone .upload-icon { font-size: 32px; margin-bottom: 8px; }
        .upload-zone .upload-text { font-size: 13px; }

        .alert { padding: 12px 16px; border-radius: 8px; font-size: 13px; display: flex; align-items: center; gap: 8px; margin-bottom: 16px; }
        .alert-success { background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.3); color: var(--green); }
        .alert-error   { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); color: var(--red); }

        .app-icon { width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, var(--accent), #8b5cf6); display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; overflow: hidden; }
        .app-icon img { width: 100%; height: 100%; object-fit: cover; }

        .pagination { display: flex; gap: 4px; justify-content: center; padding: 16px; }
        .page-link { padding: 7px 12px; border-radius: 7px; font-size: 13px; border: 1px solid var(--border); background: var(--bg-base); color: var(--text-1); transition: all 0.15s; }
        .page-link:hover, .page-link.active { background: var(--accent); border-color: var(--accent); color: #fff; }

        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 3px; }
    </style>
    @stack('styles')
</head>
<body>
<div class="admin-layout">

    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon">📦</div>
            <div class="logo-text">Soft<span>Store</span></div>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-label">Asosiy</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">📊</span> Dashboard
            </a>
            <a href="{{ route('admin.stats') }}" class="nav-item {{ request()->routeIs('admin.stats') ? 'active' : '' }}">
                <span class="nav-icon">📈</span> Statistika
            </a>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-label">Kontent</div>
            <a href="{{ route('admin.apps.index') }}" class="nav-item {{ request()->routeIs('admin.apps*') ? 'active' : '' }}">
                <span class="nav-icon">💾</span> Dasturlar
                <span class="nav-badge">{{ \App\Models\App::count() }}</span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="nav-item {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
                <span class="nav-icon">🗂️</span> Kategoriyalar
            </a>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-label">Boshqaruv</div>
            <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                <span class="nav-icon">👥</span> Foydalanuvchilar
            </a>
        </div>

        <div class="sidebar-section">
            <a href="{{ route('home') }}" class="nav-item" target="_blank">
                <span class="nav-icon">🌐</span> Saytni ko'rish
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                <div>
                    <div class="user-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div class="user-role">Super Admin</div>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST" style="margin-top:8px;">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm" style="width:100%; justify-content:center;">
                    🚪 Chiqish
                </button>
            </form>
        </div>
    </aside>

    <div class="main">
        <div class="topbar">
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            <div class="topbar-spacer"></div>
            <a href="{{ route('admin.apps.create') }}" class="btn btn-primary btn-sm">
                ＋ Yangi dastur
            </a>
        </div>

        <div class="page-content">
            @if(session('success'))
                <div class="alert alert-success">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">❌ {{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>

</div>
@stack('scripts')
</body>
</html>
