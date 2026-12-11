<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Survei;
use App\Models\Siswa;
use App\Models\Respons;

class DashboardGuruController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Ambil data relasi guru yang sedang login
        $guru = $user->guru; 
        $kelasId = $guru ? $guru->kelas_id : null;

        $totalSiswaKelas = 0;
        $siswaAktif = 0;
        $siswaNonAktif = 0;
        $totalMasukan = 0;

        if ($kelasId) {
            // 1. Filter query siswa khusus berdasarkan kelas guru yang login
            $querySiswa = Siswa::where('kelas_id', $kelasId);
            
            $totalSiswaKelas = (clone $querySiswa)->count();
            
            // Hitung siswa aktif dan non-aktif di kelas tersebut
            $siswaAktif = (clone $querySiswa)->where('status', 'aktif')->count(); 
            $siswaNonAktif = (clone $querySiswa)->where('status', 'non-aktif')->count();

            // 2. Filter total masukan/respons HANYA dari siswa yang ada di kelas guru tersebut
            $siswaIdsKelas = $querySiswa->pluck('id');
            $totalMasukan = Respons::whereIn('siswa_id', $siswaIdsKelas)->count();
        }

        // Statistik Survei
        $totalSurvei = Survei::count();
        $jumlahSurveiAktif = Survei::where('status_aktif', true)->count();
        
        // Daftar survei terbaru
        $surveiTerbaru = Survei::latest()->take(5)->get();

        return view('pages.guru.dashboard', compact(
            'totalSiswaKelas', 
            'siswaAktif', 
            'siswaNonAktif', 
            'totalSurvei', 
            'jumlahSurveiAktif', 
            'totalMasukan', 
            'surveiTerbaru',
            'guru'
        ));
    }
}