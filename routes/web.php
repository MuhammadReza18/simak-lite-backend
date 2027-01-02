<?php

use Illuminate\Support\Facades\Route;

// Arsitektur Decoupled (Opsi 2B):
// Seluruh route web hanya merender template Blade tanpa query Eloquent langsung.
// Semua data diambil & dikirim melalui RESTful API (/api/*) menggunakan JavaScript Fetch + Bearer Token.

Route::redirect('/', '/dashboard');

// Halaman Autentikasi (Guest)
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

// Dashboard
Route::view('/dashboard', 'dashboard')->name('dashboard');

// Mahasiswa (CRUD via REST API)
Route::view('/mahasiswa', 'mahasiswa.index')->name('mahasiswa.index');
Route::view('/mahasiswa/create', 'mahasiswa.create')->name('mahasiswa.create');
Route::get('/mahasiswa/{id}', fn (string $id) => view('mahasiswa.show', ['id' => $id]))->whereNumber('id')->name('mahasiswa.show');
Route::get('/mahasiswa/{id}/edit', fn (string $id) => view('mahasiswa.edit', ['id' => $id]))->whereNumber('id')->name('mahasiswa.edit');

// Dosen (CRUD via REST API)
Route::view('/dosen', 'dosen.index')->name('dosen.index');
Route::view('/dosen/create', 'dosen.create')->name('dosen.create');
Route::get('/dosen/{id}', fn (string $id) => view('dosen.show', ['id' => $id]))->whereNumber('id')->name('dosen.show');
Route::get('/dosen/{id}/edit', fn (string $id) => view('dosen.edit', ['id' => $id]))->whereNumber('id')->name('dosen.edit');

// Mata Kuliah (CRUD via REST API)
Route::view('/matkul', 'matkul.index')->name('matkul.index');
Route::view('/matkul/create', 'matkul.create')->name('matkul.create');
Route::get('/matkul/{id}', fn (string $id) => view('matkul.show', ['id' => $id]))->whereNumber('id')->name('matkul.show');
Route::get('/matkul/{id}/edit', fn (string $id) => view('matkul.edit', ['id' => $id]))->whereNumber('id')->name('matkul.edit');

// KRS (via REST API)
Route::view('/krs/create', 'mahasiswa.enroll')->name('krs.create');
