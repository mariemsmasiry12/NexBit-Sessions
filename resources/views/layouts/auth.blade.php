<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#030208">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <title>@yield('title', 'NexBit Sessions')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .auth-page { min-height: 100vh; display: flex; flex-direction: column; }
        .auth-top { padding: 20px 24px; border-bottom: 1px solid var(--border); background: var(--surface); }
        .auth-top .logo { font-size: 22px; }
        .auth-main { flex: 1; display: flex; align-items: center; justify-content: center; padding: 32px 16px; }
        .auth-card { width: 100%; max-width: 440px; background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 28px; }
        .auth-card h1 { margin: 0 0 6px; font-size: 26px; }
        .auth-card .sub { color: var(--muted); margin: 0 0 22px; font-size: 15px; }
        .auth-card label { display: block; font-size: 14px; font-weight: 600; margin: 14px 0 6px; }
        .auth-card .field-input { width: 100%; box-sizing: border-box; min-height: 46px; padding: 0 14px; border-radius: 10px; border: 1px solid #2E2950; background: #070612; color: var(--text); font: 400 15px 'Cairo', sans-serif; }
        .auth-card .field-input:focus { outline: 2px solid var(--blue); outline-offset: 1px; }
        .auth-card .ltr { direction: ltr; text-align: left; }
        .auth-card .btn { width: 100%; margin-top: 22px; }
        .auth-card .err { color: #FF7A7A; font-size: 13px; margin: 6px 0 0; }
        .auth-card .ok { background: rgba(42,243,201,.08); border: 1px solid rgba(42,243,201,.35); color: var(--teal); padding: 10px 14px; border-radius: 10px; font-size: 14px; margin-bottom: 16px; }
        .auth-links { margin-top: 18px; display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; font-size: 14px; color: var(--muted); }
        .auth-links a { color: var(--teal); font-weight: 600; }
        .check { display: flex; align-items: center; gap: 8px; margin-top: 14px; font-size: 14px; color: var(--muted); }
    </style>
</head>
<body>
<div class="auth-page">
    <header class="auth-top"><a href="/" class="logo">NE<span>X</span>BIT</a></header>
    <main class="auth-main">
        <div class="auth-card">@yield('content')</div>
    </main>
</div>
</body>
</html>
