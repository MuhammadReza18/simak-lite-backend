@extends('layouts.app')

@section('title', 'Ambil Mata Kuliah (KRS)')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Form Pengambilan Mata Kuliah (KRS)</h1>
            <p class="page-subtitle">Pilih mahasiswa dan mata kuliah melalui <code>POST /api/krs</code> (terproteksi anti-IDOR).</p>
        </div>
    </div>

    <div id="alert-area"></div>

    <div class="form-card">
        <div id="loading-area" class="table-state"><span class="spinner"></span> Memuat daftar mahasiswa &amp; mata kuliah...</div>
        <form id="krs-form" style="display:none;">
            <div class="form-group">
                <label for="mahasiswa_id">Pilih Mahasiswa</label>
                <select id="mahasiswa_id" required></select>
            </div>
            <div class="form-group">
                <label for="mata_kuliah_id">Pilih Mata Kuliah</label>
                <select id="mata_kuliah_id" required></select>
            </div>
            <div style="display:flex; gap:10px;">
                <button type="submit" id="btn-submit" class="btn-primary"><i class="ri-save-line"></i> Simpan ke KRS</button>
                <a href="/mahasiswa" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const alertArea = document.getElementById('alert-area');
    const loadingArea = document.getElementById('loading-area');
    const form = document.getElementById('krs-form');
    const mhsSelect = document.getElementById('mahasiswa_id');
    const mkSelect = document.getElementById('mata_kuliah_id');
    const btn = document.getElementById('btn-submit');

    (async () => {
        try {
            const [mhsRes, mkRes] = await Promise.all([
                SimakApi.request('/mahasiswa?per_page=50'),
                SimakApi.request('/matkul?per_page=50'),
            ]);
            const mahasiswas = mhsRes.data || [];
            const matkuls = mkRes.data || [];

            mhsSelect.innerHTML = mahasiswas.length
                ? `<option value="">-- Pilih Mahasiswa --</option>` + mahasiswas.map((m) =>
                    `<option value="${m.id}">${SimakApi.escapeHtml(m.nim)} - ${SimakApi.escapeHtml(m.nama)} (${SimakApi.escapeHtml(m.prodi)})</option>`
                ).join('')
                : `<option value="">Belum ada profil mahasiswa terhubung</option>`;

            mkSelect.innerHTML = matkuls.length
                ? `<option value="">-- Pilih Mata Kuliah --</option>` + matkuls.map((mk) =>
                    `<option value="${mk.id}">[${SimakApi.escapeHtml(mk.kode)}] ${SimakApi.escapeHtml(mk.nama)} (${SimakApi.escapeHtml(mk.sks)} SKS) - ${SimakApi.escapeHtml(mk.dosen ? mk.dosen.nama : '-')}</option>`
                ).join('')
                : `<option value="">Belum ada mata kuliah</option>`;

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

        const mhsId = Number(mhsSelect.value);
        const mkId = Number(mkSelect.value);

        try {
            const res = await SimakApi.request('/krs', {
                method: 'POST',
                body: { mahasiswa_id: mhsId, mata_kuliah_id: mkId },
            });
            SimakApi.toast(res.message || 'Mata kuliah berhasil ditambahkan ke KRS.');
            setTimeout(() => { window.location.href = `/mahasiswa/${mhsId}`; }, 500);
        } catch (err) {
            SimakApi.renderAlert(alertArea, err);
        } finally {
            SimakApi.setButtonLoading(btn, false);
        }
    });
</script>
@endpush
