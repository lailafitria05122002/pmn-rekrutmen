<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelamar extends Model
{
    use HasFactory;

    // Jika tabel yang digunakan tidak bernama "pelamars", tambahkan nama tabelnya:
    // protected $table = 'nama_tabel';

    protected $fillable = [
        'nama',
        'posisi',
        'email',
        'hp',
        'alamat',
        'pendidikan',
        'sosial',
        'cv',
        'ijazah',
        'tambahan',
        'sertif',
        'status_verifikasi',
    ];
}
