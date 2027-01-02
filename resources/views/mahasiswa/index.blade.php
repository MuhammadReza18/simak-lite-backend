@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Data Mahasiswa</h1>
            <p class="page-subtitle">Admin melihat seluruh data; user biasa hanya melihat profil miliknya (anti-IDOR).</p>
        </div>
        <a href="/mahasiswa/create" data-admin-only class="btn-primary" style="display:none;">
            <i class="ri-user-add-line"></i> Tambah Mahasiswa
        </a>
    </div>

    <div id="alert-area"></div>

    <div class="card" style="padding: 16px 20px; margin-bottom: 18px;">
        <form id="filter-form" class="filter-bar">
            <input type="text" id="search" class="search-input" placeholder="Cari nama mahasiswa, NIM, atau prodi...">
            <select id="status" class="filter-select">
                <option value="">Semua Status</option>
                <option value="aktif">Aktif</option>
                <option value="cuti">Cuti</option>
                <option value="nonaktif">Nonaktif</option>
                <option value="lulus">Lulus</option>
            </select>
            <button type="submit" class="btn-primary"><i class="ri-search-line"></i> Cari</button>
            <button type="button" id="btn-reset" class="btn-outline"><i class="ri-refresh-line"></i> Reset</button>
        </form>
    </div>

    <div class="table-container" id="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Prodi</th>
                    <th>Semester</th>
                    <th>Status</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody-mahasiswa"></tbody>
        </table>
    </div>
    <div id="pagination-area"></div>
@endsection

@push('scripts')
<script>
    const tbody = document.getElementById('tbody-mahasiswa');
    const alertArea = document.getElementById('alert-area');
    const paginationArea = document.getElementById('pagination-area');
    const searchInput = document.getElementById('search');
    const statusSelect = document.getElementById('status');

    let currentPage = 1;

    async function loadMahasiswa(page = 1) {
        currentPage = page;
        SimakApi.clearAlert(alertArea);
        tbody.innerHTML = SimakApi.loadingRow(6);

        try {
            const qs = SimakApi.buildQuery({
                search: searchInput.value,
                status: statusSelect.value,
                page,
                per_page: 10,
            });
            const res = await SimakApi.request(`/mahasiswa${qs}`);
            const rows = res.data || [];

            if (!rows.length) {
                tbody.innerHTML = SimakApi.emptyRow(6, 'Data mahasiswa tidak ditemukan.');
                paginationArea.innerHTML = '';
                return;
            }

            const isAdmin = SimakApi.isAdmin();
            tbody.innerHTML = rows.map((mhs) => {
                const badgeClass = mhs.status === 'aktif' ? 'badge-green' : 'badge-red';
                const statusText = mhs.status ? mhs.status.charAt(0).toUpperCase() + mhs.status.slice(1) : '-';
                return `
                    <tr>
                        <td><strong>${SimakApi.escapeHtml(mhs.nim)}</strong></td>
                        <td>${SimakApi.escapeHtml(mhs.nama)}</td>
                        <td>${SimakApi.escapeHtml(mhs.prodi)}</td>
                        <td>Semester ${SimakApi.escapeHtml(mhs.semester)}</td>
                        <td><span class="badge ${badgeClass}">${SimakApi.escapeHtml(statusText)}</span></td>
                        <td>
                            <div class="actions-row">
                                <a href="/mahasiswa/${mhs.id}" class="btn-soft-indigo"><i class="ri-eye-line"></i> Detail</a>
                                <a href="/mahasiswa/${mhs.id}/edit" class="btn-soft-amber"><i class="ri-edit-line"></i> Edit</a>
                                ${isAdmin ? `<button type="button" class="btn-soft-red" onclick="deleteMahasiswa(${mhs.id}, '${SimakApi.escapeHtml(mhs.nama)}')"><i class="ri-delete-bin-line"></i> Hapus</button>` : ''}
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');

            SimakApi.renderPagination(paginationArea, res.meta, loadMahasiswa);
        } catch (err) {
            tbody.innerHTML = SimakApi.emptyRow(6, 'Gagal memuat data.');
            SimakApi.renderAlert(alertArea, err);
        }
    }

    async function deleteMahasiswa(id, nama) {
        if (!confirm(`Yakin ingin menghapus data ${nama}?`)) return;
        SimakApi.clearAlert(alertArea);
        try {
            const res = await SimakApi.request(`/mahasiswa/${id}`, { method: 'DELETE' });
            SimakApi.toast(res.message || 'Data mahasiswa berhasil dihapus.');
            loadMahasiswa(currentPage);
        } catch (err) {
            SimakApi.renderAlert(alertArea, err);
        }
    }

    document.getElementById('filter-form').addEventListener('submit', (e) => {
        e.preventDefault();
        loadMahasiswa(1);
    });
    document.getElementById('btn-reset').addEventListener('click', () => {
        searchInput.value = '';
        statusSelect.value = '';
        loadMahasiswa(1);
    });

    loadMahasiswa(1);
</script>
@endpush
