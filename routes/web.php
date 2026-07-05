<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\KegiatanController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');
Route::get('/anggota/{id}', [AnggotaController::class, 'show'])->name('anggota.show');
Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');