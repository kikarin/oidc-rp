<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            // PIN pegawai: identitas yang sama di semua aplikasi RS. Dipakai untuk
            // mencocokkan user saat login SSO (claim `pin` dari Portal Face Login).
            $table->string('pin', 50)->nullable()->unique()->after('username');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['pin']);
            $table->dropColumn('pin');
        });
    }
};
