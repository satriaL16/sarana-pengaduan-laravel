<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InputAspirasiController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;


Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('kategori', KategoriController::class);
    Route::resource('siswa', SiswaController::class);

    Route::get('/aspirasi', [InputAspirasiController::class, 'adminIndex'])->name('aspirasi.index');
    Route::get('/aspirasi/{id}', [InputAspirasiController::class, 'adminShow'])->name('aspirasi.show');
    Route::get('/aspirasi/{id}/edit', [InputAspirasiController::class, 'adminEdit'])->name('aspirasi.edit');
    Route::put('/aspirasi/{id}', [InputAspirasiController::class, 'adminUpdate'])->name('aspirasi.update');
});

Route::prefix('siswa')->middleware('auth')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])
        ->name('siswa.dashboard');
    Route::resource('aspirasi', InputAspirasiController::class)
        ->names('siswa.aspirasi');
    Route::get('/history', [InputAspirasiController::class, 'history'])
        ->name('siswa.history');
});
