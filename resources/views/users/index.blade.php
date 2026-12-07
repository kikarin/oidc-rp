@extends('layouts.app')
@section('title', 'Manajemen User')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; flex-wrap: wrap;">
        <div>
            <h1>👥 Manajemen User SIMRS</h1>
            <p class="lead">User lokal aplikasi beserta role (hak akses) masing-masing.</p>
        </div>
        <a class="btn" href="{{ route('users.export') }}">⬇️ Export user (CSV untuk Portal)</a>
    </div>

    <div class="card" style="margin-bottom: 1rem;">
        <strong>Alur demo</strong>
        <ol class="note" style="margin: 0.5rem 0 0; padding-left: 1.2rem; line-height: 1.7;">
            <li>Klik <em>Export user</em>. File CSV memakai format template import Portal Face Login.</li>
            <li>Di Portal: <em>Admin → Users → Import User</em>, unggah CSV, lalu pilih password mode <em>Pertahankan hash bcrypt</em> dan role <em>User</em>.</li>
            <li>Di Portal: buat link enroll untuk user, lalu user mendaftarkan wajah.</li>
            <li>Face login di kiosk Portal → kembali ke SIMRS ini dengan menu sesuai role di tabel di bawah.</li>
        </ol>
        <p class="note" style="margin-bottom: 0;">Super Admin tidak ikut diekspor. Kolom <code>role_simrs</code> hanya informasi; hak akses tetap diatur di SIMRS.</p>
    </div>

    <div class="card" style="padding: 0; overflow: hidden;">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>PIN</th>
                    <th>NIP</th>
                    <th>Unit</th>
                    <th>Role</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $row)
                    <tr>
                        <td><strong>{{ $row->name }}</strong></td>
                        <td>{{ $row->email }}</td>
                        <td>{{ $row->username ?? '-' }}</td>
                        <td><code>{{ $row->pin ?? '-' }}</code></td>
                        <td>{{ $row->nip ?? '-' }}</td>
                        <td>{{ $row->unit ?? '-' }}</td>
                        <td><span class="badge" style="background: {{ $row->roleColor() }}">{{ $row->roleLabel() }}</span></td>
                        <td>{{ $row->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
