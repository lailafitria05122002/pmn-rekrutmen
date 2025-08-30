<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Models\Lamaran;
use App\Models\Profil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LowPlMController extends Controller
{
    public function index()
    {
        $lowongans = Lowongan::active()
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        $userHasApplied = false;
        $userLamaran = null;
        
        if (Auth::check()) {
            $userLamaran = Lamaran::where('user_id', Auth::id())->first();
            $userHasApplied = $userLamaran ? true : false;
        }

        return view('pelamar.LowPLM', compact('lowongans', 'userHasApplied', 'userLamaran'));
    }

    public function show($id)
    {
        $lowongan = Lowongan::findOrFail($id);
        
        $hasApplied = false;
        $hasAppliedAnywhere = false;
        $lamaran = null;
        $anyLamaran = null;
        
        if (Auth::check()) {
            $lamaran = Lamaran::where('user_id', Auth::id())
                ->where('lowongan_id', $id)
                ->first();
            $hasApplied = $lamaran ? true : false;

            $anyLamaran = Lamaran::where('user_id', Auth::id())->first();
            $hasAppliedAnywhere = $anyLamaran ? true : false;
        }

        return view('pelamar.LowDetailPlM', compact(
            'lowongan', 
            'hasApplied', 
            'lamaran', 
            'hasAppliedAnywhere',
            'anyLamaran'
        ));
    }

    public function apply(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        $lowongan = Lowongan::findOrFail($id);
        
        if ($lowongan->batas_akhir && Carbon::parse($lowongan->batas_akhir)->isPast()) {
            return redirect()->back()->with('error', 'Maaf, batas waktu untuk melamar posisi ini sudah berakhir pada tanggal ' . $lowongan->batas_akhir_formatted);
        }
        
        if (!$lowongan->is_active) {
            return redirect()->back()->with('error', 'Lowongan sudah tidak aktif atau sudah melewati batas akhir');
        }

        $existingLamaran = Lamaran::where('user_id', Auth::id())->first();
        if ($existingLamaran) {
            if ($existingLamaran->lowongan_id == $id) {
                return redirect()->back()->with('error', 'Anda sudah melamar untuk posisi ini');
            } else {
                $posisiSebelumnya = $existingLamaran->lowongan->posisi ?? 'Posisi tidak ditemukan';
                return redirect()->back()->with('error', 'Anda sudah melamar untuk posisi "' . $posisiSebelumnya . '". Setiap pelamar hanya dapat melamar satu posisi saja.');
            }
        }

        $profil = Profil::where('user_id', Auth::id())->first();
        
        if (!$profil || !$this->isProfileComplete($profil)) {
            return redirect()->route('pelamar.profil')
                ->with('error', 'Lengkapi profil Anda terlebih dahulu sebelum melamar');
        }

        try {
            DB::beginTransaction();

            $lamaran = Lamaran::create([
                'user_id' => Auth::id(),
                'lowongan_id' => $id,
                'status' => Lamaran::STATUS_MENUNGGU,
                'status_verifikasi' => Lamaran::VERIFIKASI_BELUM
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'Lamaran berhasil dikirim! Status lamaran Anda: ' . $lamaran->status_display . '. Anda tidak dapat melamar posisi lain karena setiap pelamar hanya dapat melamar satu posisi saja.');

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