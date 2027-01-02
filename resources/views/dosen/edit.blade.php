@extends('layouts.app')

@section('title', 'Edit Dosen')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Data Dosen</h1>
            <p class="page-subtitle">Perbarui data dosen melalui <code>PUT /api/dosen/{{ $id }}</code> (khusus Admin).</p>
        </div>
    </div>

    <div id="alert-area"></div>

    <div class="form-card">
        <div id="loading-area" class="table-state"><span class="spinner"></span> Memuat data dosen...</div>
        <form id="edit-form" style="display:none;">
            <div class="form-group">
                <label for="nip">NIP</label>
                <input type="text" id="nip" required>
            </div>
            <div class="form-group">
                <label for="nama">Nama Dosen</label>
                <input type="text" id="nama" required>
            </div>
            <div class="form-group">
                <label for="prodi">Program Studi</label>
                <input type="text" id="prodi" required>
            </div>
            <div style="display:flex; gap:10px;">
                <button type="submit" id="btn-submit" class="btn-primary"><i class="ri-save-line"></i> Simpan Perubahan</button>
                <a href="/dosen" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const dosenId = {{ (int) $id }};
    const alertArea = document.getElementById('alert-area');
    const loadingArea = document.getElementById('loading-area');
    const form = document.getElementById('edit-form');
    const btn = document.getElementById('btn-submit');

    (async () => {
        try {
            const res = await SimakApi.request(`/dosen/${dosenId}`);
            const d = res.data;
            document.getElementById('nip').value = d.nip || '';
            document.getElementById('nama').value = d.nama || '';
            document.getElementById('prodi').value = d.prodi || '';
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
            const res = await SimakApi.request(`/dosen/${dosenId}`, {
                method: 'PUT',
                body: {
                    nip: document.getElementById('nip').value.trim(),
                    nama: document.getElementById('nama').value.trim(),
                    prodi: document.getElementById('prodi').value.trim(),
                },
            });
            SimakApi.toast(res.message || 'Data dosen berhasil diperbarui.');
            setTimeout(() => { window.location.href = `/dosen/${dosenId}`; }, 500);
        } catch (err) {
            SimakApi.renderAlert(alertArea, err);
        } finally {
            SimakApi.setButtonLoading(btn, false);
        }
    });
</script>
@endpush
