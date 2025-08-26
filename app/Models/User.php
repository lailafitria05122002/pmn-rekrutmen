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
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function profil()
    {
        return $this->hasOne(Profil::class);
    }

    public function lamarans()
    {
        return $this->hasMany(Lamaran::class);
    }

    public function isEmailVerified()
    {
        return !is_null($this->email_verified_at);
    }

    public function isAdmin()
    {
        return in_array($this->role, ['admin_hrga', 'admin_she', 'admin_maintenance', 'admin_produksi']);
    }

    public function isPelamar()
    {
        return $this->role === 'pelamar';
    }
}