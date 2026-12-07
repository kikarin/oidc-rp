<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * User demo SIMRS dengan role berbeda.
 *
 * Email staf sengaja sama dengan user demo Portal (dokter.demo, perawat.demo,
 * staf.demo) supaya login wajah langsung tercocokkan ke role SIMRS.
 */
class SimrsUserSeeder extends Seeder
{
    public function run(): void
    {
        // User bawaan Laravel tidak dipakai di demo.
        User::query()->where('email', 'test@example.com')->delete();

        $users = [
            ['Super Admin SIMRS', 'superadmin', null, 'superadmin@gmail.com', 'Sewdaq123', 'super_admin', null, 'Instalasi SIMRS'],
            ['dr. Demo Face', 'dokter.demo', '100101', 'dokter.demo@rsudkoja.local', 'password', 'dokter', '198001012008011001', 'Poli Penyakit Dalam'],
            ['dr. Andi Pratama', 'andi.pratama', '100102', 'andi.pratama@rsudkoja.local', 'password', 'dokter', '198203152009011002', 'Poli Jantung'],
            ['Perawat Demo Face', 'perawat.demo', '100201', 'perawat.demo@rsudkoja.local', 'password', 'perawat', '199005202014022003', 'Rawat Inap Melati'],
            ['Staf Demo Face', 'staf.demo', '100301', 'staf.demo@rsudkoja.local', 'password', 'pendaftaran', '199208082015031004', 'Loket Pendaftaran'],
            ['Apt. Rina Kusuma', 'rina.kusuma', '100401', 'rina.kusuma@rsudkoja.local', 'password', 'apoteker', '198811112012012005', 'Instalasi Farmasi'],
            ['Kasir Demo', 'kasir.demo', '100501', 'kasir.demo@rsudkoja.local', 'password', 'kasir', '199301012016011006', 'Kasir Rawat Jalan'],
        ];

        foreach ($users as [$name, $username, $pin, $email, $password, $role, $nip, $unit]) {
            User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'username' => $username,
                    'pin' => $pin,
                    'password' => $password,
                    'role' => $role,
                    'nip' => $nip,
                    'unit' => $unit,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ],
            );
        }

        $this->command?->info('User SIMRS demo siap. Login pertama: superadmin@gmail.com');
        $this->command?->line('Staf demo (dokter/perawat/apoteker/kasir/pendaftaran): password = "password", PIN 1001xx–1005xx');
    }
}
