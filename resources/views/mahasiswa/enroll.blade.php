@extends('layouts.app')

@section('title', 'Ambil Mata Kuliah')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Form Pengambilan Mata Kuliah (KRS)</h1>
        <p class="page-subtitle">Pilih mahasiswa dan mata kuliah yang terdaftar di database.</p>
    </div>

    <div class="form-card">
        <form action="/krs/store" method="POST">
            @csrf

            <!-- Dropdown Select Mahasiswa -->
            <div style="margin-bottom: 20px;">
                <label for="mahasiswa_id" style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 8px; color: #334155;">
                    Pilih Mahasiswa:
                </label>
                <select name="mahasiswa_id" id="mahasiswa_id" required 
                    style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 14px; background-color: #fff; cursor: pointer;">
                    <option value="" disabled selected>-- Pilih Mahasiswa Terdaftar --</option>
                    @foreach($mahasiswas as $mhs)
                        <option value="{{ $mhs->id }}">
                            {{ $mhs->nim }} - {{ $mhs->nama }} ({{ $mhs->prodi }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Dropdown Select Mata Kuliah -->
            <div style="margin-bottom: 24px;">
                <label for="mata_kuliah_id" style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 8px; color: #334155;">
                    Pilih Mata Kuliah:
                </label>
                <select name="mata_kuliah_id" id="mata_kuliah_id" required 
                    style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 14px; background-color: #fff; cursor: pointer;">
                    <option value="" disabled selected>-- Pilih Mata Kuliah --</option>
                    @foreach($matkuls as $mk)
                        <option value="{{ $mk->id }}">
                            [{{ $mk->kode }}] {{ $mk->nama }} ({{ $mk->sks }} SKS) - Dosen: {{ $mk->dosen ? $mk->dosen->nama : 'Belum Ada' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tombol Action -->
            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn-primary">Simpan ke KRS</button>
                <a href="/mahasiswa" class="btn-primary" style="background: #64748b; text-decoration: none;">Batal</a>
            </div>
        </form>
    </div>
@endsection