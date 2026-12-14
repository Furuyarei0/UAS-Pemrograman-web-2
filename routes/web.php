<?php

use App\Http\Controllers\KasirController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KasirController::class, 'index']);
Route::post('/tambah', [KasirController::class, 'tambah']);
Route::post('/pembayaran', [KasirController::class, 'pembayaran']);
Route::post('/reset', [KasirController::class, 'reset']);
