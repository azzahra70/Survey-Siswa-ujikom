<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Survei;
use App\Models\Respons;
use App\Models\Pertanyaan;
use App\Models\Jawaban;
use Illuminate\Support\Facades\Auth;

class DashboardSiswaController extends Controller
{
   public function index()
    {
        $user = Auth::user();
        $siswa = $user->siswa ?? null;

        if (!$siswa) {
            return view('pages.siswa.dashboard', [
                'surveiTersedia' => 0,
                'surveiSelesai' => 0,
                'totalKeikutsertaan' => 0,
                'listSurvei' => collect(),
                'surveiSelesaiIds' => [],
            ]);
        }

        $listSurvei = Survei::where('status_aktif', true)->get();

        $surveiSelesaiCount = 0;
        $surveiTersediaCount = 0;
        $surveiSelesaiIds = [];

        foreach ($listSurvei as $survei) {
            // Cek apakah siswa sudah mengisi survei ini pada BULAN dan TAHUN sekarang
            $sudahIsiBulanIni = Respons::where('survei_id', $survei->id)
                ->where('siswa_id', $siswa->id)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->exists();

            if ($sudahIsiBulanIni) {
                // Jika sudah mengisi bulan ini
                $survei->status_pengerjaan = 'Sudah Selesai';
                $survei->bisa_dikerjakan = false;
                $surveiSelesaiCount++;
                $surveiSelesaiIds[] = $survei->id;
            } else {
                // Jika belum mengisi di bulan ini (otomatis reset saat berganti bulan)
                $survei->status_pengerjaan = 'Belum Mengerjakan';
                $survei->bisa_dikerjakan = true;
                $surveiTersediaCount++;
            }
        }

        $surveiTersedia = $surveiTersediaCount;
        $surveiSelesai = $surveiSelesaiCount;
        $totalKeikutsertaan = Survei::where('status_aktif', true)->count();

        return view('pages.siswa.dashboard', compact(
            'surveiTersedia',
            'surveiSelesai',
            'totalKeikutsertaan',
            'listSurvei',
            'surveiSelesaiIds'
        ));
    }
}