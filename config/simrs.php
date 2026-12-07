<?php

/*
|--------------------------------------------------------------------------
| SIMRS demo: role & menu (hak akses)
|--------------------------------------------------------------------------
| Portal Face Login hanya memberi identitas (sub, nama, email). Hak akses
| ditentukan di sini, oleh aplikasi RS sendiri, berdasarkan user lokal
| yang dicocokkan lewat email.
*/

return [
    'roles' => [
        'super_admin' => ['label' => 'Super Admin', 'color' => '#7c3aed'],
        'dokter' => ['label' => 'Dokter', 'color' => '#0d7a6f'],
        'perawat' => ['label' => 'Perawat', 'color' => '#2563eb'],
        'apoteker' => ['label' => 'Apoteker / Farmasi', 'color' => '#c2410c'],
        'pendaftaran' => ['label' => 'Petugas Pendaftaran', 'color' => '#0f766e'],
        'kasir' => ['label' => 'Kasir', 'color' => '#a16207'],
    ],

    // slug => definisi menu. 'roles' = role yang boleh membuka menu.
    'menus' => [
        'pendaftaran' => [
            'label' => 'Pendaftaran Pasien',
            'icon' => '📝',
            'group' => 'Pelayanan',
            'roles' => ['super_admin', 'pendaftaran'],
            'description' => 'Registrasi pasien baru & kunjungan ulang.',
            'columns' => ['No. RM', 'Nama Pasien', 'Penjamin', 'Poli Tujuan', 'Waktu Daftar'],
            'rows' => [
                ['RM-000231', 'Siti Aminah', 'BPJS', 'Poli Penyakit Dalam', '07:42'],
                ['RM-000519', 'Budi Santoso', 'Umum', 'Poli Anak', '07:55'],
                ['RM-001044', 'Rahmat Hidayat', 'BPJS', 'Poli Jantung', '08:03'],
                ['RM-001377', 'Dewi Lestari', 'Asuransi', 'Poli Kandungan', '08:10'],
            ],
        ],
        'antrian' => [
            'label' => 'Antrian Poli',
            'icon' => '🎫',
            'group' => 'Pelayanan',
            'roles' => ['super_admin', 'dokter', 'perawat', 'pendaftaran'],
            'description' => 'Antrian pasien per poli hari ini.',
            'columns' => ['No. Antrian', 'Nama Pasien', 'Poli', 'Status'],
            'rows' => [
                ['A-012', 'Siti Aminah', 'Penyakit Dalam', 'Diperiksa'],
                ['A-013', 'Rahmat Hidayat', 'Jantung', 'Menunggu'],
                ['B-004', 'Budi Santoso', 'Anak', 'Menunggu'],
                ['C-002', 'Dewi Lestari', 'Kandungan', 'Selesai'],
            ],
        ],
        'rekam-medis' => [
            'label' => 'Rekam Medis Elektronik',
            'icon' => '🩺',
            'group' => 'Klinis',
            'roles' => ['super_admin', 'dokter'],
            'description' => 'Anamnesis, diagnosis (ICD-10), dan tindakan pasien.',
            'columns' => ['No. RM', 'Nama Pasien', 'Diagnosis', 'DPJP', 'Tanggal'],
            'rows' => [
                ['RM-000231', 'Siti Aminah', 'E11.9 Diabetes melitus tipe 2', 'dr. Demo Face', 'Hari ini'],
                ['RM-001044', 'Rahmat Hidayat', 'I10 Hipertensi esensial', 'dr. Andi Pratama', 'Hari ini'],
                ['RM-000874', 'Agus Salim', 'J18.9 Pneumonia', 'dr. Demo Face', 'Kemarin'],
            ],
        ],
        'resep' => [
            'label' => 'Resep Elektronik',
            'icon' => '💊',
            'group' => 'Klinis',
            'roles' => ['super_admin', 'dokter'],
            'description' => 'Tulis & kirim resep ke farmasi.',
            'columns' => ['No. Resep', 'Pasien', 'Obat', 'Status'],
            'rows' => [
                ['RSP-8812', 'Siti Aminah', 'Metformin 500 mg 3x1', 'Terkirim'],
                ['RSP-8813', 'Rahmat Hidayat', 'Amlodipin 10 mg 1x1', 'Draft'],
            ],
        ],
        'asuhan-keperawatan' => [
            'label' => 'Asuhan Keperawatan',
            'icon' => '🩹',
            'group' => 'Klinis',
            'roles' => ['super_admin', 'perawat'],
            'description' => 'Tanda vital & catatan keperawatan.',
            'columns' => ['Pasien', 'Tensi', 'Nadi', 'Suhu', 'Catatan'],
            'rows' => [
                ['Siti Aminah', '130/85', '82', '36.7 °C', 'Stabil'],
                ['Agus Salim', '110/70', '96', '38.4 °C', 'Demam, lapor DPJP'],
            ],
        ],
        'rawat-inap' => [
            'label' => 'Rawat Inap & Bed',
            'icon' => '🛏️',
            'group' => 'Klinis',
            'roles' => ['super_admin', 'dokter', 'perawat'],
            'description' => 'Ketersediaan tempat tidur per ruangan.',
            'columns' => ['Ruangan', 'Kelas', 'Terisi', 'Kosong'],
            'rows' => [
                ['Melati', 'Kelas 1', '8', '2'],
                ['Mawar', 'Kelas 2', '14', '1'],
                ['ICU', 'Intensif', '6', '0'],
            ],
        ],
        'hasil-lab' => [
            'label' => 'Hasil Laboratorium',
            'icon' => '🧪',
            'group' => 'Klinis',
            'roles' => ['super_admin', 'dokter', 'perawat'],
            'description' => 'Hasil pemeriksaan lab pasien.',
            'columns' => ['Pasien', 'Pemeriksaan', 'Hasil', 'Nilai Rujukan'],
            'rows' => [
                ['Siti Aminah', 'Gula darah puasa', '168 mg/dL', '70–100'],
                ['Agus Salim', 'Leukosit', '15.200 /µL', '4.000–10.000'],
            ],
        ],
        'farmasi' => [
            'label' => 'Resep Masuk (Farmasi)',
            'icon' => '⚗️',
            'group' => 'Penunjang',
            'roles' => ['super_admin', 'apoteker'],
            'description' => 'Antrian resep dari dokter untuk disiapkan.',
            'columns' => ['No. Resep', 'Pasien', 'Dokter', 'Status'],
            'rows' => [
                ['RSP-8812', 'Siti Aminah', 'dr. Demo Face', 'Disiapkan'],
                ['RSP-8807', 'Budi Santoso', 'dr. Andi Pratama', 'Siap diambil'],
            ],
        ],
        'stok-obat' => [
            'label' => 'Stok Obat',
            'icon' => '📦',
            'group' => 'Penunjang',
            'roles' => ['super_admin', 'apoteker'],
            'description' => 'Persediaan obat & alkes.',
            'columns' => ['Obat', 'Satuan', 'Stok', 'Status'],
            'rows' => [
                ['Metformin 500 mg', 'Tablet', '1.240', 'Aman'],
                ['Amlodipin 10 mg', 'Tablet', '86', 'Menipis'],
                ['Ceftriaxone 1 g', 'Vial', '310', 'Aman'],
            ],
        ],
        'kasir' => [
            'label' => 'Kasir & Billing',
            'icon' => '💳',
            'group' => 'Keuangan',
            'roles' => ['super_admin', 'kasir'],
            'description' => 'Tagihan pasien umum & asuransi.',
            'columns' => ['No. Tagihan', 'Pasien', 'Penjamin', 'Total', 'Status'],
            'rows' => [
                ['INV-2201', 'Budi Santoso', 'Umum', 'Rp 385.000', 'Belum bayar'],
                ['INV-2198', 'Dewi Lestari', 'Asuransi', 'Rp 1.250.000', 'Klaim'],
            ],
        ],
        'laporan' => [
            'label' => 'Laporan Keuangan',
            'icon' => '📊',
            'group' => 'Keuangan',
            'roles' => ['super_admin', 'kasir'],
            'description' => 'Rekap pendapatan harian.',
            'columns' => ['Tanggal', 'Rawat Jalan', 'Rawat Inap', 'Farmasi'],
            'rows' => [
                ['Hari ini', 'Rp 18,4 jt', 'Rp 42,1 jt', 'Rp 9,7 jt'],
                ['Kemarin', 'Rp 21,0 jt', 'Rp 39,8 jt', 'Rp 11,2 jt'],
            ],
        ],
    ],
];
