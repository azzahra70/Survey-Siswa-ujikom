<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Exception;

class SiswaImportController extends Controller
{

    public function index()
    {
        return view('pages.admin.siswa.import');
    }

    /**
     * Memproses file CSV untuk import data siswa & otomatis kelola kelas.
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048',
        ], [
            'file.required' => 'Silakan pilih file CSV terlebih dahulu.',
            'file.mimes'    => 'Format file harus berformat .csv',
        ]);

        $file = $request->file('file');
        $fileData = fopen($file->getRealPath(), 'r');

        // Lewati baris pertama (header tabel CSV)
        fgetcsv($fileData);

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($fileData, 1000, ',')) !== FALSE) {
                // Format Kolom CSV: [0] Nama, [1] Email, [2] NISN, [3] Nama Kelas, [4] Password
                $nama      = trim($row[0] ?? '');
                $email     = trim($row[1] ?? '');
                $nisn      = trim($row[2] ?? '');
                $namaKelas = trim($row[3] ?? '');
                $password  = trim($row[4] ?? 'password123'); // Default password jika kosong

                // Lewati baris jika email, nama, atau kelas kosong
                if (empty($email) || empty($nama) || empty($namaKelas)) {
                    continue;
                }

                // 1. Cek apakah kelas sudah ada di database secara case-insensitive (mencegah double)
                $kelas = Kelas::whereRaw('LOWER(nama_kelas) = ?', [strtolower($namaKelas)])->first();

                // Jika kelas BELUM ADA, buat kelas baru secara otomatis dengan tahun ajaran dinamis
                if (!$kelas) {
                    $tahunSekarang = date('Y');
                    $tahunDepan = $tahunSekarang + 1;
                    $tahunAjaranOtomatis = $tahunSekarang . '/' . $tahunDepan; // Contoh: 2026/2027

                    $kelas = Kelas::create([
                        'nama_kelas'   => $namaKelas,
                        'tahun_ajaran' => $tahunAjaranOtomatis,
                    ]);
                }

                // 2. Buat atau update akun User untuk login siswa
                $user = User::updateOrCreate(
                    ['email' => $email],
                    [
                        'name'          => $nama,
                        'password'      => Hash::make($password), // Untuk keamanan autentikasi Laravel
                        'password_teks' => $password,             // Untuk menyimpan teks asli sandinya
                        'role'          => 'siswa',
                    ]
                );

                // 3. Hubungkan data ke tabel Siswa
                Siswa::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nisn'     => $nisn,
                        'kelas_id' => $kelas->id,
                        'status'   => 'aktif',
                    ]
                );
            }

            // Commit transaksi jika semua baris sukses
            DB::commit();
            fclose($fileData);

            return redirect()->route('admin.siswa.index')->with('success', 'Data siswa, sandi, dan sinkronisasi kelas berhasil diimport!');
        } catch (Exception $e) {
            // Batalkan semua perubahan jika terjadi error
            DB::rollBack();
            if (is_resource($fileData)) {
                fclose($fileData);
            }
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
