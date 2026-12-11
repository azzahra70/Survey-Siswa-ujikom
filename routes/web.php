<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Guru\DashboardGuruController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KelasController as AdminKelasController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\GuruController as AdminGuruController;
use App\Http\Controllers\Admin\SiswaController as AdminSiswaController;
use App\Http\Controllers\Admin\SurveiController as AdminSurveiController;
use App\Http\Controllers\Admin\LaporanGlobalController;
use App\Http\Controllers\Admin\PertanyaanController;
use App\Http\Controllers\Admin\AdminHasilController;
use App\Http\Controllers\Guru\SurveiController as GuruSurveiController;
use App\Http\Controllers\WaliKelasController;
use App\Http\Controllers\SurveiSiswaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Controllers\Admin\SiswaImportController;


// Halaman Utama: Redirect otomatis berdasarkan status login & role
// Halaman Utama / Redirect Dashboard Global
Route::get('/dashboard', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    $role = Auth::user()->role;
    return match ($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'siswa' => redirect()->route('siswa.dashboard'),
        'wali kelas'  => redirect()->route('guru.dashboard'),
        default      => abort(403, 'Role tidak dikenali: ' . ($role ?: 'KOSONG')),
    };
})->middleware(['auth'])->name('dashboard');

Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'siswa' => redirect()->route('siswa.dashboard'),
            'wali kelas'  => redirect()->route('guru.dashboard'),
            default      => abort(403, 'Role tidak dikenali: ' . ($role ?: 'KOSONG')),
        };
    }
    return redirect()->route('login');
});

// Group Route khusus Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/siswa/import', [SiswaImportController::class, 'index'])->name('siswa.import');
    Route::post('/siswa/import', [SiswaImportController::class, 'store'])->name('siswa.import.store');
    Route::get('/siswa/export', [AdminSiswaController::class, 'export'])->name('siswa.export');

    Route::resource('kelas', AdminKelasController::class);
    Route::resource('kategori', AdminKategoriController::class);
    Route::resource('pertanyaan', PertanyaanController::class);
    Route::resource('guru', AdminGuruController::class);
    Route::delete('/siswa/destroy-all', [AdminSiswaController::class, 'destroyAll'])->name('siswa.destroyAll');
    Route::resource('siswa', AdminSiswaController::class);
    Route::resource('survei', AdminSurveiController::class);
    Route::get('/jawaban', [App\Http\Controllers\Admin\JawabanController::class, 'index'])->name('jawaban.index');
    Route::get('/jawaban/{respons}', [App\Http\Controllers\Admin\JawabanController::class, 'show'])->name('jawaban.show');
    Route::delete('/jawaban/{respons}', [App\Http\Controllers\Admin\JawabanController::class, 'destroy'])->name('jawaban.destroy');
    Route::get('/laporan-global', [LaporanGlobalController::class, 'index'])->name('laporan.index');
    // Rute untuk Hasil Survei (Sesuai dengan folder hasil/)
    // Rute Hasil Survei
    Route::get('/laporan/statistik-kelas', [LaporanGlobalController::class, 'statistikKelas'])->name('laporan.statistikKelas');
    Route::get('/laporan/rekap-kelas/pdf', [LaporanGlobalController::class, 'exportPdf'])->name('laporan.rekapKelasPdf');
    Route::get('/laporan/rekap-kelas', [LaporanGlobalController::class, 'rekapKelas'])->name('laporan.rekapKelas');
    Route::get('/hasil', [AdminHasilController::class, 'index'])->name('hasil.index');
    Route::get('/hasil/{id}', [AdminHasilController::class, 'show'])->name('hasil.show');
    Route::post('/laporan/ingatkan/{id}', [LaporanGlobalController::class, 'kirimPengingat'])->name('laporan.ingatkan');
    Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])->name('log-aktivitas.index');
    Route::delete('/log-aktivitas/reset', [LogAktivitasController::class, 'reset'])->name('log-aktivitas.reset');
});

// Group Route khusus Siswa
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Siswa\DashboardSiswaController::class, 'index'])->name('dashboard');

    Route::get('/survei/{survei}', [App\Http\Controllers\Siswa\SurveiSiswaController::class, 'show'])->name('survei.show');
    Route::post('/survei/{survei}', [App\Http\Controllers\Siswa\SurveiSiswaController::class, 'store'])->name('survei.store');
    Route::get('/survei/{survei}/selesai', [App\Http\Controllers\Siswa\SurveiSiswaController::class, 'selesai'])->name('survei.selesai');
    Route::get('/riwayat', [App\Http\Controllers\Siswa\SurveiSiswaController::class, 'riwayat'])->name('riwayat');
    Route::get('/riwayat/{id}', [App\Http\Controllers\Siswa\SurveiSiswaController::class, 'showRiwayat'])->name('riwayat.show');
   Route::post('/notifikasi/{id}/read', [App\Http\Controllers\Siswa\SurveiSiswaController::class, 'markAsRead'])->name('notif.read');
});

// Group Route khusus Guru
Route::middleware(['auth', 'role:wali kelas'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [DashboardGuruController::class, 'index'])->name('dashboard');

    Route::get('/survei', [GuruSurveiController::class, 'index'])->name('survei.index');
    Route::get('/kelas/belum-mengisi', [WaliKelasController::class, 'belumMengisi'])->name('kelas.belum-mengisi');
    Route::get('/kelas/siswa', [WaliKelasController::class, 'siswa'])->name('kelas.siswa');
    Route::get('/kelas/grafik', [WaliKelasController::class, 'grafik'])->name('kelas.grafik');
    Route::get('/kelas/siswa/{id}', [WaliKelasController::class, 'showSiswa'])->name('kelas.siswa.detail');
    Route::get('/kelas/ekspor', [WaliKelasController::class, 'ekspor'])->name('kelas.ekspor');
    Route::post('/kelas/ingatkan/{id}', [LaporanGlobalController::class, 'kirimPengingat'])->name('belum-mengisi.ingatkan');
    Route::get('/kelas/rekap', [WaliKelasController::class, 'rekapKelas'])->name('kelas.rekap');
});

// Route Profil Pengguna (Bisa diakses semua user yang login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// File Route Autentikasi bawaan Breeze
require __DIR__ . '/auth.php';
