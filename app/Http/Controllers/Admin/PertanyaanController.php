<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pertanyaan;
use App\Models\Kategori;

class PertanyaanController extends Controller
{
    public function index()
    {
        $pertanyaans = Pertanyaan::with(['survei', 'kategori'])->paginate(5);
        return view('pages.admin.pertanyaan.index', compact('pertanyaans'));
    }

    public function create()
    {
        $kategoris = Kategori::with('survei')->get();
        return view('pages.admin.pertanyaan.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'pertanyaan'  => 'required|string', // Name pada form input tetap 'pertanyaan'
        ]);

        $kategori = Kategori::with('survei')->findOrFail($request->kategori_id);

        if ($kategori->survei && $kategori->survei->status_aktif) {
            return redirect()->back()
                ->with('error', 'Gagal! Survei ini sedang aktif. Segala perubahan (tambah/edit/hapus) dikunci.')
                ->withInput();
        }

        // UBAH DARI 'pertanyaan' MENJADI 'teks_pertanyaan'
        Pertanyaan::create([
            'survei_id'       => $kategori->survei_id,
            'kategori_id'     => $request->kategori_id,
            'pertanyaan' => $request->pertanyaan, 
        ]);

        return redirect()->route('admin.pertanyaan.index')->with('success', 'Pertanyaan survei berhasil ditambahkan.');
    }

    public function edit(Pertanyaan $pertanyaan)
    {
        // PROTEKSI EDIT: Jika survei aktif, tolak akses edit
        if ($pertanyaan->survei && $pertanyaan->survei->status_aktif) {
            return redirect()->route('admin.pertanyaan.index')
                ->with('error', 'Akses ditolak! Pertanyaan tidak dapat diedit karena survei sedang aktif.');
        }

        $kategoris = Kategori::with('survei')->get();
        return view('pages.admin.pertanyaan.edit', compact('pertanyaan', 'kategoris'));
    }

    public function update(Request $request, Pertanyaan $pertanyaan)
    {
        // PROTEKSI UPDATE: Pastikan survei tidak aktif saat disimpan
        if ($pertanyaan->survei && $pertanyaan->survei->status_aktif) {
            return redirect()->route('admin.pertanyaan.index')
                ->with('error', 'Gagal memperbarui! Survei sedang dalam status aktif.');
        }

        $request->validate([
            'kategori_id'     => 'required|exists:kategori,id',
            'pertanyaan' => 'required|string',
        ]);

        $kategori = Kategori::findOrFail($request->kategori_id);

        $pertanyaan->update([
            'survei_id'       => $kategori->survei_id,
            'kategori_id'     => $request->kategori_id,
            'pertanyaan'  => $request->pertanyaan,
        ]);

        return redirect()->route('admin.pertanyaan.index')->with('success', 'Pertanyaan survei berhasil diperbarui.');
    }

    public function destroy(Pertanyaan $pertanyaan)
    {
        // PROTEKSI DELETE: Jika survei aktif, hapus diblokir
        if ($pertanyaan->survei && $pertanyaan->survei->status_aktif) {
            return redirect()->route('admin.pertanyaan.index')
                ->with('error', 'Gagal menghapus! Pertanyaan dikunci karena survei sedang aktif.');
        }

        $pertanyaan->delete();

        return redirect()->route('admin.pertanyaan.index')->with('success', 'Pertanyaan survei berhasil dihapus.');
    }
}
