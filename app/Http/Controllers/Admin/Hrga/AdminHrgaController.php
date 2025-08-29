<?php

namespace App\Http\Controllers\Admin\Hrga;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Models\Lamaran;
use App\Models\User;
use Illuminate\Http\Request;

class AdminHrgaController extends Controller
{
    /**
     * Display the HRGA dashboard.
     */
    public function index()
    {
        // Statistik Lowongan
        $lowonganAktif = Lowongan::active()->count();
        $lowonganNonAktif = Lowongan::where('status', 'non-aktif')
                                  ->orWhere('batas_akhir', '<', now()->toDateString())
                                  ->count();

        // Statistik Pelamar
        $pelamarAktif = Lamaran::whereHas('lowongan', function($query) {
            $query->active();
        })->whereIn('status', [
            Lamaran::STATUS_MENUNGGU, 
            Lamaran::STATUS_PROSES
        ])->count();

        $pelamarNonAktif = Lamaran::whereHas('lowongan', function($query) {
            $query->where('status', 'non-aktif')
                  ->orWhere('batas_akhir', '<', now()->toDateString());
        })->orWhereIn('status', [
            Lamaran::STATUS_DITERIMA, 
            Lamaran::STATUS_DITOLAK
        ])->count();

        // Statistik per Tahapan Rekrutmen
        $verifikasiBerkas = Lamaran::belumDiverifikasi()->count();
        
        $tesLapangan = Lamaran::siapTestLapangan()->count();
        
        $tesPengalaman = Lamaran::siapTestPengalaman()->count();
        
        $interview = Lamaran::siapInterview()->count();

        return view('admin.hrga.dashboardhrga', compact(
            'lowonganAktif',
            'lowonganNonAktif', 
            'pelamarAktif',
            'pelamarNonAktif',
            'verifikasiBerkas',
            'tesLapangan',
            'tesPengalaman',
            'interview'
        ));
    }
}