<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\KunjunganController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('siswa', SiswaController::class)
    ->except(['show']);

Route::resource('obat', ObatController::class)
    ->except(['show']);

Route::resource('kunjungan', KunjunganController::class)
    ->except(['show']);
