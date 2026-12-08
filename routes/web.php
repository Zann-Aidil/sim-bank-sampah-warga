<?php

use App\Http\Controllers\SetoranController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SetoranController::class, 'halamanUtama'])->name('setoran.index');
Route::post('/setoran', [SetoranController::class, 'simpanWeb'])->name('setoran.simpan');
