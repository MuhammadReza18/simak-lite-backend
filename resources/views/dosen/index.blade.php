@extends('layouts.app')

@section('title', 'Data Dosen')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Data Dosen</h1>
            <p class="page-subtitle">Daftar dosen pengampu beserta jumlah mata kuliah (via <code>GET /api/dosen</code>).</p>
        </div>
        <a href="/dosen/create" data-admin-only class="btn-primary" style="display:none;">
            <i class="ri-user-add-line"></i> Tambah Dosen
        </a>
    </div>

    <div id="alert-area"></div>

    <div class="card" style="padding: 16px 20px; margin-bottom: 18px;">
        <form id="filter-form" class="filter-bar">
            <input type="text" id="search" class="search-input" placeholder="Cari nama dosen, NIP, atau prodi...">
            <button type="submit" class="btn-primary"><i class="ri-search-line"></i> Cari</button>
            <button type="button" id="btn-reset" class="btn-outline"><i class="ri-refresh-line"></i> Reset</button>
        </form>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>NIP</th>
                    <th>Nama Dosen</th>
                    <th>Program Studi</th>
                    <th>Jumlah Mata Kuliah</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody-dosen"></tbody>
        </table>
    </div>
    <div id="pagination-area"></div>
@endsection

@push('scripts')
<script>
    const tbody = document.getElementById('tbody-dosen');
    const alertArea = document.getElementById('alert-area');
    const paginationArea = document.getElementById('pagination-area');
    const searchInput = document.getElementById('search');
    let currentPage = 1;

    async function loadDosen(page = 1) {
        currentPage = page;
        SimakApi.clearAlert(alertArea);
        tbody.innerHTML = SimakApi.loadingRow(5);

        try {
            const qs = SimakApi.buildQuery({ search: searchInput.value, page, per_page: 10 });
            const res = await SimakApi.request(`/dosen${qs}`);
            const rows = res.data || [];

            if (!rows.length) {
                tbody.innerHTML = SimakApi.emptyRow(5, 'Data dosen tidak ditemukan.');
                paginationArea.innerHTML = '';
                return;
            }

            const isAdmin = SimakApi.isAdmin();
            tbody.innerHTML = rows.map((d) => `
                <tr>
                    <td><strong>${SimakApi.escapeHtml(d.nip)}</strong></td>
                    <td>${SimakApi.escapeHtml(d.nama)}</td>
                    <td>${SimakApi.escapeHtml(d.prodi)}</td>
                    <td><span class="badge badge-indigo">${SimakApi.escapeHtml(d.jumlah_mata_kuliah ?? (d.mata_kuliahs?.length || 0))} Mata Kuliah</span></td>
                    <td>
                        <div class="actions-row">
                            <a href="/dosen/${d.id}" class="btn-soft-indigo"><i class="ri-eye-line"></i> Detail</a>
                            ${isAdmin ? `
                                <a href="/dosen/${d.id}/edit" class="btn-soft-amber"><i class="ri-edit-line"></i> Edit</a>
                                <button type="button" class="btn-soft-red" onclick="deleteDosen(${d.id}, '${SimakApi.escapeHtml(d.nama)}')"><i class="ri-delete-bin-line"></i> Hapus</button>
                            ` : ''}
                        </div>
                    </td>
                </tr>
            `).join('');

            SimakApi.renderPagination(paginationArea, res.meta, loadDosen);
        } catch (err) {
            tbody.innerHTML = SimakApi.emptyRow(5, 'Gagal memuat data dosen.');
            SimakApi.renderAlert(alertArea, err);
        }
    }

    async function deleteDosen(id, nama) {
        if (!confirm(`Yakin ingin menghapus dosen ${nama}? Mata kuliah terkait akan ikut terhapus.`)) return;
        SimakApi.clearAlert(alertArea);
        try {
            const res = await SimakApi.request(`/dosen/${id}`, { method: 'DELETE' });
            SimakApi.toast(res.message || 'Data dosen berhasil dihapus.');
            loadDosen(currentPage);
        } catch (err) {
            SimakApi.renderAlert(alertArea, err);
        }
    }

    document.getElementById('filter-form').addEventListener('submit', (e) => {
        e.preventDefault();
        loadDosen(1);
    });
    document.getElementById('btn-reset').addEventListener('click', () => {
        searchInput.value = '';
        loadDosen(1);
    });

    loadDosen(1);
</script>
@endpush
