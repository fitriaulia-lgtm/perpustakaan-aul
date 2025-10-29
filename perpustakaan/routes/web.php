<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\RiwayatController;


Route::get('/dashboard', [HomeController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Routes yang hanya bisa diakses admin (CRUD penuh)
    Route::middleware('role:admin')->group(function () {
        Route::resource('buku', BukuController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('anggota', AnggotaController::class)->parameters(['anggota' => 'anggota']);
    });

    // Routes yang bisa diakses admin dan petugas (hanya lihat)
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
    Route::get('/buku/{buku}', [BukuController::class, 'show'])->name('buku.show');
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::get('/kategori/{kategori}', [KategoriController::class, 'show'])->name('kategori.show');
    Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');
    Route::get('/anggota/{anggota}', [AnggotaController::class, 'show'])->name('anggota.show');

    // Routes untuk peminjaman dan pengembalian (admin dan petugas bisa akses penuh)
    Route::resource('peminjaman', PeminjamanController::class)->only(['index','store','update','destroy']);
    Route::resource('pengembalian', PengembalianController::class);
    Route::resource('riwayat', RiwayatController::class);
});

require __DIR__.'/auth.php';
