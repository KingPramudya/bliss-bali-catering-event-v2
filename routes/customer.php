
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\BookingPdfController;

// Seluruh route khusus domain pelanggan.
Route::domain('bliss-bali.test')->group(function () {

    // Beranda Customer
    Route::get('/', [HomeController::class, 'index'])
        ->name('customer.home');

    // Katalog Catering
    Route::get('/katalog', [HomeController::class, 'katalog'])
        ->name('customer.katalog');

    // Detail Paket
    Route::get('/katalog/{paket}', [HomeController::class, 'detail'])
        ->name('customer.paket.detail');

    // Keranjang
    Route::get('/keranjang', [CartController::class, 'index'])
        ->name('customer.keranjang');

    Route::post('/keranjang/{paket}', [CartController::class, 'tambah'])
        ->name('customer.keranjang.tambah');

    Route::patch('/keranjang/{paket}', [CartController::class, 'update'])
        ->name('customer.keranjang.update');

    Route::delete('/keranjang/{paket}', [CartController::class, 'hapus'])
        ->name('customer.keranjang.hapus');

    // Booking
    Route::get('/booking', [BookingController::class, 'index'])
        ->name('customer.booking.form');

    Route::post('/booking', [BookingController::class, 'simpan'])
        ->name('customer.booking.simpan');

    // Ringkasan Booking
    Route::get('/booking/ringkasan', [BookingController::class, 'ringkasan'])
        ->name('customer.booking.ringkasan');

    // Unduh PDF Booking
    Route::get('/booking/unduh-pdf', [BookingPdfController::class, 'unduh'])
        ->name('customer.booking.pdf');

    // Konfirmasi Booking Selesai
    Route::post('/booking/selesai', [BookingController::class, 'selesai'])
        ->name('customer.booking.selesai');

});
