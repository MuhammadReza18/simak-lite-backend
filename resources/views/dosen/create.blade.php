@extends('layouts.app')

@section('title', 'Tambah Dosen')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah Dosen</h1>
            <p class="page-subtitle">Endpoint khusus Admin (<code>POST /api/dosen</code>).</p>
        </div>
    </div>

    <div id="alert-area"></div>

    <div class="form-card">
        <form id="create-form">
            <div class="form-group">
                <label for="nip">NIP</label>
                <input type="text" id="nip" required placeholder="Contoh: 19950101202501">
            </div>
            <div class="form-group">
                <label for="nama">Nama Dosen</label>
                <input type="text" id="nama" required placeholder="Dr. Nama Lengkap, M.Kom.">
            </div>
            <div class="form-group">
                <label for="prodi">Program Studi</label>
                <input type="text" id="prodi" required placeholder="Teknik Informatika">
            </div>
            <div style="display:flex; gap:10px;">
                <button type="submit" id="btn-submit" class="btn-primary"><i class="ri-save-line"></i> Simpan Dosen</button>
                <a href="/dosen" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const form = document.getElementById('create-form');
    const alertArea = document.getElementById('alert-area');
    const btn = document.getElementById('btn-submit');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        SimakApi.clearAlert(alertArea);
        SimakApi.setButtonLoading(btn, true, 'Menyimpan...');
        try {
            const res = await SimakApi.request('/dosen', {
                method: 'POST',
                body: {
                    nip: document.getElementById('nip').value.trim(),
                    nama: document.getElementById('nama').value.trim(),
                    prodi: document.getElementById('prodi').value.trim(),
                },
            });
            SimakApi.toast(res.message || 'Data dosen berhasil ditambahkan.');
            setTimeout(() => { window.location.href = '/dosen'; }, 500);
        } catch (err) {
            SimakApi.renderAlert(alertArea, err);
        } finally {
            SimakApi.setButtonLoading(btn, false);
        }
    });
</script>
@endpush
