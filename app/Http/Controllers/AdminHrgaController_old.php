<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Mail\VerifikasiBerkasMail;

class AdminHrgaController extends Controller
{
    public function dashboard()
    {
        return view('admin.hrga.dashboardhrga');
    }

    public function verifikasiBerkas()
    {
        // Ambil lamaran dengan relasi user, profil, dan lowongan
        $lamarans = Lamaran::with(['user.profil', 'lowongan'])
            ->whereHas('user', function($query) {
                $query->where('role', 'pelamar');
            })
            ->get();

        // Transform data untuk view
        $pelamars = $lamarans->map(function ($lamaran) {
            return (object)[
                'id' => $lamaran->id, // ID lamaran, bukan user
                'user_id' => $lamaran->user_id,
                'nama' => $lamaran->user->name,
                'email' => $lamaran->user->email,
                'hp' => $lamaran->user->profil->phone ?? '-',
                'alamat' => $lamaran->user->profil->address ?? '-',
                'pendidikan' => $lamaran->user->profil->education ?? '-',
                'sosial' => $lamaran->user->profil->social ?? '-',
                'cv' => $lamaran->user->profil->cv ?? null,
                'ijazah' => $lamaran->user->profil->ijazah ?? null,
                'tambahan' => $lamaran->user->profil->dokumen_tambahan ?? null,
                'sertif' => $lamaran->user->profil->sertifikat ?? null,
                'status_verifikasi' => $lamaran->status_verifikasi ?? 'belum',
                'posisi' => $lamaran->lowongan->judul ?? '-',
                'tanggal_apply' => $lamaran->created_at->format('d/m/Y'),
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

    // ============= LOWONGAN MANAGEMENT =============
    
    /**
     * Tampilkan daftar lowongan untuk admin HRGA
     */
    public function lowonganIndex()
    {
        $lowongans = Lowongan::latest()->get();
        return view('admin.hrga.lowongan.index', compact('lowongans'));
    }

    /**
     * Form create lowongan baru
     */
    public function lowonganCreate()
    {
        return view('admin.hrga.lowongan.create');
    }

    /**
     * Simpan lowongan baru
     */
    public function lowonganStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'departemen' => 'nullable|string',
            'batas_akhir' => 'nullable|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'boolean'  // ← Ubah ke is_active
        ]);

        $data = $request->all();
        
        // Generate slug
        $data['slug'] = Str::slug($request->judul . '-' . time());
        
        // Handle file upload
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('lowongan', $filename, 'public');
            $data['foto'] = $filename;
        }

        // ✅ Fix: Gunakan is_active yang konsisten
        $data['is_active'] = $request->has('is_active') ? (bool)$request->is_active : true;

        Lowongan::create($data);

        return redirect()->route('admin.hrga.lowongan.index')
            ->with('success', 'Lowongan berhasil dibuat!');
    }

    /**
     * Tampilkan detail lowongan
     */
    public function lowonganShow($slug)
    {
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();
        return view('admin.hrga.lowongan.detail', compact('lowongan'));
    }

    /**
     * Form edit lowongan
     */
    public function lowonganEdit($slug)
    {
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();
        return view('admin.hrga.lowongan.edit', compact('lowongan'));
    }

    /**
     * Update lowongan
     */
    /**
     * Update lowongan
     */
    public function lowonganUpdate(Request $request, $slug)
    {
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'departemen' => 'nullable|string',
            'batas_akhir' => 'nullable|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'boolean'  // ← Ubah ke is_active
        ]);

        $data = $request->all();
        
        // Update slug jika judul berubah
        if ($request->judul !== $lowongan->judul) {
            $data['slug'] = Str::slug($request->judul . '-' . time());
        }
        
        // Handle file upload
        if ($request->hasFile('foto')) {
            // Hapus file lama jika ada
            if ($lowongan->foto && Storage::disk('public')->exists('lowongan/' . $lowongan->foto)) {
                Storage::disk('public')->delete('lowongan/' . $lowongan->foto);
            }
            
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('lowongan', $filename, 'public');
            $data['foto'] = $filename;
        }

        // ✅ Fix: Handle checkbox is_active (konsisten)
        $data['is_active'] = $request->has('is_active') ? (bool)$request->is_active : false;

        $lowongan->update($data);

        return redirect()->route('admin.hrga.lowongan.index')
            ->with('success', 'Lowongan berhasil diperbarui!');
    }

    /**
     * Hapus lowongan
     */
    public function lowonganDestroy($slug)
    {
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();
        
        // Hapus file foto jika ada
        if ($lowongan->foto && Storage::disk('public')->exists('lowongan/' . $lowongan->foto)) {
            Storage::disk('public')->delete('lowongan/' . $lowongan->foto);
        }
        
        $lowongan->delete();

        return redirect()->route('admin.hrga.lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus!');
    }

    // ✅ Update fungsi verifikasi untuk bekerja dengan tabel lamarans
    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diterima,ditolak',
        ]);

        // Cari lamaran berdasarkan ID
        $lamaran = Lamaran::with(['user', 'lowongan'])->findOrFail($id);

        // Tentukan status dan catatan berdasarkan keputusan
        $status = $request->status;
        $catatan = $status === 'diterima'
            ? 'Selamat! Berkas Anda telah lolos verifikasi. Tim kami akan menghubungi Anda untuk tahap selanjutnya yaitu tes lapangan dan tes pengalaman. Harap pantau email dan nomor telepon Anda secara berkala.'
            : 'Mohon maaf, berkas yang Anda kirimkan belum memenuhi persyaratan yang telah ditentukan. Silakan periksa kembali kelengkapan berkas dan pastikan format serta kualitas dokumen sesuai ketentuan. Anda dapat mendaftar kembali setelah melengkapi berkas.';

        // Update status verifikasi di tabel lamarans
        $lamaran->update([
            'status_verifikasi' => $status,
            'catatan_admin' => $catatan,
            'updated_at' => now(),
        ]);

        // Kirim email notifikasi ke pelamar
        try {
            Mail::to($lamaran->user->email)->send(new VerifikasiBerkasMail($lamaran, $status));
            
            return response()->json([
                'success' => true,
                'message' => 'Status verifikasi berhasil diupdate dan email notifikasi telah dikirim ke pelamar.'
            ]);
        } catch (\Exception $e) {
            // Jika email gagal dikirim, tetap update status tapi beri peringatan
            return response()->json([
                'success' => true,
                'warning' => true,
                'message' => 'Status verifikasi berhasil diupdate, namun email notifikasi gagal dikirim. Silakan hubungi pelamar secara manual.'
            ]);
        }
    }
}