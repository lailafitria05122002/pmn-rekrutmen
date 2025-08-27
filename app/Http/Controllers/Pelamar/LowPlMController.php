<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Models\Lamaran;
use App\Models\Profil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LowPlMController extends Controller
{
    public function index()
    {
        $lowongans = Lowongan::active()
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        $userLamarans = collect();
        if (Auth::check()) {
            $userLamarans = Lamaran::where('user_id', Auth::id())
                ->pluck('lowongan_id')
                ->toArray();
        }

        return view('pelamar.LowPLM', compact('lowongans', 'userLamarans'));
    }

    public function show($id)
    {
        $lowongan = Lowongan::findOrFail($id);
        
        $hasApplied = false;
        $lamaran = null;
        
        if (Auth::check()) {
            $lamaran = Lamaran::where('user_id', Auth::id())
                ->where('lowongan_id', $id)
                ->first();
            $hasApplied = $lamaran ? true : false;
        }

        return view('pelamar.LowDetailPlM', compact('lowongan', 'hasApplied', 'lamaran'));
    }

    public function apply(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Validasi profil lengkap
        $profil = Profil::where('user_id', Auth::id())->first();
        
        if (!$profil || !$this->isProfileComplete($profil)) {
            return redirect()->route('pelamar.profil')
                ->with('error', 'Lengkapi profil Anda terlebih dahulu sebelum melamar');
        }

        $lowongan = Lowongan::findOrFail($id);
        
        if (!$lowongan->is_active) {
            return redirect()->back()->with('error', 'Lowongan sudah tidak aktif atau sudah melewati batas akhir');
        }

        // Cek apakah sudah pernah melamar
        $existingLamaran = Lamaran::where('user_id', Auth::id())
            ->where('lowongan_id', $id)
            ->first();

        if ($existingLamaran) {
            return redirect()->back()->with('error', 'Anda sudah melamar untuk posisi ini');
        }

        try {
            // Gunakan database transaction untuk keamanan
            DB::beginTransaction();

            $lamaran = Lamaran::create([
                'user_id' => Auth::id(),
                'lowongan_id' => $id,
                'status' => Lamaran::STATUS_MENUNGGU,
                'status_verifikasi' => Lamaran::VERIFIKASI_BELUM
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'Lamaran berhasil dikirim! Status lamaran Anda: ' . $lamaran->status_display);

        } catch (\Exception $e) {
            DB::rollBack();

            
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengirim lamaran. Silakan coba lagi.');
        }
    }

    private function isProfileComplete($profil)
    {
        $requiredFields = ['dob', 'education', 'address', 'phone', 'cv'];
        
        foreach ($requiredFields as $field) {
            if (empty($profil->$field)) {
                return false;
            }
        }
        
        return true;
    }
}