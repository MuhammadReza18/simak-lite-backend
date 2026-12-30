@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Edit Data Mahasiswa</h1>
        <p class="page-subtitle">Perbarui informasi profil atau status aktif mahasiswa.</p>
    </div>

    <div class="form-card">
        <form action="/mahasiswa/{{ $mahasiswa->id }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px;">NIM</label>
                <input type="text" name="nim" value="{{ $mahasiswa->nim }}" required>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px;">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ $mahasiswa->nama }}" required>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px;">Program Studi</label>
                <input type="text" name="prodi" value="{{ $mahasiswa->prodi }}" required>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px;">Semester</label>
                <input type="number" name="semester" value="{{ $mahasiswa->semester }}" min="1" max="14" required>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px;">Email</label>
                <input type="email" name="email" value="{{ $mahasiswa->email }}" required>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px;">Status</label>
                <select name="status" required>
                    <option value="aktif" {{ $mahasiswa->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="cuti" {{ $mahasiswa->status == 'cuti' ? 'selected' : '' }}>Cuti</option>
                </select>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn-primary">
                    <i class="ri-save-line"></i> Simpan Perubahan
                </button>
                <a href="/mahasiswa" class="btn-primary" style="background: #64748b; box-shadow: none;">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection