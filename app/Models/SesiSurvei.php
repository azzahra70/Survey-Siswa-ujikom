<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SesiSurvei extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika tidak plural secara default
    protected $table = 'sesi_survei';

    protected $fillable = [
        'survei_id',
        'siswa_id',
        'status_pengerjaan', 
    ];

    // Relasi ke Siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    // Relasi ke Survei
    public function survei()
    {
        return $this->belongsTo(Survei::class, 'survei_id');
    }
}
