<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    use HasFactory;

    protected $table = 'log_aktivitas';

    protected $fillable = [
        'user_id',
        'aksi',
        'deskripsi_aktivitas',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reset()
    {
        // Mengosongkan seluruh tabel log aktivitas
        \App\Models\LogAktivitas::truncate();

        return redirect()->route('admin.log-aktifitas.index')
            ->with('success', 'Semua riwayat log aktivitas berhasil dibersihkan!');
    }
}
