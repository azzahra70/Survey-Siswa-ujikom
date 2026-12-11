<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
   use HasFactory;

    protected $table = 'kategori';

    protected $fillable = [
        'survei_id',
        'nama_kategori',
        'label_a',
        'label_b',
        'label_c',
        'label_d',
    ];

    // Relasi: Kategori ini milik satu Survei
    public function survei()
    {
        return $this->belongsTo(Survei::class, 'survei_id');
    }

    public function pertanyaans()
    {
        return $this->hasMany(Pertanyaan::class, 'kategori_id');
    }
}