@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Detail Mahasiswa</h1>
            <p class="page-subtitle">Informasi profil dan Kartu Rencana Studi (KRS) dari REST API.</p>
        </div>
        <div style="display:flex; gap:8px;">
            <a href="/mahasiswa/{{ $id }}/edit" class="btn-outline"><i class="ri-edit-line"></i> Edit Profil</a>
            <a href="/krs/create" class="btn-primary"><i class="ri-add-line"></i> Ambil Mata Kuliah</a>
        </div>
    </div>

    <div id="alert-area"></div>

    <div class="card" id="profile-card" style="margin-bottom: 22px;">
        <div class="table-state"><span class="spinner"></span> Memuat profil mahasiswa...</div>
    </div>

    <div class="page-header" style="margin-bottom: 12px;">
        <h2 style="font-size: 18px; font-weight: 700;">Mata Kuliah yang Diambil (<span id="total-sks">0</span> SKS)</h2>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Dosen Pengampu</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody-krs"></tbody>
        </table>
    </div>

    <div style="margin-top: 18px;">
        <a href="/mahasiswa" class="btn-outline">&larr; Kembali</a>
    </div>
@endsection

@push('scripts')
<script>
    const mhsId = {{ (int) $id }};
    const alertArea = document.getElementById('alert-area');
    const profileCard = document.getElementById('profile-card');
    const tbodyKrs = document.getElementById('tbody-krs');
    const totalSksEl = document.getElementById('total-sks');

    async function loadDetail() {
        SimakApi.clearAlert(alertArea);
        tbodyKrs.innerHTML = SimakApi.loadingRow(5);

        try {
            const res = await SimakApi.request(`/mahasiswa/${mhsId}`);
            const mhs = res.data;
            const badgeClass = mhs.status === 'aktif' ? 'badge-green' : 'badge-red';
            const statusText = mhs.status ? mhs.status.charAt(0).toUpperCase() + mhs.status.slice(1) : '-';

            profileCard.innerHTML = `
                <h2 style="font-size: 22px; font-weight: 800;">${SimakApi.escapeHtml(mhs.nama)}</h2>
                <p style="color: #64748b; margin-top: 6px; font-size: 14px;">
                    NIM: <strong>${SimakApi.escapeHtml(mhs.nim)}</strong> |
                    Prodi: <strong>${SimakApi.escapeHtml(mhs.prodi)}</strong> |
                    Semester: <strong>${SimakApi.escapeHtml(mhs.semester)}</strong> |
                    Email: <strong>${SimakApi.escapeHtml(mhs.email)}</strong>
                </p>
                <p style="margin-top: 10px;">
                    Status: <span class="badge ${badgeClass}">${SimakApi.escapeHtml(statusText)}</span>
                </p>
            `;

            const matkuls = mhs.mata_kuliah || [];
            totalSksEl.textContent = mhs.total_sks ?? matkuls.reduce((s, mk) => s + (mk.sks || 0), 0);

            if (!matkuls.length) {
                tbodyKrs.innerHTML = SimakApi.emptyRow(5, 'Belum mengambil mata kuliah.');
                return;
            }

            tbodyKrs.innerHTML = matkuls.map((mk) => `
                <tr>
                    <td><strong>${SimakApi.escapeHtml(mk.kode)}</strong></td>
                    <td><a href="/matkul/${mk.id}" style="color:#4f46e5;font-weight:600;text-decoration:none;">${SimakApi.escapeHtml(mk.nama)}</a></td>
                    <td>${SimakApi.escapeHtml(mk.sks)} SKS</td>
                    <td>${SimakApi.escapeHtml(mk.dosen ? mk.dosen.nama : '-')}</td>
                    <td style="text-align:center;">
                        <button type="button" class="btn-soft-red" onclick="dropMatkul(${mk.id}, '${SimakApi.escapeHtml(mk.nama)}')">
                            <i class="ri-delete-bin-line"></i> Hapus dari KRS
                        </button>
                    </td>
                </tr>
            `).join('');
        } catch (err) {
            profileCard.innerHTML = '<p class="text-muted">Tidak dapat menampilkan profil mahasiswa ini.</p>';
            tbodyKrs.innerHTML = SimakApi.emptyRow(5, 'Akses ditolak atau data tidak ditemukan.');
            SimakApi.renderAlert(alertArea, err);
        }
    }

    async function dropMatkul(matkulId, nama) {
        if (!confirm(`Hapus mata kuliah "${nama}" dari KRS?`)) return;
        try {
            const res = await SimakApi.request(`/krs/${mhsId}/${matkulId}`, { method: 'DELETE' });
            SimakApi.toast(res.message || 'Mata kuliah dihapus dari KRS.');
            loadDetail();
        } catch (err) {
            SimakApi.renderAlert(alertArea, err);
        }
    }

    loadDetail();
</script>
@endpush
