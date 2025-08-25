<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lowongan;

class PelamarLowonganController extends Controller
{
    public function index()
    {
        $lowongans = Lowongan::latest()->get();
        return view('pelamar.lowongan.index', compact('lowongans'));
    }

    public function show($slug)
    {
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();
        return view('pelamar.lowongan.show', compact('lowongan'));
    }
}
