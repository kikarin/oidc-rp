<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · SIMRS RSUD Koja (demo)</title>
    <style>
        :root {
            --ink: #12241a; --muted: #5b6b63; --line: #dde5e0; --bg: #f4f7f5;
            --brand: #0d7a6f; --brand-deep: #0a5f57; --side: #0f2a24;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif; background: var(--bg); color: var(--ink); }
        a { color: inherit; }
        .shell { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; }
        aside { background: var(--side); color: #d6ebe5; padding: 1.25rem 0.85rem; display: flex; flex-direction: column; gap: 1rem; }
        .brand { display: flex; align-items: center; gap: 0.6rem; padding: 0 0.5rem 0.75rem; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .brand-mark { width: 34px; height: 34px; border-radius: 10px; background: var(--brand); display: grid; place-items: center; font-weight: 800; color: #fff; }
        .brand small { display: block; color: #8fb5aa; font-size: 0.72rem; }
        .nav-group { font-size: 0.68rem; letter-spacing: 0.12em; text-transform: uppercase; color: #7fa59a; padding: 0.4rem 0.6rem 0.2rem; }
        nav a { display: flex; gap: 0.6rem; align-items: center; padding: 0.5rem 0.6rem; border-radius: 0.5rem; text-decoration: none; font-size: 0.9rem; }
        nav a:hover { background: rgba(255,255,255,0.06); }
        nav a.active { background: rgba(13,122,111,0.35); color: #fff; font-weight: 600; }
        .side-foot { margin-top: auto; font-size: 0.75rem; color: #8fb5aa; padding: 0 0.5rem; }
        header.top { display: flex; justify-content: space-between; align-items: center; gap: 1rem; padding: 0.9rem 1.75rem; background: #fff; border-bottom: 1px solid var(--line); }
        .who { display: flex; align-items: center; gap: 0.75rem; }
        .avatar { width: 36px; height: 36px; border-radius: 999px; background: #e3efeb; display: grid; place-items: center; font-weight: 700; color: var(--brand-deep); }
        .who strong { display: block; font-size: 0.92rem; }
        .who span { font-size: 0.78rem; color: var(--muted); }
        .badge { display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.18rem 0.55rem; border-radius: 999px; font-size: 0.72rem; font-weight: 700; color: #fff; }
        .pill { display: inline-flex; padding: 0.18rem 0.55rem; border-radius: 999px; font-size: 0.72rem; font-weight: 600; background: #eef3f1; color: var(--muted); }
        .pill.sso { background: #e0f2ef; color: var(--brand-deep); }
        main.content { padding: 1.75rem; max-width: 1200px; }
        h1 { font-size: 1.45rem; margin: 0 0 0.3rem; }
        .lead { color: var(--muted); margin: 0 0 1.5rem; }
        .card { background: #fff; border: 1px solid var(--line); border-radius: 0.85rem; padding: 1.25rem; }
        .grid { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); }
        .tile { display: block; text-decoration: none; background: #fff; border: 1px solid var(--line); border-radius: 0.85rem; padding: 1rem; transition: border-color .15s, transform .15s; }
        .tile:hover { border-color: var(--brand); transform: translateY(-1px); }
        .tile .ico { font-size: 1.4rem; }
        .tile strong { display: block; margin-top: 0.4rem; }
        .tile p { margin: 0.25rem 0 0; font-size: 0.82rem; color: var(--muted); }
        .tile.locked { opacity: 0.45; cursor: not-allowed; }
        table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
        th, td { text-align: left; padding: 0.6rem 0.7rem; border-bottom: 1px solid var(--line); }
        th { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--muted); background: #f8faf9; }
        .btn { display: inline-flex; align-items: center; gap: 0.4rem; border: 0; border-radius: 0.55rem; padding: 0.55rem 1rem; background: var(--brand); color: #fff; text-decoration: none; font-size: 0.88rem; font-weight: 600; cursor: pointer; }
        .btn:hover { background: var(--brand-deep); }
        .btn.ghost { background: #fff; color: var(--ink); border: 1px solid var(--line); }
        .flash { padding: 0.75rem 1rem; border-radius: 0.6rem; margin-bottom: 1rem; font-size: 0.9rem; }
        .flash.status { background: #e7f5ee; color: #14532d; }
        .flash.error { background: #fde8e8; color: #7f1d1d; }
        .note { font-size: 0.82rem; color: var(--muted); }
        @media (max-width: 860px) { .shell { grid-template-columns: 1fr; } aside { display: none; } }
    </style>
</head>
<body>
<div class="shell">
    <aside>
        <div class="brand">
            <div class="brand-mark">K</div>
            <div>
                <strong>SIMRS RSUD Koja</strong>
                <small>Aplikasi demo (OIDC RP)</small>
            </div>
        </div>

        <nav>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">🏠 Dashboard</a>

            @foreach ($user->menusByGroup() as $group => $menus)
                <div class="nav-group">{{ $group }}</div>
                @foreach ($menus as $slug => $item)
                    <a href="{{ route('menu', $slug) }}" class="{{ request()->is('m/'.$slug) ? 'active' : '' }}">
                        <span>{{ $item['icon'] }}</span> {{ $item['label'] }}
                    </a>
                @endforeach
            @endforeach

            @if ($user->isSuperAdmin())
                <div class="nav-group">Administrasi</div>
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">👥 Manajemen User</a>
            @endif
        </nav>

        <div class="side-foot">Menu tampil sesuai role user di SIMRS.</div>
    </aside>

    <div>
        <header class="top">
            <div class="who">
                <div class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                <div>
                    <strong>{{ $user->name }}</strong>
                    <span>{{ $user->email }}@if ($user->pin) · PIN {{ $user->pin }}@endif</span>
                </div>
                <span class="badge" style="background: {{ $user->roleColor() }}">{{ $user->roleLabel() }}</span>
                @if (session('login_method') === 'sso')
                    <span class="pill sso">Login wajah (SSO Portal)</span>
                @else
                    <span class="pill">Login password</span>
                @endif
            </div>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn ghost">Logout</button>
            </form>
        </header>

        <main class="content">
            @if (session('status'))
                <div class="flash status">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="flash error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
