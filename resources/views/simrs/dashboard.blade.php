@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <h1>Selamat datang, {{ $user->name }}</h1>
    <p class="lead">
        Anda masuk sebagai <strong>{{ $user->roleLabel() }}</strong>{{ $user->unit ? ' · '.$user->unit : '' }}.
        Menu di bawah ditentukan oleh role Anda di SIMRS, bukan oleh Portal Face Login.
    </p>

    <div class="grid">
        @foreach ($allMenus as $slug => $item)
            @if ($user->canOpenMenu($slug))
                <a class="tile" href="{{ route('menu', $slug) }}">
                    <span class="ico">{{ $item['icon'] }}</span>
                    <strong>{{ $item['label'] }}</strong>
                    <p>{{ $item['description'] }}</p>
                </a>
            @else
                <div class="tile locked" title="Tidak ada akses untuk role {{ $user->roleLabel() }}">
                    <span class="ico">🔒</span>
                    <strong>{{ $item['label'] }}</strong>
                    <p>Tidak ada akses untuk role Anda.</p>
                </div>
            @endif
        @endforeach
    </div>

    @if ($loginMethod === 'sso' && is_array($portalProfile))
        <div class="card" style="margin-top: 1.5rem;">
            <strong>Identitas dari Portal Face Login (OIDC)</strong>
            <p class="note">Portal hanya mengirim identitas. SIMRS mencocokkan email ke user lokal, lalu menerapkan role lokal.</p>
            <table>
                <tr><th>sub</th><td>{{ $portalProfile['sub'] ?? '-' }}</td></tr>
                <tr><th>name</th><td>{{ $portalProfile['name'] ?? '-' }}</td></tr>
                <tr><th>email</th><td>{{ $portalProfile['email'] ?? '-' }}</td></tr>
                <tr><th>role SIMRS</th><td>{{ $user->role }} ({{ $user->roleLabel() }})</td></tr>
            </table>
        </div>
    @endif
@endsection
