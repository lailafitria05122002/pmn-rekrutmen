<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;

// Import semua controller yang diperlukan
use App\Http\Controllers\Admin\Hrga\AdminHrgaController;
use App\Http\Controllers\Admin\Hrga\LowControllerAdmHrga;
use App\Http\Controllers\AdminSheController;
use App\Http\Controllers\AdminMaintenanceController;
use App\Http\Controllers\AdminProduksiController;

// Import pelamar controllers
use App\Http\Controllers\Pelamar\DashboardPelamarController;
use App\Http\Controllers\Pelamar\ProfilPLMController;
use App\Http\Controllers\Pelamar\LowPlMController;
use App\Http\Controllers\Pelamar\RekrutmenPelamarController;

Route::get('/', fn () => redirect('/login'));

// AUTENTIKASI (Guest routes)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/resend-verification', [AuthController::class, 'resendVerification'])->name('auth.resend-verification');
});

Route::get('/verify-email/{encodedEmail}/{hash}', [AuthController::class, 'verifyEmail'])->name('auth.verify-email');

// Route /home handler - redirect ke dashboard sesuai role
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

// Global Logout Route
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ============================================================================
// PELAMAR ROUTES - Prefix: /pelamar
// ============================================================================
Route::middleware(['auth', 'role:pelamar'])->prefix('pelamar')->name('pelamar.')->group(function () {
    Route::get('/dashboard', [DashboardPelamarController::class, 'index'])->name('dashboard');
    Route::get('/tentang', fn () => view('pelamar.tentang'))->name('tentang');
    
    // Profil Routes
    Route::get('/profil', [ProfilPLMController::class, 'show'])->name('profil');
    Route::post('/profil', [ProfilPLMController::class, 'store'])->name('profil.store');
    Route::put('/profil', [ProfilPLMController::class, 'update'])->name('profil.update');
    
    // Lowongan Routes
    Route::get('/lowongan', [LowPlMController::class, 'index'])->name('lowongan.index');
    Route::get('/lowongan/{id}', [LowPlMController::class, 'show'])->name('lowongan.show');
    Route::post('/lowongan/{id}/apply', [LowPlMController::class, 'apply'])->name('lowongan.apply');
    
    // Rekrutmen Routes
    Route::get('/rekrutmen', [RekrutmenPelamarController::class, 'index'])->name('rekrutmen');
});

// ============================================================================
// ADMIN HRGA ROUTES - Prefix: /admin/hrga
// ============================================================================
Route::middleware(['auth', 'role:admin_hrga'])->prefix('admin/hrga')->name('admin.hrga.')->group(function () {
    Route::get('/dashboard', [AdminHrgaController::class, 'index'])->name('dashboard');
    Route::get('/tentang', fn () => view('admin.hrga.tentang'))->name('tentang');
    
    // Profil Routes
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
    Route::post('/profil', [ProfilController::class, 'update'])->name('profil.update');
    
    // Lowongan Management Routes
    Route::resource('lowongan', LowControllerAdmHrga::class);
    Route::patch('lowongan/{lowongan}/toggle-status', [LowControllerAdmHrga::class, 'toggleStatus'])->name('lowongan.toggle-status');
    
    // Rekrutmen Routes
    Route::get('/rekrutmen', [AdminHrgaController::class, 'rekrutmen'])->name('rekrutmen');
    Route::post('/verifikasi/{id}', [AdminHrgaController::class, 'verifikasi'])->name('verifikasi');
});

