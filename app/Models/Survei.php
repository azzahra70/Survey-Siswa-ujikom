<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Survei extends Model
{
   use HasFactory;

    protected $table = 'survei';
    protected $guarded = ['id'];

    protected $fillable = [
        'judul',
        'deskripsi',
        'status_aktif',
        'dibuat_oleh',
    ];

    // Relasi: Satu Survei memiliki banyak Kategori
    public function kategoris()
    {
        return $this->hasMany(Kategori::class, 'survei_id');
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function pertanyaan()
    {
        return $this->hasMany(Pertanyaan::class, 'survei_id');
    }

    public function sesiSurveis()
    {
        return $this->hasMany(SesiSurvei::class, 'survei_id');
    }

    public function respons()
    {
        return $this->hasMany(Respons::class, 'survei_id');
    }
}
