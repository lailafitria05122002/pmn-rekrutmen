<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PelamarProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'pendidikan',
        'cv',
        'ijazah',
        'sertifikat',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
