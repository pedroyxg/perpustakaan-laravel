<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PetugasController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

// Tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

// Sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/katalog', [BukuController::class, 'katalog'])->name('katalog');

    // Anggota
    Route::get('/pinjaman-saya', [PeminjamanController::class, 'saya'])
        ->middleware('role:anggota')->name('peminjaman.saya');

    // Admin & petugas
    Route::middleware('role:admin,petugas')->group(function () {
        Route::resource('buku', BukuController::class)->except('show')->parameters(['buku' => 'buku']);
        Route::resource('anggota', AnggotaController::class)->except('show')->parameters(['anggota' => 'anggota']);

        Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::patch('/peminjaman/{peminjaman}/kembali', [PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
    });

    // Khusus admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('petugas', PetugasController::class)->except('show')->parameters(['petugas' => 'petugas']);
    });
});
