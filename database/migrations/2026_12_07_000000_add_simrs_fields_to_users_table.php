<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('username', 100)->nullable()->unique()->after('name');
            // Role klinis/bisnis disimpan di aplikasi RS, BUKAN di Portal Face Login.
            $table->string('role', 50)->default('pendaftaran')->after('password');
            $table->string('nip', 50)->nullable()->after('role');
            $table->string('unit', 100)->nullable()->after('nip');
            $table->boolean('is_active')->default(true)->after('unit');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'role', 'nip', 'unit', 'is_active']);
        });
    }
};
