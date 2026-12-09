<?php

use App\Http\Controllers\MatakuliahController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\PeminjamanController;

// Matakuliah
Route::get('/matakuliah', [MatakuliahController::class, 'index'])
  ->name('matakuliah.index');

Route::get('/matakuliah/create', [MatakuliahController::class, 'create'])
  ->name('matakuliah.create');

Route::post('/matakuliah', [MatakuliahController::class, 'store'])
  ->name('matakuliah.store');

Route::get('/matakuliah/{id}', [MatakuliahController::class, 'show'])
  ->name('matakuliah.show');

// Buku
Route::get('/buku', [BukuController::class, 'index'])
  ->name('buku.index');

Route::get('/buku/create', [BukuController::class, 'create'])
  ->name('buku.create');

Route::post('/buku', [BukuController::class, 'store'])
  ->name('buku.store');


// Pertemuan 7
Route::get('/jurusan', [JurusanController::class, 'index'])
  ->name('jurusan.index');

Route::get('/jurusan/create', [JurusanController::class, 'create'])
  ->name('jurusan.create');

Route::post('/jurusan', [JurusanController::class, 'store'])
  ->name('jurusan.store');

Route::get('/jurusan/{id}/edit', [JurusanController::class, 'edit'])
  ->name('jurusan.edit');

Route::put('/jurusan/{id}', [JurusanController::class, 'update'])
  ->name('jurusan.update');

Route::get('/jurusan/{id}', [JurusanController::class, 'show'])
  ->name('jurusan.show');


// 8/12/26

Route::get('/', fn() => redirect('/inner'));
Route::controller(PeminjamanController::class)->group(function () {
  Route::get('/inner', 'inner');
  Route::get('/left', 'left');
  Route::get('/relasi', 'relasi');
  Route::get('/aktif', 'aktif');
  Route::get('/jumlah', 'jumlah');
});
