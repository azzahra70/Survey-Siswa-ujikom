<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Survei;

class SurveiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Masukkan data survei permanen Anda di sini
        Survei::create([
            'id' => 1,
            'dibuat_oleh' => 1, // Pastikan ID user/admin 1 sudah ada (atau sesuaikan ID-nya)
            'judul' => 'Evaluasi Karakter Siswa',
            'deskripsi' => 'Kuisioner harian evaluasi moral dan karakter belajar siswa.',
            'status_aktif' => true,
        ]);
    }
}
