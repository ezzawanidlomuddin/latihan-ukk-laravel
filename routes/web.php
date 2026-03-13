<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Resources
    // Parameter keys need configuration to match PKs instead of default singular resource name
    Route::resource('kategori', KategoriController::class)->parameters(['kategori' => 'kategori']);
    Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'kela']); // 'kelas' singularizes to 'kela'
    Route::resource('barang', BarangController::class)->parameters(['barang' => 'barang']);
    Route::resource('siswa', SiswaController::class)->parameters(['siswa' => 'siswa']);
    Route::resource('peminjaman', PeminjamanController::class)->parameters(['peminjaman' => 'peminjaman']);
    Route::resource('pengembalian', PengembalianController::class)->parameters(['pengembalian' => 'pengembalian']);
});
