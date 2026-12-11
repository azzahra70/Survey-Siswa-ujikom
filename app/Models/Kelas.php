<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
  use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'tahun_ajaran',
    ];

    // Relasi ke Siswa
    public function siswas()
    {
        return $this->hasMany(Siswa::class, 'kelas_id');
    }

    // Relasi ke Guru (Wali Kelas)
    public function gurus()
    {
        return $this->hasMany(Guru::class, 'kelas_id');
    }
}