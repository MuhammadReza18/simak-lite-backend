@extends('layouts.app')

@section('title', 'Tambah Mata Kuliah')

@section('content')
    <h1>Form Input Mata Kuliah</h1>
    
    <div style="background: white; padding: 20px; border-radius: 8px; max-width: 600px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <form method="POST" action="/matkul">
            @csrf
            
            <!-- Dropdown Relasi Dosen -->
            <div style="margin-bottom: 15px;">
                <label for="dosen_id" style="display: block; font-weight: bold; margin-bottom: 5px;">Dosen Pengampu</label>
                <select name="dosen_id" id="dosen_id" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                    <option value="">-- Pilih Dosen --</option>
                    @foreach($dosens as $d)
                        <option value="{{ $d->id }}">{{ $d->nama }} ({{ $d->prodi }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Menggunakan Component FormInput Reusable -->
            <x-form-input name="kode" label="Kode Mata Kuliah" />
            <x-form-input name="nama" label="Nama Mata Kuliah" />
            <x-form-input name="sks" label="Jumlah SKS" type="number" />

            <button type="submit" style="padding: 10px 20px; background: #1e3a8a; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Simpan Mata Kuliah
            </button>
        </form>
    </div>
@endsection