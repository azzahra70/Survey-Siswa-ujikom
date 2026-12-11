<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Survei;
use App\Models\Siswa;
use App\Models\Respons;


class DashboardController extends Controller
{
    public function index()
    {
        $totalSurvei   = Survei::count();
        $surveiPending = Survei::where('status_aktif', false)->count();

        // Data Siswa
        $totalSiswa         = Siswa::count();
        $totalSiswaAktif    = Siswa::where('status', 'aktif')->count();
        // Sesuaikan jika status non-aktif menggunakan nilai selain 'aktif' (misal: 'nonaktif', 'pending', dll)
        $totalSiswaNonAktif = Siswa::where('status', '!=', 'aktif')->count();

        // Total Responden Masuk
        $totalRespons  = Respons::count();

        // Ambil 5 survei terbaru untuk tabel
        $survei = Survei::with('pembuat')->latest()->take(5)->get();

        return view('pages.admin.dashboard', compact(
            'totalSurvei',
            'surveiPending',
            'totalSiswa',
            'totalSiswaAktif',
            'totalSiswaNonAktif',
            'totalRespons',
            'survei'
        ));
    }
}
