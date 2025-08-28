<?php

namespace App\Http\Controllers\Admin\Hrga;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Http\Requests\ApprovalStoreRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\StatusApprovalMail;

class C_ApprovalController extends Controller
{
    /**
     * Display approval page
     */
    public function index()
    {
        // Ambil lamaran yang sudah ada kedua nilai tes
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
            // Hitung nilai gabungan
            $nilaiGabungan = round(($lamaran->nilai_teslapangan + $lamaran->nilai_tespengalaman) / 2, 2);
            $rekomendasi = $this->tentukanRekomendasi($nilaiGabungan);
            
            return (object)[
                'id' => $lamaran->id,
                'user_id' => $lamaran->user_id,
                'nama' => $lamaran->user->name,
                'email' => $lamaran->user->email,
                'posisi' => $lamaran->lowongan->judul ?? '-',
                'tanggal_apply' => $lamaran->created_at->format('d/m/Y'),
                
                // Data dari profil untuk ditampilkan saat update
                'hp' => $lamaran->user->profil->phone ?? '-',
                'alamat' => $lamaran->user->profil->address ?? '-',
                'pendidikan' => $lamaran->user->profil->education ?? '-',
                'cv' => $lamaran->user->profil->cv ?? null,
                'ijazah' => $lamaran->user->profil->ijazah ?? null,
                'sertifikat' => $lamaran->user->profil->sertifikat ?? null,
                'dokumen_tambahan' => $lamaran->user->profil->dokumen_tambahan ?? null,
                
                // Ringkasan nilai
                'nilai_lapangan' => $lamaran->nilai_teslapangan ?? 0,
                'nilai_pengalaman' => $lamaran->nilai_tespengalaman ?? 0,
                'nilai_gabungan' => $nilaiGabungan,
                'rekomendasi' => $rekomendasi,
                'rekomendasi_display' => $this->getDisplayRekomendasi($rekomendasi),
                'ket_lapangan' => $lamaran->ket_lapangan ?? '',
                'ket_pengalaman' => $lamaran->ket_pengalaman ?? '',
                
                // Status approval
                'status_akhir' => $lamaran->status,
                'status_display' => $lamaran->status_display,
                'alasan_keputusan' => $lamaran->alasan_penolakan ?? '',
                'tanggal_keputusan' => $lamaran->updated_at->format('d/m/Y'),
                'can_approve' => $lamaran->status === Lamaran::STATUS_MENUNGGU || $lamaran->status === Lamaran::STATUS_PROSES,
            ];
        });

        return view('admin.hrga.approval.V_approval', compact('pelamars'));
    }

    /**
     * Store approval decision
     */
    public function store(ApprovalStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validated();
            $lamaranId = $validated['lamaran_id'];
            $keputusan = $validated['keputusan']; // 'diterima' atau 'ditolak'
            $alasan = $validated['alasan'] ?? '';

            // Cek apakah lamaran ada dan sudah ada kedua nilai tes
            $lamaran = Lamaran::verifikasiDiterima()
                ->whereNotNull('nilai_teslapangan')
                ->whereNotNull('nilai_tespengalaman')
                ->with(['user', 'lowongan'])
                ->findOrFail($lamaranId);

            // Update status lamaran
            if ($keputusan === 'diterima') {
                $lamaran->updateStatus(Lamaran::STATUS_DITERIMA, null);
            } else {
                $lamaran->updateStatus(Lamaran::STATUS_DITOLAK, $alasan);
            }

            // Update timestamp keputusan
            $lamaran->touch();

            // Kirim email notifikasi ke pelamar
            try {
                Mail::to($lamaran->user->email)->send(
                    new StatusApprovalMail($lamaran->user, $lamaran, $keputusan, $alasan)
                );
            } catch (\Exception $e) {
                // Log error tapi jangan gagalkan proses
                \Log::error('Failed to send approval email: ' . $e->getMessage());
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Keputusan approval berhasil disimpan dan email telah dikirim.',
                'data' => [
                    'status' => $keputusan,
                    'status_display' => $lamaran->status_display
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan keputusan approval.'
            ], 500);
        }
    }

    /**
     * Get detail approval
     */
    public function show($id)
    {
        try {
            $lamaran = Lamaran::with(['user.profil', 'lowongan'])
                ->findOrFail($id);

            // Hitung nilai gabungan
            $nilaiGabungan = round(($lamaran->nilai_teslapangan + $lamaran->nilai_tespengalaman) / 2, 2);
            $rekomendasi = $this->tentukanRekomendasi($nilaiGabungan);

            $data = [
                'lamaran_id' => $lamaran->id,
                'nama' => $lamaran->user->name,
                'email' => $lamaran->user->email,
                'posisi' => $lamaran->lowongan->judul,
                'tanggal_apply' => $lamaran->created_at->format('d/m/Y'),
                
                // Detail profil
                'hp' => $lamaran->user->profil->phone ?? '-',
                'alamat' => $lamaran->user->profil->address ?? '-',
                'pendidikan' => $lamaran->user->profil->education ?? '-',
                'sosial' => $lamaran->user->profil->social ?? '-',
                'cv' => $lamaran->user->profil->cv ?? null,
                'ijazah' => $lamaran->user->profil->ijazah ?? null,
                'sertifikat' => $lamaran->user->profil->sertifikat ?? null,
                'dokumen_tambahan' => $lamaran->user->profil->dokumen_tambahan ?? null,
                
                // Ringkasan semua nilai
                'nilai_lapangan' => $lamaran->nilai_teslapangan,
                'nilai_pengalaman' => $lamaran->nilai_tespengalaman,
                'nilai_gabungan' => $nilaiGabungan,
                'rekomendasi' => $rekomendasi,
                'rekomendasi_display' => $this->getDisplayRekomendasi($rekomendasi),
                'ket_lapangan' => $lamaran->ket_lapangan ?? '',
                'ket_pengalaman' => $lamaran->ket_pengalaman ?? '',
                
                // Status approval
                'status_akhir' => $lamaran->status,
                'status_display' => $lamaran->status_display,
                'alasan_keputusan' => $lamaran->alasan_penolakan,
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
     * Batch approval
     */
    public function batchApproval(Request $request)
    {
        $request->validate([
            'lamaran_ids' => 'required|array',
            'lamaran_ids.*' => 'exists:lamarans,id',
            'keputusan' => 'required|in:diterima,ditolak',
            'alasan' => 'nullable|string|max:500'
        ]);

        try {
            DB::beginTransaction();

            $lamaranIds = $request->lamaran_ids;
            $keputusan = $request->keputusan;
            $alasan = $request->alasan ?? '';

            // Ambil semua lamaran yang akan di-approve
            $lamarans = Lamaran::whereIn('id', $lamaranIds)
                ->verifikasiDiterima()
                ->whereNotNull('nilai_teslapangan')
                ->whereNotNull('nilai_tespengalaman')
                ->with(['user', 'lowongan'])
                ->get();

            $berhasilDiproses = 0;
            $gagalDiproses = 0;

            foreach ($lamarans as $lamaran) {
                try {
                    // Update status
                    if ($keputusan === 'diterima') {
                        $lamaran->updateStatus(Lamaran::STATUS_DITERIMA, null);
                    } else {
                        $lamaran->updateStatus(Lamaran::STATUS_DITOLAK, $alasan);
                    }

                    // Kirim email
                    try {
                        Mail::to($lamaran->user->email)->send(
                            new StatusApprovalMail($lamaran->user, $lamaran, $keputusan, $alasan)
                        );
                    } catch (\Exception $e) {
                        \Log::error('Failed to send batch approval email: ' . $e->getMessage());
                    }

                    $berhasilDiproses++;
                } catch (\Exception $e) {
                    $gagalDiproses++;
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Batch approval selesai. {$berhasilDiproses} berhasil diproses, {$gagalDiproses} gagal.",
                'data' => [
                    'berhasil' => $berhasilDiproses,
                    'gagal' => $gagalDiproses
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat melakukan batch approval.'
            ], 500);
        }
    }

    /**
     * Tentukan rekomendasi berdasarkan nilai gabungan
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
            
        $menungguApproval = Lamaran::verifikasiDiterima()
            ->whereNotNull('nilai_teslapangan')
            ->whereNotNull('nilai_tespengalaman')
            ->where('status', Lamaran::STATUS_MENUNGGU)
            ->count();
            
        $diterima = Lamaran::diterima()->count();
        $ditolak = Lamaran::ditolak()->count();
        $sudahDiputuskan = $diterima + $ditolak;

        return [
            'total_calon' => $totalCalonKaryawan,
            'menunggu_approval' => $menungguApproval,
            'sudah_diputuskan' => $sudahDiputuskan,
            'diterima' => $diterima,
            'ditolak' => $ditolak,
            'persentase_selesai' => $totalCalonKaryawan > 0 ? round(($sudahDiputuskan / $totalCalonKaryawan) * 100, 2) : 0
        ];
    }
}