<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Survei;
use App\Models\Respons;
use App\Models\Jawaban;
use App\Models\Pertanyaan;
use App\Models\Kelas;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class AdminHasilController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $kelasId = $request->input('kelas_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $responsList = Respons::with(['survei', 'siswa.user', 'siswa.kelas', 'jawabans'])
            ->when($search, function ($query, $search) {
                $query->whereHas('siswa.user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->when($kelasId, function ($query, $kelasId) {
                $query->whereHas('siswa', function ($q) use ($kelasId) {
                    $q->where('kelas_id', $kelasId);
                });
            })
            ->when($startDate, function ($query, $startDate) {
                $query->whereDate('created_at', '>=', $startDate);
            })
            ->when($endDate, function ($query, $endDate) {
                $query->whereDate('created_at', '<=', $endDate);
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $kelasList = Kelas::all();

        return view('pages.admin.hasil.index', compact('responsList', 'kelasList'));
    }

    public function show($id)
    {
        $respons = Respons::with(['survei', 'siswa.user', 'siswa.kelas', 'jawabans.pertanyaan'])
            ->findOrFail($id);

        return view('pages.admin.hasil.show', compact('respons'));
    }
}
