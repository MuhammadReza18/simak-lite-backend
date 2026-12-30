@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 class="page-title">Data Mahasiswa</h1>
            <p class="page-subtitle">Kelola seluruh data mahasiswa terdaftar di SIMAK-Lite.</p>
        </div>
        <a href="/mahasiswa/create" class="btn-primary">
            <i class="ri-user-add-line"></i> Tambah Mahasiswa
        </a>
    </div>

    <!-- Notifikasi Sukses -->
    @if(session('success'))
        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600;">
            <i class="ri-checkbox-circle-fill" style="font-size: 18px; color: #059669;"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Search Bar -->
    <div class="card" style="padding: 16px 20px; margin-bottom: 20px;">
        <form action="/mahasiswa" method="GET" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 240px; position: relative;">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama mahasiswa, NIM, atau prodi...">
            </div>
            <button type="submit" class="btn-primary">
                <i class="ri-search-line"></i> Cari
            </button>
            @if(!empty($search))
                <a href="/mahasiswa" class="btn-primary" style="background: #64748b; box-shadow: none;">
                    <i class="ri-refresh-line"></i> Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Mahasiswa -->
    <div class="table-container" style="margin-top: 0;">
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Prodi</th>
                    <th>Semester</th>
                    <th>Status</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswa as $mhs)
                    <tr>
                        <td><strong>{{ $mhs->nim }}</strong></td>
                        <td>{{ $mhs->nama }}</td>
                        <td>{{ $mhs->prodi }}</td>
                        <td>Semester {{ $mhs->semester }}</td>
                        <td>
                            <span style="padding: 4px 10px; border-radius: 999px; font-weight: 700; font-size: 12px; background: {{ $mhs->status == 'aktif' ? '#dcfce7' : '#fee2e2' }}; color: {{ $mhs->status == 'aktif' ? '#15803d' : '#b91c1c' }};">
                                {{ ucfirst($mhs->status) }}
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <a href="/mahasiswa/{{ $mhs->id }}" style="padding: 6px 10px; border-radius: 8px; background: #eef2ff; color: #4f46e5; text-decoration: none; font-size: 13px; font-weight: 600;">
                                    <i class="ri-eye-line"></i> Detail
                                </a>
                                <a href="/mahasiswa/{{ $mhs->id }}/edit" style="padding: 6px 10px; border-radius: 8px; background: #fffbeb; color: #d97706; text-decoration: none; font-size: 13px; font-weight: 600;">
                                    <i class="ri-edit-line"></i> Edit
                                </a>
                                <form action="/mahasiswa/{{ $mhs->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data {{ $mhs->nama }}?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="padding: 6px 10px; border-radius: 8px; background: #fef2f2; color: #dc2626; border: none; cursor: pointer; font-size: 13px; font-weight: 600;">
                                        <i class="ri-delete-bin-line"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 32px; color: #94a3b8;">
                            Data mahasiswa tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection