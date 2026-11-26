<?php

use App\Http\Controllers\Admin\RuanganController;
use App\Http\Controllers\Admin\TipeRuanganController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KatalogController::class, 'beranda'])->name('home');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
Route::get('/katalog/tersedia', [KatalogController::class, 'tersedia'])->name('katalog.tersedia');

Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::get('/reservasi/konfirmasi/{ruangan}', [ReservasiController::class, 'konfirmasi'])->name('reservasi.konfirmasi');
    Route::post('/reservasi/konfirmasi/{ruangan}', [ReservasiController::class, 'store'])->name('reservasi.store');
    Route::get('/reservasi/{reservasi}', [ReservasiController::class, 'show'])->name('reservasi.show');
    Route::patch('/reservasi/{reservasi}/batal', [ReservasiController::class, 'batalkan'])->name('reservasi.batalkan');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('tipe-ruangan', TipeRuanganController::class)->except('show')
        ->parameters(['tipe-ruangan' => 'tipeRuangan']);
    Route::resource('ruangan', RuanganController::class)->except('show')
        ->parameters(['ruangan' => 'ruangan']);
    Route::get('/reservasi', [ReservasiController::class, 'adminIndex'])->name('reservasi.index');
    Route::get('/reservasi/{reservasi}', [ReservasiController::class, 'show'])->name('reservasi.show');
});

require __DIR__.'/auth.php';
