# SIMRS RSUD Koja (demo): OIDC Relying Party

Aplikasi contoh untuk mendemokan SSO **Portal Face Login RSUD Koja**. Fitur:

- Login biasa (email + password) **atau** login wajah lewat Portal (OIDC + PKCE).
- Menu dummy yang tampil **sesuai role** user di SIMRS. Hak akses dicek di server, jadi membuka menu tanpa izin menghasilkan 403.
- **Export user** ke CSV dengan format template import Portal.

> Portal hanya mengirim identitas (sub, nama, **pin**, email). Role dan hak akses tetap diatur oleh SIMRS:
> setelah SSO, **PIN** dicocokkan ke user lokal (email hanya cadangan untuk user tanpa PIN), lalu role lokal yang dipakai.

## Menjalankan

```bash
composer install
cp .env.example .env && php artisan key:generate   # isi PORTAL_SSO_* dari App Registry Portal
php artisan migrate --seed
php artisan serve --port=9001
```

## Akun seed

| Email | PIN | Password | Role |
|---|---|---|---|
| `superadmin@gmail.com` | - | `Sewdaq123` | Super Admin (semua menu + Manajemen User/Export) |
| `dokter.demo@rsudkoja.local` | `100101` | `password` | Dokter |
| `andi.pratama@rsudkoja.local` | `100102` | `password` | Dokter |
| `perawat.demo@rsudkoja.local` | `100201` | `password` | Perawat |
| `staf.demo@rsudkoja.local` | `100301` | `password` | Petugas Pendaftaran |
| `rina.kusuma@rsudkoja.local` | `100401` | `password` | Apoteker / Farmasi |
| `kasir.demo@rsudkoja.local` | `100501` | `password` | Kasir |

Role dan menu diatur di `config/simrs.php`.

## Alur demo

1. Buka `http://localhost:9001`, lalu login dengan `superadmin@gmail.com`.
2. Buka **Manajemen User → Export user** dan unduh CSV (berisi kolom `pin` dan hash password). Super Admin tidak ikut diekspor.
3. Di Portal (`http://localhost:8000/login`, sebagai admin IT), buka **Users → Import User** dan unggah CSV dengan:
   - password mode **Pertahankan hash bcrypt**
   - role **User**
   - duplikat **Perbarui**
4. Buka `http://localhost:8000/enroll` (satu link untuk semua staf). Masuk dengan PIN + password dua user dengan role berbeda, misalnya `100101` (dokter) dan `100501` (kasir), password `password`, lalu rekam wajah. Tekan **Selesai** di antara dua user.
5. Logout dari SIMRS. Buka kiosk Portal `http://localhost:8000/` dan face login sebagai user pertama: SIMRS menampilkan menu dokter. Logout, lalu face login sebagai user kedua: SIMRS menampilkan menu kasir.
