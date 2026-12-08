<?php

use App\Http\Controllers\NasabahController;
use App\Http\Controllers\SetoranController;
use Illuminate\Support\Facades\Route;

Route::get('/nasabah', [NasabahController::class, 'index']);
Route::post('/nasabah', [NasabahController::class, 'store']);
Route::get('/nasabah/{nasabah}', [NasabahController::class, 'show']);
Route::post('/nasabah/{nasabah}/penarikan', [NasabahController::class, 'tarikSaldo']);

Route::get('/setoran', [SetoranController::class, 'daftarApi']);
Route::post('/setoran', [SetoranController::class, 'simpanApi']);
