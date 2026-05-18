<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;

    /**
     * Mendaftarkan kolom yang diizinkan untuk diisi (Mass Assignment)
     */
    protected $fillable = [
        'name',
        'group_code',
    ];

    /**
     * Relasi ke tabel users (Satu Grup punya Banyak Anggota)
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }
}