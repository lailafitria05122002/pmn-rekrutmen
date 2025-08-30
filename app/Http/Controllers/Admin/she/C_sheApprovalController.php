<?php

namespace App\Http\Controllers\Admin\she;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Http\Requests\ApprovalStoreRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ApprovalMail;
use Carbon\Carbon;

class C_sheApprovalController extends Controller
{
    public function index()
    {
        $lamarans = Lamaran::with(['user.profil', 'lowongan'])
            ->whereHas('user', function($query) {
                $query->where('role', 'pelamar');
            })
            ->where('status_verifikasi', 'diterima')
            ->whereNotNull('nilai_teslapangan')
            ->whereNotNull('nilai_tespengalaman')
            ->whereNotNull('nilai_akhir')  // Harus ada nilai interview
            ->where('nilai_akhir', '>=', 70)  // Nilai minimal untuk approval
            ->whereIn('status', ['menunggu', 'diterima', 'ditolak']) // Tampilkan semua status final
            ->orderByRaw("CASE 
                WHEN status = 'menunggu' THEN 1 
                WHEN status = 'diterima' THEN 2 
                WHEN status = 'ditolak' THEN 3 
                END")
            ->orderBy('created_at', 'desc')
            ->get();

        $pelamars = $lamarans->map(function ($lamaran) {
            return (object)[
                'id' => $lamaran->id, 
                'user_id' => $lamaran->user_id,
                'nama' => $lamaran->user->name,
                'email' => $lamaran->user->email,
                'posisi' => $lamaran->lowongan->posisi ?? '-',
                'status' => $lamaran->status,
                'tgl_checkin' => $lamaran->tgl_checkin,
                'ket_approval' => $lamaran->ket_approval,
                'nilai_akhir' => $lamaran->nilai_akhir,
                'rekomendasi' => $lamaran->rekomendasi_display,
                'alasan_penolakan' => $lamaran->alasan_penolakan, // Tambahkan untuk ditampilkan
            ];
        });

        return view('admin.she.approval.V_Aproval', compact('pelamars'));
    }

    public function updateApproval(ApprovalStoreRequest $request, $id)
    {
        try {
            $lamaran = Lamaran::with('user')->findOrFail($id);
            
            $keputusan = $request->validated()['keputusan'];
            $alasan = $request->input('alasan', '');
            $tglCheckin = null;

            if ($keputusan === 'diterima') {
                $tglCheckin = $request->input('tgl_checkin');
                
                if (!$tglCheckin) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tanggal masuk kerja wajib diisi untuk pelamar yang diterima.'
                    ], 422);
                }

                $tanggalMasuk = Carbon::parse($tglCheckin);
                if ($tanggalMasuk->isPast()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tanggal masuk kerja tidak boleh tanggal yang sudah terlewat.'
                    ], 422);
                }
   
                $lamaran->tgl_checkin = $tglCheckin;
                $lamaran->status = 'diterima';
                $lamaran->ket_approval = 'Selamat! Anda diterima bekerja di perusahaan kami.';
            } else {
                $lamaran->status = 'ditolak';
                $lamaran->alasan_penolakan = $alasan;
                $lamaran->ket_approval = $alasan;
            }

            $lamaran->save();

            try {
                Mail::to($lamaran->user->email)->send(
                    new ApprovalMail($lamaran->user, $keputusan, $alasan, $tglCheckin)
                );
            } catch (\Exception $e) {
                \Log::error('Failed to send approval email: ' . $e->getMessage());
            }

            $message = $keputusan === 'diterima' 
                ? 'Pelamar berhasil diterima. Tanggal masuk kerja telah dijadwalkan dan email notifikasi telah dikirim.'
                : 'Pelamar berhasil ditolak dan email notifikasi telah dikirim.';

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'status' => $keputusan,
                    'tgl_checkin' => $tglCheckin ? Carbon::parse($tglCheckin)->format('d/m/Y') : null
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses approval.'
            ], 500);
        }
    }

    public function getStatistics()
    {
        $totalApproval = Lamaran::where('status_verifikasi', 'diterima')
            ->whereNotNull('nilai_teslapangan')
            ->whereNotNull('nilai_tespengalaman')
            ->whereNotNull('nilai_akhir')
            ->where('nilai_akhir', '>=', 70)
            ->count();
            
        $menunggu = Lamaran::where('status_verifikasi', 'diterima')
            ->whereNotNull('nilai_teslapangan')
            ->whereNotNull('nilai_tespengalaman')
            ->whereNotNull('nilai_akhir')
            ->where('nilai_akhir', '>=', 70)
            ->where('status', 'menunggu')
            ->count();
            
        $diterima = Lamaran::where('status', 'diterima')->count();
        $ditolak = Lamaran::where('status', 'ditolak')->count();

        return [
            'total' => $totalApproval,
            'menunggu' => $menunggu,
            'diterima' => $diterima,
            'ditolak' => $ditolak,
            'persentase_selesai' => $totalApproval > 0 ? round((($diterima + $ditolak) / $totalApproval) * 100, 2) : 0
        ];
    }
}