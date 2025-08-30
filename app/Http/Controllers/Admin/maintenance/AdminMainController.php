<?php

namespace App\Http\Controllers\Admin\maintenance;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Models\Lamaran;
use App\Models\User;
use Illuminate\Http\Request;

class AdminMainController extends Controller
{
    public function index()
    {
        $lowonganAktif = Lowongan::active()->count();
        $lowonganNonAktif = Lowongan::where('status', 'non-aktif')
                                  ->orWhere('batas_akhir', '<', now()->toDateString())
                                  ->count();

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

        $verifikasiBerkas = Lamaran::belumDiverifikasi()->count();
        
        $tesLapangan = Lamaran::siapTestLapangan()->count();
        
        $tesPengalaman = Lamaran::siapTestPengalaman()->count();
        
        $interview = Lamaran::siapInterview()->count();

        return view('admin.maintenance.dashboardmaintenance', compact(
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