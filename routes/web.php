<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DssController;

// Route Halaman (GET)
Route::get('/', [DssController::class, 'dashboard'])->name('dashboard');
Route::get('/ahp/perbandingan', [DssController::class, 'ahpPerbandingan'])->name('ahp.perbandingan');
Route::get('/ahp/normalisasi', [DssController::class, 'ahpNormalisasi'])->name('ahp.normalisasi');
Route::get('/ahp/konsistensi', [DssController::class, 'ahpKonsistensi'])->name('ahp.konsistensi');
Route::get('/saw/matriks', [DssController::class, 'sawMatriks'])->name('saw.matriks');
Route::get('/saw/normalisasi', [DssController::class, 'sawNormalisasi'])->name('saw.normalisasi');
Route::get('/saw/perankingan', [DssController::class, 'sawPerankingan'])->name('saw.perankingan');
Route::get('/visualisasi', [DssController::class, 'visualisasi'])->name('visualisasi');

// Route Untuk Update Data (POST) - TAMBAHKAN INI
Route::post('/ahp/perbandingan', [DssController::class, 'updateAhpPerbandingan'])->name('ahp.perbandingan.update');
Route::post('/saw/matriks', [DssController::class, 'updateSawMatriks'])->name('saw.matriks.update');