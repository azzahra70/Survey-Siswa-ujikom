<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengingatSurvei extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika tidak mengikuti plural standard
    protected $table = 'pengingat_surveis';

    protected $fillable = [
        'siswa_id',
        'pesan',
        'sudah_dibaca',
    ];

    // Relasi balik ke model Siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
