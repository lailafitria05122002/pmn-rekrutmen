<?php

namespace App\Http\Controllers\Admin\produksi;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Http\Requests\TestPengalamanStoreRequest;
use App\Mail\TestPengalamanMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class C_TestPengalamanController extends Controller
{
    public function index()
    {
        $lamarans = Lamaran::with(['user.profil', 'lowongan'])
            ->verifikasiDiterima()
            ->whereNotNull('nilai_teslapangan')
            ->where('nilai_teslapangan', '>=', 70)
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
                'posisi' => $lamaran->lowongan->posisi ?? '-',
                'tanggal_apply' => $lamaran->created_at->format('d/m/Y'),
                
                'hp' => $lamaran->user->profil ? $lamaran->user->profil->phone : '-',
                'alamat' => $lamaran->user->profil ? $lamaran->user->profil->address : '-',
                'pendidikan' => $lamaran->user->profil ? $lamaran->user->profil->education : '-',
                'cv' => $lamaran->user->profil ? $lamaran->user->profil->cv : null,
                'ijazah' => $lamaran->user->profil ? $lamaran->user->profil->ijazah : null,
                'sertifikat' => $lamaran->user->profil ? $lamaran->user->profil->sertifikat : null,
                'dokumen_tambahan' => $lamaran->user->profil ? $lamaran->user->profil->dokumen_tambahan : null,
                
                'nilai_teslapangan' => $lamaran->nilai_teslapangan ?? 0,
                'nilai_tespengalaman' => $lamaran->nilai_tespengalaman ?? 0,
                'ket_pengalaman' => $lamaran->ket_pengalaman ?? '',
                'status_tes' => $lamaran->nilai_tespengalaman ? 'sudah_dinilai' : 'belum_dinilai',
                'tanggal_tes' => $lamaran->nilai_tespengalaman ? $lamaran->updated_at->format('d/m/Y') : null,
                'berkas_nilai' => $lamaran->berkas_nilai ?? null,
                'has_berkas_nilai' => !is_null($lamaran->berkas_nilai),
            ];
        });

        return view('admin.produksi.tespengalaman.V_tespengalaman', compact('pelamars'));
    }

    public function store(TestPengalamanStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validated();
            $lamaranId = $validated['lamaran_id'];
            $lamaran = Lamaran::verifikasiDiterima()->findOrFail($lamaranId);

            $updateData = [
                'nilai_tespengalaman' => $validated['nilai_tespengalaman'],
                'ket_pengalaman' => $validated['ket_pengalaman'] ?? ''
            ];

            if ($request->hasFile('berkas_nilai')) {
                if ($lamaran->berkas_nilai) {
                    Storage::disk('public')->delete('berkas_nilai/' . $lamaran->berkas_nilai);
                }
                
                $file = $request->file('berkas_nilai');
                $filename = 'nilai_pengalaman_' . $lamaranId . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('berkas_nilai', $filename, 'public');
                $updateData['berkas_nilai'] = $filename;
            }

            $lamaran->update($updateData);

            $tanggalTes = now()->format('d F Y');
            
            if ($validated['nilai_tespengalaman'] >= 70) {
                Log::info("Pelamar {$lamaran->user->name} LULUS tes pengalaman dengan nilai {$validated['nilai_tespengalaman']}");
                
                Mail::to($lamaran->user->email)->send(new TestPengalamanMail(
                    $lamaran->user,
                    'lulus_tes_pengalaman',
                    'Selamat! Anda telah berhasil lulus tes pengalaman dan berhak melanjutkan ke tahap seleksi akhir. Tim HR akan segera menghubungi Anda untuk informasi lebih lanjut.',
                    $tanggalTes,
                    $validated['nilai_tespengalaman']
                ));
                
            } else {
                Log::info("Pelamar {$lamaran->user->name} TIDAK LULUS tes pengalaman dengan nilai {$validated['nilai_tespengalaman']}");
                
                $lamaran->update(['status' => 'ditolak']);
                
                Mail::to($lamaran->user->email)->send(new TestPengalamanMail(
                    $lamaran->user,
                    'tidak_lulus_tes_pengalaman',
                    'Terima kasih telah mengikuti tes pengalaman. Meskipun saat ini belum berhasil memenuhi standar yang ditetapkan, kami menghargai usaha dan waktu yang telah Anda berikan. Jangan menyerah dan tetap semangat untuk kesempatan berikutnya!',
                    $tanggalTes,
                    $validated['nilai_tespengalaman']
                ));
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Nilai tes pengalaman berhasil disimpan dan email notifikasi telah dikirim.',
                'data' => [
                    'nilai_tespengalaman' => $validated['nilai_tespengalaman'],
                    'ket_pengalaman' => $validated['ket_pengalaman'] ?? '',
                    'berkas_nilai' => $updateData['berkas_nilai'] ?? null,
                    'status' => $validated['nilai_tespengalaman'] >= 70 ? 'lulus' : 'tidak_lulus'
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error storing nilai tes pengalaman: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan nilai tes pengalaman: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadBerkas($id)
    {
        try {
            $lamaran = Lamaran::findOrFail($id);
            
            if (!$lamaran->berkas_nilai || !Storage::disk('public')->exists('berkas_nilai/' . $lamaran->berkas_nilai)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Berkas tidak ditemukan.'
                ], 404);
            }

            return Storage::disk('public')->download('berkas_nilai/' . $lamaran->berkas_nilai);

        } catch (\Exception $e) {
            Log::error('Error downloading berkas: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Berkas tidak dapat didownload.'
            ], 404);
        }
    }

    public function show($id)
    {
        try {
            $lamaran = Lamaran::with(['user.profil', 'lowongan'])
                ->findOrFail($id);

            Log::info("Loading lamaran {$id} with user {$lamaran->user_id}");
            
            if (!$lamaran->user->profil) {
                Log::warning("User {$lamaran->user_id} tidak memiliki profil");
            }

            $data = [
                'lamaran_id' => $lamaran->id,
                'nama' => $lamaran->user->name,
                'email' => $lamaran->user->email,
                'posisi' => $lamaran->lowongan->posisi ?? $lamaran->lowongan->judul ?? '-',
                
                'hp' => $lamaran->user->profil ? $lamaran->user->profil->phone : 'Tidak ada data',
                'alamat' => $lamaran->user->profil ? $lamaran->user->profil->address : 'Tidak ada data',
                'pendidikan' => $lamaran->user->profil ? $lamaran->user->profil->education : 'Tidak ada data',
                'sosial' => $lamaran->user->profil ? $lamaran->user->profil->social : 'Tidak ada data',
                'cv' => $lamaran->user->profil ? $lamaran->user->profil->cv : null,
                'ijazah' => $lamaran->user->profil ? $lamaran->user->profil->ijazah : null,
                'sertifikat' => $lamaran->user->profil ? $lamaran->user->profil->sertifikat : null,
                'dokumen_tambahan' => $lamaran->user->profil ? $lamaran->user->profil->dokumen_tambahan : null,
                
                'nilai_teslapangan' => $lamaran->nilai_teslapangan ?? 0,
                'nilai_tespengalaman' => $lamaran->nilai_tespengalaman ?? 0,
                'ket_pengalaman' => $lamaran->ket_pengalaman ?? '',
                'berkas_nilai' => $lamaran->berkas_nilai,
                'tanggal_tes' => $lamaran->updated_at->format('d/m/Y H:i')
            ];

            Log::info("Data profil untuk lamaran {$id}: ", $data);

            return response()->json([
                'success' => true,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error("Error getting lamaran {$id}: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan: ' . $e->getMessage()
            ], 404);
        }
    }

    public function destroy($id)
    {
        try {
            $lamaran = Lamaran::findOrFail($id);
            
            if ($lamaran->berkas_nilai) {
                Storage::disk('public')->delete('berkas_nilai/' . $lamaran->berkas_nilai);
            }
            
            $lamaran->update([
                'nilai_tespengalaman' => null,
                'ket_pengalaman' => null,
                'berkas_nilai' => null
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Nilai tes pengalaman berhasil dihapus.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error deleting nilai: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan atau tidak dapat dihapus.'
            ], 404);
        }
    }

    public function getStatistics()
    {
        $totalCalonKaryawan = Lamaran::verifikasiDiterima()->whereNotNull('nilai_teslapangan')->where('nilai_teslapangan', '>=', 70)->count();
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

    public function sendUndanganTes($lamaranId, $tanggalTes)
    {
        try {
            $lamaran = Lamaran::with('user')->findOrFail($lamaranId);
            
            Mail::to($lamaran->user->email)->send(new TestPengalamanMail(
                $lamaran->user,
                'undangan_tes_pengalaman',
                'Anda diundang untuk mengikuti tes pengalaman sebagai bagian dari proses seleksi. Mohon konfirmasi kehadiran Anda dan datang sesuai jadwal yang telah ditentukan.',
                $tanggalTes
            ));

            Log::info("Undangan tes pengalaman dikirim ke {$lamaran->user->email} untuk tanggal {$tanggalTes}");

            return response()->json([
                'success' => true,
                'message' => 'Undangan tes pengalaman berhasil dikirim.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error sending undangan tes: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim undangan tes pengalaman.'
            ], 500);
        }
    }
}