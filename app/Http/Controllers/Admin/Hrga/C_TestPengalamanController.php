<?php

namespace App\Http\Controllers\Admin\Hrga;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Http\Requests\TestPengalamanStoreRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class C_TestPengalamanController extends Controller
{
    /**
     * Display tes pengalaman page
     */
    public function index()
    {
        // Ambil lamaran yang sudah ada nilai tes lapangan
        $lamarans = Lamaran::with(['user.profil', 'lowongan'])
            ->verifikasiDiterima()
            ->whereNotNull('nilai_teslapangan')
            ->whereHas('user', function($query) {
                $query->where('role', 'pelamar');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Transform data untuk view
        $pelamars = $lamarans->map(function ($lamaran) {
            return (object)[
                'id' => $lamaran->id,
                'user_id' => $lamaran->user_id,
                'nama' => $lamaran->user->name,
                'email' => $lamaran->user->email,
                'posisi' => $lamaran->lowongan->posisi ?? '-',
                'tanggal_apply' => $lamaran->created_at->format('d/m/Y'),
                'nilai_lapangan' => $lamaran->nilai_teslapangan ?? 0,
                
                // Data dari profil untuk ditampilkan saat update
                'hp' => $lamaran->user->profil->phone ?? '-',
                'alamat' => $lamaran->user->profil->address ?? '-',
                'pendidikan' => $lamaran->user->profil->education ?? '-',
                'cv' => $lamaran->user->profil->cv ?? null,
                'ijazah' => $lamaran->user->profil->ijazah ?? null,
                'sertifikat' => $lamaran->user->profil->sertifikat ?? null,
                'dokumen_tambahan' => $lamaran->user->profil->dokumen_tambahan ?? null,
                
                // Data tes pengalaman dari tabel lamarans
                'nilai_tespengalaman' => $lamaran->nilai_tespengalaman ?? 0,
                'ket_pengalaman' => $lamaran->ket_pengalaman ?? '',
                'status_tes' => $lamaran->nilai_tespengalaman ? 'sudah_dinilai' : 'belum_dinilai',
                'tanggal_tes' => $lamaran->nilai_tespengalaman ? $lamaran->updated_at->format('d/m/Y') : null,
            ];
        });

        return view('admin.hrga.tespengalaman.V_tespengalaman', compact('pelamars'));
    }

    /**
     * Store or update nilai tes pengalaman
     */
    public function store(TestPengalamanStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validated();
            $lamaranId = $validated['lamaran_id'];

            // Cek apakah lamaran ada, sudah diverifikasi dan sudah ada tes lapangan
            $lamaran = Lamaran::verifikasiDiterima()
                ->whereNotNull('nilai_teslapangan')
                ->findOrFail($lamaranId);

            // Update nilai tes pengalaman
            $lamaran->update([
                'nilai_tespengalaman' => $validated['nilai_tespengalaman'],
                'ket_pengalaman' => $validated['ket_pengalaman'] ?? ''
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Nilai tes pengalaman berhasil disimpan.',
                'data' => [
                    'nilai_tespengalaman' => $validated['nilai_tespengalaman'],
                    'ket_pengalaman' => $validated['ket_pengalaman'] ?? ''
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan nilai tes pengalaman.'
            ], 500);
        }
    }

    /**
     * Get detail pelamar dengan profil untuk modal
     */
    public function show($id)
    {
        try {
            $lamaran = Lamaran::with(['user.profil', 'lowongan'])
                ->findOrFail($id);

            $data = [
                'lamaran_id' => $lamaran->id,
                'nama' => $lamaran->user->name,
                'email' => $lamaran->user->email,
                'posisi' => $lamaran->lowongan->judul,
                
                // Data profil
                'hp' => $lamaran->user->profil->phone ?? '-',
                'alamat' => $lamaran->user->profil->address ?? '-',
                'pendidikan' => $lamaran->user->profil->education ?? '-',
                'sosial' => $lamaran->user->profil->social ?? '-',
                'cv' => $lamaran->user->profil->cv ?? null,
                'ijazah' => $lamaran->user->profil->ijazah ?? null,
                'sertifikat' => $lamaran->user->profil->sertifikat ?? null,
                'dokumen_tambahan' => $lamaran->user->profil->dokumen_tambahan ?? null,
                
                // Data tes
                'nilai_lapangan' => $lamaran->nilai_teslapangan ?? 0,
                'ket_lapangan' => $lamaran->ket_lapangan ?? '',
                'nilai_tespengalaman' => $lamaran->nilai_tespengalaman ?? 0,
                'ket_pengalaman' => $lamaran->ket_pengalaman ?? '',
                'tanggal_tes' => $lamaran->updated_at->format('d/m/Y H:i')
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan.'
            ], 404);
        }
    }

    /**
     * Delete nilai tes pengalaman
     */
    public function destroy($id)
    {
        try {
            $lamaran = Lamaran::findOrFail($id);
            $lamaran->update([
                'nilai_tespengalaman' => null,
                'ket_pengalaman' => null
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Nilai tes pengalaman berhasil dihapus.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan atau tidak dapat dihapus.'
            ], 404);
        }
    }

    /**
     * Get statistics for dashboard
     */
    public function getStatistics()
    {
        $totalCalonKaryawan = Lamaran::verifikasiDiterima()
            ->whereNotNull('nilai_teslapangan')
            ->count();
        $sudahDinilai = Lamaran::verifikasiDiterima()->whereNotNull('nilai_tespengalaman')->count();
        $belumDinilai = $totalCalonKaryawan - $sudahDinilai;
        $rataRataNilai = Lamaran::verifikasiDiterima()->whereNotNull('nilai_tespengalaman')->avg('nilai_tespengalaman');

        return [
            'total_calon' => $totalCalonKaryawan,
            'sudah_dinilai' => $sudahDinilai,
            'belum_dinilai' => $belumDinilai,
            'rata_rata_nilai' => $rataRataNilai ? round($rataRataNilai, 2) : 0,
            'persentase_selesai' => $totalCalonKaryawan > 0 ? round(($sudahDinilai / $totalCalonKaryawan) * 100, 2) : 0
        ];
    }
}