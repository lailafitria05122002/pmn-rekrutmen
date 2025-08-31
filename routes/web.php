<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;

use App\Http\Controllers\Admin\Hrga\AdminHrgaController;
use App\Http\Controllers\Admin\Hrga\LowControllerAdmHrga;
use App\Http\Controllers\Admin\Hrga\C_RekrutmentController;
use App\Http\Controllers\Admin\Hrga\C_TestLapanganController;
use App\Http\Controllers\Admin\Hrga\C_TestPengalamanController;
use App\Http\Controllers\Admin\Hrga\C_NilaiAkhirController;
use App\Http\Controllers\Admin\Hrga\C_ApprovalController;
use App\Http\Controllers\Admin\Hrga\C_profileController;

use App\Http\Controllers\Admin\She\AdminSheController;
use App\Http\Controllers\Admin\She\LowControllerAdmShe;
use App\Http\Controllers\Admin\She\C_sheRekrutmentController;
use App\Http\Controllers\Admin\She\C_sheTestLapanganController;
use App\Http\Controllers\Admin\She\C_sheTestPengalamanController;
use App\Http\Controllers\Admin\She\C_sheNilaiAkhirController;
use App\Http\Controllers\Admin\She\C_sheApprovalController;
use App\Http\Controllers\Admin\She\C_sheprofileController;

use App\Http\Controllers\Admin\maintenance\AdminMainController;
use App\Http\Controllers\Admin\maintenance\C_profileController as C_MainProfileController;
use App\Http\Controllers\Admin\maintenance\C_MainTestLapanganController;

use App\Http\Controllers\Admin\produksi\AdminProduksiController;
use App\Http\Controllers\Admin\produksi\C_ProduksiprofileController;
use App\Http\Controllers\Admin\produksi\C_ProduksiTestPengalamanController;

use App\Http\Controllers\Pelamar\DashboardPelamarController;
use App\Http\Controllers\Pelamar\ProfilPLMController;
use App\Http\Controllers\Pelamar\LowPlMController;
use App\Http\Controllers\Pelamar\RekrutmentController;

Route::get('/', fn () => redirect('/login'));

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/resend-verification', [AuthController::class, 'resendVerification'])->name('auth.resend-verification');
});

