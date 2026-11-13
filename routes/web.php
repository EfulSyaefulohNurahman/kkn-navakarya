<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\WasteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Aplikasi KKN Sampah Tuntas
|--------------------------------------------------------------------------
*/

// 1. Rute Tamu (Belum Login / Halaman Auth)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// 2. Rute Terproteksi (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman Utama: Dashboard Analytics & Grafik
    Route::get('/', [WasteController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [WasteController::class, 'dashboard']);

    // Halaman Data Warga & CRUD Sampah (Resource)
    Route::get('/waste-export', [WasteController::class, 'exportCsv'])->name('waste.export');
    Route::resource('waste', WasteController::class);
});