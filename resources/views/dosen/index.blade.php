@extends('layouts.app')

@section('title', 'Data Dosen')

@section('content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 class="page-title">Data Dosen</h1>
            <p class="page-subtitle">Daftar dosen pengampu beserta jumlah mata kuliah yang diajarkan.</p>
        </div>
        <a href="/matkul/create" class="btn-primary">
            <i class="ri-book-open-line"></i> Tambah Mata Kuliah
        </a>
    </div>

    <!-- Search Bar -->
    <div class="card" style="padding: 16px 20px; margin-bottom: 20px;">
        <form action="/dosen" method="GET" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 240px;">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama dosen, NIP, atau prodi...">
            </div>
            <button type="submit" class="btn-primary">
                <i class="ri-search-line"></i> Cari
            </button>
            @if(!empty($search))
                <a href="/dosen" class="btn-primary" style="background: #64748b; box-shadow: none;">
                    <i class="ri-refresh-line"></i> Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Data Dosen -->
    <div class="table-container" style="margin-top: 0;">
        <table>
            <thead>
                <tr>
                    <th>NIP</th>
                    <th>Nama Dosen</th>
                    <th>Program Studi</th>
                    <th>Jumlah Mata Kuliah</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dosens as $dosen)
                    <tr>
                        <td><strong>{{ $dosen->nip }}</strong></td>
                        <td>{{ $dosen->nama }}</td>
                        <td>{{ $dosen->prodi }}</td>
                        <td>
                            <span style="padding: 4px 10px; border-radius: 999px; font-weight: 700; font-size: 12px; background: #eef2ff; color: #4f46e5;">
                                {{ $dosen->mataKuliahs->count() }} Mata Kuliah
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <a href="/dosen/{{ $dosen->id }}" style="padding: 6px 12px; border-radius: 8px; background: #eef2ff; color: #4f46e5; text-decoration: none; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="ri-eye-line"></i> Lihat Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 32px; color: #94a3b8;">
                            Data dosen tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection