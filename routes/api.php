<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DosenController;
use App\Http\Controllers\Api\KrsController;
use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\MataKuliahController;
use Illuminate\Support\Facades\Route;

// Public Authentication Routes (dengan Rate Limiting untuk mencegah brute-force / HTTP 429)
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// Protected Routes (Wajib Sanctum Bearer Token -> tanpa token mengembalikan HTTP 401)
Route::middleware('auth:sanctum')->group(function () {
    // Session / Auth
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // KRS (IDOR/BOLA protection via MahasiswaPolicy di controller)
    Route::get('/krs', [KrsController::class, 'index']);
    Route::post('/krs', [KrsController::class, 'store']);
    Route::delete('/krs', [KrsController::class, 'destroyByPayload']);
    Route::delete('/krs/{mahasiswa}/{mataKuliah}', [KrsController::class, 'destroy']);

    // Read & self-update routes (Admin & User; scoping/ownership via Policy)
    Route::apiResource('mahasiswa', MahasiswaController::class)->only(['index', 'show', 'update']);
    Route::apiResource('dosen', DosenController::class)->only(['index', 'show']);
    Route::apiResource('matkul', MataKuliahController::class)->only(['index', 'show']);

    // Admin-Only Routes (User biasa ditolak dengan HTTP 403 Forbidden)
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('mahasiswa', MahasiswaController::class)->only(['store', 'destroy']);
        Route::apiResource('dosen', DosenController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('matkul', MataKuliahController::class)->only(['store', 'update', 'destroy']);
    });
});
