<?php

namespace App\Http\Controllers\Admin\Hrga;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Http\Requests\NilaiAkhirStoreRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class C_NilaiAkhirController extends Controller
{
    /**
     * Display nilai akhir page
     */
    public function index()
    {
        // Ambil lamaran yang sudah ada kedua tes (lapangan dan pengalaman)
        $lamarans = Lamaran::with(['user.profil', 'lowongan'])
            ->verifikasiDiterima()
            ->whereNotNull('nilai_teslapangan')
            ->whereNotNull('nilai_tespengalaman')
            ->whereHas('user', function($query) {
                $query->where('role', 'pelamar');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Transform data untuk view
        $pelamars = $lamarans->map(function ($lamaran) {
            // Hitung nilai gabungan dari kedua tes
            $nilaiLapangan = $lamaran->nilai_teslapangan ?? 0;
            $nilaiPengalaman = $lamaran->nilai_tespengalaman ?? 0;
            $nilaiGabungan = round(($nilaiLapangan + $nilaiPengalaman) / 2, 2);
            
            // Tentukan rekomendasi berdasarkan nilai gabungan
            $rekomendasi = $this->tentukanRekomendasi($nilaiGabungan);
            
            return (object)[
                'id' => $lamaran->id,
                'user_id' => $lamaran->user_id,
                'nama' => $lamaran->user->name,
                'email' => $lamaran->user->email,
                'posisi' => $lamaran->lowongan->judul ?? '-',
                'tanggal_apply' => $lamaran->created_at->format('d/m/Y'),
                'nilai_lapangan' => $nilaiLapangan,
                'nilai_pengalaman' => $nilaiPengalaman,
                'nilai_gabungan' => $nilaiGabungan,
                'rekomendasi' => $rekomendasi,
                'rekomendasi_display' => $this->getDisplayRekomendasi($rekomendasi),
                
                // Data dari profil untuk ditampilkan saat update
                'hp' => $lamaran->user->profil->phone ?? '-',
                'alamat' => $lamaran->user->profil->address ?? '-',
                'pendidikan' => $lamaran->user->profil->education ?? '-',
                'cv' => $lamaran->user->profil->cv ?? null,
                'ijazah' => $lamaran->user->profil->ijazah ?? null,
                'sertifikat' => $lamaran->user->profil->sertifikat ?? null,
                'dokumen_tambahan' => $lamaran->user->profil->dokumen_tambahan ?? null,
                
                // Status penilaian
                'status_penilaian' => $lamaran->status === 'diterima' || $lamaran->status === 'ditolak' ? 'sudah_dinilai' : 'belum_dinilai',
                'tanggal_penilaian' => $lamaran->updated_at->format('d/m/Y'),
            ];
        });

        return view('admin.hrga.nilaiakhir.V_nilaiakhir', compact('pelamars'));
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
                
                // Data tes dan nilai
                'nilai_lapangan' => $lamaran->nilai_teslapangan ?? 0,
                'ket_lapangan' => $lamaran->ket_lapangan ?? '',
                'nilai_pengalaman' => $lamaran->nilai_tespengalaman ?? 0,
                'ket_pengalaman' => $lamaran->ket_pengalaman ?? '',
                'nilai_gabungan' => round((($lamaran->nilai_teslapangan + $lamaran->nilai_tespengalaman) / 2), 2),
                'status' => $lamaran->status,
                'status_display' => $lamaran->status_display,
                'alasan_penolakan' => $lamaran->alasan_penolakan ?? '',
                'tanggal_keputusan' => $lamaran->updated_at->format('d/m/Y H:i')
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
     * Tentukan rekomendasi berdasarkan rata-rata nilai
     */
    private function tentukanRekomendasi($rataRata)
    {
        if ($rataRata >= 85) {
            return 'sangat_direkomendasikan';
        } elseif ($rataRata >= 75) {
            return 'direkomendasikan';
        } elseif ($rataRata >= 65) {
            return 'cukup_direkomendasikan';
        } else {
            return 'tidak_direkomendasikan';
        }
    }

    /**
     * Get display text for rekomendasi
     */
    private function getDisplayRekomendasi($rekomendasi)
    {
        return match($rekomendasi) {
            'sangat_direkomendasikan' => 'Sangat Direkomendasikan',
            'direkomendasikan' => 'Direkomendasikan',
            'cukup_direkomendasikan' => 'Cukup Direkomendasikan',
            'tidak_direkomendasikan' => 'Tidak Direkomendasikan',
            default => 'Tidak Diketahui'
        };
    }

    /**
     * Get statistics for dashboard
     */
    public function getStatistics()
    {
        $totalCalonKaryawan = Lamaran::verifikasiDiterima()
            ->whereNotNull('nilai_teslapangan')
            ->whereNotNull('nilai_tespengalaman')
            ->count();
            
        $sudahDinilai = Lamaran::verifikasiDiterima()
            ->whereNotNull('nilai_teslapangan')
            ->whereNotNull('nilai_tespengalaman')
            ->whereIn('status', ['diterima', 'ditolak'])
            ->count();
            
        $belumDinilai = $totalCalonKaryawan - $sudahDinilai;
        
        // Hitung rata-rata nilai gabungan
        $lamarans = Lamaran::verifikasiDiterima()
            ->whereNotNull('nilai_teslapangan')
            ->whereNotNull('nilai_tespengalaman')
            ->get();
            
        $totalNilaiGabungan = 0;
        foreach ($lamarans as $lamaran) {
            $totalNilaiGabungan += ($lamaran->nilai_teslapangan + $lamaran->nilai_tespengalaman) / 2;
        }
        
        $rataRataNilai = $lamarans->count() > 0 ? round($totalNilaiGabungan / $lamarans->count(), 2) : 0;

        return [
            'total_calon' => $totalCalonKaryawan,
            'sudah_dinilai' => $sudahDinilai,
            'belum_dinilai' => $belumDinilai,
            'rata_rata_nilai' => $rataRataNilai,
            'persentase_selesai' => $totalCalonKaryawan > 0 ? round(($sudahDinilai / $totalCalonKaryawan) * 100, 2) : 0
        ];
    }
}