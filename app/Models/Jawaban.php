<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jawaban extends Model
{
    use HasFactory;

    // Tentukan nama tabel secara eksplisit karena bentuknya singular
    protected $table = 'jawaban';

    protected $fillable = [
        'respons_id',
        'pertanyaan_id',
        'nilai',
    ];

    // Relasi ke tabel Respons
    public function respons()
    {
        return $this->belongsTo(Respons::class, 'respons_id');
    }

    // Relasi ke tabel Pertanyaan
    public function pertanyaan()
    {
        return $this->belongsTo(Pertanyaan::class, 'pertanyaan_id');
    }
}
