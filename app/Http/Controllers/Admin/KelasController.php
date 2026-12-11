<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    private function getTahunAjaranOtomatis()
    {
        $tahunSekarang = date('Y');
        $bulanSekarang = date('n');

        if ($bulanSekarang >= 7) {
            $tahunDepan = $tahunSekarang + 1;
            return "{$tahunSekarang}/{$tahunDepan}";
        } else {
            $tahunLalu = $tahunSekarang - 1;
            return "{$tahunLalu}/{$tahunSekarang}";
        }
    }

    public function index()
    {
        $kelases = Kelas::latest()->paginate(5);
        return view('pages.admin.kelas.index', compact('kelases'));
    }

    public function create()
    {
        return view('pages.admin.kelas.create');
    }

    public function store(Request $request)
    {
        // Validasi dengan 'unique:kelas,nama_kelas' agar tidak bisa ada nama kelas yang sama persis
        $request->validate([
            'nama_kelas' => 'required|string|max:100|unique:kelas,nama_kelas',
        ], [
            'nama_kelas.unique' => 'Nama kelas ini sudah terdaftar! Gunakan pembeda seperti XII PPLG 1 atau XII PPLG 2.',
        ]);

        $data = $request->all();
        $data['tahun_ajaran'] = $this->getTahunAjaranOtomatis();

        Kelas::create($data);

        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas baru berhasil ditambahkan!');
    }

    public function edit(Kelas $kela)
    {
        return view('pages.admin.kelas.edit', ['kelas' => $kela]);
    }

    public function update(Request $request, Kelas $kela)
    {
        // Validasi unique dengan mengecualikan ID kelas yang sedang diedit saat ini
        $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kelas', 'nama_kelas')->ignore($kela->id),
            ],
        ], [
            'nama_kelas.unique' => 'Nama kelas ini sudah digunakan oleh kelas lain.',
        ]);

        $data = $request->all();
        $data['tahun_ajaran'] = $this->getTahunAjaranOtomatis();

        $kela->update($data);

        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas berhasil diperbarui!');
    }

    public function destroy(Kelas $kela)
    {
        // PROTEKSI: Cek apakah kelas masih memiliki siswa atau guru (wali kelas)
        if ($kela->siswas()->count() > 0 || $kela->gurus()->count() > 0) {
            return redirect()->route('admin.kelas.index')
                ->with('error', 'Gagal menghapus! Kelas ini masih memiliki siswa atau wali kelas (guru) yang terikat di dalamnya. Harap kosongkan terlebih dahulu.');
        }

        $kela->delete();

        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas berhasil dihapus dari sistem.');
    }
}
