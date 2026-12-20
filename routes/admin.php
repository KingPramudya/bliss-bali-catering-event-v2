<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PaketCateringController;
use App\Http\Controllers\Admin\ItemMenuController;
use App\Http\Controllers\Admin\DokumentasiKegiatanController;
use App\Http\Controllers\Admin\KomentarPelangganController;
use App\Http\Controllers\Admin\JadwalAcaraController;
use App\Http\Controllers\Admin\PengaturanAkunController;
use App\Http\Controllers\Admin\PesananController;

Route::domain('admin.bliss-bali.test')
    ->middleware('auth')
    ->group(function () {

        Route::get('/', function () {
            return redirect()->route('admin.dashboard');
        });

        Route::prefix('admin')
            ->name('admin.')
            ->group(function () {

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

                // Pengelolaan pesanan
                Route::resource('pesanan', PesananController::class);

                // Konfirmasi pesanan
                Route::patch('pesanan/{pesanan}/konfirmasi', [PesananController::class, 'konfirmasi'])
                    ->name('pesanan.konfirmasi');

                // PDF pesanan
                Route::get('pesanan/{pesanan}/pdf', [PesananController::class, 'pdf'])
                    ->name('pesanan.pdf');

                // WhatsApp pelanggan
                Route::get('pesanan/{pesanan}/whatsapp', [PesananController::class, 'whatsapp'])
                    ->name('pesanan.whatsapp');

                // Pengaturan akun
                Route::get('/pengaturan-akun', [PengaturanAkunController::class, 'index'])
                    ->name('pengaturan.index');

                Route::put('/pengaturan-akun/profil', [PengaturanAkunController::class, 'updateProfil'])
                    ->name('pengaturan.profil.update');

                Route::put('/pengaturan-akun/password', [PengaturanAkunController::class, 'updatePassword'])
                    ->name('pengaturan.password.update');
            });
    });
