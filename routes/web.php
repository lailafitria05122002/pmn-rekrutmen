<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AdminSheController;
use App\Http\Controllers\AdminMaintenanceController;
use App\Http\Controllers\AdminProduksiController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\LamaranController;
use App\Http\Controllers\RekrutmenController;

use App\Http\Controllers\Admin\Hrga\AdminHrgaController;
use App\Http\Controllers\Admin\Hrga\LowControllerAdmHrga;

Route::get('/', fn () => redirect('/login'));

// ✅ AUTENTIKASI
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/resend-verification', [AuthController::class, 'resendVerification'])->name('auth.resend-verification');
});

Route::get('/verify-email/{encodedEmail}/{hash}', [AuthController::class, 'verifyEmail'])->name('auth.verify-email');

// ✅ Route /home handler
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

// ✅ Logout & Profil
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Profil routes untuk semua user
    Route::get('/profil', [ProfilController::class, 'show'])->name('pelamar.profil');
    Route::post('/profil', [ProfilController::class, 'update']);

    // Admin profile routes
    Route::get('/admin/hrga/profil', [ProfilController::class, 'show'])->name('admin.hrga.profil');
    Route::post('/admin/hrga/profil', [ProfilController::class, 'update'])->name('admin.hrga.profil.update');

    Route::get('/admin/she/profil', [ProfilController::class, 'show'])->name('admin.she.profil');
    Route::post('/admin/she/profil', [ProfilController::class, 'update'])->name('admin.she.profil.update');

    Route::get('/admin/maintenance/profil', [ProfilController::class, 'show'])->name('admin.maintenance.profil');
    Route::post('/admin/maintenance/profil', [ProfilController::class, 'update'])->name('admin.maintenance.profil.update');

    Route::get('/admin/produksi/profil', [ProfilController::class, 'show'])->name('admin.produksi.profil');
    Route::post('/admin/produksi/profil', [ProfilController::class, 'update'])->name('admin.produksi.profil.update');
});

// HALAMAN PELAMAR

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('pelamar.dashboard');
    Route::get('/tentang', fn () => view('tentang'))->name('pelamar.tentang');
    Route::get('/pelamar/profil', [App\Http\Controllers\Pelamar\ProfilPLMController::class, 'show'])->name('pelamar.profil');
    Route::post('/pelamar/profil', [App\Http\Controllers\Pelamar\ProfilPLMController::class, 'store'])->name('pelamar.profil.store');
    Route::put('/pelamar/profil', [App\Http\Controllers\Pelamar\ProfilPLMController::class, 'update'])->name('pelamar.profil.update');
});


// Route::middleware('auth')->group(function () {
//     
//     Route::get('/lowongan', [LowonganController::class, 'index'])->name('pelamar.lowongan');
//     Route::get('/lowongan/{slug}', [LowonganController::class, 'show'])->name('pelamar.lowongan.detail');
//     Route::get('/lamaran', [LamaranController::class, 'index'])->name('pelamar.lamaran');
//     
    
//     // ✅ Route yang membutuhkan profil lengkap (menggunakan middleware)
//     Route::middleware('profile.complete')->group(function () {
//         Route::post('/lowongan/{slug}/apply', [LowonganController::class, 'apply'])->name('pelamar.lowongan.apply');
//     });
// });

// ADMIN HRGA
Route::middleware('auth')->prefix('admin/hrga')->name('admin.hrga.')->group(function () {
    Route::get('/dashboard', [AdminHrgaController::class, 'index'])->name('dashboard');
    Route::resource('lowongan', LowControllerAdmHrga::class);
    Route::patch('lowongan/{lowongan}/toggle-status', [LowControllerAdmHrga::class, 'toggleStatus'])->name('lowongan.toggle-status');
});
Route::post('/admin/verifikasi/{id}', [AdminHrgaController::class, 'verifikasi'])->name('admin.hrga.verifikasi');

