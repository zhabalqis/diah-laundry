<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\SpkController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [OrderController::class, 'index'])->name('orders');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::post('/orders/{order}/bayar', [OrderController::class, 'bayar'])->name('orders.bayar');
    Route::get('/orders/{order}/nota', [OrderController::class, 'nota'])->name('orders.nota');
    Route::post('/orders/{order}/proses', [OrderController::class, 'proses'])->name('orders.proses');
    Route::post('/orders/{order}/hapus', [OrderController::class, 'destroy'])->name('orders.hapus');

    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan');
    Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
    Route::post('/pelanggan/{pelanggan}', [PelangganController::class, 'update'])->name('pelanggan.update');
    Route::post('/pelanggan/{pelanggan}/hapus', [PelangganController::class, 'destroy'])->name('pelanggan.hapus');

    Route::get('/paket', [PaketController::class, 'index'])->name('paket');
    Route::post('/paket', [PaketController::class, 'store'])->name('paket.store');
    Route::post('/paket/{paket}', [PaketController::class, 'update'])->name('paket.update');
    Route::post('/paket/{paket}/hapus', [PaketController::class, 'destroy'])->name('paket.hapus');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');

    // Metode SAW
    Route::get('/pelanggan-terbaik', [SpkController::class, 'index'])->name('spk');
    Route::get('/spk/kriteria', [SpkController::class, 'kriteria'])->name('spk.kriteria');
    Route::get('/spk/penilaian', [SpkController::class, 'penilaian'])->name('spk.penilaian');
    // alamat lama, diarahkan ke halaman baru supaya link lama tidak error
    Route::get('/spk/sub-kriteria', [SpkController::class, 'subkriteria'])->name('spk.subkriteria');
    Route::get('/spk/alternatif', [SpkController::class, 'alternatif'])->name('spk.alternatif');
    Route::get('/spk/perhitungan', [SpkController::class, 'perhitungan'])->name('spk.perhitungan');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
