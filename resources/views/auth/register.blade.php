@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('content')
    <h2 class="auth-title">Registrasi Akun Mahasiswa</h2>
    <p class="auth-sub">Akun baru otomatis mendapat role <strong>user</strong> dan token Sanctum.</p>

    <div id="alert-area"></div>

    <form id="register-form">
        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" required placeholder="Contoh: Andi Wijaya">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" required placeholder="andi@student.budiluhur.ac.id">
        </div>
        <div class="grid-2">
            <div class="form-group">
                <label for="password">Password (min 8)</label>
                <input type="password" id="password" required placeholder="Min. 8 karakter">
            </div>
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi</label>
                <input type="password" id="password_confirmation" required placeholder="Ulangi password">
            </div>
        </div>
        <div class="grid-2">
            <div class="form-group">
                <label for="nim">NIM (opsional)</label>
                <input type="text" id="nim" placeholder="231150099">
            </div>
            <div class="form-group">
                <label for="semester">Semester (opsional)</label>
                <input type="number" id="semester" min="1" max="14" placeholder="1 - 14">
            </div>
        </div>
        <div class="form-group">
            <label for="prodi">Program Studi (opsional)</label>
            <input type="text" id="prodi" placeholder="Teknik Informatika">
        </div>

        <button type="submit" class="btn-primary" id="btn-submit">
            <i class="ri-user-add-line"></i> Daftar
        </button>
    </form>

    <div class="auth-footer">
        Sudah punya akun? <a href="/login">Login di sini</a>
    </div>
@endsection

@push('scripts')
<script>
    const form = document.getElementById('register-form');
    const alertArea = document.getElementById('alert-area');
    const btn = document.getElementById('btn-submit');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        SimakApi.clearAlert(alertArea);
        SimakApi.setButtonLoading(btn, true, 'Mendaftar...');

        const nim = document.getElementById('nim').value.trim();
        const semester = document.getElementById('semester').value.trim();
        const prodi = document.getElementById('prodi').value.trim();

        const body = {
            name: document.getElementById('name').value.trim(),
            email: document.getElementById('email').value.trim(),
            password: document.getElementById('password').value,
            password_confirmation: document.getElementById('password_confirmation').value,
        };
        if (nim) body.nim = nim;
        if (prodi) body.prodi = prodi;
        if (semester) body.semester = Number(semester);

        try {
            const res = await SimakApi.request('/register', {
                method: 'POST',
                auth: false,
                redirectOn401: false,
                body,
            });
            SimakApi.setSession(res.token, res.data);
            window.location.href = '/dashboard';
        } catch (err) {
            SimakApi.renderAlert(alertArea, err, 'Registrasi gagal. Periksa kembali isian Anda.');
        } finally {
            SimakApi.setButtonLoading(btn, false);
        }
    });
</script>
@endpush
