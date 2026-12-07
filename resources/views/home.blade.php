<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · SIMRS RSUD Koja (demo)</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif; background: radial-gradient(ellipse at top, #dff0eb, #f4f7f5 60%); color: #12241a; padding: 1.5rem; }
        .card { width: 100%; max-width: 400px; background: #fff; border: 1px solid #dde5e0; border-radius: 1rem; padding: 1.75rem; box-shadow: 0 20px 40px -24px rgba(15, 42, 36, 0.35); }
        .brand { display: flex; align-items: center; gap: 0.65rem; margin-bottom: 1.25rem; }
        .mark { width: 40px; height: 40px; border-radius: 12px; background: #0d7a6f; color: #fff; display: grid; place-items: center; font-weight: 800; font-size: 1.1rem; }
        .brand strong { display: block; }
        .brand small { color: #5b6b63; }
        label { display: block; font-size: 0.85rem; font-weight: 600; margin: 0.85rem 0 0.3rem; }
        input[type=email], input[type=password] { width: 100%; padding: 0.65rem 0.75rem; border: 1px solid #cfdad4; border-radius: 0.55rem; font-size: 0.95rem; }
        input:focus { outline: 2px solid rgba(13, 122, 111, 0.3); border-color: #0d7a6f; }
        .row { display: flex; align-items: center; gap: 0.4rem; margin-top: 0.75rem; font-size: 0.85rem; color: #5b6b63; }
        .btn { display: block; width: 100%; text-align: center; margin-top: 1.1rem; padding: 0.7rem; border: 0; border-radius: 0.6rem; background: #0d7a6f; color: #fff; font-weight: 700; font-size: 0.95rem; cursor: pointer; text-decoration: none; }
        .btn:hover { background: #0a5f57; }
        .btn.face { background: #0f2a24; }
        .btn.face:hover { background: #18403a; }
        .divider { display: flex; align-items: center; gap: 0.75rem; margin: 1.25rem 0 0.25rem; color: #8a9a92; font-size: 0.8rem; }
        .divider::before, .divider::after { content: ""; flex: 1; height: 1px; background: #e2e9e5; }
        .flash { padding: 0.7rem 0.85rem; border-radius: 0.55rem; font-size: 0.86rem; margin-bottom: 0.75rem; }
        .flash.error { background: #fde8e8; color: #7f1d1d; }
        .flash.status { background: #e7f5ee; color: #14532d; }
        .err { color: #b91c1c; font-size: 0.82rem; margin-top: 0.3rem; }
        .note { font-size: 0.78rem; color: #6b7b73; text-align: center; margin-top: 0.85rem; }
    </style>
</head>
<body>
<div class="card">
    <div class="brand">
        <div class="mark">K</div>
        <div>
            <strong>SIMRS RSUD Koja</strong>
            <small>Aplikasi demo · OIDC relying party</small>
        </div>
    </div>

    @if (session('error'))
        <div class="flash error">{{ session('error') }}</div>
    @endif
    @if (session('status'))
        <div class="flash status">{{ session('status') }}</div>
    @endif

    <a class="btn face" href="{{ route('oidc.initiate') }}">🙂 Login dengan Wajah (Portal SSO)</a>

    <div class="divider">atau login dengan akun SIMRS</div>

    <form method="post" action="{{ route('login.store') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        @error('email')<div class="err">{{ $message }}</div>@enderror

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required autocomplete="current-password">

        <label class="row"><input type="checkbox" name="remember" value="1"> Ingat saya</label>

        <button type="submit" class="btn">Masuk</button>
    </form>

    <p class="note">Hak akses menu ditentukan oleh role di SIMRS, apa pun cara login-nya.</p>
</div>
</body>
</html>
