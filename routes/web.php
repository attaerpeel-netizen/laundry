<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisBarangController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');
Route::resource('pelanggan', PelangganController::class);
Route::resource('karyawan', KaryawanController::class);
Route::resource('jenis-barang', JenisBarangController::class)->parameters([
    'jenis-barang' => 'jenisBarang',
]);
Route::resource('transaksi', TransaksiController::class);
Route::get('laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
