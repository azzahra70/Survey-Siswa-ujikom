<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';

    protected $fillable = [
        'user_id',
        'kelas_id',
        'nip',
        'status_wali_kelas',
    ];

    protected $casts = [
        'status_wali_kelas' => 'boolean',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Kelas (sebagai Wali Kelas)
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}