
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PaketCateringController;
use App\Http\Controllers\Admin\ItemMenuController;
use App\Http\Controllers\Admin\DokumentasiKegiatanController;
use App\Http\Controllers\Admin\KomentarPelangganController;
use App\Http\Controllers\Admin\JadwalAcaraController;
use App\Http\Controllers\Admin\PengaturanAkunController;


// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});

// Route logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Seluruh halaman admin wajib login
Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {


        Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});


        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('kategori', KategoriController::class);

        Route::resource('paket', PaketCateringController::class);

        Route::resource('menu', ItemMenuController::class);

        Route::resource('dokumentasi', DokumentasiKegiatanController::class);

        Route::resource('komentar', KomentarPelangganController::class);

        Route::resource('jadwal', JadwalAcaraController::class)
    ->except(['destroy']);

        Route::patch('jadwal/{jadwal}/selesai', [JadwalAcaraController::class, 'selesai'])
    ->name('jadwal.selesai');

    // Pengaturan Akun
        Route::get('/pengaturan-akun', [PengaturanAkunController::class, 'index'])
            ->name('pengaturan.index');

        Route::put('/pengaturan-akun/profil', [PengaturanAkunController::class, 'updateProfil'])
            ->name('pengaturan.profil.update');

        Route::put('/pengaturan-akun/password', [PengaturanAkunController::class, 'updatePassword'])
            ->name('pengaturan.password.update');

    });
