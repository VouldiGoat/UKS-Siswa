<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ExportController;  

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('siswa', SiswaController::class)
    ->except(['show']);

Route::resource('obat', ObatController::class)
    ->except(['show']);

Route::resource('kunjungan', KunjunganController::class)
    ->except(['show']);

// EXPORT SISWA
Route::get('/export/siswa/pdf', [ExportController::class, 'siswaPdf'])
    ->name('export.siswa.pdf');

Route::get('/export/siswa/excel', [ExportController::class, 'siswaExcel'])
    ->name('export.siswa.excel');


// EXPORT OBAT
Route::get('/export/obat/pdf', [ExportController::class, 'obatPdf'])
    ->name('export.obat.pdf');

Route::get('/export/obat/excel', [ExportController::class, 'obatExcel'])
    ->name('export.obat.excel');


// EXPORT KUNJUNGAN
Route::get('/export/kunjungan/pdf', [ExportController::class, 'kunjunganPdf'])
    ->name('export.kunjungan.pdf');

Route::get('/export/kunjungan/excel', [ExportController::class, 'kunjunganExcel'])
    ->name('export.kunjungan.excel');