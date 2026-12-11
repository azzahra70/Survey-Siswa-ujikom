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
        $guru = Guru::with(['user', 'kelas'])->latest()->paginate(5);
        return view('pages.admin.guru.index', compact('guru'));
    }

    public function create()
    {
        // Ambil ID kelas yang sudah memiliki wali kelas agar tidak bisa dipilih ganda
        $kelasSudahAdaWali = Guru::whereNotNull('kelas_id')->pluck('kelas_id')->toArray();
        $kelases = Kelas::whereNotIn('id', $kelasSudahAdaWali)->get();

        return view('pages.admin.guru.create', compact('kelases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'nip'      => 'required|string|unique:guru,nip',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'kelas_id' => 'required|exists:kelas,id|unique:guru,kelas_id', // Diubah dari kelases ke kelas
        ], [
            'nip.unique'      => 'NIP ini sudah terdaftar oleh guru lain.',
            'email.unique'    => 'Alamat email ini sudah digunakan.',
            'kelas_id.unique' => 'Kelas ini sudah memiliki wali kelas.',
            'kelas_id.exists' => 'Pilihan kelas tidak valid.',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name'          => $request->name,
                'email'         => $request->email,
                'password'      => Hash::make($request->password),
                'password_teks' => $request->password,
                'role'          => 'wali kelas',
            ]);

            Guru::create([
                'user_id'  => $user->id,
                'nip'      => $request->nip,
                'kelas_id' => $request->kelas_id,
            ]);

            DB::commit();
            return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $guru = Guru::with('user')->findOrFail($id);

        $kelasSudahAdaWali = Guru::whereNotNull('kelas_id')->where('id', '!=', $guru->id)->pluck('kelas_id')->toArray();
        $kelases = Kelas::whereNotIn('id', $kelasSudahAdaWali)->get();

        return view('pages.admin.guru.edit', compact('guru', 'kelases'));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'nip'      => 'required|string|unique:guru,nip,' . $guru->id,
            'email'    => 'required|email|unique:users,email,' . $guru->user_id,
            'password' => 'nullable|string|min:8',
            'kelas_id' => 'required|exists:kelas,id|unique:guru,kelas_id,' . $guru->id, // Diubah dari kelases ke kelas
        ], [
            'nip.unique'      => 'NIP ini sudah terdaftar.',
            'email.unique'    => 'Email ini sudah digunakan.',
            'kelas_id.unique' => 'Kelas ini sudah memiliki wali kelas lain.',
            'kelas_id.exists' => 'Pilihan kelas tidak valid.',
        ]);

        DB::beginTransaction();
        try {
            $user = User::findOrFail($guru->user_id);
            $userData = [
                'name'  => $request->name,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
                $userData['password_teks'] = $request->password;
            }

            $user->update($userData);

            $guru->update([
                'nip'      => $request->nip,
                'kelas_id' => $request->kelas_id,
            ]);

            DB::commit();
            return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $guru = Guru::findOrFail($id);
            $user = User::find($guru->user_id);

            $guru->delete();
            if ($user) {
                $user->delete();
            }

            DB::commit();
            return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menghapus data.');
        }
    }

    public function show($id)
    {
        $guru = Guru::with(['user', 'kelas'])->findOrFail($id);
        return view('pages.admin.guru.show', compact('guru'));
    }
}
