<aside class="sidebar">
    <a href="/dashboard" class="sidebar-brand">
        <div class="brand-icon">
            <i class="ri-graduation-cap-fill"></i>
        </div>
        <div class="brand-text">
            <h2>SIMAK-Lite</h2>
            <span>Portal Akademik UAS</span>
        </div>
    </a>

    <div class="sidebar-menu-title">Utama</div>
    <a href="/dashboard" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
        <i class="ri-dashboard-3-line"></i> Dashboard
    </a>

    <div class="sidebar-menu-title">Akademik & KRS</div>
    <a href="/mahasiswa" class="nav-link {{ request()->is('mahasiswa') || (request()->is('mahasiswa/*') && !request()->is('mahasiswa/create')) ? 'active' : '' }}">
        <i class="ri-user-3-line"></i> Data Mahasiswa
    </a>
    <a href="/mahasiswa/create" class="nav-link {{ request()->is('mahasiswa/create') ? 'active' : '' }}">
        <i class="ri-user-add-line"></i> Tambah Mahasiswa
    </a>
    <a href="/krs/create" class="nav-link {{ request()->is('krs*') ? 'active' : '' }}">
        <i class="ri-file-list-3-line"></i> Ambil Matkul (KRS)
    </a>

    <div class="sidebar-menu-title">Pengajaran</div>
    <a href="/dosen" class="nav-link {{ request()->is('dosen*') ? 'active' : '' }}">
        <i class="ri-user-star-line"></i> Data Dosen
    </a>
    <a href="/matkul/create" class="nav-link {{ request()->is('matkul/create') ? 'active' : '' }}">
        <i class="ri-book-open-line"></i> Tambah Mata Kuliah
    </a>

    <div class="sidebar-footer">
        <strong>SIMAK-Lite v2.0</strong>
        Sistem Informasi Akademik Berbasis Laravel MVC
    </div>
</aside>