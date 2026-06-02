<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Halaman Home (Landing Page)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Dashboard (butuh login)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// Semua route yang membutuhkan autentikasi
Route::middleware('auth')->group(function () {
    // Manajemen Dompet
    Route::resource('wallets', WalletController::class);
    
    // Manajemen Kategori
    Route::resource('categories', CategoryController::class);
    
    // Manajemen Transaksi
    Route::resource('transactions', TransactionController::class);
    
    // Transfer Antar Dompet
    Route::get('/transfers/create', [TransferController::class, 'create'])->name('transfers.create');
    Route::post('/transfers', [TransferController::class, 'store'])->name('transfers.store');
    
    // Laporan & Analisa
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/data', [ReportController::class, 'data'])->name('reports.data');
    
    // Profile (dari Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';