<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Survei;
use App\Models\Respons;
use App\Models\Jawaban;
use App\Models\User;
use App\Models\Pertanyaan;
use App\Models\PengingatSurvei;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanGlobalController extends Controller
{
  public function index(Request $request)
    {
        $siswaAktif = Siswa::where('status', 'aktif')->count();
        $siswaNonAktif = Siswa::where('status', 'non-aktif')->count();
        $totalSurvei = Survei::count();
        $totalRespons = Respons::count();
        $kelases = \App\Models\Kelas::all(); // <-- Tambahkan ini agar variabel $kelases tersedia

        $surveiAktif = Survei::where('status_aktif', true)->first();

        if (!$surveiAktif) {
            $semuaSiswa = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 5);
            $jumlahSudah = 0;
            $jumlahBelum = 0;
            $monthlyData = [];

            return view('pages.admin.laporan.index', compact(
                'siswaAktif', 'siswaNonAktif', 'totalSurvei', 'totalRespons', 
                'semuaSiswa', 'jumlahSudah', 'jumlahBelum', 'monthlyData', 'kelases'
            ));
        }

        // Query dasar siswa aktif dengan relasi user & kelas
        $query = Siswa::with(['user', 'kelas'])->where('status', 'aktif');

        // Fitur Pencarian 
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nisn', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('kelas', function($kelasQuery) use ($search) {
                      $kelasQuery->where('nama_kelas', 'like', "%{$search}%");
                  });
            });
        }

        $semuaSiswa = $query->paginate(5)->withQueryString();

        $semuaDataSiswaAktif = Siswa::where('status', 'aktif')->get();
        $jumlahSudah = 0;
        $jumlahBelum = 0;

        $semuaDataSiswaAktif->each(function ($siswa) use ($surveiAktif, &$jumlahSudah, &$jumlahBelum) {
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
        });

        $semuaSiswa->getCollection()->each(function ($siswa) use ($surveiAktif) {
            $sudahIsiBulanIni = Respons::where('survei_id', $surveiAktif->id)
                ->where('siswa_id', $siswa->id)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->exists();

            if ($sudahIsiBulanIni) {
                $siswa->status_pengerjaan = 'completed'; 
            } else {
                $siswa->status_pengerjaan = 'belum'; 
            }
        });

        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $completedCount = Respons::where('survei_id', $surveiAktif->id)
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();

            $monthlyData[] = [
                'bulan' => $month->translatedFormat('F Y'),
                'sudah' => $completedCount,
                'belum' => max(0, $siswaAktif - $completedCount) 
            ];
        }

        return view('pages.admin.laporan.index', compact(
            'siswaAktif', 'siswaNonAktif', 'totalSurvei', 'totalRespons', 
            'semuaSiswa', 'jumlahSudah', 'jumlahBelum', 'monthlyData', 'kelases' // <-- Sertakan di sini
        ));
    }

    public function kirimPengingat($id)
    {
        $siswa = Siswa::findOrFail($id);
        $surveiAktif = Survei::where('status_aktif', true)->first();

        if ($surveiAktif) {
            PengingatSurvei::create([
                'siswa_id' => $siswa->id,
                'survei_id' => $surveiAktif->id,
                'pesan' => 'Halo ' . optional($siswa->user)->name . ', mohon segera selesaikan pengisian survei aktif ya!',
                'sudah_dibaca' => false,
            ]);
        }

        return redirect()->back()->with('success', 'Pengingat berhasil dikirimkan ke siswa.');
    }

    public function ingatkan($id)
    {
        return $this->kirimPengingat($id);
    }

    public function rekapKelas(Request $request)
    {
        $kelases = Kelas::orderBy('nama_kelas', 'asc')->get();
        $surveiAktif = Survei::where('status_aktif', true)->first();

        // Filter default: Kelas pertama & Tahun saat ini
        $kelasId = $request->input('kelas_id', $kelases->first()->id ?? null);
        $tahun = $request->input('tahun', now()->year);

        $siswas = collect();

        if ($kelasId && $surveiAktif) {
            // Ambil seluruh siswa aktif di kelas tersebut
            $siswas = Siswa::with('user')
                ->where('kelas_id', $kelasId)
                ->where('status', 'aktif')
                ->get()
                ->map(function ($siswa) use ($surveiAktif, $tahun) {
                    // Ambil semua bulan (1-12) di mana siswa ini sudah mengisi pada tahun terpilih
                    $bulanSelesai = Respons::where('survei_id', $surveiAktif->id)
                        ->where('siswa_id', $siswa->id)
                        ->whereYear('created_at', $tahun)
                        ->pluck('created_at')
                        ->map(fn($date) => (int) $date->format('n')) // Mengambil angka bulan (1-12)
                        ->unique()
                        ->toArray();

                    $siswa->bulan_selesai = $bulanSelesai;
                    $siswa->total_pengerjaan = count($bulanSelesai); // Hitung total berapa kali mengerjakan
                    return $siswa;
                })
                ->sortBy(fn($siswa) => $siswa->user->name ?? '');
        }

        // Daftar tahun untuk dropdown filter (misal 3 tahun terakhir)
        $daftarTahun = range(now()->year, now()->year - 2);

        return view('pages.admin.laporan.rekap-kelas', compact(
            'kelases', 'siswas', 'kelasId', 'tahun', 'daftarTahun', 'surveiAktif'
        ));
    }

    public function exportPdf(Request $request)
    {
        $kelasId = $request->input('kelas_id');
        $tahun = $request->input('tahun', now()->year);

        $kelas = \App\Models\Kelas::findOrFail($kelasId);
        $surveiAktif = Survei::where('status_aktif', true)->first();

        $siswas = Siswa::with('user')
            ->where('kelas_id', $kelasId)
            ->where('status', 'aktif')
            ->get()
            ->map(function ($siswa) use ($surveiAktif, $tahun) {
                $bulanSelesai = Respons::where('survei_id', $surveiAktif->id ?? 0)
                    ->where('siswa_id', $siswa->id)
                    ->whereYear('created_at', $tahun)
                    ->pluck('created_at')
                    ->map(fn($date) => (int) $date->format('n'))
                    ->unique()
                    ->toArray();

                $siswa->bulan_selesai = $bulanSelesai;
                $siswa->total_pengerjaan = count($bulanSelesai);
                return $siswa;
            })
            ->sortBy(fn($siswa) => $siswa->user->name ?? '');

        return view('pages.admin.laporan.pdf-rekap-kelas', compact('kelas', 'siswas', 'tahun', 'surveiAktif'));
    }
