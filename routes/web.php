<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\KelasController as AdminKelasController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\GuruController as AdminGuruController;
use App\Http\Controllers\Admin\SiswaController as AdminSiswaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Utama: Redirect otomatis berdasarkan status login & role
Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'siswa' => redirect()->route('siswa.dashboard'),
            'guru'  => redirect()->route('guru.dashboard'),
            default => redirect()->route('login'),
        };
    }
    return redirect()->route('login');
});

// Group Route khusus Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('pages.admin.dashboard');
    })->name('dashboard');

    Route::resource('kelas', AdminKelasController::class);
    Route::resource('kategori', AdminKategoriController::class);
    Route::resource('guru', AdminGuruController::class);
    Route::resource('siswa', AdminController::class);
});

// Group Route khusus Siswa
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', function () {
        return view('pages.siswa.dashboard');
    })->name('dashboard');
});

// Group Route khusus Guru (Opsional jika nanti ada dashboard guru)
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', function () {
        return view('pages.guru.dashboard');
    })->name('dashboard');
});

// Route Profil Pengguna (Bisa diakses semua user yang login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// File Route Autentikasi bawaan Breeze
require __DIR__.'/auth.php';