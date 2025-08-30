<?php

namespace App\Http\Controllers\Admin\she;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Http\Requests\VerifikasiBerkasShStoreRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerifikasiBerkasMail;
use Carbon\Carbon;

class C_sheRekrutmentController extends Controller
{
    public function index()
    {
        $lamarans = Lamaran::with(['user.profil', 'lowongan'])
            ->whereHas('user', function($query) {
                $query->where('role', 'pelamar');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $pelamars = $lamarans->map(function ($lamaran) {
            return (object)[
                'id' => $lamaran->id, 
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
                'posisi' => $lamaran->lowongan->posisi ?? '-',
                'tanggal_apply' => $lamaran->created_at->format('d/m/Y'),
                'tgl_teslapangan' => $lamaran->tgl_teslapangan ?? null,
            ];
        });

        return view('admin.she.rekrutment.V_rekrutmenshe', compact('pelamars'));
    }

    public function updateStatusVerifikasi(VerifikasiBerkasShStoreRequest  $request, $id)
    {
        try {
            $lamaran = Lamaran::with('user')->findOrFail($id);
            
            $status = $request->validated()['status'];
            $catatan = $request->input('catatan', '');
            $tglTesLapangan = null;

            if ($status === 'diterima') {
                $tglTesLapangan = $request->input('tgl_teslapangan');
                
                if (!$tglTesLapangan) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tanggal tes lapangan wajib diisi untuk berkas yang diterima.'
                    ], 422);
                }

                $tanggalTes = Carbon::parse($tglTesLapangan);
                if ($tanggalTes->isPast()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tanggal tes lapangan tidak boleh tanggal yang sudah terlewat.'
                    ], 422);
                }
   
                $lamaran->tgl_teslapangan = $tglTesLapangan;
            }

            $lamaran->updateStatusVerifikasi($status, $catatan);

            try {
                Mail::to($lamaran->user->email)->send(
                    new VerifikasiBerkasMail($lamaran->user, $status, $catatan, $tglTesLapangan)
                );
            } catch (\Exception $e) {
                \Log::error('Failed to send verification email: ' . $e->getMessage());
            }

            $message = $status === 'diterima' 
                ? 'Status verifikasi berhasil diupdate. Tanggal tes lapangan telah dijadwalkan dan email notifikasi telah dikirim.'
                : 'Status verifikasi berhasil diupdate dan email notifikasi telah dikirim.';

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'status' => $status,
                    'status_display' => $lamaran->status_verifikasi_display,
                    'tgl_teslapangan' => $tglTesLapangan ? Carbon::parse($tglTesLapangan)->format('d/m/Y') : null
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengupdate status verifikasi.'
            ], 500);
        }
    }

    public function getDetailBerkas($id)
    {
        try {
            $lamaran = Lamaran::with(['user.profil', 'lowongan'])->findOrFail($id);
            
            $data = [
                'id' => $lamaran->id,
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
                'posisi' => $lamaran->lowongan->posisi ?? '-',
                'tanggal_apply' => $lamaran->created_at->format('d/m/Y'),
                'status_verifikasi' => $lamaran->status_verifikasi,
                'catatan_admin' => $lamaran->catatan_admin,
                'tgl_teslapangan' => $lamaran->tgl_teslapangan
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

    public function getStatistics()
    {
        $totalLamaran = Lamaran::count();
        $belumDiverifikasi = Lamaran::belumDiverifikasi()->count();
        $diterima = Lamaran::verifikasiDiterima()->count();
        $ditolak = Lamaran::verifikasiDitolak()->count();

        return [
            'total' => $totalLamaran,
            'belum_diverifikasi' => $belumDiverifikasi,
            'diterima' => $diterima,
            'ditolak' => $ditolak,
            'persentase_selesai' => $totalLamaran > 0 ? round((($diterima + $ditolak) / $totalLamaran) * 100, 2) : 0
        ];
    }
}