@extends('layouts.app')

@section('title', 'Detail Mata Kuliah')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Detail Mata Kuliah</h1>
        <p class="page-subtitle">Informasi mata kuliah dan daftar mahasiswa terdaftar.</p>
    </div>

    <div class="card" style="margin-bottom: 24px;">
        <h2>{{ $matkul->nama_mk }} ({{ $matkul->kode }})</h2>
        <p style="color: #64748b; margin-top: 4px;">Beban: {{ $matkul->sks }} SKS</p>
        <p style="margin-top: 8px;"><strong>Dosen Pengampu:</strong> {{ $matkul->dosen ? $matkul->dosen->nama : 'Belum diatur' }}</p>
    </div>

    <div class="page-header">
        <h2 style="font-size: 18px; font-weight: 700;">Daftar Mahasiswa Terdaftar</h2>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Jurusan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($matkul->mahasiswas as $mhs)
                    <tr>
                        <td><strong>{{ $mhs->nim }}</strong></td>
                        <td>
                            <a href="/mahasiswa/{{ $mhs->id }}" style="color: #2563eb; font-weight: 600; text-decoration: none;">
                                {{ $mhs->nama }}
                            </a>
                        </td>
                        <td>{{ $mhs->jurusan }}</td>
                        <td>{{ $mhs->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #94a3b8;">Belum ada mahasiswa yang mengambil mata kuliah ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        <a href="/dosen" class="btn-primary" style="background: #64748b; text-decoration: none;">&larr; Kembali</a>
    </div>
@endsection