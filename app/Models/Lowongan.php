<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Lowongan extends Model
{
    use HasFactory;

    protected $fillable = [
        'posisi',
        'deskripsi',
        'departement',
        'batas_akhir',
        'status',
        'foto'
    ];

    protected $casts = [
        'batas_akhir' => 'datetime'
    ];

    public function getBatasAkhirFormattedAttribute()
    {
        return $this->batas_akhir ? $this->batas_akhir->format('d M Y') : null;
    }

    public function getIsExpiredAttribute()
    {
        return $this->batas_akhir && Carbon::parse($this->batas_akhir)->isPast();
    }

    public function getIsActiveAttribute()
    {
        return $this->batas_akhir >= Carbon::now()->toDateString() && $this->status === 'aktif' && !$this->is_expired;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'aktif')
                    ->where('batas_akhir', '>=', Carbon::now()->toDateString());
    }
    
    public function getFotoUrlAttribute()
    {
        if ($this->foto) {
            return asset('storage/lowongans/' . $this->foto);
        }
        return asset('images/default-job.jpg');
    }

    public function canApply()
    {
        return $this->is_active && !$this->is_expired;
    }
}