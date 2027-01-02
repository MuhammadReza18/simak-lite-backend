@extends('layouts.app')

@section('title', 'Detail Mata Kuliah')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Detail Mata Kuliah</h1>
            <p class="page-subtitle">Informasi mata kuliah dan dosen pengampu (peserta hanya tampil untuk Admin).</p>
        </div>
        <a href="/matkul/{{ $id }}/edit" data-admin-only class="btn-outline" style="display:none;"><i class="ri-edit-line"></i> Edit Mata Kuliah</a>
    </div>

    <div id="alert-area"></div>

    <div class="card" id="matkul-card" style="margin-bottom: 22px;">
        <div class="table-state"><span class="spinner"></span> Memuat detail mata kuliah...</div>
    </div>

    <div id="peserta-section" style="display:none;">
        <div class="page-header" style="margin-bottom: 12px;">
            <h2 style="font-size: 18px; font-weight: 700;">Daftar Mahasiswa Terdaftar</h2>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Program Studi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="tbody-peserta"></tbody>
            </table>
        </div>
    </div>

    <div style="margin-top: 18px;">
        <a href="/matkul" class="btn-outline">&larr; Kembali</a>
    </div>
@endsection

@push('scripts')
<script>
    const mkId = {{ (int) $id }};
    const alertArea = document.getElementById('alert-area');
    const card = document.getElementById('matkul-card');
    const pesertaSection = document.getElementById('peserta-section');
    const tbody = document.getElementById('tbody-peserta');

    (async () => {
        try {
            const res = await SimakApi.request(`/matkul/${mkId}`);
            const mk = res.data;

            card.innerHTML = `
                <h2 style="font-size: 22px; font-weight: 800;">${SimakApi.escapeHtml(mk.nama)} (${SimakApi.escapeHtml(mk.kode)})</h2>
                <p style="color: #64748b; margin-top: 6px; font-size: 14px;">
                    Beban: <strong>${SimakApi.escapeHtml(mk.sks)} SKS</strong> |
                    Peserta terdaftar: <strong>${SimakApi.escapeHtml(mk.jumlah_mahasiswa ?? 0)} mahasiswa</strong>
                </p>
                <p style="margin-top: 8px; font-size: 14px;">
                    <strong>Dosen Pengampu:</strong> ${SimakApi.escapeHtml(mk.dosen ? mk.dosen.nama : 'Belum diatur')}
                </p>
            `;

            if (Array.isArray(mk.mahasiswas)) {
                pesertaSection.style.display = 'block';
                if (!mk.mahasiswas.length) {
                    tbody.innerHTML = SimakApi.emptyRow(4, 'Belum ada mahasiswa yang mengambil mata kuliah ini.');
                } else {
                    tbody.innerHTML = mk.mahasiswas.map((mhs) => {
                        const badgeClass = mhs.status === 'aktif' ? 'badge-green' : 'badge-red';
                        return `
                            <tr>
                                <td><strong>${SimakApi.escapeHtml(mhs.nim)}</strong></td>
                                <td><a href="/mahasiswa/${mhs.id}" style="color:#4f46e5;font-weight:600;text-decoration:none;">${SimakApi.escapeHtml(mhs.nama)}</a></td>
                                <td>${SimakApi.escapeHtml(mhs.prodi)}</td>
                                <td><span class="badge ${badgeClass}">${SimakApi.escapeHtml(mhs.status)}</span></td>
                            </tr>
                        `;
                    }).join('');
                }
            }
        } catch (err) {
            card.innerHTML = '<p class="text-muted">Gagal memuat detail mata kuliah.</p>';
            SimakApi.renderAlert(alertArea, err);
        }
    })();
</script>
@endpush