// ============================================================================
// ADMIN SHE ROUTES - Prefix: /admin/she
// ============================================================================
Route::middleware(['auth', 'role:admin_she'])->prefix('admin/she')->name('admin.she.')->group(function () {
    Route::get('/dashboard', [AdminSheController::class, 'dashboard'])->name('dashboard');
    Route::get('/tentang', fn () => view('admin.she.tentang'))->name('tentang');
    
    // Profil Routes
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
    Route::post('/profil', [ProfilController::class, 'update'])->name('profil.update');
    
    // Lowongan Routes
    Route::get('/lowongan', [AdminSheController::class, 'lowonganIndex'])->name('lowongan.index');
    Route::get('/lowongan/create', [AdminSheController::class, 'lowonganCreate'])->name('lowongan.create');
    Route::post('/lowongan', [AdminSheController::class, 'lowonganStore'])->name('lowongan.store');
    Route::get('/lowongan/{id}', [AdminSheController::class, 'lowonganShow'])->name('lowongan.show');
    Route::get('/lowongan/{id}/edit', [AdminSheController::class, 'lowonganEdit'])->name('lowongan.edit');
    Route::put('/lowongan/{id}', [AdminSheController::class, 'lowonganUpdate'])->name('lowongan.update');
    
    // Rekrutmen & Penilaian Routes
    Route::get('/rekrutmen', [AdminSheController::class, 'verifikasiBerkas'])->name('rekrutmen');
    Route::get('/nilai-tes-lapangan', [AdminSheController::class, 'nilaiTesLapangan'])->name('nilai.tes.lapangan');
    Route::get('/nilai-tes-pengalaman', [AdminSheController::class, 'nilaiTesPengalaman'])->name('nilai.tes.pengalaman');
    Route::get('/nilai-akhir', [AdminSheController::class, 'nilaiAkhir'])->name('nilai.akhir');
    Route::get('/approval', [AdminSheController::class, 'approval'])->name('approval');
});

// ============================================================================
// ADMIN MAINTENANCE ROUTES - Prefix: /admin/maintenance
// ============================================================================
Route::middleware(['auth', 'role:admin_maintenance'])->prefix('admin/maintenance')->name('admin.maintenance.')->group(function () {
    Route::get('/dashboard', [AdminMaintenanceController::class, 'dashboard'])->name('dashboard');
    Route::get('/tentang', fn () => view('admin.maintenance.tentang'))->name('tentang');
    
    // Profil Routes
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
    Route::post('/profil', [ProfilController::class, 'update'])->name('profil.update');
    
    // Lowongan Routes (Read-only untuk maintenance)
    Route::get('/lowongan', [AdminMaintenanceController::class, 'lowonganIndex'])->name('lowongan.index');
    Route::get('/lowongan/{id}', [AdminMaintenanceController::class, 'lowonganShow'])->name('lowongan.show');
    
    // Rekrutmen Routes
    Route::get('/rekrutmen', [AdminMaintenanceController::class, 'rekrutmen'])->name('rekrutmen');
    Route::get('/nilai-tes-lapangan', [AdminMaintenanceController::class, 'nilaiTesLapangan'])->name('nilai.tes.lapangan');
});

// ============================================================================
// ADMIN PRODUKSI ROUTES - Prefix: /admin/produksi
// ============================================================================
Route::middleware(['auth', 'role:admin_produksi'])->prefix('admin/produksi')->name('admin.produksi.')->group(function () {
    Route::get('/dashboard', [AdminProduksiController::class, 'dashboard'])->name('dashboard');
    Route::get('/tentang', fn () => view('admin.produksi.tentang'))->name('tentang');
    
    // Profil Routes
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
    Route::post('/profil', [ProfilController::class, 'update'])->name('profil.update');
    
    // Lowongan Routes (Read-only untuk produksi)
    Route::get('/lowongan', [AdminProduksiController::class, 'lowonganIndex'])->name('lowongan.index');
    Route::get('/lowongan/{id}', [AdminProduksiController::class, 'lowonganShow'])->name('lowongan.show');
    
    // Rekrutmen & Penilaian Routes
    Route::get('/rekrutmen', [AdminProduksiController::class, 'rekrutmen'])->name('rekrutmen');
    Route::get('/nilai-tes-lapangan', [AdminProduksiController::class, 'nilaiTesLapangan'])->name('nilai.tes.lapangan');
    Route::get('/nilai-tes-pengalaman', [AdminProduksiController::class, 'nilaiPengalaman'])->name('nilai.tes.pengalaman');
    Route::get('/nilai-akhir', [AdminProduksiController::class, 'nilaiAkhir'])->name('nilai.akhir');
    Route::get('/approval', [AdminProduksiController::class, 'approval'])->name('approval');
});
