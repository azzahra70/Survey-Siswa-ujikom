<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'user_id',
        'kelas_id',
        'nisn',
        'status',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function sesiSurveis()
    {
        return $this->hasMany(SesiSurvei::class, 'siswa_id');
    }

    public function respons()
    {
        return $this->hasMany(Respons::class, 'siswa_id');
    }

    public function pengingatSurveis()
    {
        return $this->hasMany(PengingatSurvei::class, 'siswa_id');
    }
}
