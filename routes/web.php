<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PersediaanController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// UBAH DISINI: Saat web dibuka, langsung otomatis diarahkan ke halaman Login
Route::get('/', function () {
    return redirect()->route('login');
});

// Halaman Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Semua rute di dalam grup ini WAJIB LOGIN ('auth')
Route::middleware('auth')->group(function () {

    // Kategori (hanya index, store, update, destroy — formnya pakai modal)
    Route::resource('kategori', KategoriController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    // Barang
    Route::resource('barang', BarangController::class);

    // Persediaan — route export HARUS di atas Route::resource
    Route::get('persediaan/export', [PersediaanController::class, 'export'])
        ->name('persediaan.export');
    Route::resource('persediaan', PersediaanController::class);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
