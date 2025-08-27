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

    public function hasCompleteProfile(): bool
    {
        if (!$this->profil) {
            return false;
        }

        $profil = $this->profil;

        $requiredFields = [
            'dob',
            'education', 
            'address',
            'phone'
        ];

        foreach ($requiredFields as $field) {
            if (empty($profil->$field)) {
                return false;
            }
        }

        
        if (empty($profil->cv)) {
            return false;
        }

        return true;
    }

    public function getMissingProfileFields(): array
    {
        $missing = [];
        
        if (!$this->profil) {
            return [
                'Profil belum dibuat',
                'Tanggal Lahir', 
                'Pendidikan Terakhir',
                'Alamat',
                'Nomor HP',
                'CV'
            ];
        }

        $profil = $this->profil;
        
        if (empty($profil->dob)) {
            $missing[] = 'Tanggal Lahir';
        }
        
        if (empty($profil->education)) {
            $missing[] = 'Pendidikan Terakhir';
        }
        
        if (empty($profil->address)) {
            $missing[] = 'Alamat';
        }
        
        if (empty($profil->phone)) {
            $missing[] = 'Nomor HP';
        }
        
        if (empty($profil->cv)) {
            $missing[] = 'CV';
        }

        return $missing;
    }

    public function getProfileCompletionPercentage(): int
    {
        if (!$this->profil) {
            return 0;
        }

        $totalFields = 5;
        $completedFields = 0;
        $profil = $this->profil;

        if (!empty($profil->dob)) $completedFields++;
        if (!empty($profil->education)) $completedFields++;
        if (!empty($profil->address)) $completedFields++;
        if (!empty($profil->phone)) $completedFields++;
        if (!empty($profil->cv)) $completedFields++;

        return round(($completedFields / $totalFields) * 100);
    }
}