<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;
use App\Models\SesiSurvei;
use App\Models\PengingatSurvei;
use App\Models\Respons;
use App\Models\Survei;
use App\Models\Pertanyaan;
use App\Models\Jawaban;

class WaliKelasController extends Controller
{
    public function siswa()
    {
        $guru = Auth::user()->guru;
        $siswas = collect();

        if ($guru && !empty($guru->kelas_id)) {
            $siswas = Siswa::with(['user', 'kelas'])
                ->where('kelas_id', $guru->kelas_id)
                ->get();

            $surveiAktif = Survei::where('status_aktif', true)->first();

            $siswas->each(function ($siswa) use ($surveiAktif) {
                // Jika siswa non-aktif
                if ($siswa->status !== 'aktif') {
                    $siswa->status_survei = 'Non-Aktif';
                    return;
                }

                if (!$surveiAktif) {
                    $siswa->status_survei = 'Belum Mengerjakan';
                    return;
                }

                // Cek apakah sudah mengisi di BULAN dan TAHUN berjalan
                $sudahIsiBulanIni = Respons::where('survei_id', $surveiAktif->id)
                    ->where('siswa_id', $siswa->id)
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->exists();

                $siswa->status_survei = $sudahIsiBulanIni ? 'Sudah Selesai' : 'Belum Mengerjakan';
            });
        }

        return view('pages.guru.kelas.siswa', compact('siswas'));
    }

