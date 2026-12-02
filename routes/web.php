<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PanganController;
use App\Http\Controllers\MutasiStokController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriPanganController;

// Halaman utama diarahkan ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// =======================================================
// RUTE GUEST (Tanpa Login)
// =======================================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// =======================================================
// RUTE AUTH (Wajib Login)
// =======================================================
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Resource Routes (Laravel secara otomatis membuatkan route index, store, update, destroy, dll)
    Route::resource('pangan', PanganController::class);
    Route::resource('kategori-pangan', KategoriPanganController::class);
    Route::resource('users', UserController::class); // Ganti manual route user dengan ini saja
    
    // Rute Mutasi & Laporan
    Route::get('/persediaan', [MutasiStokController::class, 'persediaan'])->name('persediaan.index');
    Route::post('/persediaan/mutasi', [MutasiStokController::class, 'prosesMutasi'])->name('persediaan.mutasi');
    Route::get('/laporan', [MutasiStokController::class, 'laporan'])->name('laporan.index');
    Route::get('/laporan/export', [MutasiStokController::class, 'exportPdf'])->name('laporan.export');

    // Proses Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});