Route::get('/verify-email/{encodedEmail}/{hash}', [AuthController::class, 'verifyEmail'])->name('auth.verify-email');
Route::get('/home', function () {
    if (Auth::check()) {
        $user = Auth::user();
        return match ($user->role) {
            'admin_hrga' => redirect()->route('admin.hrga.dashboard'),
            'admin_she' => redirect()->route('admin.she.dashboard'),
            'admin_maintenance' => redirect()->route('admin.maintenance.dashboard'),
            'admin_produksi' => redirect()->route('admin.produksi.dashboard'),
            default => redirect()->route('pelamar.dashboard'),
        };
    }
    return redirect('/login');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ============================================================================
// PELAMAR ROUTES - Prefix: /pelamar
// ============================================================================

Route::middleware(['auth', 'role:pelamar'])->prefix('pelamar')->name('pelamar.')->group(function () {
    Route::get('/dashboard', [DashboardPelamarController::class, 'index'])->name('dashboard');
    Route::get('/tentang', fn () => view('pelamar.tentang'))->name('tentang');
    Route::get('/profil', [ProfilPLMController::class, 'show'])->name('profil');
    Route::post('/profil', [ProfilPLMController::class, 'store'])->name('profil.store');
    Route::put('/profil', [ProfilPLMController::class, 'update'])->name('profil.update');
    Route::get('/lowongan', [LowPlMController::class, 'index'])->name('lowongan.index');
    Route::get('/lowongan/{id}', [LowPlMController::class, 'show'])->name('lowongan.show');
    Route::post('/lowongan/{id}/apply', [LowPlMController::class, 'apply'])->name('lowongan.apply');
    Route::get('/rekrutmen', [RekrutmentController::class, 'index'])->name('rekrutmen');
});

// ============================================================================
// ADMIN HRGA ROUTES - Prefix: /admin/hrga
// ============================================================================

Route::middleware(['auth', 'role:admin_hrga'])->prefix('admin/hrga')->name('admin.hrga.')->group(function () {
    Route::get('/dashboard', [AdminHrgaController::class, 'index'])->name('dashboard');
     Route::get('/tentang', fn () => view('pelamar.tentang'))->name('tentang');

    Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
    Route::post('/profil', [ProfilController::class, 'update'])->name('profil.update');

    Route::resource('lowongan', LowControllerAdmHrga::class);
    Route::patch('lowongan/{lowongan}/toggle-status', [LowControllerAdmHrga::class, 'toggleStatus'])->name('lowongan.toggle-status');
    
    // ============================================================================
    // REKRUTMEN ROUTES 
    // ============================================================================
    
    Route::get('/rekrutmen', [C_RekrutmentController::class, 'index'])->name('rekrutmen');
    Route::prefix('rekrutmen')->name('rekrutmen.')->group(function () {
        Route::post('/verifikasi/{id}', [C_RekrutmentController::class, 'updateStatusVerifikasi'])->name('verifikasi');
        Route::get('/detail/{id}', [C_RekrutmentController::class, 'getDetailBerkas'])->name('detail');
        Route::get('/tes-lapangan', [C_TestLapanganController::class, 'index'])->name('tes.lapangan');
        Route::post('/tes-lapangan', [C_TestLapanganController::class, 'store'])->name('tes.lapangan.store');
        Route::get('/tes-lapangan/{id}', [C_TestLapanganController::class, 'show'])->name('tes.lapangan.show');
        Route::delete('/tes-lapangan/{id}', [C_TestLapanganController::class, 'destroy'])->name('tes.lapangan.destroy');
        Route::get('/tes-pengalaman', [C_TestPengalamanController::class, 'index'])->name('tes.pengalaman');
        Route::post('/tes-pengalaman', [C_TestPengalamanController::class, 'store'])->name('tes.pengalaman.store');
        Route::get('/tes-pengalaman/{id}', [C_TestPengalamanController::class, 'show'])->name('tes.pengalaman.show');
        Route::delete('/tes-pengalaman/{id}', [C_TestPengalamanController::class, 'destroy'])->name('tes.pengalaman.destroy');      
        Route::get('/nilai-akhir', [C_NilaiAkhirController::class, 'index'])->name('nilai.akhir');
        Route::get('/nilai-akhir/{id}', [C_NilaiAkhirController::class, 'show'])->name('nilai.akhir.show');    
        Route::get('/approval', [C_ApprovalController::class, 'index'])->name('approval');
        Route::post('/approval', [C_ApprovalController::class, 'store'])->name('approval.store');
        Route::get('/approval/{id}', [C_ApprovalController::class, 'show'])->name('approval.show');
        Route::post('/approval/{id}/update', [C_ApprovalController::class, 'updateApproval'])->name('approval.update'); 
        Route::post('/approval/batch', [C_ApprovalController::class, 'batchApproval'])->name('approval.batch');
    });

    Route::get('/profil', [C_profileController::class, 'show'])->name('profil');
    Route::post('/profil', [C_profileController::class, 'store'])->name('profil.store');
    Route::put('/profil', [C_profileController::class, 'update'])->name('profil.update');
    Route::get('/api/profil', [C_profileController::class, 'getProfileData'])->name('api.profil');

    Route::get('/tes-lapangan', [C_TestLapanganController::class, 'index'])->name('tes.lapangan');
    Route::post('/tes-lapangan', [C_TestLapanganController::class, 'store'])->name('tes.lapangan.store');
    Route::get('/tes-lapangan/{id}', [C_TestLapanganController::class, 'show'])->name('tes.lapangan.show'); 
    Route::delete('/tes-lapangan/{id}', [C_TestLapanganController::class, 'destroy'])->name('tes.lapangan.destroy');
    Route::get('/tes-lapangan/{id}/download', [C_TestLapanganController::class, 'downloadBerkas'])->name('tes.lapangan.download'); 
    
    Route::get('/tes-pengalaman', [C_TestPengalamanController::class, 'index'])->name('tes.pengalaman');
    Route::post('/tes-pengalaman', [C_TestPengalamanController::class, 'store'])->name('tes.pengalaman.store');
    Route::get('/tes-pengalaman/{id}', [C_TestPengalamanController::class, 'show'])->name('tes.pengalaman.show');
    Route::delete('/tes-pengalaman/{id}', [C_TestPengalamanController::class, 'destroy'])->name('tes.pengalaman.destroy');
    Route::get('/tes-pengalaman/{id}/download', [C_TestPengalamanController::class, 'downloadBerkas'])->name('tes.pengalaman.download');
    
    Route::get('/nilai-akhir', [C_NilaiAkhirController::class, 'index'])->name('nilai.akhir');
    Route::post('/nilai-akhir', [C_NilaiAkhirController::class, 'store'])->name('nilai.akhir.store');
    Route::get('/nilai-akhir/{id}', [C_NilaiAkhirController::class, 'show'])->name('nilai.akhir.show');
    Route::delete('/nilai-akhir/{id}', [C_NilaiAkhirController::class, 'destroy'])->name('nilai.akhir.destroy');
    Route::get('/nilai-akhir/{id}/download', [C_NilaiAkhirController::class, 'downloadBerkas'])->name('nilai.akhir.download');  
    
    Route::get('/approval', [C_ApprovalController::class, 'index'])->name('approval');
    Route::post('/approval', [C_ApprovalController::class, 'store'])->name('approval.store');
    Route::get('/approval/{id}', [C_ApprovalController::class, 'show'])->name('approval.show');
    Route::post('/approval/batch', [C_ApprovalController::class, 'batchApproval'])->name('approval.batch'); 
    Route::post('/approval/{id}/update', [C_ApprovalController::class, 'updateApproval'])->name('approval.update'); 
    
    Route::prefix('api/stats')->name('api.stats.')->group(function () {
        Route::get('/rekrutmen', [C_RekrutmentController::class, 'getStatistics'])->name('rekrutmen');
        Route::get('/tes-lapangan', [C_TestLapanganController::class, 'getStatistics'])->name('tes.lapangan');
        Route::get('/tes-pengalaman', [C_TestPengalamanController::class, 'getStatistics'])->name('tes.pengalaman');
        Route::get('/nilai-akhir', [C_NilaiAkhirController::class, 'getStatistics'])->name('nilai.akhir');
        Route::get('/approval', [C_ApprovalController::class, 'getStatistics'])->name('approval');
    });
});

// ============================================================================
// ADMIN SHE ROUTES - Prefix: /admin/she
// ============================================================================
Route::middleware(['auth', 'role:admin_she'])->prefix('admin/she')->name('admin.she.')->group(function () {
    Route::get('/dashboard', [AdminSheController::class, 'index'])->name('dashboard');
    Route::get('/tentang', fn () => view('pelamar.tentang'))->name('tentang');
    Route::resource('lowongan', LowControllerAdmShe::class);
    Route::patch('lowongan/{lowongan}/toggle-status', [LowControllerAdmShe::class, 'toggleStatus'])->name('lowongan.toggle-status');
    
    // ============================================================================
    // REKRUTMEN ROUTES 
    // ============================================================================
    
    Route::get('/rekrutmen', [C_sheRekrutmentController::class, 'index'])->name('rekrutmen');
    Route::prefix('rekrutmen')->name('rekrutmen.')->group(function () {
        Route::post('/verifikasi/{id}', [C_sheRekrutmentController::class, 'updateStatusVerifikasi'])->name('verifikasi');
        Route::get('/detail/{id}', [C_sheRekrutmentController::class, 'getDetailBerkas'])->name('detail');
        Route::get('/tes-lapangan', [C_sheTestLapanganController::class, 'index'])->name('tes.lapangan');
        Route::post('/tes-lapangan', [C_sheTestLapanganController::class, 'store'])->name('tes.lapangan.store');
        Route::get('/tes-lapangan/{id}', [C_sheTestLapanganController::class, 'show'])->name('tes.lapangan.show');
        Route::delete('/tes-lapangan/{id}', [C_sheTestLapanganController::class, 'destroy'])->name('tes.lapangan.destroy');
        Route::get('/tes-pengalaman', [C_sheTestPengalamanController::class, 'index'])->name('tes.pengalaman');
        Route::post('/tes-pengalaman', [C_sheTestPengalamanController::class, 'store'])->name('tes.pengalaman.store');
        Route::get('/tes-pengalaman/{id}', [C_sheTestPengalamanController::class, 'show'])->name('tes.pengalaman.show');
        Route::delete('/tes-pengalaman/{id}', [C_sheTestPengalamanController::class, 'destroy'])->name('tes.pengalaman.destroy');      
        Route::get('/nilai-akhir', [C_sheNilaiAkhirController::class, 'index'])->name('nilai.akhir');
        Route::get('/nilai-akhir/{id}', [C_sheNilaiAkhirController::class, 'show'])->name('nilai.akhir.show');    
        Route::get('/approval', [C_sheApprovalController::class, 'index'])->name('approval');
        Route::post('/approval', [C_sheApprovalController::class, 'store'])->name('approval.store');
        Route::get('/approval/{id}', [C_sheApprovalController::class, 'show'])->name('approval.show');
        Route::post('/approval/{id}/update', [C_sheApprovalController::class, 'updateApproval'])->name('approval.update'); 
        Route::post('/approval/batch', [C_sheApprovalController::class, 'batchApproval'])->name('approval.batch');
    });

    Route::get('/profil', [C_sheprofileController::class, 'show'])->name('profil');
    Route::post('/profil', [C_sheprofileController::class, 'store'])->name('profil.store');
    Route::put('/profil', [C_sheprofileController::class, 'update'])->name('profil.update');
    Route::get('/api/profil', [C_sheprofileController::class, 'getProfileData'])->name('api.profil');

    Route::get('/tes-lapangan', [C_sheTestLapanganController::class, 'index'])->name('tes.lapangan');
    Route::post('/tes-lapangan', [C_sheTestLapanganController::class, 'store'])->name('tes.lapangan.store');
    Route::get('/tes-lapangan/{id}', [C_sheTestLapanganController::class, 'show'])->name('tes.lapangan.show'); 
    Route::delete('/tes-lapangan/{id}', [C_sheTestLapanganController::class, 'destroy'])->name('tes.lapangan.destroy');
    Route::get('/tes-lapangan/{id}/download', [C_sheTestLapanganController::class, 'downloadBerkas'])->name('tes.lapangan.download'); 
    
    Route::get('/tes-pengalaman', [C_sheTestPengalamanController::class, 'index'])->name('tes.pengalaman');
    Route::post('/tes-pengalaman', [C_sheTestPengalamanController::class, 'store'])->name('tes.pengalaman.store');
    Route::get('/tes-pengalaman/{id}', [C_sheTestPengalamanController::class, 'show'])->name('tes.pengalaman.show');
    Route::delete('/tes-pengalaman/{id}', [C_sheTestPengalamanController::class, 'destroy'])->name('tes.pengalaman.destroy');
    Route::get('/tes-pengalaman/{id}/download', [C_sheTestPengalamanController::class, 'downloadBerkas'])->name('tes.pengalaman.download');
    
    Route::get('/nilai-akhir', [C_sheNilaiAkhirController::class, 'index'])->name('nilai.akhir');
    Route::post('/nilai-akhir', [C_sheNilaiAkhirController::class, 'store'])->name('nilai.akhir.store');
    Route::get('/nilai-akhir/{id}', [C_sheNilaiAkhirController::class, 'show'])->name('nilai.akhir.show');
    Route::delete('/nilai-akhir/{id}', [C_sheNilaiAkhirController::class, 'destroy'])->name('nilai.akhir.destroy');
    Route::get('/nilai-akhir/{id}/download', [C_sheNilaiAkhirController::class, 'downloadBerkas'])->name('nilai.akhir.download');  
    
    Route::get('/approval', [C_sheApprovalController::class, 'index'])->name('approval');
    Route::post('/approval', [C_sheApprovalController::class, 'store'])->name('approval.store');
    Route::get('/approval/{id}', [C_sheApprovalController::class, 'show'])->name('approval.show');
    Route::post('/approval/batch', [C_sheApprovalController::class, 'batchApproval'])->name('approval.batch'); 
    Route::post('/approval/{id}/update', [C_sheApprovalController::class, 'updateApproval'])->name('approval.update'); 
    
    Route::prefix('api/stats')->name('api.stats.')->group(function () {
        Route::get('/rekrutmen', [C_sheRekrutmentController::class, 'getStatistics'])->name('rekrutmen');
        Route::get('/tes-lapangan', [C_sheTestLapanganController::class, 'getStatistics'])->name('tes.lapangan');
        Route::get('/tes-pengalaman', [C_sheTestPengalamanController::class, 'getStatistics'])->name('tes.pengalaman');
        Route::get('/nilai-akhir', [C_sheNilaiAkhirController::class, 'getStatistics'])->name('nilai.akhir');
        Route::get('/approval', [C_sheApprovalController::class, 'getStatistics'])->name('approval');
    });
});

// ============================================================================
// ADMIN MAINTENANCE ROUTES - Prefix: /admin/maintenance
// ============================================================================

Route::middleware(['auth', 'role:admin_maintenance'])->prefix('admin/maintenance')->name('admin.maintenance.')->group(function () {
    Route::get('/dashboard', [AdminMainController::class, 'index'])->name('dashboard');
    Route::get('/tentang', fn () => view('pelamar.tentang'))->name('tentang');
    
    Route::get('/profil', [C_MainProfileController::class, 'show'])->name('profil');
    Route::post('/profil', [C_MainProfileController::class, 'store'])->name('profil.store');
    Route::put('/profil', [C_MainProfileController::class, 'update'])->name('profil.update');
    Route::get('/api/profil', [C_MainProfileController::class, 'getProfileData'])->name('api.profil');
    
    Route::get('/tes-lapangan', [C_MainTestLapanganController::class, 'index'])->name('tes.lapangan');
    Route::post('/tes-lapangan', [C_MainTestLapanganController::class, 'store'])->name('tes.lapangan.store');
    Route::get('/tes-lapangan/{id}', [C_MainTestLapanganController::class, 'show'])->name('tes.lapangan.show');
    Route::delete('/tes-lapangan/{id}', [C_MainTestLapanganController::class, 'destroy'])->name('tes.lapangan.destroy');
    Route::get('/tes-lapangan/{id}/download', [C_MainTestLapanganController::class, 'downloadBerkas'])->name('tes.lapangan.download');
    
    Route::prefix('api/stats')->name('api.stats.')->group(function () {
        Route::get('/tes-lapangan', [C_MainTestLapanganController::class, 'getStatistics'])->name('tes.lapangan');
    });
});

// ============================================================================
// ADMIN PRODUKSI ROUTES - Prefix: /admin/produksi
// ============================================================================

Route::middleware(['auth', 'role:admin_produksi'])->prefix('admin/produksi')->name('admin.produksi.')->group(function () {
    Route::get('/dashboard', [AdminProduksiController::class, 'index'])->name('dashboard');
    Route::get('/tentang', fn () => view('pelamar.tentang'))->name('tentang');
    
    Route::get('/profil', [C_ProduksiprofileController::class, 'show'])->name('profil');
    Route::post('/profil', [C_ProduksiprofileController::class, 'store'])->name('profil.store');
    Route::put('/profil', [C_ProduksiprofileController::class, 'update'])->name('profil.update');
    Route::get('/api/profil', [C_ProduksiprofileController::class, 'getProfileData'])->name('api.profil');
    
    Route::get('/tes-pengalaman', [C_ProduksiTestPengalamanController::class, 'index'])->name('tes.pengalaman');
    Route::post('/tes-pengalaman', [C_ProduksiTestPengalamanController::class, 'store'])->name('tes.pengalaman.store');
    Route::get('/tes-pengalaman/{id}', [C_ProduksiTestPengalamanController::class, 'show'])->name('tes.pengalaman.show');
    Route::delete('/tes-pengalaman/{id}', [C_ProduksiTestPengalamanController::class, 'destroy'])->name('tes.pengalaman.destroy');
    Route::get('/tes-pengalaman/{id}/download', [C_ProduksiTestPengalamanController::class, 'downloadBerkas'])->name('tes.pengalaman.download');
    
    Route::prefix('api/stats')->name('api.stats.')->group(function () {
        Route::get('/tes-pengalaman', [C_ProduksiTestPengalamanController::class, 'getStatistics'])->name('tes.pengalaman');
    });
});