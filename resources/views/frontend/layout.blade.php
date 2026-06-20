<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SoftStore — Dastur va ilovalar yuklab olish')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg:       #07070e;
            --bg-2:     #0d0d1a;
            --bg-card:  rgba(255,255,255,0.04);
            --bg-glass: rgba(255,255,255,0.06);
            --border:   rgba(255,255,255,0.08);
            --text-1:   #f0f0ff;
            --text-2:   #8080aa;
            --accent:   #6366f1;
            --accent2:  #8b5cf6;
            --green:    #22c55e;
            --glow:     rgba(99,102,241,0.5);
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text-1); min-height: 100vh; }
        a { color: inherit; text-decoration: none; }

        body::before {
            content: '';
            position: fixed; inset: 0; pointer-events: none; z-index: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E");
            background-size: 200px;
        }

        nav {
            position: sticky; top: 0; z-index: 100;
            background: rgba(7,7,14,0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 40px;
            display: flex; align-items: center; gap: 24px; height: 64px;
        }
        .nav-logo {
            display: flex; align-items: center; gap: 10px;
            font-weight: 800; font-size: 18px; letter-spacing: -0.5px;
        }
        .nav-logo .logo-mark {
            width: 34px; height: 34px; border-radius: 9px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-size: 17px;
        }
        .nav-logo span { color: var(--accent); }
        .nav-links { display: flex; gap: 4px; }
        .nav-links a {
            padding: 6px 14px; border-radius: 8px; font-size: 14px;
            color: var(--text-2); font-weight: 500; transition: all 0.15s;
        }
        .nav-links a:hover { background: var(--bg-glass); color: var(--text-1); }
        .nav-links a.active { color: var(--text-1); background: var(--bg-glass); }
        .nav-spacer { flex: 1; }
        .nav-search {
            display: flex; align-items: center; gap: 8px;
            background: var(--bg-glass); border: 1px solid var(--border);
            border-radius: 10px; padding: 8px 14px; width: 280px;
        }
        .nav-search input {
            background: none; border: none; outline: none;
            color: var(--text-1); font-size: 13px; width: 100%;
            font-family: inherit;
        }
        .nav-search input::placeholder { color: var(--text-2); }
        .nav-admin {
            padding: 7px 14px; border-radius: 8px;
            background: var(--accent); color: #fff;
            font-size: 13px; font-weight: 600;
            transition: background 0.15s;
        }
        .nav-admin:hover { background: #5254cc; }

        .hero {
            position: relative; padding: 90px 40px 80px;
            text-align: center; overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute; top: -200px; left: 50%; transform: translateX(-50%);
            width: 800px; height: 600px;
            background: radial-gradient(ellipse, rgba(99,102,241,0.18) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-eyebrow {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 14px; border-radius: 20px;
            border: 1px solid rgba(99,102,241,0.4);
            background: rgba(99,102,241,0.08);
            font-size: 12px; font-weight: 600; color: #a5b4fc;
            margin-bottom: 20px;
        }
        .hero h1 {
            font-size: clamp(32px, 5vw, 56px);
            font-weight: 800; letter-spacing: -2px; line-height: 1.1;
            margin-bottom: 18px;
        }
        .hero h1 .grad {
            background: linear-gradient(135deg, #a5b4fc, #e879f9, #6366f1);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .hero p {
            color: var(--text-2); font-size: 17px; max-width: 540px;
            margin: 0 auto 36px; line-height: 1.6;
        }
        .hero-search {
            display: flex; max-width: 580px; margin: 0 auto 48px;
            background: var(--bg-glass); border: 1px solid var(--border);
            border-radius: 14px; overflow: hidden;
        }
        .hero-search input {
            flex: 1; background: none; border: none; outline: none;
            padding: 16px 20px; font-size: 15px; color: var(--text-1);
            font-family: inherit;
        }
        .hero-search input::placeholder { color: var(--text-2); }
        .hero-search button {
            padding: 12px 24px; background: var(--accent); color: #fff;
            border: none; font-size: 14px; font-weight: 600; cursor: pointer;
            margin: 6px; border-radius: 9px; transition: background 0.15s;
        }
        .hero-search button:hover { background: #5254cc; }
        .hero-stats {
            display: flex; gap: 40px; justify-content: center;
            color: var(--text-2); font-size: 14px;
        }
        .hero-stats strong { color: var(--text-1); font-size: 24px; font-weight: 700; display: block; }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 40px; }
        .section { padding: 56px 0; }
        .section-header { display: flex; align-items: baseline; gap: 16px; margin-bottom: 28px; }
        .section-header h2 { font-size: 22px; font-weight: 700; letter-spacing: -0.5px; }
        .section-header a { font-size: 13px; color: var(--accent); margin-left: auto; }

        .category-pills { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 48px; }
        .cat-pill {
            display: flex; align-items: center; gap: 8px;
            padding: 9px 18px; border-radius: 40px;
            border: 1px solid var(--border);
            background: var(--bg-card); font-size: 14px; font-weight: 500;
            transition: all 0.2s; color: var(--text-2);
        }
        .cat-pill:hover, .cat-pill.active { border-color: var(--accent); color: var(--text-1); background: var(--bg-glass); }
        .cat-pill .count { background: rgba(255,255,255,0.08); padding: 1px 7px; border-radius: 20px; font-size: 11px; font-weight: 600; }

        .app-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 14px; }
        .app-card {
            background: var(--bg-card); border: 1px solid var(--border);
            border-radius: 14px; padding: 18px;
            transition: all 0.2s; position: relative; overflow: hidden; display:block;
        }
        .app-card:hover {
            border-color: rgba(99,102,241,0.4);
            background: var(--bg-glass);
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.4), 0 0 0 1px rgba(99,102,241,0.15);
        }
        .app-card-icon {
            width: 56px; height: 56px; border-radius: 14px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; margin-bottom: 14px; overflow: hidden; flex-shrink: 0;
        }
        .app-card-icon img { width: 100%; height: 100%; object-fit: cover; }
        .app-card-name { font-weight: 600; font-size: 14px; margin-bottom: 4px; line-height: 1.3; }
        .app-card-dev { font-size: 12px; color: var(--text-2); margin-bottom: 10px; }
        .app-card-desc {
            font-size: 12px; color: var(--text-2); line-height: 1.5; margin-bottom: 14px;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .app-card-footer { display: flex; align-items: center; gap: 6px; }
        .app-pill { display: inline-flex; align-items: center; gap: 3px; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 600; background: rgba(255,255,255,0.06); }
        .app-card-dl { margin-left: auto; font-size: 11px; color: var(--text-2); display: flex; align-items: center; gap: 4px; }
        .featured-badge {
            position: absolute; top: 10px; right: 10px;
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            color: #fff; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 20px;
        }

        .featured-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
        @media(max-width:900px) { .featured-grid { grid-template-columns: 1fr; } }
        .featured-card { background: var(--bg-card); border: 1px solid var(--border); border-radius: 16px; padding: 24px; transition: all 0.2s; }
        .featured-card:hover { border-color: rgba(99,102,241,0.4); transform: translateY(-2px); }
        .featured-card-top { display: flex; align-items: flex-start; gap: 16px; margin-bottom: 14px; }
        .featured-card-icon {
            width: 64px; height: 64px; border-radius: 16px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-size: 30px; flex-shrink: 0; overflow: hidden;
        }
        .featured-card-icon img { width: 100%; height: 100%; object-fit: cover; }
        .featured-card-name { font-size: 16px; font-weight: 700; margin-bottom: 4px; }
        .featured-card-dev { font-size: 12px; color: var(--text-2); }
        .featured-card-desc { font-size: 13px; color: var(--text-2); line-height: 1.5; margin-bottom: 16px; }
        .btn-download {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 9px 18px; border-radius: 9px; background: var(--accent); color: #fff;
            font-size: 13px; font-weight: 600; transition: all 0.15s;
        }
        .btn-download:hover { background: #5254cc; }

        .platform-bar { display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap; }
        .plat-btn {
            padding: 7px 16px; border-radius: 8px; border: 1px solid var(--border);
            background: var(--bg-card); color: var(--text-2); font-size: 13px;
            font-weight: 500; cursor: pointer; transition: all 0.15s; display:inline-block;
        }
        .plat-btn:hover, .plat-btn.active { border-color: var(--accent); color: var(--text-1); background: rgba(99,102,241,0.1); }

        footer { border-top: 1px solid var(--border); padding: 40px; text-align: center; color: var(--text-2); font-size: 13px; }
        footer a { color: var(--accent); }

        .pagination { display:flex; gap:6px; justify-content:center; padding:30px 0; }
        .pagination a, .pagination span {
            padding:8px 13px; border-radius:8px; border:1px solid var(--border);
            background: var(--bg-card); font-size:13px; color: var(--text-2);
        }
        .pagination a:hover { border-color: var(--accent); color: var(--text-1); }
        .pagination .active { background: var(--accent); color:#fff; border-color: var(--accent); }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 3px; }
    </style>
    @stack('styles')
</head>
<body>

<nav>
    <a href="{{ route('home') }}" class="nav-logo">
        <div class="logo-mark">📦</div>
        Soft<span>Store</span>
    </a>
    <div class="nav-links">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Bosh sahifa</a>
        <a href="{{ route('apps.browse') }}" class="{{ request()->routeIs('apps.browse') ? 'active' : '' }}">Dasturlar</a>
        @foreach(\App\Models\Category::where('is_active',true)->orderBy('sort_order')->limit(4)->get() as $navCat)
            <a href="{{ route('apps.category', $navCat->slug) }}">{{ $navCat->icon ?? '' }} {{ $navCat->name }}</a>
        @endforeach
    </div>
    <div class="nav-spacer"></div>
    <form action="{{ route('apps.search') }}" method="GET" class="nav-search">
        <span style="color:var(--text-2);">🔍</span>
        <input type="text" name="q" placeholder="Dastur qidirish..." value="{{ request('q') }}">
    </form>
    <a href="{{ route('admin.dashboard') }}" class="nav-admin">Admin</a>
</nav>

@yield('content')

<footer>
    <div>© {{ date('Y') }} Softwares.uZ — Barcha dasturlar tekshirilgan va xavfsiz.</div>
    <div style="margin-top:8px;">
{{--        <a href="{{ route('admin.dashboard') }}"></a>--}}
    </div>
</footer>

</body>
</html>