public function statistikKelas(Request $request)
    {
        $kelases = \App\Models\Kelas::orderBy('nama_kelas', 'asc')->get();
        $tahun = $request->input('tahun', now()->year);
        $bulanPilih = $request->input('bulan', now()->month); // Default bulan saat ini
        $surveiAktif = Survei::where('status_aktif', true)->first();

        $labels = [];
        $dataCounts = [];
        $colors = [];
        $colorPalette = ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#3b82f6', '#8b5cf6', '#ec4899', '#14b8a6'];

        if ($surveiAktif) {
            foreach ($kelases as $index => $kelas) {
                $siswaIds = Siswa::where('kelas_id', $kelas->id)->pluck('id');

                // Hitung total respons siswa di kelas ini pada tahun & bulan yang dipilih
                $count = Respons::where('survei_id', $surveiAktif->id)
                    ->whereIn('siswa_id', $siswaIds)
                    ->whereYear('created_at', $tahun)
                    ->whereMonth('created_at', $bulanPilih)
                    ->count();

                $labels[] = $kelas->nama_kelas;
                $dataCounts[] = $count;
                $colors[] = $colorPalette[$index % count($colorPalette)];
            }
        }

        $daftarTahun = range(now()->year, now()->year - 2);
        $daftarBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return view('pages.admin.laporan.statistik-kelas', compact(
            'kelases', 'tahun', 'bulanPilih', 'daftarTahun', 'daftarBulan', 'surveiAktif', 'labels', 'dataCounts', 'colors'
        ));
    }
}
