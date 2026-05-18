<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deposit extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk mengizinkan kolom-kolom berikut diisi
    protected $fillable = [
        'user_id',
        'group_id',
        'amount',
        'note',
        'status',
    ];

    // Tambahkan relasi ke User agar kita bisa memanggil $deposit->user->name
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}