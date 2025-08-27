<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lamaran extends Model
{
    use HasFactory;

    // Status constants
    const STATUS_MENUNGGU = 'menunggu';
    const STATUS_DITERIMA = 'diterima';
    const STATUS_DITOLAK = 'ditolak';
    const STATUS_PROSES = 'proses';

    // Status Verifikasi constants
    const VERIFIKASI_BELUM = 'belum';
    const VERIFIKASI_DITERIMA = 'diterima';
    const VERIFIKASI_DITOLAK = 'ditolak';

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

    // Boot method untuk set default values
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($lamaran) {
            if (empty($lamaran->status)) {
                $lamaran->status = self::STATUS_MENUNGGU;
            }
            if (empty($lamaran->status_verifikasi)) {
                $lamaran->status_verifikasi = self::VERIFIKASI_BELUM;
            }
        });
    }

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

    // Helper methods untuk status
    public function isMenunggu()
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    public function isDiterima()
    {
        return $this->status === self::STATUS_DITERIMA;
    }

    public function isDitolak()
    {
        return $this->status === self::STATUS_DITOLAK;
    }

    public function isProses()
    {
        return $this->status === self::STATUS_PROSES;
    }

    // Helper methods untuk status verifikasi
    public function isDiterimaVerifikasi()
    {
        return $this->status_verifikasi === self::VERIFIKASI_DITERIMA;
    }

    public function isDitolakVerifikasi()
    {
        return $this->status_verifikasi === self::VERIFIKASI_DITOLAK;
    }

    public function isBelumDiverifikasi()
    {
        return $this->status_verifikasi === self::VERIFIKASI_BELUM;
    }

    // Scope untuk filter berdasarkan status
    public function scopeMenunggu($query)
    {
        return $query->where('status', self::STATUS_MENUNGGU);
    }

    public function scopeDiterima($query)
    {
        return $query->where('status', self::STATUS_DITERIMA);
    }

    public function scopeDitolak($query)
    {
        return $query->where('status', self::STATUS_DITOLAK);
    }

    public function scopeProses($query)
    {
        return $query->where('status', self::STATUS_PROSES);
    }

    // Scope untuk filter berdasarkan status verifikasi
    public function scopeVerifikasiDiterima($query)
    {
        return $query->where('status_verifikasi', self::VERIFIKASI_DITERIMA);
    }

    public function scopeVerifikasiDitolak($query)
    {
        return $query->where('status_verifikasi', self::VERIFIKASI_DITOLAK);
    }

    public function scopeBelumDiverifikasi($query)
    {
        return $query->where('status_verifikasi', self::VERIFIKASI_BELUM);
    }

    // Accessor untuk display status
    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            self::STATUS_MENUNGGU => 'Menunggu',
            self::STATUS_DITERIMA => 'Diterima',
            self::STATUS_DITOLAK => 'Ditolak',
            self::STATUS_PROSES => 'Dalam Proses',
            default => 'Unknown'
        };
    }

    public function getStatusVerifikasiDisplayAttribute()
    {
        return match($this->status_verifikasi) {
            self::VERIFIKASI_BELUM => 'Belum Diverifikasi',
            self::VERIFIKASI_DITERIMA => 'Diverifikasi - Diterima',
            self::VERIFIKASI_DITOLAK => 'Diverifikasi - Ditolak',
            default => 'Unknown'
        };
    }

    // Method untuk mengubah status
    public function updateStatus($newStatus, $reason = null)
    {
        $this->status = $newStatus;
        if ($reason && in_array($newStatus, [self::STATUS_DITOLAK])) {
            $this->alasan_penolakan = $reason;
        }
        $this->save();
    }

    public function updateStatusVerifikasi($newStatus, $note = null)
    {
        $this->status_verifikasi = $newStatus;
        if ($note) {
            $this->catatan_admin = $note;
        }
        $this->save();
    }
}