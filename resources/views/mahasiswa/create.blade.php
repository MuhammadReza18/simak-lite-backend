@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah Mahasiswa</h1>
            <p class="page-subtitle">Endpoint khusus Admin (<code>POST /api/mahasiswa</code>). User biasa ditolak dengan HTTP 403.</p>
        </div>
    </div>

    <div id="alert-area"></div>

    <div class="form-card">
        <form id="create-form">
            <div class="form-group">
                <label for="nim">NIM</label>
                <input type="text" id="nim" required placeholder="Contoh: 231150010">
            </div>
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" required placeholder="Masukkan nama lengkap">
            </div>
            <div class="form-group">
                <label for="prodi">Program Studi</label>
                <input type="text" id="prodi" required placeholder="Teknik Informatika">
            </div>
            <div class="form-group">
                <label for="semester">Semester</label>
                <input type="number" id="semester" min="1" max="14" required value="1">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" required placeholder="nama@student.budiluhur.ac.id">
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status">
                    <option value="aktif">Aktif</option>
                    <option value="cuti">Cuti</option>
                    <option value="nonaktif">Nonaktif</option>
                    <option value="lulus">Lulus</option>
                </select>
            </div>
            <div style="display:flex; gap:10px;">
                <button type="submit" id="btn-submit" class="btn-primary"><i class="ri-save-line"></i> Simpan Mahasiswa</button>
                <a href="/mahasiswa" class="btn-outline">Batal</a>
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
            const res = await SimakApi.request('/mahasiswa', {
                method: 'POST',
                body: {
                    nim: document.getElementById('nim').value.trim(),
                    nama: document.getElementById('nama').value.trim(),
                    prodi: document.getElementById('prodi').value.trim(),
                    semester: Number(document.getElementById('semester').value),
                    email: document.getElementById('email').value.trim(),
                    status: document.getElementById('status').value,
                },
            });
            SimakApi.toast(res.message || 'Mahasiswa berhasil ditambahkan.');
            setTimeout(() => { window.location.href = '/mahasiswa'; }, 500);
        } catch (err) {
            SimakApi.renderAlert(alertArea, err);
        } finally {
            SimakApi.setButtonLoading(btn, false);
        }
    });
</script>
@endpush
