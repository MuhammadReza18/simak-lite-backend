@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Data Mahasiswa</h1>
            <p class="page-subtitle">Perbarui profil mahasiswa melalui <code>PUT /api/mahasiswa/{{ $id }}</code>.</p>
        </div>
    </div>

    <div id="alert-area"></div>

    <div class="form-card" id="form-card">
        <div id="loading-area" class="table-state"><span class="spinner"></span> Memuat data mahasiswa...</div>
        <form id="edit-form" style="display:none;">
            <div class="form-group">
                <label for="nim">NIM</label>
                <input type="text" id="nim" required>
            </div>
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" required>
            </div>
            <div class="form-group">
                <label for="prodi">Program Studi</label>
                <input type="text" id="prodi" required>
            </div>
            <div class="form-group">
                <label for="semester">Semester</label>
                <input type="number" id="semester" min="1" max="14" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" required>
            </div>
            <div class="form-group" id="status-group">
                <label for="status">Status (khusus Admin)</label>
                <select id="status">
                    <option value="aktif">Aktif</option>
                    <option value="cuti">Cuti</option>
                    <option value="nonaktif">Nonaktif</option>
                    <option value="lulus">Lulus</option>
                </select>
            </div>
            <div style="display:flex; gap:10px;">
                <button type="submit" id="btn-submit" class="btn-primary"><i class="ri-save-line"></i> Simpan Perubahan</button>
                <a href="/mahasiswa" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const mhsId = {{ (int) $id }};
    const alertArea = document.getElementById('alert-area');
    const loadingArea = document.getElementById('loading-area');
    const form = document.getElementById('edit-form');
    const btn = document.getElementById('btn-submit');

    (async () => {
        try {
            const res = await SimakApi.request(`/mahasiswa/${mhsId}`);
            const mhs = res.data;

            document.getElementById('nim').value = mhs.nim || '';
            document.getElementById('nama').value = mhs.nama || '';
            document.getElementById('prodi').value = mhs.prodi || '';
            document.getElementById('semester').value = mhs.semester || 1;
            document.getElementById('email').value = mhs.email || '';
            document.getElementById('status').value = mhs.status || 'aktif';

            if (!SimakApi.isAdmin()) {
                document.getElementById('nim').disabled = true;
                document.getElementById('status-group').style.display = 'none';
            }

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

        const payload = {
            nama: document.getElementById('nama').value.trim(),
            prodi: document.getElementById('prodi').value.trim(),
            semester: Number(document.getElementById('semester').value),
            email: document.getElementById('email').value.trim(),
        };
        if (SimakApi.isAdmin()) {
            payload.nim = document.getElementById('nim').value.trim();
            payload.status = document.getElementById('status').value;
        }

        try {
            const res = await SimakApi.request(`/mahasiswa/${mhsId}`, {
                method: 'PUT',
                body: payload,
            });
            SimakApi.toast(res.message || 'Data mahasiswa berhasil diperbarui.');
            setTimeout(() => { window.location.href = `/mahasiswa/${mhsId}`; }, 500);
        } catch (err) {
            SimakApi.renderAlert(alertArea, err);
        } finally {
            SimakApi.setButtonLoading(btn, false);
        }
    });
</script>
@endpush
