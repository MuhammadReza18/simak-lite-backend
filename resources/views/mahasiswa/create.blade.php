@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')
    <h1>Tambah Mahasiswa</h1>

    <div style="background: white; padding: 20px; border-radius: 8px; max-width: 600px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <form method="POST" action="/mahasiswa">
            @csrf
            <x-form-input name="nim" label="NIM" />
            <x-form-input name="nama" label="Nama" />
            <x-form-input name="prodi" label="Program Studi" />
            <x-form-input name="semester" label="Semester" type="number" />
            <x-form-input name="email" label="Email" type="email" />
            
            <button type="submit" style="padding: 10px 20px; background: #1e3a8a; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Simpan Mahasiswa
            </button>
        </form>
    </div>
@endsection