<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PerbaikanController;
use Illuminate\Support\Facades\Route;


// Route untuk guest (belum login)
Route::middleware(['guest'])->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Route untuk user yang sudah login
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [VehicleController::class, 'dashboard'])->name('dashboard');
    
    // Data Kendaraan
    Route::get('/pengelolaan', [VehicleController::class, 'index'])->name('pengelolaan');
    Route::get('/pengelolaan/create', [VehicleController::class, 'create'])->name('pengelolaan.create');
    Route::post('/pengelolaan', [VehicleController::class, 'store'])->name('pengelolaan.store');
    Route::get('/pengelolaan/{id}', [VehicleController::class, 'show'])->name('pengelolaan.show');
    Route::get('/pengelolaan/{id}/edit', [VehicleController::class, 'edit'])->name('pengelolaan.edit');
    Route::put('/pengelolaan/{id}', [VehicleController::class, 'update'])->name('pengelolaan.update');
    Route::delete('/pengelolaan/{id}', [VehicleController::class, 'destroy'])->name('pengelolaan.destroy');
    
    // Laporan Kendaraan
    Route::get('/laporan-kendaraan', [VehicleController::class, 'laporan'])->name('laporan.kendaraan');
    Route::get('/laporan-kendaraan/preview-pdf', [VehicleController::class, 'previewPdf'])->name('laporan.kendaraan.preview.pdf');
    Route::get('/laporan-kendaraan/export-pdf', [VehicleController::class, 'exportPdf'])->name('laporan.kendaraan.export.pdf');
    
    // ========================================
    // API ROUTES - HARUS DI LUAR PREFIX APAPUN!
    // ========================================
    Route::get('/api/vehicles/filtered', [VehicleController::class, 'getDataFiltered'])->name('api.vehicles.filtered');
    Route::get('/api/perbaikan', [PerbaikanController::class, 'apiIndex'])->name('api.perbaikan.index');
    Route::get('/api/perbaikan/laporan', [PerbaikanController::class, 'apiLaporan'])->name('api.perbaikan.laporan');
    
    // ========================================
    // Data Perbaikan Kendaraan
    // ========================================
    Route::prefix('perbaikan')->name('perbaikan.')->group(function () {
        // Halaman Index (List)
        Route::get('/', [PerbaikanController::class, 'index'])->name('index');
        
        // ===== ROUTE LAPORAN PERBAIKAN =====
        Route::get('/laporan', [PerbaikanController::class, 'laporan'])->name('laporan');
        Route::get('/laporan/download', [PerbaikanController::class, 'laporanDownload'])->name('laporan.download');
        // ===== END ROUTE LAPORAN =====
        
        // Halaman Create
        Route::get('/create', [PerbaikanController::class, 'create'])->name('create');
        Route::post('/', [PerbaikanController::class, 'store'])->name('store');
        
        // ===== ROUTE UNTUK PROSES & SELESAI =====
        
        // Halaman Form Proses Perbaikan (status: menunggu -> sedang diperbaiki)
        Route::get('/{perbaikan}/proses', [PerbaikanController::class, 'proses'])->name('proses');
        Route::post('/{perbaikan}/proses', [PerbaikanController::class, 'storeProses'])->name('store-proses');
        
        // Halaman Form Selesai Perbaikan (status: sedang diperbaiki -> selesai)
        Route::get('/{perbaikan}/selesai', [PerbaikanController::class, 'selesai'])->name('selesai');
        Route::post('/{perbaikan}/selesai', [PerbaikanController::class, 'storeSelesai'])->name('store-selesai');
        
        // ===== END ROUTE PROSES & SELESAI =====
        
        // Halaman Show (Detail)
        Route::get('/{perbaikan}', [PerbaikanController::class, 'show'])->name('show');
        
        // Halaman Edit
        Route::get('/{perbaikan}/edit', [PerbaikanController::class, 'edit'])->name('edit');
        Route::put('/{perbaikan}', [PerbaikanController::class, 'update'])->name('update');
        
        // Delete
        Route::delete('/{perbaikan}', [PerbaikanController::class, 'destroy'])->name('destroy');
    });
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ========== Route ADMIN ONLY ==========
Route::middleware(['auth', 'admin'])->group(function () {
    // Kelola User
    Route::resource('users', UserController::class);
});