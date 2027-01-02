@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <h2 class="auth-title">Masuk ke SIMAK-Lite</h2>
    <p class="auth-sub">Gunakan akun terdaftar untuk memperoleh Bearer Token Sanctum.</p>

    <div id="alert-area"></div>

    <form id="login-form">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="nama@budiluhur.ac.id" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        </div>
        <button type="submit" class="btn-primary" id="btn-submit">
            <i class="ri-login-box-line"></i> Login
        </button>
    </form>

    <div class="auth-footer">
        Belum punya akun? <a href="/register">Daftar sekarang</a>
    </div>

    <div class="demo-box">
        <div><strong>Admin:</strong> admin@simak.budiluhur.ac.id / <code>Admin123!</code></div>
        <div><strong>User:</strong> reza@student.budiluhur.ac.id / <code>User123!</code></div>
    </div>
@endsection

@push('scripts')
<script>
    if (SimakApi.getToken()) {
        window.location.href = '/dashboard';
    }

    const form = document.getElementById('login-form');
    const alertArea = document.getElementById('alert-area');
    const btn = document.getElementById('btn-submit');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        SimakApi.clearAlert(alertArea);
        SimakApi.setButtonLoading(btn, true, 'Masuk...');

        try {
            const res = await SimakApi.request('/login', {
                method: 'POST',
                auth: false,
                redirectOn401: false,
                body: {
                    email: document.getElementById('email').value.trim(),
                    password: document.getElementById('password').value,
                },
            });

            SimakApi.setSession(res.token, res.data);
            const next = new URLSearchParams(window.location.search).get('next');
            window.location.href = next && next.startsWith('/') ? next : '/dashboard';
        } catch (err) {
            SimakApi.renderAlert(alertArea, err, 'Login gagal. Periksa kembali email dan password.');
        } finally {
            SimakApi.setButtonLoading(btn, false);
        }
    });
</script>
@endpush
