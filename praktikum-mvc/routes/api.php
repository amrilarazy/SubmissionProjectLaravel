<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PeminjamanController;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);


Route::get('/peminjaman/inner', [PeminjamanController::class, 'innerJson']);
Route::get('/peminjaman/left', [PeminjamanController::class, 'leftJson']);
Route::get('/peminjaman/right', [PeminjamanController::class, 'rightJson']);
Route::get('/peminjaman/aktif', [PeminjamanController::class, 'aktifJson']);
Route::get('/peminjaman/jumlah', [PeminjamanController::class, 'jumlahJson']);
