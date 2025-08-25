<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lamaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lowongan_id',
        'status',
        'alasan_penolakan',
    ];

    // Relasi: Lamaran dimiliki oleh satu User (pelamar)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Lamaran terkait dengan satu Lowongan
    public function lowongan()
    {
        return $this->belongsTo(Lowongan::class);
    }
}
