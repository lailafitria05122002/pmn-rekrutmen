<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Lowongan;

class LowonganSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'Mekanik',
            'Operator Excavator',
            'Welder',
            'Staff GA',
            'Driver Dump Truck',
            'Geologist',
            'Operator Dozer',
            'Operator Grader',
            'Admin Produksi'
        ];

        foreach ($data as $judul) {
            Lowongan::updateOrCreate(
                ['slug' => Str::slug($judul)],
                [
                    'judul' => $judul,
                    'slug' => Str::slug($judul),
                    'deskripsi' => 'Deskripsi pekerjaan untuk ' . $judul . '.'
                ]
            );
        }
    }
}
