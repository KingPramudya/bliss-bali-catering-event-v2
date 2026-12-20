<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Login admin
Route::domain('admin.bliss-bali.test')
    ->middleware('guest')
    ->group(function () {

        Route::get('/login', [AuthController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [AuthController::class, 'login'])
            ->name('login.process');
    });

// Logout admin
Route::domain('admin.bliss-bali.test')
    ->middleware('auth')
    ->group(function () {

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');
    });
