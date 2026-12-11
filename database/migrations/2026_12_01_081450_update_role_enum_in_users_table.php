<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'siswa', 'guru', 'wali kelas') NOT NULL DEFAULT 'siswa'");
        DB::table('users')->where('role', 'guru')->update(['role' => 'wali kelas']);
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'siswa', 'wali kelas') NOT NULL DEFAULT 'siswa'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'siswa', 'guru', 'wali kelas') NOT NULL DEFAULT 'siswa'");
        DB::table('users')->where('role', 'wali kelas')->update(['role' => 'guru']);
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'siswa', 'guru') NOT NULL DEFAULT 'siswa'");
    }
};
