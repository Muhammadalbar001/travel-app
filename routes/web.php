<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OtentikasiController;
use App\Http\Controllers\Agen\DashboardController;
use App\Http\Controllers\Agen\ArmadaController;
use App\Http\Controllers\Agen\SupirController;
use App\Http\Controllers\Agen\RuteController;
use App\Http\Controllers\Agen\PesananController;
use App\Http\Controllers\Penumpang\HalamanDepanController;
use App\Http\Controllers\Penumpang\ProfilController;
use App\Http\Controllers\Supir\DashboardController as SupirDash;

/*
|--------------------------------------------------------------------------
| Web Routes - PusatTravel 2026
|--------------------------------------------------------------------------
*/

// --- RUTE PUBLIK & PENCARIAN ---
Route::get('/', [HalamanDepanController::class, 'indeks'])->name('beranda');
Route::get('/cari', [HalamanDepanController::class, 'cari'])->name('rute.cari');
Route::get('/rute/{id}', [HalamanDepanController::class, 'detail'])->name('rute.detail');

// --- RUTE OTENTIKASI ---
Route::get('/masuk', [OtentikasiController::class, 'tampilMasuk'])->name('login');
Route::post('/masuk', [OtentikasiController::class, 'prosesMasuk']);
Route::post('/keluar', [OtentikasiController::class, 'keluar'])->name('logout');

// --- RUTE TERPROTEKSI (Wajib Login) ---
Route::middleware(['auth'])->group(function () {

    // Profil Umum
    Route::get('/profil', [ProfilController::class, 'index'])->name('penumpang.profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('penumpang.profil.update');
    
    // Alur Penumpang
    Route::post('/rute/{id}/pesan', [HalamanDepanController::class, 'simpanPesanan'])->name('rute.pesan');
    Route::get('/booking/sukses/{id}', [HalamanDepanController::class, 'suksesBooking'])->name('booking.sukses');
    Route::get('/booking/cetak/{id}', [HalamanDepanController::class, 'cetakTiket'])->name('booking.cetak');
    Route::get('/riwayat', [HalamanDepanController::class, 'riwayat'])->name('penumpang.riwayat');

    // --- RUTE KHUSUS AGEN ---
    Route::middleware(['peran:agen'])->group(function () {
        Route::get('/agen/dashboard', [DashboardController::class, 'index'])->name('agen.dashboard');
        Route::get('/agen/pesanan', [PesananController::class, 'index'])->name('agen.pesanan.index');
        Route::post('/agen/pesanan/{id}/konfirmasi', [PesananController::class, 'konfirmasi'])->name('agen.pesanan.konfirmasi');
        Route::delete('/agen/pesanan/{id}', [PesananController::class, 'hapus'])->name('agen.pesanan.hapus');

        // CRUD Armada
        Route::get('/agen/armada', [ArmadaController::class, 'indeks'])->name('agen.armada.index');
        Route::post('/agen/armada', [ArmadaController::class, 'simpan']);
        Route::put('/agen/armada/{id}', [ArmadaController::class, 'perbarui']);
        Route::delete('/agen/armada/{id}', [ArmadaController::class, 'hapus']);

        // CRUD Supir
        Route::get('/agen/supir', [SupirController::class, 'indeks'])->name('agen.supir.index');
        Route::post('/agen/supir', [SupirController::class, 'simpan']);
        Route::put('/agen/supir/{id}', [SupirController::class, 'perbarui']);
        Route::delete('/agen/supir/{id}', [SupirController::class, 'hapus']);

        // CRUD Rute
        Route::get('/agen/rute', [RuteController::class, 'indeks'])->name('agen.rute.index');
        Route::post('/agen/rute', [RuteController::class, 'simpan']);
        Route::put('/agen/rute/{id}', [RuteController::class, 'perbarui']);
        Route::delete('/agen/rute/{id}', [RuteController::class, 'hapus']);
    });

    // --- RUTE KHUSUS SUPIR ---
    Route::middleware(['peran:supir'])->group(function () {
        Route::get('/supir/dashboard', [SupirDash::class, 'index'])->name('supir.dashboard');
        Route::post('/supir/update-status', [SupirDash::class, 'updateStatus'])->name('supir.status');
    });

});