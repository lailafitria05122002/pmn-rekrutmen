<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminProduksiController extends Controller
{
    public function dashboard()
    {
        return view('admin.produksi.dashboard');
    }

    // ✅ Arahkan langsung ke halaman Nilai Tes Pengalaman
    public function rekrutmen()
    {
        return view('admin.produksi.nilaipengalaman');
    }

    public function nilaiTesLapangan()
    {
        return view('admin.produksi.nilaiteslapangan');
    }

    public function nilaiPengalaman()
    {
        return view('admin.produksi.nilaipengalaman');
    }

    public function nilaiAkhir()
    {
        return view('admin.produksi.nilaiakhir');
    }

    public function approval()
    {
        return view('admin.produksi.approval');
    }
}