    public function ekspor()
{
    $guru = Auth::user()->guru;
    if (!$guru || empty($guru->kelas_id)) {
        return back()->with('error', 'Data kelas tidak ditemukan.');
    }

    // Eager load relasi kelas
    $siswas = Siswa::with(['user', 'kelas'])
        ->where('kelas_id', $guru->kelas_id)
        ->where('status', 'aktif')
        ->get();

    $namaKelas = $guru->kelas->nama_kelas ?? 'Kelas';
    $filename = "Daftar_Siswa_" . str_replace(' ', '_', $namaKelas) . "_" . date('Y-m-d') . ".csv";

    $headers = [
        "Content-type"        => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    $callback = function () use ($siswas, $namaKelas) {
        $file = fopen('php://output', 'w');
        
        // Tambahkan kolom 'Kelas' di header CSV
        fputcsv($file, ['No', 'Nama Siswa', 'NISN', 'Kelas', 'Status']);

        foreach ($siswas as $index => $siswa) {
            fputcsv($file, [
                $index + 1,
                $siswa->user->name ?? '-',
                $siswa->nisn ?? '-',
                $siswa->kelas->nama_kelas ?? $namaKelas, // Menampilkan nama kelas siswa
                'Aktif'
            ]);
        }
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}

    public function showSiswa($id)
    {
        $siswa = Siswa::with(['user', 'kelas', 'respons.jawabans.pertanyaan'])
            ->where('id', $id)
            ->firstOrFail();

        return view('pages.guru.kelas.detail-siswa', compact('siswa'));
    }

   public function belumMengisi()
{
    $guru = Auth::user()->guru;

    if (!$guru || !$guru->kelas_id) {
        return redirect()->route('guru.dashboard')->with('error', 'Data kelas wali kelas belum diatur.');
    }

    $surveiAktif = Survei::with('pertanyaan')->where('status_aktif', true)->first();

    if (!$surveiAktif) {
        return view('pages.guru.kelas.belum-mengisi', ['siswas' => collect()]);
    }

    // Ambil semua siswa aktif di kelas
    $muridAktif = Siswa::with(['user', 'kelas'])
        ->where('kelas_id', $guru->kelas_id)
        ->where('status', 'aktif')
        ->get();

    // Petakan status survei untuk setiap siswa (Menampilkan yang sudah maupun belum mengisi)
    $siswas = $muridAktif->map(function ($siswa) use ($surveiAktif) {
        $responsBulanIni = Respons::where('survei_id', $surveiAktif->id)
            ->where('siswa_id', $siswa->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->latest()
            ->first();

        if (!$responsBulanIni) {
            $siswa->status_survei = 'Belum Mengisi';
        } else {
            // Cek apakah ada pertanyaan baru yang ditambahkan setelah siswa mengisi terakhir kali
            $jumlahPertanyaanSurvei = $surveiAktif->pertanyaan->count();
            $jumlahJawabanSiswa = \App\Models\Jawaban::where('respons_id', $responsBulanIni->id)->count();

            if ($jumlahJawabanSiswa < $jumlahPertanyaanSurvei) {
                $siswa->status_survei = 'Ada Pertanyaan Baru';
            } else {
                $siswa->status_survei = 'Sudah Selesai';
            }
        }

        return $siswa;
    });

    return view('pages.guru.kelas.belum-mengisi', compact('siswas'));
}

    public function grafik()
    {
        $guru = Auth::user()->guru;
        $surveiAktif = Survei::where('status_aktif', true)->first();

        $jumlahSudah = 0;
        $jumlahBelum = 0;

        if ($guru && $guru->kelas_id) {
            // Ambil khusus siswa AKTIF di kelas tersebut
            $siswas = Siswa::where('kelas_id', $guru->kelas_id)
                ->where('status', 'aktif')
                ->get();

            foreach ($siswas as $siswa) {
                if (!$surveiAktif) {
                    $jumlahBelum++;
                    continue;
                }

                // Cek status berdasarkan bulan & tahun berjalan
                $sudahIsiBulanIni = Respons::where('survei_id', $surveiAktif->id)
                    ->where('siswa_id', $siswa->id)
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->exists();

                if ($sudahIsiBulanIni) {
                    $jumlahSudah++;
                } else {
                    $jumlahBelum++;
                }
            }
        }

        return view('pages.guru.kelas.grafik', compact('jumlahSudah', 'jumlahBelum'));
    }

    public function rekapKelas(Request $request)
    {
        $guru = Auth::user()->guru;

        if (!$guru || empty($guru->kelas_id)) {
            return redirect()->route('guru.dashboard')->with('error', 'Data kelas wali kelas belum diatur.');
        }

        // Ambil kelas yang dibina oleh guru ini saja
        $kelasId = $guru->kelas_id;
        $kelases = \App\Models\Kelas::where('id', $kelasId)->get();

        // Ambil tahun dari request, default ke tahun sekarang jika kosong
        $tahun = $request->input('tahun', date('Y'));
        
        // Rentang tahun pilihan untuk dropdown (misal 3 tahun ke belakang)
        $daftarTahun = [date('Y'), date('Y') - 1, date('Y') - 2];

        // Ambil semua siswa aktif di kelas wali kelas tersebut
        $siswas = Siswa::with(['user', 'kelas'])
            ->where('kelas_id', $kelasId)
            ->where('status', 'aktif')
            ->get();

        // Ambil survei aktif saat ini untuk informasi di view
        $surveiAktif = Survei::where('status_aktif', true)->first();

        // Petakan matriks bulan (1 sampai 12) untuk setiap siswa
        $siswas->each(function ($siswa) use ($tahun) {
            // Ambil daftar bulan di mana siswa ini pernah mengirimkan respons pada tahun tersebut
            $bulanSelesai = Respons::where('siswa_id', $siswa->id)
                ->whereYear('created_at', $tahun)
                ->selectRaw('MONTH(created_at) as bulan')
                ->pluck('bulan')
                ->unique()
                ->toArray();

            $siswa->bulan_selesai = $bulanSelesai;
            $siswa->total_pengerjaan = count($bulanSelesai);
        });

        return view('pages.guru.kelas.rekap-kelas', compact(
            'kelases', 
            'kelasId', 
            'tahun', 
            'daftarTahun', 
            'siswas', 
            'surveiAktif'
        ));
    }
}
