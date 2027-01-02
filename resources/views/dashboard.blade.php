@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div id="alert-area"></div>

    <div class="hero-banner">
        <div class="hero-text">
            <h1 id="hero-greeting">Selamat Datang di SIMAK-Lite</h1>
            <p>Pantau statistik mahasiswa, dosen pengampu, mata kuliah, serta kelola Kartu Rencana Studi (KRS) melalui RESTful API JSON berproteksi Laravel Sanctum.</p>
        </div>
        <div class="hero-actions">
            <a href="/krs/create" class="btn-hero-light">
                <i class="ri-file-add-line"></i> Isi KRS
            </a>
            <a href="/mahasiswa/create" data-admin-only class="btn-hero-glass" style="display:none;">
                <i class="ri-user-add-line"></i> Tambah Mahasiswa
            </a>
        </div>
    </div>

    <div class="cards" id="stats-grid">
        <div class="card">
            <div class="stat-card-top">
                <div>
                    <h3 id="stat-mhs-label">Total Mahasiswa</h3>
                    <h2 id="stat-mhs"><span class="spinner"></span></h2>
                </div>
                <div class="stat-icon indigo"><i class="ri-team-fill"></i></div>
            </div>
            <div class="stat-footer">
                <span id="stat-mhs-sub">Terdaftar di sistem</span>
                <a href="/mahasiswa">Lihat data &rarr;</a>
            </div>
        </div>

        <div class="card">
            <div class="stat-card-top">
                <div>
                    <h3>Total Dosen</h3>
                    <h2 id="stat-dosen"><span class="spinner"></span></h2>
                </div>
                <div class="stat-icon emerald"><i class="ri-user-star-fill"></i></div>
            </div>
            <div class="stat-footer">
                <span>Dosen pengampu aktif</span>
                <a href="/dosen">Lihat data &rarr;</a>
            </div>
        </div>

        <div class="card">
            <div class="stat-card-top">
                <div>
                    <h3>Total Mata Kuliah</h3>
                    <h2 id="stat-matkul"><span class="spinner"></span></h2>
                </div>
                <div class="stat-icon amber"><i class="ri-book-2-fill"></i></div>
            </div>
            <div class="stat-footer">
                <span>Tersedia untuk KRS</span>
                <a href="/matkul">Lihat data &rarr;</a>
            </div>
        </div>

        <div class="card" id="card-sks" style="display:none;">
            <div class="stat-card-top">
                <div>
                    <h3>Total SKS Diambil</h3>
                    <h2 id="stat-sks">0</h2>
                </div>
                <div class="stat-icon sky"><i class="ri-award-fill"></i></div>
            </div>
            <div class="stat-footer">
                <span id="stat-mk-diambil">0 mata kuliah</span>
                <a href="/krs/create">Kelola KRS &rarr;</a>
            </div>
        </div>
    </div>

    <div class="card">
        <h3 style="font-size: 16px; color: #0f172a; margin-bottom: 10px; font-weight: 700;">
            <i class="ri-shield-keyhole-line" style="color: #4f46e5;"></i> Status Arsitektur &amp; Keamanan
        </h3>
        <p style="font-size: 14px; color: #64748b; line-height: 1.65;">
            Halaman ini dimuat secara asinkron dari endpoint <code>GET /api/dashboard</code> menggunakan header
            <code>Authorization: Bearer &lt;token&gt;</code>. Hak akses dibatasi berdasarkan role (<strong>admin</strong> vs <strong>user</strong>)
            serta pencegahan IDOR/BOLA pada data mahasiswa dan KRS.
        </p>
    </div>
@endsection

@push('scripts')
<script>
    (async () => {
        const alertArea = document.getElementById('alert-area');
        try {
            const res = await SimakApi.request('/dashboard');
            const d = res.data || {};
            const user = SimakApi.getUser();

            if (user?.name) {
                document.getElementById('hero-greeting').textContent = `Selamat Datang, ${user.name}`;
            }

            document.getElementById('stat-mhs').textContent = d.jumlahMahasiswa ?? 0;
            document.getElementById('stat-dosen').textContent = d.jumlahDosen ?? 0;
            document.getElementById('stat-matkul').textContent = d.jumlahMataKuliah ?? 0;

            if (d.role === 'admin') {
                document.getElementById('stat-mhs-sub').textContent = `${d.jumlahMahasiswaAktif ?? 0} berstatus aktif`;
            } else {
                document.getElementById('stat-mhs-label').textContent = 'Profil Mahasiswa Anda';
                document.getElementById('stat-mhs-sub').textContent = 'Terproteksi anti-IDOR';
                document.getElementById('card-sks').style.display = '';
                document.getElementById('stat-sks').textContent = d.totalSksDiambil ?? 0;
                document.getElementById('stat-mk-diambil').textContent = `${d.jumlahMatkulDiambil ?? 0} mata kuliah diambil`;
            }
        } catch (err) {
            SimakApi.renderAlert(alertArea, err);
        }
    })();
</script>
@endpush