// ✅ ADMIN SHE
Route::middleware('auth')->prefix('admin/she')->name('admin.she.')->group(function () {
    Route::get('/dashboard', [AdminSheController::class, 'dashboard'])->name('dashboard');
    Route::get('/rekrutmen', [AdminSheController::class, 'verifikasiBerkas'])->name('rekrutmen');
    Route::get('/nilai-teslapangan', [AdminSheController::class, 'nilaiTesLapangan'])->name('nilai.tes.lapangan');
    Route::get('/nilai-tes-pengalaman', [AdminSheController::class, 'nilaiTesPengalaman'])->name('nilai.tes.pengalaman');
    Route::get('/nilai-akhir', [AdminSheController::class, 'nilaiAkhir'])->name('nilai.akhir');
    Route::get('/approval', [AdminSheController::class, 'approval'])->name('approval');

    Route::prefix('lowongan')->name('lowongan.')->group(function () {
        Route::get('/', [LowonganController::class, 'adminIndex'])->name('index');
        Route::get('/create', [LowonganController::class, 'create'])->name('create');
        Route::post('/store', [LowonganController::class, 'store'])->name('store');
        Route::get('/{slug}', [LowonganController::class, 'adminShow'])->name('detail');
        Route::get('/{slug}/edit', [LowonganController::class, 'edit'])->name('edit');
        Route::put('/{slug}/update', [LowonganController::class, 'update'])->name('update');
    });
});

// ✅ ADMIN MAINTENANCE
Route::middleware('auth')->prefix('admin/maintenance')->name('admin.maintenance.')->group(function () {
    Route::get('/dashboard', [AdminMaintenanceController::class, 'dashboard'])->name('dashboard');
    Route::get('/rekrutmen', fn () => redirect()->route('admin.maintenance.nilai.tes.lapangan'))->name('rekrutmen');
    Route::get('/nilai/tes-lapangan', fn () => view('admin.maintenance.nilaiteslapangan'))->name('nilai.tes.lapangan');
});

// ✅ ADMIN PRODUKSI
Route::middleware('auth')->prefix('admin/produksi')->name('admin.produksi.')->group(function () {
    Route::get('/dashboard', [AdminProduksiController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
    Route::post('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('/rekrutmen', [AdminProduksiController::class, 'rekrutmen'])->name('rekrutmen');
    Route::get('/nilai-tes-lapangan', [AdminProduksiController::class, 'nilaiTesLapangan'])->name('nilai.tes.lapangan');
    Route::get('/nilai-tes-pengalaman', [AdminProduksiController::class, 'nilaiPengalaman'])->name('nilai.tes.pengalaman');
    Route::get('/nilai-akhir', [AdminProduksiController::class, 'nilaiAkhir'])->name('nilai.akhir');
    Route::get('/approval', [AdminProduksiController::class, 'approval'])->name('approval');
});



// Route::middleware('auth')->prefix('admin/hrga')->name('admin.hrga.')->group(function () {
//     Route::get('/dashboard', [AdminHrgaController::class, 'dashboard'])->name('dashboard');
//     Route::get('/rekrutmen', [AdminHrgaController::class, 'verifikasiBerkas'])->name('rekrutmen');
//     Route::get('/nilai-teslapangan-hrga', [AdminHrgaController::class, 'nilaiTesLapangan'])->name('nilai.tes.lapangan');
//     Route::get('/nilai-tes-pengalaman', [AdminHrgaController::class, 'nilaiTesPengalaman'])->name('nilai.tes.pengalaman');
//     Route::get('/nilai-akhir', [AdminHrgaController::class, 'nilaiAkhir'])->name('nilai.akhir');
//     Route::get('/approval', [AdminHrgaController::class, 'approval'])->name('approval');

//     // ✅ LOWONGAN ROUTES - Menggunakan AdminHrgaController
//     Route::prefix('lowongan')->name('lowongan.')->group(function () {
//         Route::get('/', [AdminHrgaController::class, 'lowonganIndex'])->name('index');
//         Route::get('/create', [AdminHrgaController::class, 'lowonganCreate'])->name('create');
//         Route::post('/store', [AdminHrgaController::class, 'lowonganStore'])->name('store');
//         Route::get('/{slug}', [AdminHrgaController::class, 'lowonganShow'])->name('detail');
//         Route::get('/{slug}/edit', [AdminHrgaController::class, 'lowonganEdit'])->name('edit');
//         Route::put('/{slug}/update', [AdminHrgaController::class, 'lowonganUpdate'])->name('update');
//         Route::delete('/{slug}', [AdminHrgaController::class, 'lowonganDestroy'])->name('delete');
//     });

//     // ✅ VERIFIKASI BERKAS
//     Route::post('/verifikasi/{id}', [AdminHrgaController::class, 'verifikasi'])->name('verifikasi');
// });