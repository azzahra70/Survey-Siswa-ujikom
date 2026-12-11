<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pertanyaan extends Model
{
    use HasFactory;
protected $table = 'pertanyaan';

    // PASTIKAN MENGGUNAKAN 'teks_pertanyaan' DI SINI
    protected $fillable = [
        'survei_id',
        'kategori_id',
        'pertanyaan', 
    ];

    // Relasi ke Survei
    public function survei()
    {
        return $this->belongsTo(Survei::class, 'survei_id');
    }

    // Relasi ke Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
