<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Respons;

class JawabanController extends Controller
{
   // Di dalam JawabanController.php (Admin) pada method index()
public function index()
{
    // Tampilkan seluruh riwayat respons secara urut dari yang terbaru tanpa disaring unik
    $responsList = Respons::with(['siswa.user', 'jawabans'])
        ->latest('dikirim_pada') // atau latest('created_at')
        ->paginate(5);

    return view('pages.admin.jawaban.index', compact('responsList'));
}

    // Menampilkan detail jawaban siswa tertentu
    public function show(Respons $respons)
    {
        // Muat relasi siswa, jawaban, dan pertanyaan terkait
        $respons->load(['siswa.user', 'jawabans.pertanyaan', 'survei']);

        // Hitung total poin akumulasi dari seluruh jawaban (lama + baru)
        $totalPoin = $respons->jawabans->sum('nilai');
        $totalPertanyaan = $respons->jawabans->count();

        return view('pages.admin.jawaban.show', compact('respons', 'totalPoin', 'totalPertanyaan'));
    }

    // Menghapus data jawaban/respons
    public function destroy(Respons $respons)
    {
        $respons->jawabans()->delete();
        $respons->delete();

        return redirect()->route('admin.jawaban.index')->with('success', 'Data jawaban berhasil dihapus.');
    }
}
