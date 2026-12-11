<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Survei;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::with('survei')->latest()->paginate(5);
        return view('pages.admin.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        $surveis = Survei::all();
        return view('pages.admin.kategori.create', compact('surveis'));
    }

    public function store(Request $request)
    {
        // Validasi: Cek apakah survei induk yang dipilih sedang berstatus aktif
        $survei = Survei::find($request->survei_id);
        if ($survei && $survei->status_aktif) {
            return redirect()->back()->withInput()->with('error', 'Tidak dapat menambah kategori karena survei sedang aktif!');
        }

        $request->validate([
            'survei_id'     => 'required|exists:survei,id',
            'nama_kategori' => 'required|string|max:225',
            'label_a'       => 'nullable|string|max:255',
            'label_b'       => 'nullable|string|max:255',
            'label_c'       => 'nullable|string|max:255',
            'label_d'       => 'nullable|string|max:255',
        ]);

        Kategori::create([
            'survei_id'     => $request->survei_id,
            'nama_kategori' => $request->nama_kategori,
            'label_a'       => $request->label_a,
            'label_b'       => $request->label_b,
            'label_c'       => $request->label_c,
            'label_d'       => $request->label_d,
        ]);

        return redirect()->route('admin.kategori.index')->with('success', 'Data kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        // Validasi: Cegah masuk halaman edit jika survei induknya aktif
        if ($kategori->survei && $kategori->survei->status_aktif) {
            return redirect()->route('admin.kategori.index')->with('error', 'Tidak dapat mengedit kategori karena survei sedang aktif!');
        }

        $surveis = Survei::all();
        return view('pages.admin.kategori.edit', compact('kategori', 'surveis'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        // Validasi: Cegah update jika survei induknya aktif
        if ($kategori->survei && $kategori->survei->status_aktif) {
            return redirect()->route('admin.kategori.index')->with('error', 'Tidak dapat memperbarui kategori karena survei sedang aktif!');
        }

        // Validasi jika admin memindahkan kategori ke survei lain yang juga berstatus aktif
        $surveiBaru = Survei::find($request->survei_id);
        if ($surveiBaru && $surveiBaru->status_aktif) {
            return redirect()->back()->withInput()->with('error', 'Tidak dapat memindahkan kategori ke survei yang sedang aktif!');
        }

        $request->validate([
            'survei_id'     => 'required|exists:survei,id',
            'nama_kategori' => 'required|string|max:225',
            'label_a'       => 'nullable|string|max:255',
            'label_b'       => 'nullable|string|max:255',
            'label_c'       => 'nullable|string|max:255',
            'label_d'       => 'nullable|string|max:255',
        ]);

        $kategori->update([
            'survei_id'     => $request->survei_id,
            'nama_kategori' => $request->nama_kategori,
            'label_a'       => $request->label_a,
            'label_b'       => $request->label_b,
            'label_c'       => $request->label_c,
            'label_d'       => $request->label_d,
        ]);

        return redirect()->route('admin.kategori.index')->with('success', 'Data kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        // Validasi: Cegah hapus jika survei induknya aktif
        if ($kategori->survei && $kategori->survei->status_aktif) {
            return redirect()->route('admin.kategori.index')->with('error', 'Tidak dapat menghapus kategori karena survei sedang aktif!');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Data kategori berhasil dihapus.');
    }
}
