<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::with(['user', 'kelas']);

        // Filter berdasarkan Kelas jika ada
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $siswas = $query->latest()->paginate(5)->withQueryString();
        $kelases = Kelas::all();

        return view('pages.admin.siswa.index', compact('siswas', 'kelases'));
    }

    public function create()
    {
        $kelases = Kelas::all();
        return view('pages.admin.siswa.create', compact('kelases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'nisn'     => 'required|string|max:50|unique:siswa,nisn',
            'kelas_id' => 'required|exists:kelas,id',
            'status'   => 'required|in:aktif,non-aktif',
        ]);

        DB::transaction(function () use ($request) {
            // 1. Buat Akun User Siswa (Termasuk password_teks)
            $user = User::create([
                'name'          => $request->name,
                'email'         => $request->email,
                'password'      => Hash::make($request->password),
                'password_teks' => $request->password, // Terekam otomatis
                'role'          => 'siswa',
            ]);

            // 2. Buat Data Detail Siswa
            Siswa::create([
                'user_id'  => $user->id,
                'kelas_id' => $request->kelas_id,
                'nisn'     => $request->nisn,
                'status'   => $request->status,
            ]);
        });

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa)
    {
        // Memuat relasi user, kelas, dan respons survei untuk halaman detail admin
        $siswa->load(['user', 'kelas', 'respons.jawabans.pertanyaan']);
        
        return view('pages.admin.siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        $siswa->load(['user', 'kelas']);
        $kelases = Kelas::all();
        return view('pages.admin.siswa.edit', compact('siswa', 'kelases'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email,' . $siswa->user_id,
            'password' => 'nullable|string|min:8',
            'nisn'     => 'required|string|max:50|unique:siswa,nisn,' . $siswa->id,
            'kelas_id' => 'required|exists:kelas,id',
            'status'   => 'required|in:aktif,non-aktif',
        ]);

        DB::transaction(function () use ($request, $siswa) {
            // 1. Update User
            $userData = [
                'name'  => $request->name,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
                $userData['password_teks'] = $request->password; // Update password teks jika diubah
            }

            $siswa->user->update($userData);

            // 2. Update Siswa
            $siswa->update([
                'nisn'     => $request->nisn,
                'kelas_id' => $request->kelas_id,
                'status'   => $request->status,
            ]);
        });

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        DB::transaction(function () use ($siswa) {
            // Hapus akun User (Otomatis menghapus data Siswa via cascade)
            $siswa->user->delete();
        });

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    public function destroyAll()
    {
        DB::transaction(function () {
            // Ambil semua user_id siswa yang ada
            $userIds = Siswa::pluck('user_id');

            // Hapus data siswa terlebih dahulu
            Siswa::query()->delete();

            // Hapus akun user yang memiliki role 'siswa'
            User::whereIn('id', $userIds)->where('role', 'siswa')->delete();
        });

        return redirect()->route('admin.siswa.index')->with('success', 'Semua data siswa berhasil dibersihkan.');
    }

    public function export()
    {
        $fileName = 'data_siswa_' . date('Y-m-d_H-i-s') . '.csv';
        
        $siswas = Siswa::with(['user', 'kelas'])->get();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($siswas) {
            $file = fopen('php://output', 'w');
            
            // Header Kolom CSV
            fputcsv($file, ['Nama', 'Email', 'NISN', 'Nama Kelas', 'Password Teks', 'Status']);

            // Data Baris Siswa
            foreach ($siswas as $item) {
                fputcsv($file, [
                    $item->user->name ?? '-',
                    $item->user->email ?? '-',
                    $item->nisn,
                    $item->kelas->nama_kelas ?? '-',
                    $item->user->password_teks ?? '-', // Mengambil password teks asli
                    $item->status,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}