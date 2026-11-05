<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Siswa (Contoh)
        User::updateOrCreate(
            ['email' => 'siswa@gmail.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'siswa',
                'email_verified_at' => now(),
            ]
        );

        // Guru (Contoh)
        User::updateOrCreate(
            ['email' => 'guru@gmail.com'],
            [
                'name' => 'Pak Guru',
                'password' => Hash::make('password123'),
                'role' => 'guru',
                'email_verified_at' => now(),
            ]
        );
    }
}