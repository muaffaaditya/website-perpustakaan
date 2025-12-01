<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaAuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\KepalaPerpustakaanAuthController;
use App\Http\Controllers\KepalaPerpustakaanPeminjamanController;
use App\Http\Controllers\KepalaPerpustakaanAnggotaController;

// ==========================
// ROUTE ANGGOTA
// ==========================

// Halaman default → form login/register anggota
Route::get('/', [AnggotaAuthController::class, 'showAuth'])->name('anggota.auth');

// Register & Login
Route::post('/register', [AnggotaAuthController::class, 'register'])->name('anggota.register.post');
Route::post('/login', [AnggotaAuthController::class, 'login'])->name('anggota.login.post');
Route::post('/logout', [AnggotaAuthController::class, 'logout'])->name('anggota.logout');

// Dashboard anggota & fitur
    Route::get('/dashboard', [AnggotaAuthController::class, 'dashboard'])->name('anggota.dashboard');

    // Peminjaman buku
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');

    // Riwayat peminjaman
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::post('/riwayat/kembalikan/{id}', [RiwayatController::class, 'kembalikan'])->name('riwayat.kembalikan');

// Halaman Kontak
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');
Route::post('/kontak/kirim', [PageController::class, 'kirimPesan'])->name('kontak.kirim');

// ==========================
// ROUTE ADMIN
// ==========================
Route::prefix('admin')->group(function () {
    // Login & Logout admin
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Middleware auth admin

        // Dashboard admin
        Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])->name('admin.dashboard');

        // CRUD Buku
        Route::get('/buku', [BukuController::class, 'index'])->name('admin.buku.index');
        Route::post('/buku', [BukuController::class, 'store'])->name('admin.buku.store');
        Route::put('/buku/{id}', [BukuController::class, 'update'])->name('admin.buku.update');
        Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->name('admin.buku.destroy');

        // CRUD Anggota
        Route::get('/anggota', [AnggotaController::class, 'index'])->name('admin.anggota.index');
        Route::post('/anggota', [AnggotaController::class, 'store'])->name('admin.anggota.store');
        Route::put('/anggota/{id}', [AnggotaController::class, 'update'])->name('admin.anggota.update');
        Route::delete('/anggota/{id}', [AnggotaController::class, 'destroy'])->name('admin.anggota.destroy');

        // Pengembalian Buku
        Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('admin.pengembalian.index');
        Route::post('/pengembalian/kembalikan/{id}', [PengembalianController::class, 'kembalikan'])->name('admin.pengembalian.kembalikan');
    });

// ==========================
// ROUTE KEPALA PERPUSTAKAAN
// ==========================
Route::prefix('kepala')->group(function () {
    // Login & Logout kepala
    Route::get('/login', [KepalaPerpustakaanAuthController::class, 'showLogin'])->name('kepala.login');
    Route::post('/login', [KepalaPerpustakaanAuthController::class, 'login'])->name('kepala.login.post');
    Route::post('/logout', [KepalaPerpustakaanAuthController::class, 'logout'])->name('kepala.logout');

    // Middleware auth kepala
        Route::get('/dashboard', [KepalaPerpustakaanAuthController::class, 'dashboard'])->name('kepala.dashboard');

        // Peminjaman: lihat/filter & cetak
        Route::get('/peminjaman', [KepalaPerpustakaanPeminjamanController::class, 'index'])->name('kepala.peminjaman');
        Route::get('/peminjaman/cetak', [KepalaPerpustakaanPeminjamanController::class, 'cetak'])->name('kepala.peminjaman.cetak');

        // Anggota: lihat & cetak
        Route::get('/anggota', [KepalaPerpustakaanAnggotaController::class, 'index'])->name('kepala.anggota.index');
        Route::get('/anggota/cetak', [KepalaPerpustakaanAnggotaController::class, 'cetak'])->name('kepala.anggota.cetak');
    });
