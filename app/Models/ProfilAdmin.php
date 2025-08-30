<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilAdmin extends Model
{
    use HasFactory;

    protected $table = 'profil_admin';

    protected $fillable = [
        'user_id',
        'address',
        'phone',
        'tanggal_lahir',
        'sosmed',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
} 