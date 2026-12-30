<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MatkulController;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return redirect('/dashboard');
});

// Dashboard Route
Route::get('/dashboard', [DashboardController::class, 'index']);

// Dosen Routes
Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');
Route::get('/dosen/{id}', [DosenController::class, 'show']);

// Mata Kuliah Routes
Route::get('/matkul/create', [MatkulController::class, 'create']);
Route::post('/matkul', [MatkulController::class, 'store']);
Route::get('/matkul/{id}', [MatkulController::class, 'show']);

// Mahasiswa Routes (CRUD Lengkap)
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
Route::get('/mahasiswa/create', [MahasiswaController::class, 'create']);
Route::post('/mahasiswa', [MahasiswaController::class, 'store']);
Route::get('/mahasiswa/{id}', [MahasiswaController::class, 'show']);
Route::get('/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit']);    
Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update']);          
Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy']);      

// Fitur KRS: Dropdown Pilih Mahasiswa & Mata Kuliah
Route::get('/krs/create', [MahasiswaController::class, 'createKrs']);
Route::post('/krs/store', [MahasiswaController::class, 'storeKrs']);