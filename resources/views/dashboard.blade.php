@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Hero Banner Modern -->
    <div class="hero-banner">
        <div class="hero-text">
            <h1>Selamat Datang di SIMAK-Lite 👋</h1>
            <p>Pantau statistik mahasiswa, dosen pengampu, mata kuliah, serta kelola pengisian Kartu Rencana Studi (KRS) dalam satu dasbor terpadu.</p>
        </div>
        <div class="hero-actions">
            <a href="/krs/create" class="btn-hero-light">
                <i class="ri-file-add-line"></i> Isi KRS Mahasiswa
            </a>
            <a href="/mahasiswa/create" class="btn-hero-glass">
                <i class="ri-user-add-line"></i> Tambah Mahasiswa
            </a>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="cards">
        <div class="card">
            <div class="stat-card-top">
                <div>
                    <h3>Total Mahasiswa</h3>
                    <h2>{{ $jumlahMahasiswa }}</h2>
                </div>
                <div class="stat-icon indigo">
                    <i class="ri-team-fill"></i>
                </div>
            </div>
            <div class="stat-footer">
                <span>Terdaftar di sistem</span>
                <a href="/mahasiswa">Lihat data &rarr;</a>
            </div>
        </div>

        <div class="card">
            <div class="stat-card-top">
                <div>
                    <h3>Total Dosen</h3>
                    <h2>{{ $jumlahDosen }}</h2>
                </div>
                <div class="stat-icon emerald">
                    <i class="ri-user-star-fill"></i>
                </div>
            </div>
            <div class="stat-footer">
                <span>Dosen pengampu aktif</span>
                <a href="/dosen">Lihat data &rarr;</a>
            </div>
        </div>

        <div class="card">
            <div class="stat-card-top">
                <div>
                    <h3>Total Mata Kuliah</h3>
                    <h2>{{ $jumlahMataKuliah }}</h2>
                </div>
                <div class="stat-icon amber">
                    <i class="ri-book-2-fill"></i>
                </div>
            </div>
            <div class="stat-footer">
                <span>Tersedia untuk KRS</span>
                <a href="/matkul/create">+ Tambah baru</a>
            </div>
        </div>
    </div>

    <!-- Quick Guide / Info Panel -->
    <div class="card" style="padding: 26px;">
        <h3 style="font-size: 16px; color: #0f172a; margin-bottom: 12px; font-weight: 700;">
            <i class="ri-sparkling-2-line" style="color: #4f46e5;"></i> Akses Cepat Fitur Utama
        </h3>
        <p style="font-size: 14px; color: #64748b; line-height: 1.6;">
            Gunakan menu di samping kiri untuk melihat detail profil mahasiswa beserta daftar mata kuliah yang diambil, mengecek daftar mahasiswa di setiap kelas mata kuliah, atau mendaftarkan KRS baru melalui formulir dropdown terintegrasi.
        </p>
    </div>
@endsection