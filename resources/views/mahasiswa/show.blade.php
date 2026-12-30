@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Detail Mahasiswa</h1>
        <p class="page-subtitle">Informasi profil dan Rencana Studi (KRS) mahasiswa.</p>
    </div>

    <!-- Card Profil Mahasiswa -->
    <div class="card" style="margin-bottom: 24px;">
        <h2>{{ $mahasiswa->nama }}</h2>
        <p style="color: #64748b; margin-top: 4px;">NIM: {{ $mahasiswa->nim }} | Prodi: {{ $mahasiswa->prodi }}</p>
        <p style="margin-top: 8px;">
            Status: 
            <span style="padding: 4px 8px; border-radius: 4px; font-weight: 600; font-size: 12px; background: {{ $mahasiswa->status == 'aktif' ? '#dcfce7' : '#fee2e2' }}; color: {{ $mahasiswa->status == 'aktif' ? '#15803d' : '#b91c1c' }};">
                {{ ucfirst($mahasiswa->status) }}
            </span>
        </p>
    </div>

    <!-- Header Tabel + Tombol Akses Fitur Ambil Matkul -->
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h2 style="font-size: 18px; font-weight: 700;">Mata Kuliah yang Diambil</h2>
        <a href="/krs/create" class="btn-primary" style="text-decoration: none;">
            + Ambil Mata Kuliah
        </a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Dosen Pengampu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswa->mataKuliah as $mk)
                    <tr>
                        <td><strong>{{ $mk->kode }}</strong></td>
                        <td>
                            <a href="/matkul/{{ $mk->id }}" style="color: #2563eb; font-weight: 600; text-decoration: none;">
                                {{ $mk->nama }} <!-- DIUBAH DARI $mk->nama_mk MENJADI $mk->nama -->
                            </a>
                        </td>
                        <td>{{ $mk->sks }} SKS</td>
                        <td>{{ $mk->dosen ? $mk->dosen->nama : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #94a3b8;">Belum mengambil mata kuliah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        <a href="/mahasiswa" class="btn-primary" style="background: #64748b; text-decoration: none;">&larr; Kembali</a>
    </div>
@endsection