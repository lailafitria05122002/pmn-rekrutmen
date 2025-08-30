<?php

namespace App\Http\Controllers\Admin\she;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Http\Requests\NilaiAkhirStoreRequest;
use App\Mail\NilaiAkhirMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class C_sheNilaiAkhirController extends Controller
{
    public function index()
    {
        $lamarans = Lamaran::with(['user.profil', 'lowongan'])
            ->verifikasiDiterima()
            ->whereNotNull('nilai_teslapangan')
            ->whereNotNull('nilai_tespengalaman')
            ->whereHas('user', function($query) {
                $query->where('role', 'pelamar');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $pelamars = $lamarans->map(function ($lamaran) {
            $nilaiLapangan = $lamaran->nilai_teslapangan ?? 0;
            $nilaiPengalaman = $lamaran->nilai_tespengalaman ?? 0;
            $nilaiGabungan = round(($nilaiLapangan + $nilaiPengalaman) / 2, 2);
            
            $rekomendasi = $this->tentukanRekomendasi($nilaiGabungan);
            
            return (object)[
                'id' => $lamaran->id,
                'user_id' => $lamaran->user_id,
                'nama' => $lamaran->user->name,
                'email' => $lamaran->user->email,
                'posisi' => $lamaran->lowongan->posisi ?? '-',
                'tanggal_apply' => $lamaran->created_at->format('d/m/Y'),
                'nilai_lapangan' => $nilaiLapangan,
                'nilai_pengalaman' => $nilaiPengalaman,
                'nilai_gabungan' => $nilaiGabungan,
                'nilai_akhir' => $lamaran->nilai_akhir ?? null,
                'rekomendasi' => $rekomendasi,
                'rekomendasi_display' => $this->getDisplayRekomendasi($rekomendasi),
                'hp' => $lamaran->user->profil->phone ?? '-',
                'alamat' => $lamaran->user->profil->address ?? '-',
                'pendidikan' => $lamaran->user->profil->education ?? '-',
                'cv' => $lamaran->user->profil->cv ?? null,
                'ijazah' => $lamaran->user->profil->ijazah ?? null,
                'sertifikat' => $lamaran->user->profil->sertifikat ?? null,
                'dokumen_tambahan' => $lamaran->user->profil->dokumen_tambahan ?? null,
                'status_interview' => $lamaran->nilai_akhir ? 'sudah_dinilai' : 'belum_dinilai',
                'tanggal_interview' => $lamaran->updated_at->format('d/m/Y'),
            ];
        });

        return view('admin.she.interview.V_Interview', compact('pelamars'));
    }

    public function show($id)
    {
        try {
            $lamaran = Lamaran::with(['user.profil', 'lowongan'])
                ->findOrFail($id);

            $data = [
                'lamaran_id' => $lamaran->id,
                'nama' => $lamaran->user->name,
                'email' => $lamaran->user->email,
                'posisi' => $lamaran->lowongan->posisi,
                'hp' => $lamaran->user->profil->phone ?? '-',
                'alamat' => $lamaran->user->profil->address ?? '-',
                'pendidikan' => $lamaran->user->profil->education ?? '-',
                'sosial' => $lamaran->user->profil->social ?? '-',
                'cv' => $lamaran->user->profil->cv ?? null,
                'ijazah' => $lamaran->user->profil->ijazah ?? null,
                'sertifikat' => $lamaran->user->profil->sertifikat ?? null,
                'dokumen_tambahan' => $lamaran->user->profil->dokumen_tambahan ?? null,
                'nilai_teslapangan' => $lamaran->nilai_teslapangan ?? 0,
                'ket_lapangan' => $lamaran->ket_lapangan ?? '',
                'nilai_tespengalaman' => $lamaran->nilai_tespengalaman ?? 0,
                'ket_pengalaman' => $lamaran->ket_pengalaman ?? '',
                'nilai_gabungan' => round((($lamaran->nilai_teslapangan + $lamaran->nilai_tespengalaman) / 2), 2),
                'nilai_akhir' => $lamaran->nilai_akhir ?? null,
                'ket_interview' => $lamaran->ket_interview ?? '',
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

    public function store(NilaiAkhirStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $lamaran = Lamaran::with('user')->findOrFail($request->lamaran_id);

            $lamaran->nilai_akhir = $request->nilai_akhir;
            $lamaran->ket_interview = $request->ket_interview;
            $lamaran->tgl_interview = now()->format('Y-m-d');
            $lamaran->save();

            $emailType = $request->nilai_akhir >= 70 ? 'lulus_interview' : 'tidak_lulus_interview';
            $status = $request->nilai_akhir >= 70 ? 'lulus' : 'tidak_lulus';

            $message = $request->nilai_akhir >= 70 
                ? 'Selamat! Anda telah lulus tahap interview dan akan segera dihubungi untuk proses lebih lanjut.'
                : 'Terima kasih atas partisipasi Anda. Mohon maaf, Anda belum berhasil lulus pada tahap interview kali ini.';

            try {
                Mail::to($lamaran->user->email)->send(
                    new NilaiAkhirMail($lamaran->user, $emailType, $message, null, $request->nilai_akhir)
                );
                $emailSent = true;
            } catch (\Exception $e) {
                $emailSent = false;
            }

            DB::commit();

            $responseMessage = 'Nilai interview berhasil disimpan.';
            if ($emailSent) {
                $responseMessage .= ' Email notifikasi telah dikirim kepada pelamar.';
            } else {
                $responseMessage .= ' Namun email notifikasi gagal dikirim.';
            }

            return response()->json([
                'success' => true,
                'message' => $responseMessage,
                'data' => [
                    'status' => $status,
                    'nilai_akhir' => $request->nilai_akhir
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan nilai: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $lamaran = Lamaran::findOrFail($id);

            $lamaran->nilai_akhir = null;
            $lamaran->ket_interview = null;
            $lamaran->tgl_interview = null;
            $lamaran->save();

            return response()->json([
                'success' => true,
                'message' => 'Nilai interview berhasil dihapus.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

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

    public function getStatistics()
    {
        $totalCalonKaryawan = Lamaran::verifikasiDiterima()
            ->whereNotNull('nilai_teslapangan')
            ->whereNotNull('nilai_tespengalaman')
            ->count();
            
        $sudahInterview = Lamaran::verifikasiDiterima()
            ->whereNotNull('nilai_teslapangan')
            ->whereNotNull('nilai_tespengalaman')
            ->whereNotNull('nilai_akhir')
            ->count();
            
        $belumInterview = $totalCalonKaryawan - $sudahInterview;
        
        $lamarans = Lamaran::verifikasiDiterima()
            ->whereNotNull('nilai_teslapangan')
            ->whereNotNull('nilai_tespengalaman')
            ->whereNotNull('nilai_akhir')
            ->get();
            
        $totalNilaiAkhir = $lamarans->sum('nilai_akhir');
        $rataRataNilai = $lamarans->count() > 0 ? round($totalNilaiAkhir / $lamarans->count(), 2) : 0;

        return [
            'total_calon' => $totalCalonKaryawan,
            'sudah_interview' => $sudahInterview,
            'belum_interview' => $belumInterview,
            'rata_rata_nilai' => $rataRataNilai,
            'persentase_selesai' => $totalCalonKaryawan > 0 ? round(($sudahInterview / $totalCalonKaryawan) * 100, 2) : 0
        ];
    }
}