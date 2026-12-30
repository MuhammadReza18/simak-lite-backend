@extends('layouts.app')

@section('title', 'Detail Dosen')

@section('content')
    <h1>Profil Dosen: {{ $dosen->nama }}</h1>
    <p><strong>NIP:</strong> {{ $dosen->nip }} | <strong>Program Studi:</strong> {{ $dosen->prodi }}</p>

    <h3 style="margin-top: 30px;">Mata Kuliah yang Diampu (Eager Loaded):</h3>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dosen->mataKuliahs as $mk)
            <tr>
                <td>{{ $mk->kode }}</td>
                <td>{{ $mk->nama }}</td>
                <td>{{ $mk->sks }} SKS</td>
            </tr>
            @empty
            <tr>
                <td colspan="3">Belum ada mata kuliah yang diampu.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <br>
    <a href="/dosen" style="display: inline-block; padding: 8px 16px; background: #6b7280; color: white; border-radius: 4px; text-decoration: none;">Kembali</a>
@endsection