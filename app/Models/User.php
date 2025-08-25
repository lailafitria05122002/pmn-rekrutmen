<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'otp_code',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // ✅ Relasi ke profil pelamar (ganti dengan nama model yang sesuai: Profil atau PelamarProfile)
    public function profil()
    {
        return $this->hasOne(Profil::class); // Ganti jika model kamu bernama PelamarProfile
    }

    // ✅ Relasi ke lamaran-lamaran
    public function lamarans()
    {
        return $this->hasMany(Lamaran::class);
    }
}
