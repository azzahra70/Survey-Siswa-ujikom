<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Respons extends Model
{
    use HasFactory;

    // Tentukan nama tabel karena bentuknya singular/tidak jamak
    protected $table = 'respons';

    protected $fillable = [
        'survei_id',
        'siswa_id',
        'dikirim_pada',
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

    public function jawabans()
    {
        return $this->hasMany(Jawaban::class, 'respons_id');
    }
}
