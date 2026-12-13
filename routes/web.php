<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', [MahasiswaController::class, 'form']);
Route::post('/simpan', [MahasiswaController::class, 'simpanSession']);
Route::get('/hasil', [MahasiswaController::class, 'tampilHasil']);
