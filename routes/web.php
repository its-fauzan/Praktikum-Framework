<?php

use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect('/inner'));

Route::controller(PeminjamanController::class)->group(function () {
  Route::get('/inner', 'inner');
  Route::get('/left', 'left');
  Route::get('/relasi', 'relasi');
  Route::get('/aktif', 'aktif');
  Route::get('/jumlah', 'jumlah');
});
