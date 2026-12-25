<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion — Le Flash</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; font-family: Figtree, sans-serif; color: #f8fafc; background: radial-gradient(ellipse at 50% 0%, rgba(249,115,22,.20), transparent 42%), #101114; }
        .login-shell { min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 38px 20px; }
        .login-brand { display:flex; align-items:center; gap:14px; margin-bottom:30px; }
        .login-brand svg { width:58px; height:58px; filter: drop-shadow(0 8px 22px rgba(249,115,22,.25)); }
        .brand-name { font-size:29px; line-height:1; font-weight:900; letter-spacing:-1.3px; }
        .brand-caption { margin-top:7px; color:#a1a1aa; font-size:11px; font-weight:700; letter-spacing:2.1px; text-transform:uppercase; }
        .login-card { width:100%; max-width:440px; padding:36px; background:#fff; color:#18181b; border:1px solid rgba(255,255,255,.12); border-radius:22px; box-shadow:0 24px 80px rgba(0,0,0,.38); }
        .login-card h1 { margin:0; font-size:25px; font-weight:800; letter-spacing:-.7px; }
        .login-intro { margin:8px 0 28px; color:#71717a; font-size:14px; }
        .login-card label { color:#3f3f46; font-weight:700; font-size:13px; }
        .login-card input[type=email], .login-card input[type=password] { width:100%; min-height:46px; margin-top:8px; padding:11px 13px; border:1px solid #e4e4e7; border-radius:10px; background:#fafafa; color:#18181b; outline:none; transition:border-color .15s, box-shadow .15s; }
        .login-card input[type=email]:focus, .login-card input[type=password]:focus { border-color:#f97316; box-shadow:0 0 0 3px rgba(249,115,22,.13); }
        .login-card input[type=checkbox] { accent-color:#f97316; width:16px; height:16px; }
        .login-submit { width:100%; min-height:48px; margin-top:25px; border:0; border-radius:11px; background:#f97316; color:#fff; font-size:14px; font-weight:800; cursor:pointer; transition:background .15s, transform .15s; }
        .login-submit:hover { background:#ea580c; transform:translateY(-1px); }
        .login-submit:disabled { opacity:.65; cursor:wait; transform:none; }
        .login-options { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:17px; }
        .login-options label { display:flex; align-items:center; gap:8px; font-size:12px; color:#71717a; font-weight:500; }
        .login-options a { color:#c2410c; font-size:12px; font-weight:700; text-decoration:none; }
        .login-options a:hover { text-decoration:underline; }
        .login-footer { margin-top:24px; color:#71717a; font-size:11px; text-align:center; }
        @media(max-width:480px) { .login-card { padding:27px 22px; } .login-brand svg { width:50px;height:50px; } .brand-name { font-size:25px; } }
    </style>
</head>
<body>
    <main class="login-shell">
        <a href="/" class="login-brand" style="text-decoration:none;color:inherit">
            <x-application-logo />
            <span>
                <span class="brand-name" style="display:block">LE FLASH</span>
                <span class="brand-caption" style="display:block">Click & Collect</span>
            </span>
        </a>
        <section class="login-card">
            {{ $slot }}
        </section>
        <p class="login-footer">© {{ date('Y') }} Le Flash · Espace sécurisé</p>
    </main>
</body>
</html>
