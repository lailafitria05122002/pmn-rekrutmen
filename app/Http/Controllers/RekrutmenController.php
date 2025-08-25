<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use Illuminate\Http\Request;

class RekrutmenController extends Controller
{
    public function verifikasi(Request $request, $id)
    {
        $status = $request->input('status');

        if (!in_array($status, ['diterima', 'ditolak'])) {
            return response()->json([
                'success' => false,
                'message' => 'Status tidak valid.'
            ]);
        }

        // Ambil data lamaran berdasarkan ID
        $lamaran = Lamaran::find($id);

        if (!$lamaran) {
            return response()->json([
                'success' => false,
                'message' => 'Data lamaran tidak ditemukan.'
            ]);
        }

        // Update status dan catatan admin
        $lamaran->status = $status;

        $lamaran->catatan_admin = $status === 'diterima'
            ? 'Selamat! Anda lulus seleksi berkas. Selanjutnya akan mengikuti Tes Lapangan dan Tes Pengalaman pada tanggal 5 Agustus 2025.'
            : 'Mohon maaf, Anda tidak lolos seleksi berkas. Silakan coba lagi di rekrutmen berikutnya.';

        $lamaran->save();

        return response()->json([
            'success' => true,
            'message' => 'Status lamaran berhasil diperbarui.'
        ]);
    }
}
