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
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
        body {
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #1d4ed8 100%);
        }
        .auth-card {
            width: 100%; max-width: 440px; background: #fff; border-radius: 18px;
            padding: 32px; box-shadow: 0 24px 50px rgba(15, 23, 42, 0.35);
        }
        .auth-brand { display: flex; align-items: center; gap: 12px; margin-bottom: 22px; }
        .brand-icon {
            width: 44px; height: 44px; border-radius: 12px;
            background: linear-gradient(135deg, #6366f1, #2563eb); color: #fff;
            display: flex; align-items: center; justify-content: center; font-size: 22px;
        }
        .auth-brand h1 { font-size: 20px; font-weight: 800; color: #0f172a; line-height: 1.2; }
        .auth-brand span { font-size: 12px; color: #64748b; }
        .auth-title { font-size: 20px; font-weight: 800; color: #0f172a; margin-bottom: 4px; }
        .auth-sub { font-size: 13px; color: #64748b; margin-bottom: 20px; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
        input {
            width: 100%; padding: 10px 13px; border: 1px solid #cbd5e1; border-radius: 10px;
            font-size: 14px; outline: none; transition: all 0.2s;
        }
        input:focus { border-color: #4f46e5; box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.12); }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .btn-primary {
            width: 100%; padding: 11px 16px; border: none; border-radius: 10px;
            background: linear-gradient(135deg, #4f46e5, #2563eb); color: #fff;
            font-size: 14px; font-weight: 700; cursor: pointer; margin-top: 6px;
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        }
        .btn-primary:disabled { opacity: 0.65; cursor: not-allowed; }
        .auth-footer { margin-top: 18px; text-align: center; font-size: 13px; color: #64748b; }
        .auth-footer a { color: #4f46e5; font-weight: 700; text-decoration: none; }
        .demo-box {
            margin-top: 18px; padding: 12px 14px; border-radius: 10px;
            background: #f8fafc; border: 1px solid #e2e8f0; font-size: 12px; color: #475569; line-height: 1.6;
        }
        .demo-box strong { color: #0f172a; }
        .alert-box { padding: 12px 14px; border-radius: 10px; margin-bottom: 16px; font-size: 13px; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
        .alert-head { display: flex; align-items: flex-start; gap: 8px; }
        .alert-code { display: inline-block; font-size: 11px; font-weight: 800; background: #fee2e2; padding: 2px 8px; border-radius: 999px; margin-bottom: 3px; }
        .alert-msg { font-weight: 600; }
        .alert-list { margin: 6px 0 0 24px; }
        .spinner { display: inline-block; width: 14px; height: 14px; border: 2px solid rgba(255,255,255,0.4); border-top-color: #fff; border-radius: 50%; animation: spin 0.7s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        @media (max-width: 480px) { .auth-card { padding: 24px 20px; } .grid-2 { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-brand">
            <div class="brand-icon"><i class="ri-graduation-cap-fill"></i></div>
            <div>
                <h1>SIMAK-Lite</h1>
                <span>Decoupled REST API + Sanctum</span>
            </div>
        </div>
        @yield('content')
    </div>
    <script src="/js/simak-api.js"></script>
    @stack('scripts')
</body>
</html>
