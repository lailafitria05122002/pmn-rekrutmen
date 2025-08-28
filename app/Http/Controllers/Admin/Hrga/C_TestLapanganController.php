<?php

namespace App\Http\Controllers\Admin\Hrga;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Http\Requests\TestLapanganStoreRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class C_TestLapanganController extends Controller
{
    /**
     * Display tes lapangan page
     */
    public function index()
    {
        // Ambil lamaran yang sudah diverifikasi diterima
        $lamarans = Lamaran::with(['user.profil', 'lowongan'])
            ->verifikasiDiterima()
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
                
                // Data dari profil untuk ditampilkan saat update
                'hp' => $lamaran->user->profil->phone ?? '-',
                'alamat' => $lamaran->user->profil->address ?? '-',
                'pendidikan' => $lamaran->user->profil->education ?? '-',
                'cv' => $lamaran->user->profil->cv ?? null,
                'ijazah' => $lamaran->user->profil->ijazah ?? null,
                'sertifikat' => $lamaran->user->profil->sertifikat ?? null,
                'dokumen_tambahan' => $lamaran->user->profil->dokumen_tambahan ?? null,
                
                // Data tes lapangan dari tabel lamarans
                'nilai_teslapangan' => $lamaran->nilai_teslapangan ?? 0,
                'ket_lapangan' => $lamaran->ket_lapangan ?? '',
                'status_tes' => $lamaran->nilai_teslapangan ? 'sudah_dinilai' : 'belum_dinilai',
                'tanggal_tes' => $lamaran->nilai_teslapangan ? $lamaran->updated_at->format('d/m/Y') : null,
            ];
        });

        return view('admin.hrga.teslapangan.V_teslapangan', compact('pelamars'));
    }

    /**
     * Store or update nilai tes lapangan
     */
    public function store(TestLapanganStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validated();
            $lamaranId = $validated['lamaran_id'];

            // Cek apakah lamaran ada dan sudah diverifikasi
            $lamaran = Lamaran::verifikasiDiterima()->findOrFail($lamaranId);

            // Update nilai tes lapangan
            $lamaran->update([
                'nilai_teslapangan' => $validated['nilai_teslapangan'],
                'ket_lapangan' => $validated['ket_lapangan'] ?? ''
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Nilai tes lapangan berhasil disimpan.',
                'data' => [
                    'nilai_teslapangan' => $validated['nilai_teslapangan'],
                    'ket_lapangan' => $validated['ket_lapangan'] ?? ''
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan nilai tes lapangan.'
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
                
                // Data tes lapangan
                'nilai_teslapangan' => $lamaran->nilai_teslapangan ?? 0,
                'ket_lapangan' => $lamaran->ket_lapangan ?? '',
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
     * Delete nilai tes lapangan
     */
    public function destroy($id)
    {
        try {
            $lamaran = Lamaran::findOrFail($id);
            $lamaran->update([
                'nilai_teslapangan' => null,
                'ket_lapangan' => null
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Nilai tes lapangan berhasil dihapus.'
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
        $totalCalonKaryawan = Lamaran::verifikasiDiterima()->count();
        $sudahDinilai = Lamaran::verifikasiDiterima()->whereNotNull('nilai_teslapangan')->count();
        $belumDinilai = $totalCalonKaryawan - $sudahDinilai;
        $rataRataNilai = Lamaran::verifikasiDiterima()->whereNotNull('nilai_teslapangan')->avg('nilai_teslapangan');

        return [
            'total_calon' => $totalCalonKaryawan,
            'sudah_dinilai' => $sudahDinilai,
            'belum_dinilai' => $belumDinilai,
            'rata_rata_nilai' => $rataRataNilai ? round($rataRataNilai, 2) : 0,
            'persentase_selesai' => $totalCalonKaryawan > 0 ? round(($sudahDinilai / $totalCalonKaryawan) * 100, 2) : 0
        ];
    }
}