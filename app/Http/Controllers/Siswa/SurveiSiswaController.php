<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Survei;
use App\Models\Respons;
use App\Models\Jawaban;
use App\Models\Pertanyaan;
use Illuminate\Support\Facades\Auth;

class SurveiSiswaController extends Controller
{
    public function show($id)
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Data siswa tidak ditemukan.');
        }

        $survei = Survei::with(['kategoris.pertanyaans'])->findOrFail($id);

        // Cek apakah siswa SUDAH mengisi survei ini pada BULAN dan TAHUN sekarang
        $sudahIsiBulanIni = Respons::where('survei_id', $survei->id)
            ->where('siswa_id', $siswa->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->exists();

        if ($sudahIsiBulanIni) {
            return redirect()->route('siswa.dashboard')
                ->with('info', 'Anda sudah menyelesaikan survei ini untuk bulan ' . now()->translatedFormat('F Y') . '.');
        }

        // Acak urutan pertanyaan pada setiap kategori agar tidak monoton
        $survei->kategoris->each(function ($kategori) {
            $kategori->setRelation('pertanyaans', $kategori->pertanyaans->shuffle());
        });

        // Pastikan survei memiliki soal
        $adaSoalTersedia = $survei->kategoris->contains(function ($kategori) {
            return $kategori->pertanyaans->count() > 0;
        });

        if (!$adaSoalTersedia) {
            return redirect()->route('siswa.dashboard')->with('info', 'Belum ada pertanyaan pada survei ini.');
        }

        return view('pages.siswa.survei.show', compact('survei'));
    }

    public function store(Request $request, Survei $survei)
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Data siswa tidak ditemukan.');
        }

        // Mencegah pengiriman ganda (double submit) di bulan yang sama
        $sudahIsiBulanIni = Respons::where('survei_id', $survei->id)
            ->where('siswa_id', $siswa->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->exists();

        if ($sudahIsiBulanIni) {
            return redirect()->route('siswa.dashboard')
                ->with('info', 'Anda sudah mengirimkan jawaban untuk bulan ini.');
        }

        $jawabanData = $request->input('jawaban', []);

        if (empty($jawabanData)) {
            return redirect()->back()->with('error', 'Silakan isi setidaknya satu jawaban terlebih dahulu.');
        }

        // Simpan sesi respons baru (otomatis mencatat tanggal/bulan pengisian saat ini)
        $respons = Respons::create([
            'survei_id' => $survei->id,
            'siswa_id'  => $siswa->id,
        ]);

        foreach ($jawabanData as $pertanyaanId => $teksJawaban) {
            if (!empty($teksJawaban)) {
                Jawaban::create([
                    'respons_id'    => $respons->id,
                    'pertanyaan_id' => $pertanyaanId,
                    'nilai'         => $teksJawaban,
                ]);
            }
        }

        return redirect()->route('siswa.survei.selesai', $survei->id);
    }

    public function selesai(Survei $survei)
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return redirect()->route('siswa.dashboard');
        }

        $responsTerakhir = Respons::where('survei_id', $survei->id)
            ->where('siswa_id', $siswa->id)
            ->with(['jawabans.pertanyaan.kategori'])
            ->latest()
            ->first();

        return view('pages.siswa.survei.selesai', compact('survei', 'responsTerakhir'));
    }

    public function riwayat()
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Data siswa tidak ditemukan.');
        }

        // Setiap pengisian bulanan akan tampil terpisah berdasarkan waktu dibuat (created_at)
        $riwayatList = Respons::where('siswa_id', $siswa->id)
            ->with(['survei', 'jawabans'])
            ->latest('created_at')
            ->paginate(10);

        return view('pages.siswa.riwayat.index', compact('riwayatList'));
    }

    public function showRiwayat($id)
    {
        $siswa = Auth::user()->siswa;

        $respons = Respons::where('id', $id)
            ->where('siswa_id', $siswa->id)
            ->with(['survei', 'jawabans.pertanyaan'])
            ->findOrFail($id);

        return view('pages.siswa.riwayat.show', compact('respons'));
    }

    public function markAsRead($id)
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return response()->json(['success' => false], 404);
        }

        $notif = \App\Models\PengingatSurvei::where('id', $id)
            ->where('siswa_id', $siswa->id)
            ->first();

        if ($notif) {
            $notif->update(['sudah_dibaca' => true]);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }
}