<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Lowongan;
use App\Models\Lamaran;

class LowonganController extends Controller
{
    /**
     * Menampilkan daftar lowongan untuk pelamar
     */
    public function index()
    {
        $lowongans = Lowongan::where('is_active', true)
            ->latest()
            ->get();

        return view('lowongan.index', compact('lowongans'));
    }

    /**
     * Menampilkan detail lowongan
     */
    public function show($slug)
    {
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();
        
        $user = Auth::user();
        $sudahMelamar = false;
        $profileComplete = true;
        $missingFields = [];

        if ($user && $user->isPelamar()) {
            // Cek apakah sudah melamar
            $sudahMelamar = Lamaran::where('user_id', $user->id)
                ->where('lowongan_id', $lowongan->id)
                ->exists();

            // Cek kelengkapan profil
            $profileComplete = $user->hasCompleteProfile();
            
            if (!$profileComplete) {
                $missingFields = $user->getMissingProfileFields();
            }
        }

        return view('lowongan.detail', compact(
            'lowongan', 
            'sudahMelamar', 
            'profileComplete', 
            'missingFields'
        ));
    }

    /**
     * Process lamaran - dengan validasi profil
     */
    public function apply(Request $request, $slug)
    {
        $user = Auth::user();
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();

        // Validasi role user
        if (!$user->isPelamar()) {
            return redirect()->back()->with('error', 'Hanya pelamar yang dapat melamar lowongan.');
        }

        // Validasi profil lengkap
        if (!$user->hasCompleteProfile()) {
            $missingFields = $user->getMissingProfileFields();
            $message = 'Profil Anda belum lengkap. Silakan lengkapi: ' . implode(', ', $missingFields);
            
            return redirect()->route('pelamar.profil')
                ->with('warning', $message)
                ->with('missing_fields', $missingFields);
        }

        // Cek apakah sudah pernah melamar
        $existingLamaran = Lamaran::where('user_id', $user->id)
            ->where('lowongan_id', $lowongan->id)
            ->first();

        if ($existingLamaran) {
            return redirect()->back()->with('info', 'Anda sudah melamar posisi ini sebelumnya.');
        }

        // Buat lamaran baru
        Lamaran::create([
            'user_id' => $user->id,
            'lowongan_id' => $lowongan->id,
            'status' => 'diproses',
            'status_verifikasi' => 'belum'
        ]);

        return redirect()->route('pelamar.lamaran')
            ->with('success', 'Lamaran Anda berhasil dikirim! Silakan pantau status lamaran di halaman ini.');
    }

    // Admin methods...
    public function adminIndex()
    {
        $lowongans = Lowongan::latest()->get();
        return view('admin.lowongan.index', compact('lowongans'));
    }

    public function create()
    {
        return view('admin.lowongan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'requirements' => 'required|string',
            'lokasi' => 'required|string|max:255',
        ]);

        Lowongan::create([
            'judul' => $request->judul,
            'slug' => \Str::slug($request->judul),
            'deskripsi' => $request->deskripsi,
            'requirements' => $request->requirements,
            'lokasi' => $request->lokasi,
            'is_active' => true
        ]);

        return redirect()->route('admin.hrga.lowongan.index')
            ->with('success', 'Lowongan berhasil ditambahkan.');
    }

    public function adminShow($slug)
    {
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();
        return view('admin.lowongan.detail', compact('lowongan'));
    }

    public function edit($slug)
    {
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();
        return view('admin.lowongan.edit', compact('lowongan'));
    }

    public function update(Request $request, $slug)
    {
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'requirements' => 'required|string',
            'lokasi' => 'required|string|max:255',
        ]);

        $lowongan->update([
            'judul' => $request->judul,
            'slug' => \Str::slug($request->judul),
            'deskripsi' => $request->deskripsi,
            'requirements' => $request->requirements,
            'lokasi' => $request->lokasi,
        ]);

        return redirect()->route('admin.hrga.lowongan.index')
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy($slug)
    {
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();
        $lowongan->delete();

        return redirect()->route('admin.hrga.lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus.');
    }
}