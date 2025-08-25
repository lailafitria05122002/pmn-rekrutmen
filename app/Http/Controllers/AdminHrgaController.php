<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminHrgaController extends Controller
{
    public function dashboard()
    {
        return view('admin.hrga.dashboardhrga');
    }

    public function verifikasiBerkas()
    {
        $pelamars = User::where('role', 'pelamar')
            ->with(['profil', 'lamarans.lowongan'])
            ->get()
            ->map(function ($user) {
                return (object)[
                    'id' => $user->id,
                    'nama' => $user->name,
                    'email' => $user->email,
                    'hp' => $user->profil->phone ?? '-',
                    'alamat' => $user->profil->address ?? '-',
                    'pendidikan' => $user->profil->education ?? '-',
                    'sosial' => $user->profil->social ?? '-',
                    'cv' => $user->profil->cv ?? null,
                    'ijazah' => $user->profil->ijazah ?? null,
                    'tambahan' => $user->profil->dokumen_tambahan ?? null,
                    'sertif' => $user->profil->sertifikat ?? null,
                    'status_verifikasi' => $user->profil->status_verifikasi ?? 'belum',
                    'posisi' => optional(optional($user->lamarans->last())->lowongan)->judul ?? '-',
                ];
            });

        return view('admin.hrga.rekrutmenhrga', compact('pelamars'));
    }

    public function nilaiTesLapangan()
    {
        return view('admin.hrga.nilaiteslapangan');
    }

    public function nilaiTesPengalaman()
    {
        return view('admin.hrga.nilaitespengalaman');
    }

    // ✅ Perbaikan nilaiAkhir: ambil data pelamar + nilai tes
    public function nilaiAkhir()
{
    $pelamars = User::where('role', 'pelamar')
        ->with([
            'profil',
            'lamarans.lowongan',
            'lamarans.tes' // relasi harus ada di model Lamaran
        ])
        ->get()
        ->map(function ($user) {
            $lamaranTerakhir = $user->lamarans->last();

            return [
                'id' => $user->id,
                'nama' => $user->name,
                'email' => $user->email,
                'hp' => $user->profil->no_hp ?? '-',
                'alamat' => $user->profil->alamat ?? '-',
                'pendidikan' => $user->profil->pendidikan ?? '-',
                'media_sosial' => $user->profil->media_sosial ?? '-',
                'cv' => $user->profil->cv ?? '-',
                'ijazah' => $user->profil->ijazah ?? '-',
                'dokumen' => $user->profil->dokumen ?? '-',
                'sertifikat' => $user->profil->sertifikat ?? '-',
                'posisi' => optional(optional($lamaranTerakhir)->lowongan)->judul ?? '-',
                'nilai_tes_lapangan' => optional(optional($lamaranTerakhir)->tes)->nilai_lapangan ?? 0,
                'nilai_tes_pengalaman' => optional(optional($lamaranTerakhir)->tes)->nilai_pengalaman ?? 0,
                'nilai_akhir' => (
                    (optional(optional($lamaranTerakhir)->tes)->nilai_lapangan ?? 0) +
                    (optional(optional($lamaranTerakhir)->tes)->nilai_pengalaman ?? 0)
                ) / 2,
            ];
        });

    return view('admin.hrga.nilaiakhir', compact('pelamars'));
}


    public function approval()
    {
        return view('admin.hrga.approval');
    }

    // ✅ Fungsi tambahan untuk update status verifikasi
    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diterima,ditolak',
        ]);

        $user = User::with('profil')->findOrFail($id);

        $catatan = $request->status === 'diterima'
            ? 'Selamat, Anda lulus seleksi berkas. Silakan ikut tes lapangan dan tes pengalaman pada tanggal 15 Agustus 2025.'
            : 'Mohon maaf, Anda belum lulus seleksi berkas. Silakan lengkapi kembali berkas Anda.';

        $user->profil->update([
            'status_verifikasi' => $request->status,
            'catatan_admin' => $catatan,
        ]);

        return response()->json(['success' => true]);
    }
}
