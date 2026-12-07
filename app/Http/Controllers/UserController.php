<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        return view('users.index', [
            'user' => $request->user(),
            'users' => User::query()->orderByRaw("role = 'super_admin' desc")->orderBy('role')->orderBy('name')->get(),
        ]);
    }

    /**
     * Export user dalam format template import Portal Face Login
     * (nama, email, username, pin, password, nip, status, akses_portal).
     *
     * - pin = PIN pegawai: dipakai staf untuk enroll mandiri di Portal (/enroll) dan
     *   untuk mencocokkan user saat login SSO.
     *
     * - password = hash bcrypt → di Portal pilih mode "Pertahankan hash bcrypt".
     * - role_simrs ikut sebagai informasi; Portal tidak memakainya (hak akses tetap di SIMRS).
     * - Super Admin SIMRS tidak diekspor (bukan staf yang login wajah).
     */
    public function export(): StreamedResponse
    {
        $users = User::query()
            ->where('role', '!=', 'super_admin')
            ->orderBy('name')
            ->get();

        $filename = 'export-user-simrs-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($users): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['nama', 'email', 'username', 'pin', 'password', 'nip', 'status', 'akses_portal', 'role_simrs', 'unit'], ',', '"', '');

            foreach ($users as $user) {
                fputcsv($out, [
                    $user->name,
                    $user->email,
                    $user->username,
                    $user->pin,
                    $user->getAuthPassword(),
                    $user->nip,
                    $user->is_active ? 'aktif' : 'nonaktif',
                    '',
                    $user->role,
                    $user->unit,
                ], ',', '"', '');
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
