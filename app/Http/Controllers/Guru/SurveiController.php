<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Survei;

class SurveiController extends Controller
{
  public function index()
    {
        // Menampilkan daftar survei aktif yang dapat diakses oleh guru
        // Sesuaikan relasi eager loading (hapus 'pertanyaan' jika relasinya ada di dalam kategori)
        $surveis = Survei::with(['kategoris', 'pembuat'])
                         ->where('status_aktif', true)
                         ->latest()
                         ->paginate(10);

        return view('pages.guru.survei.index', compact('surveis'));
    }

    public function show($id)
    {
        // Ubah 'kategoris.pertanyaan' menjadi 'kategoris.pertanyaans' (menggunakan 's')
        $survei = Survei::with(['kategoris.pertanyaans', 'pembuat'])->findOrFail($id);
        
        return view('pages.guru.survei.show', compact('survei'));
    }
}
