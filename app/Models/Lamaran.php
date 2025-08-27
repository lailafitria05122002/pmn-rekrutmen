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
        'status_verifikasi', 
        'catatan_admin',      
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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

    // Helper methods untuk status verifikasi
    public function isDiterimaVerifikasi()
    {
        return $this->status_verifikasi === 'diterima';
    }

    public function isDitolakVerifikasi()
    {
        return $this->status_verifikasi === 'ditolak';
    }

    public function isBelumDiverifikasi()
    {
        return $this->status_verifikasi === 'belum';
    }

    // Scope untuk filter berdasarkan status verifikasi
    public function scopeVerifikasiDiterima($query)
    {
        return $query->where('status_verifikasi', 'diterima');
    }

    public function scopeVerifikasiDitolak($query)
    {
        return $query->where('status_verifikasi', 'ditolak');
    }

    public function scopeBelumDiverifikasi($query)
    {
        return $query->where('status_verifikasi', 'belum');
    }
}