<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Survei;
use App\Models\Kategori;
use App\Models\LogAktivitas;

class SurveiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil data survei beserta relasi kategori dan pembuat
        $survei = Survei::with(['kategoris', 'pembuat'])->latest()->paginate(10);
        return view('pages.admin.survei.index', compact('survei'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.admin.survei.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status_aktif' => 'nullable|boolean',
        ]);

        $survei = Survei::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'status_aktif' => $request->has('status_aktif') ? true : false,
            'dibuat_oleh' => Auth::id(), // Otomatis ambil ID admin yang sedang login
        ]);

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aksi' => 'CREATE',
            'deskripsi_aktivitas' => 'Membuat survei baru dengan judul: ' . $survei->judul,
        ]);

        return redirect()->route('admin.survei.index')->with('success', 'Survei berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $survei = Survei::findOrFail($id);
        return view('pages.admin.survei.edit', compact('survei'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Survei $survei)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status_aktif' => 'nullable|boolean',
        ]);

        $statusAktifBaru = $request->has('status_aktif') ? true : false;

        // Jika status berubah dari tidak aktif menjadi AKTIF, 
        // atau jika survei ini di-update saat sedang aktif, perbarui tanggalnya menggunakan touch()
        if ($statusAktifBaru && !$survei->status_aktif) {
            // Jika sistem Anda mengharuskan hanya 1 survei yang aktif dalam satu waktu, 
            // nonaktifkan survei lain terlebih dahulu:
            Survei::where('id', '!=', $survei->id)->update(['status_aktif' => false]);
        }

        $survei->fill([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'status_aktif' => $statusAktifBaru,
        ]);

        // Jika status aktif bernilai true, perbarui timestamp updated_at ke waktu saat ini secara real-time
        if ($statusAktifBaru) {
            $survei->touch();
        }

        $survei->save();

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aksi' => 'UPDATE',
            'deskripsi_aktivitas' => 'Memperbarui dan mengaktifkan survei: ' . $survei->judul,
        ]);

        return redirect()->route('admin.survei.index')->with('success', 'Survei berhasil diperbarui.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Survei $survei)
    {
        $judulSurvei = $survei->judul;

        // Hapus survei (kategori di dalamnya ikut terhapus otomatis karena cascade di migrasi/relasi)
        $survei->delete();

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aksi' => 'DELETE',
            'deskripsi_aktivitas' => 'Menghapus survei: ' . $judulSurvei,
        ]);

        return redirect()->route('admin.survei.index')->with('success', 'Survei berhasil dihapus.');
    }
}
