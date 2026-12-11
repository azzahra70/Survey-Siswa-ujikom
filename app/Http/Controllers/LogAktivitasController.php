<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index()
    {
        // Mengambil semua log aktivitas dari lintas user dengan relasi 'user'
        $logs = LogAktivitas::with('user')->latest()->paginate(5);

        return view('pages.admin.log-aktivitas.index', compact('logs'));
    }

    public function reset()
    {
        LogAktivitas::truncate();

        return redirect()->route('admin.log-aktivitas.index')
            ->with('success', 'Semua riwayat log aktivitas berhasil dibersihkan!');
    }
}
