<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SimakApiController;

// Dashboard
Route::get('/dashboard', [SimakApiController::class, 'dashboard']);

// Mahasiswa (CRUD + Search)
Route::get('/mahasiswa', [SimakApiController::class, 'getMahasiswa']);
Route::get('/mahasiswa/{id}', [SimakApiController::class, 'showMahasiswa']);
Route::post('/mahasiswa', [SimakApiController::class, 'storeMahasiswa']);
Route::put('/mahasiswa/{id}', [SimakApiController::class, 'updateMahasiswa']);
Route::delete('/mahasiswa/{id}', [SimakApiController::class, 'destroyMahasiswa']);

// Dosen
Route::get('/dosen', [SimakApiController::class, 'getDosen']);
Route::get('/dosen/{id}', [SimakApiController::class, 'showDosen']);

// Mata Kuliah
Route::get('/matkul', [SimakApiController::class, 'getMatkul']);
Route::post('/matkul', [SimakApiController::class, 'storeMatkul']);
Route::get('/matkul/{id}', [SimakApiController::class, 'showMatkul']);

// KRS
Route::post('/krs', [SimakApiController::class, 'storeKrs']);