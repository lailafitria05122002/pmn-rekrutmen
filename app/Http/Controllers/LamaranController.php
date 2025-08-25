<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Lamaran;
use App\Models\Lowongan;

class LamaranController extends Controller
{
    /**
     * Menampilkan semua lamaran milik user yang sedang login.
     */
    public function index()
    {
        $user = Auth::user();
        $lamarans = Lamaran::with('lowongan')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('lamaran', compact('lamarans'));

    }

    /**
     * Proses pelamar mengirim lamaran ke lowongan tertentu.
     */
    public function store(Request $request, $slug)
    {
        $user = Auth::user();
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();

        // Cek apakah user sudah melamar ke lowongan ini
        $existing = Lamaran::where('user_id', $user->id)
                    ->where('lowongan_id', $lowongan->id)
                    ->first();

        if ($existing) {
            return redirect()->back()->with('warning', 'Kamu sudah melamar lowongan ini.');
        }

        // Simpan lamaran baru
        Lamaran::create([
            'user_id' => $user->id,
            'lowongan_id' => $lowongan->id,
            'status' => 'diproses',
        ]);

        return redirect()->route('pelamar.lamaran')->with('success', 'Lamaran berhasil dikirim.');
    }

    /**
     * Admin mengubah status lamaran (misalnya: diterima, ditolak)
     */
    public function updateStatus(Request $request, $id)
    {
        $lamaran = Lamaran::findOrFail($id);

        $request->validate([
            'status' => 'required|in:diproses,diterima,ditolak',
            'alasan_penolakan' => 'nullable|string',
        ]);

        $lamaran->status = $request->status;
        $lamaran->alasan_penolakan = $request->status == 'ditolak' ? $request->alasan_penolakan : null;
        $lamaran->save();

        return back()->with('success', 'Status lamaran berhasil diperbarui.');
    }
}
