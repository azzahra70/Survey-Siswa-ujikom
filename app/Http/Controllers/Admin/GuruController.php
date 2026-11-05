<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::with(['user', 'kelas'])->latest()->paginate(10);
        return view('pages.admin.guru.index', compact('gurus'));
    }

    public function create()
    {
        $kelases = Kelas::all();
        return view('pages.admin.guru.create', compact('kelases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|string|email|max:255|unique:users,email',
            'password'          => 'required|string|min:8',
            'nip'               => 'required|string|max:50|unique:guru,nip',
            'status_wali_kelas' => 'required|boolean',
            'kelas_id'          => 'nullable|required_if:status_wali_kelas,1|exists:kelas,id',
        ]);

        DB::transaction(function () use ($request) {
            // 1. Buat Akun User Guru
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'guru',
            ]);

            // 2. Buat Data Guru
            Guru::create([
                'user_id'           => $user->id,
                'nip'               => $request->nip,
                'status_wali_kelas' => $request->status_wali_kelas,
                'kelas_id'          => $request->status_wali_kelas ? $request->kelas_id : null,
            ]);
        });

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function edit(Guru $guru)
    {
        $guru->load(['user', 'kelas']);
        $kelases = Kelas::all();
        return view('pages.admin.guru.edit', compact('guru', 'kelases'));
    }

    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|string|email|max:255|unique:users,email,' . $guru->user_id,
            'password'          => 'nullable|string|min:8',
            'nip'               => 'required|string|max:50|unique:guru,nip,' . $guru->id,
            'status_wali_kelas' => 'required|boolean',
            'kelas_id'          => 'nullable|required_if:status_wali_kelas,1|exists:kelas,id',
        ]);

        DB::transaction(function () use ($request, $guru) {
            // 1. Update Data User
            $userData = [
                'name'  => $request->name,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $guru->user->update($userData);

            // 2. Update Data Guru
            $guru->update([
                'nip'               => $request->nip,
                'status_wali_kelas' => $request->status_wali_kelas,
                'kelas_id'          => $request->status_wali_kelas ? $request->kelas_id : null,
            ]);
        });

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Guru $guru)
    {
        DB::transaction(function () use ($guru) {
            // Hapus akun User (Otomatis menghapus data Guru karena cascade delete)
            $guru->user->delete();
        });

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil dihapus.');
    }
}