@extends('layouts.app')

@section('title', 'Edit Mata Kuliah')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Mata Kuliah</h1>
            <p class="page-subtitle">Perbarui mata kuliah melalui <code>PUT /api/matkul/{{ $id }}</code> (khusus Admin).</p>
        </div>
    </div>

    <div id="alert-area"></div>

    <div class="form-card">
        <div id="loading-area" class="table-state"><span class="spinner"></span> Memuat data mata kuliah...</div>
        <form id="edit-form" style="display:none;">
            <div class="form-group">
                <label for="dosen_id">Dosen Pengampu</label>
                <select id="dosen_id" required></select>
            </div>
            <div class="form-group">
                <label for="kode">Kode Mata Kuliah</label>
                <input type="text" id="kode" required>
            </div>
            <div class="form-group">
                <label for="nama">Nama Mata Kuliah</label>
                <input type="text" id="nama" required>
            </div>
            <div class="form-group">
                <label for="sks">Jumlah SKS (1 - 6)</label>
                <input type="number" id="sks" min="1" max="6" required>
            </div>
            <div style="display:flex; gap:10px;">
                <button type="submit" id="btn-submit" class="btn-primary"><i class="ri-save-line"></i> Simpan Perubahan</button>
                <a href="/matkul" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const mkId = {{ (int) $id }};
    const alertArea = document.getElementById('alert-area');
    const loadingArea = document.getElementById('loading-area');
    const form = document.getElementById('edit-form');
    const dosenSelect = document.getElementById('dosen_id');
    const btn = document.getElementById('btn-submit');

    (async () => {
        try {
            const [mkRes, dosenRes] = await Promise.all([
                SimakApi.request(`/matkul/${mkId}`),
                SimakApi.request('/dosen?per_page=50'),
            ]);
            const mk = mkRes.data;
            const dosens = dosenRes.data || [];

            dosenSelect.innerHTML = dosens.map((d) =>
                `<option value="${d.id}" ${d.id === mk.dosen_id ? 'selected' : ''}>${SimakApi.escapeHtml(d.nama)} (${SimakApi.escapeHtml(d.prodi)})</option>`
            ).join('');
            document.getElementById('kode').value = mk.kode || '';
            document.getElementById('nama').value = mk.nama || '';
            document.getElementById('sks').value = mk.sks || 3;

            loadingArea.style.display = 'none';
            form.style.display = 'block';
        } catch (err) {
            loadingArea.style.display = 'none';
            SimakApi.renderAlert(alertArea, err);
        }
    })();

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        SimakApi.clearAlert(alertArea);
        SimakApi.setButtonLoading(btn, true, 'Menyimpan...');
        try {
            const res = await SimakApi.request(`/matkul/${mkId}`, {
                method: 'PUT',
                body: {
                    dosen_id: Number(dosenSelect.value),
                    kode: document.getElementById('kode').value.trim(),
                    nama: document.getElementById('nama').value.trim(),
                    sks: Number(document.getElementById('sks').value),
                },
            });
            SimakApi.toast(res.message || 'Mata kuliah berhasil diperbarui.');
            setTimeout(() => { window.location.href = `/matkul/${mkId}`; }, 500);
        } catch (err) {
            SimakApi.renderAlert(alertArea, err);
        } finally {
            SimakApi.setButtonLoading(btn, false);
        }
    });
</script>
@endpush
