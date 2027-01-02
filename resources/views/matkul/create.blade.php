@extends('layouts.app')

@section('title', 'Tambah Mata Kuliah')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah Mata Kuliah</h1>
            <p class="page-subtitle">Endpoint khusus Admin (<code>POST /api/matkul</code>).</p>
        </div>
    </div>

    <div id="alert-area"></div>

    <div class="form-card">
        <div id="loading-area" class="table-state"><span class="spinner"></span> Memuat daftar dosen...</div>
        <form id="create-form" style="display:none;">
            <div class="form-group">
                <label for="dosen_id">Dosen Pengampu</label>
                <select id="dosen_id" required></select>
            </div>
            <div class="form-group">
                <label for="kode">Kode Mata Kuliah</label>
                <input type="text" id="kode" required placeholder="Contoh: IF301">
            </div>
            <div class="form-group">
                <label for="nama">Nama Mata Kuliah</label>
                <input type="text" id="nama" required placeholder="Contoh: Arsitektur Cloud">
            </div>
            <div class="form-group">
                <label for="sks">Jumlah SKS (1 - 6)</label>
                <input type="number" id="sks" min="1" max="6" required value="3">
            </div>
            <div style="display:flex; gap:10px;">
                <button type="submit" id="btn-submit" class="btn-primary"><i class="ri-save-line"></i> Simpan Mata Kuliah</button>
                <a href="/matkul" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const alertArea = document.getElementById('alert-area');
    const loadingArea = document.getElementById('loading-area');
    const form = document.getElementById('create-form');
    const dosenSelect = document.getElementById('dosen_id');
    const btn = document.getElementById('btn-submit');

    (async () => {
        try {
            const res = await SimakApi.request('/dosen?per_page=50');
            const dosens = res.data || [];
            dosenSelect.innerHTML = `<option value="">-- Pilih Dosen --</option>` + dosens.map((d) =>
                `<option value="${d.id}">${SimakApi.escapeHtml(d.nama)} (${SimakApi.escapeHtml(d.prodi)})</option>`
            ).join('');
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
            const res = await SimakApi.request('/matkul', {
                method: 'POST',
                body: {
                    dosen_id: Number(dosenSelect.value),
                    kode: document.getElementById('kode').value.trim(),
                    nama: document.getElementById('nama').value.trim(),
                    sks: Number(document.getElementById('sks').value),
                },
            });
            SimakApi.toast(res.message || 'Mata kuliah berhasil ditambahkan.');
            setTimeout(() => { window.location.href = '/matkul'; }, 500);
        } catch (err) {
            SimakApi.renderAlert(alertArea, err);
        } finally {
            SimakApi.setButtonLoading(btn, false);
        }
    });
</script>
@endpush
