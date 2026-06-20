<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin kirish — SoftStore</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: #07070e;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            position: relative; overflow: hidden;
        }
        body::before {
            content: '';
            position: absolute; top: -250px; left: 50%; transform: translateX(-50%);
            width: 700px; height: 500px;
            background: radial-gradient(ellipse, rgba(99,102,241,0.25) 0%, transparent 70%);
        }
        .login-box {
            position: relative; z-index: 1;
            width: 380px; background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 18px; padding: 36px;
            backdrop-filter: blur(20px);
        }
        .logo { display: flex; align-items: center; gap: 10px; justify-content: center; margin-bottom: 8px; }
        .logo-mark {
            width: 42px; height: 42px; border-radius: 11px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center; font-size: 20px;
        }
        .logo-text { font-size: 20px; font-weight: 800; color: #f0f0ff; }
        .logo-text span { color: #818cf8; }
        h1 { color: #f0f0ff; font-size: 16px; font-weight: 600; text-align: center; margin-bottom: 28px; opacity: 0.6; }

        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 12px; font-weight: 500; color: #9090b0; margin-bottom: 6px; }
        input {
            width: 100%; background: #0d0d1a; border: 1px solid rgba(255,255,255,0.08);
            border-radius: 9px; padding: 11px 14px; color: #f0f0ff; font-size: 14px;
            font-family: inherit; outline: none; transition: border-color 0.15s;
        }
        input:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.2); }

        .btn-login {
            width: 100%; padding: 12px; border-radius: 9px; border: none;
            background: #6366f1; color: #fff; font-weight: 700; font-size: 14px;
            cursor: pointer; margin-top: 8px; transition: background 0.15s;
        }
        .btn-login:hover { background: #5254cc; }

        .error-box {
            background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3);
            color: #ef4444; padding: 10px 14px; border-radius: 8px;
            font-size: 13px; margin-bottom: 16px;
        }
        .success-box {
            background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.3);
            color: #22c55e; padding: 10px 14px; border-radius: 8px;
            font-size: 13px; margin-bottom: 16px;
        }
        .back-home {
            display: block; text-align: center; margin-top: 20px;
            color: #8080aa; font-size: 13px; text-decoration: none;
        }
        .back-home:hover { color: #f0f0ff; }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="logo">
            <div class="logo-mark">📦</div>
            <div class="logo-text">Soft<span>Store</span></div>
        </div>
        <h1>Admin panelga kirish</h1>

        @if(session('error'))
            <div class="error-box">⚠️ {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="error-box">⚠️ {{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@softstore.uz" required autofocus>
            </div>
            <div class="form-group">
                <label>Parol</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">Kirish →</button>
        </form>

        <a href="{{ route('home') }}" class="back-home">← Bosh sahifaga qaytish</a>
    </div>
</body>
</html>
