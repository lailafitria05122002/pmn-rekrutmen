<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminSheController extends Controller
{
    public function dashboard()
    {
        return view('admin.she.dashboardshe'); // ✅ arahkan ke folder yang benar
    }

    public function verifikasiBerkas()
    {
        return view('admin.she.rekrutmenshe'); // ✅
    }

    public function nilaiTesLapangan()
    {
        $pelamars = [
            ['nama' => 'Prasetya Hidayanto', 'posisi' => 'Operator Excavator'],
            ['nama' => 'Umaya Gunawan', 'posisi' => 'Operator Excavator'],
            ['nama' => 'Baktiadi Prasasta', 'posisi' => 'Operator Excavator'],
            ['nama' => 'Bagus Andriawan', 'posisi' => 'Operator Excavator'],
            ['nama' => 'Dirja Prasasta', 'posisi' => 'Operator Excavator'],
        ];

        return view('admin.she.nilaiteslapanganshe', compact('pelamars')); // ✅
    }

    public function nilaiTesPengalaman()
    {
        $pelamars = [
            ['nama' => 'Prasetya Hidayanto', 'posisi' => 'Operator Excavator'],
            ['nama' => 'Umaya Gunawan', 'posisi' => 'Operator Excavator'],
            ['nama' => 'Baktiadi Prasasta', 'posisi' => 'Operator Excavator'],
        ];

        return view('admin.she.nilaitespengalamanshe', compact('pelamars')); // ✅
    }

    public function nilaiAkhir()
    {
        $pelamars = [
            ['nama' => 'Prasetya Hidayanto', 'posisi' => 'Operator Excavator'],
            ['nama' => 'Umaya Gunawan', 'posisi' => 'Operator Excavator'],
            ['nama' => 'Baktiadi Prasasta', 'posisi' => 'Operator Excavator'],
            ['nama' => 'Bagus Andriawan', 'posisi' => 'Operator Excavator'],
            ['nama' => 'Dirja Prasasta', 'posisi' => 'Operator Excavator'],
        ];

        return view('admin.she.nilaiakhirshe', compact('pelamars')); // ✅
    }

    public function approval()
    {
        $pelamars = [
            ['nama' => 'Prasetya Hidayanto', 'posisi' => 'Operator Excavator'],
            ['nama' => 'Baktiadi Prasasta', 'posisi' => 'Operator Excavator'],
        ];

        return view('admin.she.approvalshe', compact('pelamars')); // ✅
    }
}
