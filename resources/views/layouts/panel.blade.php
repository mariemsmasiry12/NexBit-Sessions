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
        .pn-top { border-bottom: 1px solid var(--border); background: var(--surface); }
        .pn-top .in { max-width: 1120px; margin: 0 auto; padding: 14px 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .pn-top .logo { font-size: 22px; }
        .pn-user { display: flex; align-items: center; gap: 14px; font-size: 14px; color: var(--muted); }
        .pn-user strong { color: var(--text); }
        .pn-out { background: var(--surface-2); color: var(--text); border: 1px solid var(--border); border-radius: 10px; padding: 8px 16px; font: 600 14px 'Cairo', sans-serif; cursor: pointer; }
        .pn-main { max-width: 1120px; margin: 0 auto; padding: 32px 24px 64px; }
        .pn-main h1 { margin: 0 0 4px; font-size: 28px; }
        .pn-main h2 { margin: 36px 0 14px; font-size: 20px; }
        .pn-sub { color: var(--muted); margin: 0 0 24px; }
        .pn-grid { display: grid; gap: 16px; }
        .pn-stats { grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); }
        .pn-cols { grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); }
        .pn-card { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; padding: 20px; }
        .pn-stat .num { font-size: 32px; font-weight: 700; background: var(--brand-gradient); -webkit-background-clip: text; background-clip: text; color: transparent; line-height: 1.3; }
        .pn-stat .lbl { color: var(--muted); font-size: 14px; }
        .pn-bar { height: 8px; border-radius: 8px; background: var(--border); overflow: hidden; margin: 10px 0 6px; }
        .pn-bar > i { display: block; height: 100%; background: var(--brand-gradient); }
        .pn-muted { color: var(--muted); font-size: 14px; }
        .pn-tag { display: inline-block; padding: 3px 12px; border-radius: 20px; background: var(--surface-2); border: 1px solid var(--border); font-size: 12px; color: var(--muted); }
        .pn-warn { color: var(--warn); }
        .pn-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .pn-list { list-style: none; margin: 0; padding: 0; display: grid; gap: 10px; }
        .pn-list li { padding: 12px 14px; background: var(--surface-2); border: 1px solid var(--border); border-radius: 10px; }
        .pn-empty { color: var(--muted); padding: 18px; text-align: center; border: 1px dashed var(--border); border-radius: 14px; }
        .pn-resume { background: linear-gradient(135deg, rgba(42,243,201,.10), rgba(111,46,253,.14)); border-color: rgba(43,157,248,.45); }
        .pn-resume .btn[aria-disabled] { opacity: .55; cursor: not-allowed; }
    </style>
</head>
<body>
<header class="pn-top">
    <div class="in">
        <a href="/" class="logo">NE<span>X</span>BIT</a>
        <div class="pn-user">
            <span><strong>{{ auth()->user()->name }}</strong> · {{ auth()->user()->roleEnum()->label() }}</span>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="pn-out">خروج</button></form>
        </div>
    </div>
</header>
<main class="pn-main">@yield('content')</main>
</body>
</html>
