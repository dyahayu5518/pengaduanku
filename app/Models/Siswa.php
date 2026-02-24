<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Aspirasi;

class Siswa extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi
     */
    protected $fillable = [
        'nis',
        'kelas',
        'user_id',
    ];

    /**
     * Relasi ke user
     * 1 siswa milik 1 user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke aspirasi
     * 1 siswa bisa punya banyak aspirasi
     */
    public function aspirasi()
    {
        return $this->hasMany(Aspirasi::class);
    }
}
