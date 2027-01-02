@extends('layouts.app')

@section('title', 'Daftar Mata Kuliah')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Daftar Mata Kuliah</h1>
            <p class="page-subtitle">Katalog mata kuliah &amp; dosen pengampu (via <code>GET /api/matkul</code>).</p>
        </div>
        <a href="/matkul/create" data-admin-only class="btn-primary" style="display:none;">
            <i class="ri-book-open-line"></i> Tambah Mata Kuliah
        </a>
    </div>

    <div id="alert-area"></div>

    <div class="card" style="padding: 16px 20px; margin-bottom: 18px;">
        <form id="filter-form" class="filter-bar">
            <input type="text" id="search" class="search-input" placeholder="Cari kode atau nama mata kuliah...">
            <select id="sks" class="filter-select">
                <option value="">Semua SKS</option>
                <option value="2">2 SKS</option>
                <option value="3">3 SKS</option>
                <option value="4">4 SKS</option>
            </select>
            <button type="submit" class="btn-primary"><i class="ri-search-line"></i> Cari</button>
            <button type="button" id="btn-reset" class="btn-outline"><i class="ri-refresh-line"></i> Reset</button>
        </form>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Dosen Pengampu</th>
                    <th>Peserta</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody-matkul"></tbody>
        </table>
    </div>
    <div id="pagination-area"></div>
@endsection

@push('scripts')
<script>
    const tbody = document.getElementById('tbody-matkul');
    const alertArea = document.getElementById('alert-area');
    const paginationArea = document.getElementById('pagination-area');
    const searchInput = document.getElementById('search');
    const sksSelect = document.getElementById('sks');
    let currentPage = 1;

    async function loadMatkul(page = 1) {
        currentPage = page;
        SimakApi.clearAlert(alertArea);
        tbody.innerHTML = SimakApi.loadingRow(6);

        try {
            const qs = SimakApi.buildQuery({
                search: searchInput.value,
                sks: sksSelect.value,
                page,
                per_page: 10,
            });
            const res = await SimakApi.request(`/matkul${qs}`);
            const rows = res.data || [];

            if (!rows.length) {
                tbody.innerHTML = SimakApi.emptyRow(6, 'Data mata kuliah tidak ditemukan.');
                paginationArea.innerHTML = '';
                return;
            }

            const isAdmin = SimakApi.isAdmin();
            tbody.innerHTML = rows.map((mk) => `
                <tr>
                    <td><strong>${SimakApi.escapeHtml(mk.kode)}</strong></td>
                    <td>${SimakApi.escapeHtml(mk.nama)}</td>
                    <td>${SimakApi.escapeHtml(mk.sks)} SKS</td>
                    <td>${SimakApi.escapeHtml(mk.dosen ? mk.dosen.nama : '-')}</td>
                    <td><span class="badge badge-indigo">${SimakApi.escapeHtml(mk.jumlah_mahasiswa ?? 0)} Mahasiswa</span></td>
                    <td>
                        <div class="actions-row">
                            <a href="/matkul/${mk.id}" class="btn-soft-indigo"><i class="ri-eye-line"></i> Detail</a>
                            ${isAdmin ? `
                                <a href="/matkul/${mk.id}/edit" class="btn-soft-amber"><i class="ri-edit-line"></i> Edit</a>
                                <button type="button" class="btn-soft-red" onclick="deleteMatkul(${mk.id}, '${SimakApi.escapeHtml(mk.nama)}')"><i class="ri-delete-bin-line"></i> Hapus</button>
                            ` : ''}
                        </div>
                    </td>
                </tr>
            `).join('');

            SimakApi.renderPagination(paginationArea, res.meta, loadMatkul);
        } catch (err) {
            tbody.innerHTML = SimakApi.emptyRow(6, 'Gagal memuat data mata kuliah.');
            SimakApi.renderAlert(alertArea, err);
        }
    }

    async function deleteMatkul(id, nama) {
        if (!confirm(`Yakin ingin menghapus mata kuliah ${nama}?`)) return;
        SimakApi.clearAlert(alertArea);
        try {
            const res = await SimakApi.request(`/matkul/${id}`, { method: 'DELETE' });
            SimakApi.toast(res.message || 'Mata kuliah berhasil dihapus.');
            loadMatkul(currentPage);
        } catch (err) {
            SimakApi.renderAlert(alertArea, err);
        }
    }

    document.getElementById('filter-form').addEventListener('submit', (e) => {
        e.preventDefault();
        loadMatkul(1);
    });
    document.getElementById('btn-reset').addEventListener('click', () => {
        searchInput.value = '';
        sksSelect.value = '';
        loadMatkul(1);
    });

    loadMatkul(1);
</script>
@endpush
