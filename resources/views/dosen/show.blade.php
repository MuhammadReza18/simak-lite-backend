@extends('layouts.app')

@section('title', 'Detail Dosen')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Detail Dosen</h1>
            <p class="page-subtitle">Profil dosen beserta daftar mata kuliah yang diampu.</p>
        </div>
        <a href="/dosen/{{ $id }}/edit" data-admin-only class="btn-outline" style="display:none;"><i class="ri-edit-line"></i> Edit Dosen</a>
    </div>

    <div id="alert-area"></div>

    <div class="card" id="profile-card" style="margin-bottom: 22px;">
        <div class="table-state"><span class="spinner"></span> Memuat profil dosen...</div>
    </div>

    <div class="page-header" style="margin-bottom: 12px;">
        <h2 style="font-size: 18px; font-weight: 700;">Mata Kuliah yang Diampu</h2>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                </tr>
            </thead>
            <tbody id="tbody-matkul"></tbody>
        </table>
    </div>

    <div style="margin-top: 18px;">
        <a href="/dosen" class="btn-outline">&larr; Kembali</a>
    </div>
@endsection

@push('scripts')
<script>
    const dosenId = {{ (int) $id }};
    const alertArea = document.getElementById('alert-area');
    const profileCard = document.getElementById('profile-card');
    const tbody = document.getElementById('tbody-matkul');

    (async () => {
        tbody.innerHTML = SimakApi.loadingRow(3);
        try {
            const res = await SimakApi.request(`/dosen/${dosenId}`);
            const d = res.data;

            profileCard.innerHTML = `
                <h2 style="font-size: 22px; font-weight: 800;">${SimakApi.escapeHtml(d.nama)}</h2>
                <p style="color: #64748b; margin-top: 6px; font-size: 14px;">
                    NIP: <strong>${SimakApi.escapeHtml(d.nip)}</strong> |
                    Program Studi: <strong>${SimakApi.escapeHtml(d.prodi)}</strong>
                </p>
            `;

            const list = d.mata_kuliahs || [];
            if (!list.length) {
                tbody.innerHTML = SimakApi.emptyRow(3, 'Belum ada mata kuliah yang diampu.');
                return;
            }

            tbody.innerHTML = list.map((mk) => `
                <tr>
                    <td><strong>${SimakApi.escapeHtml(mk.kode)}</strong></td>
                    <td><a href="/matkul/${mk.id}" style="color:#4f46e5;font-weight:600;text-decoration:none;">${SimakApi.escapeHtml(mk.nama)}</a></td>
                    <td>${SimakApi.escapeHtml(mk.sks)} SKS</td>
                </tr>
            `).join('');
        } catch (err) {
            profileCard.innerHTML = '<p class="text-muted">Gagal memuat profil dosen.</p>';
            tbody.innerHTML = SimakApi.emptyRow(3, 'Data tidak ditemukan.');
            SimakApi.renderAlert(alertArea, err);
        }
    })();
</script>
@endpush
