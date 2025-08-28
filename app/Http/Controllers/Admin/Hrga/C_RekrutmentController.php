<?php

namespace App\Http\Controllers\Admin\Hrga;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Http\Requests\VerifikasiBerkasStoreRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerifikasiBerkasMail;

class C_RekrutmentController extends Controller
{
    /**
     * Display verifikasi berkas page
     */
    public function index()
    {
        // Ambil lamaran dengan relasi user, profil, dan lowongan
        $lamarans = Lamaran::with(['user.profil', 'lowongan'])
            ->whereHas('user', function($query) {
                $query->where('role', 'pelamar');
            })
            ->orderBy('created_at', 'desc')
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
                'posisi' => $lamaran->lowongan->posisi ?? '-',
                'tanggal_apply' => $lamaran->created_at->format('d/m/Y'),
            ];
        });

        return view('admin.hrga.rekrutment.V_rekrutmenhrga', compact('pelamars'));
    }

    /**
     * Update status verifikasi berkas
     */
    public function updateStatusVerifikasi(VerifikasiBerkasStoreRequest $request, $id)
    {
        try {
            $lamaran = Lamaran::with('user')->findOrFail($id);
            
            $status = $request->validated()['status'];
            $catatan = $request->input('catatan', '');

            // Update status verifikasi
            $lamaran->updateStatusVerifikasi($status, $catatan);

            // Kirim email notifikasi ke pelamar
            try {
                Mail::to($lamaran->user->email)->send(
                    new VerifikasiBerkasMail($lamaran->user, $status, $catatan)
                );
            } catch (\Exception $e) {
                // Log error tapi jangan gagalkan proses
                \Log::error('Failed to send verification email: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Status verifikasi berhasil diupdate dan email telah dikirim.',
                'data' => [
                    'status' => $status,
                    'status_display' => $lamaran->status_verifikasi_display
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengupdate status verifikasi.'
            ], 500);
        }
    }

    /**
     * Get detail berkas pelamar
     */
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
                'catatan_admin' => $lamaran->catatan_admin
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
     * Get statistics for dashboard
     */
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