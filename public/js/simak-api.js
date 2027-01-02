/**
 * SIMAK-Lite REST API Client
 * Mengelola sesi Bearer Token Sanctum, request async Fetch, loading state,
 * sanitasi output (anti-XSS), dan penanganan error HTTP 401/403/422/429.
 */
window.SimakApi = (() => {
    const TOKEN_KEY = 'simak_lite_token';
    const USER_KEY = 'simak_lite_user';

    function getToken() {
        return localStorage.getItem(TOKEN_KEY);
    }

    function getUser() {
        try {
            const raw = localStorage.getItem(USER_KEY);
            return raw ? JSON.parse(raw) : null;
        } catch {
            return null;
        }
    }

    function setSession(token, user) {
        if (token) localStorage.setItem(TOKEN_KEY, token);
        if (user) localStorage.setItem(USER_KEY, JSON.stringify(user));
    }

    function clearSession() {
        localStorage.removeItem(TOKEN_KEY);
        localStorage.removeItem(USER_KEY);
    }

    function isAdmin() {
        const user = getUser();
        return Boolean(user && user.role === 'admin');
    }

    function escapeHtml(value) {
        if (value === null || value === undefined) return '';
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function toast(message, type = 'success') {
        let wrap = document.getElementById('simak-toast-wrap');
        if (!wrap) {
            wrap = document.createElement('div');
            wrap.id = 'simak-toast-wrap';
            wrap.className = 'toast-wrap';
            document.body.appendChild(wrap);
        }

        const el = document.createElement('div');
        el.className = `toast-item toast-${type}`;
        const icon = type === 'error'
            ? 'ri-error-warning-fill'
            : type === 'warning'
                ? 'ri-alert-fill'
                : 'ri-checkbox-circle-fill';
        el.innerHTML = `<i class="${icon}"></i><span>${escapeHtml(message)}</span>`;
        wrap.appendChild(el);

        setTimeout(() => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(8px)';
            setTimeout(() => el.remove(), 250);
        }, 3600);
    }

    function renderAlert(container, err, fallback = 'Terjadi kesalahan saat memproses permintaan.') {
        if (!container) return;
        const status = err?.status || 0;
        const message = err?.message || fallback;
        const errors = err?.errors || null;

        let badge = '';
        if (status === 401) badge = 'HTTP 401 Unauthorized';
        else if (status === 403) badge = 'HTTP 403 Forbidden';
        else if (status === 404) badge = 'HTTP 404 Not Found';
        else if (status === 422) badge = 'HTTP 422 Validasi Gagal';
        else if (status === 429) badge = 'HTTP 429 Rate Limit';

        let listHtml = '';
        if (errors && typeof errors === 'object') {
            const items = Object.values(errors)
                .flat()
                .map((m) => `<li>${escapeHtml(m)}</li>`)
                .join('');
            if (items) listHtml = `<ul class="alert-list">${items}</ul>`;
        }

        container.innerHTML = `
            <div class="alert-box alert-error" role="alert">
                <div class="alert-head">
                    <i class="ri-error-warning-fill"></i>
                    <div>
                        ${badge ? `<span class="alert-code">${escapeHtml(badge)}</span>` : ''}
                        <div class="alert-msg">${escapeHtml(message)}</div>
                    </div>
                </div>
                ${listHtml}
            </div>
        `;
    }

    function clearAlert(container) {
        if (container) container.innerHTML = '';
    }

    function buildQuery(params = {}) {
        const qs = new URLSearchParams();
        Object.entries(params).forEach(([k, v]) => {
            if (v !== undefined && v !== null && String(v).trim() !== '') {
                qs.set(k, String(v).trim());
            }
        });
        const str = qs.toString();
        return str ? `?${str}` : '';
    }

    async function request(path, options = {}) {
        const token = getToken();
        const headers = {
            Accept: 'application/json',
            ...(options.body ? { 'Content-Type': 'application/json' } : {}),
            ...(options.headers || {}),
        };

        if (token && options.auth !== false) {
            headers.Authorization = `Bearer ${token}`;
        }

        const response = await fetch(`/api${path}`, {
            ...options,
            headers,
            body: options.body ? JSON.stringify(options.body) : undefined,
        });

        let payload = null;
        const contentType = response.headers.get('content-type') || '';
        if (contentType.includes('application/json')) {
            payload = await response.json();
        }

        if (!response.ok) {
            const error = {
                status: response.status,
                message: payload?.message || `Permintaan gagal (HTTP ${response.status}).`,
                errors: payload?.errors || null,
            };

            if (response.status === 401 && options.redirectOn401 !== false) {
                clearSession();
                const current = encodeURIComponent(window.location.pathname + window.location.search);
                window.location.href = `/login?next=${current}`;
            }

            throw error;
        }

        return payload;
    }

    function hydrateShell() {
        const user = getUser();
        const nameEl = document.getElementById('nav-user-name');
        const roleEl = document.getElementById('nav-user-role');
        const avatarEl = document.getElementById('nav-user-avatar');

        if (user) {
            if (nameEl) nameEl.textContent = user.name || user.email;
            if (roleEl) roleEl.textContent = user.role === 'admin' ? 'Administrator' : 'Mahasiswa (User)';
            if (avatarEl) {
                const initials = (user.name || 'U')
                    .split(/\s+/)
                    .slice(0, 2)
                    .map((s) => s[0]?.toUpperCase() || '')
                    .join('');
                avatarEl.textContent = initials || 'U';
            }
        }

        // Toggle elemen khusus admin
        document.querySelectorAll('[data-admin-only]').forEach((el) => {
            el.style.display = isAdmin() ? '' : 'none';
        });
    }

    async function requireAuth() {
        if (!getToken()) {
            const current = encodeURIComponent(window.location.pathname + window.location.search);
            window.location.href = `/login?next=${current}`;
            return null;
        }

        hydrateShell();

        try {
            const res = await request('/me');
            if (res?.data) {
                setSession(getToken(), res.data);
                hydrateShell();
            }
            return res?.data || getUser();
        } catch {
            return null;
        }
    }

    async function logout() {
        try {
            if (getToken()) {
                await request('/logout', { method: 'POST', redirectOn401: false });
            }
        } catch {
            // Abaikan error saat token sudah tidak valid
        } finally {
            clearSession();
            window.location.href = '/login';
        }
    }

    function renderPagination(container, meta, onChange) {
        if (!container || !meta || meta.last_page <= 1) {
            if (container) container.innerHTML = '';
            return;
        }

        const current = meta.current_page;
        const last = meta.last_page;

        container.innerHTML = `
            <div class="pagination-bar">
                <span class="pagination-info">Halaman <strong>${current}</strong> dari <strong>${last}</strong> (${meta.total} data)</span>
                <div class="pagination-btns">
                    <button type="button" class="btn-outline btn-sm" data-page="${current - 1}" ${current <= 1 ? 'disabled' : ''}>
                        <i class="ri-arrow-left-s-line"></i> Sebelumnya
                    </button>
                    <button type="button" class="btn-outline btn-sm" data-page="${current + 1}" ${current >= last ? 'disabled' : ''}>
                        Berikutnya <i class="ri-arrow-right-s-line"></i>
                    </button>
                </div>
            </div>
        `;

        container.querySelectorAll('button[data-page]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = Number(btn.getAttribute('data-page'));
                if (target >= 1 && target <= last && target !== current) {
                    onChange(target);
                }
            });
        });
    }

    function loadingRow(colspan, text = 'Memuat data dari REST API...') {
        return `
            <tr>
                <td colspan="${colspan}" class="table-state">
                    <span class="spinner"></span> ${escapeHtml(text)}
                </td>
            </tr>
        `;
    }

    function emptyRow(colspan, text = 'Data tidak ditemukan.') {
        return `<tr><td colspan="${colspan}" class="table-state text-muted">${escapeHtml(text)}</td></tr>`;
    }

    function setButtonLoading(btn, isLoading, loadingText = 'Memproses...') {
        if (!btn) return;
        if (isLoading) {
            btn.dataset.originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = `<span class="spinner spinner-light"></span> ${escapeHtml(loadingText)}`;
        } else {
            btn.disabled = false;
            if (btn.dataset.originalHtml) {
                btn.innerHTML = btn.dataset.originalHtml;
            }
        }
    }

    return {
        getToken,
        getUser,
        setSession,
        clearSession,
        isAdmin,
        escapeHtml,
        toast,
        renderAlert,
        clearAlert,
        buildQuery,
        request,
        hydrateShell,
        requireAuth,
        logout,
        renderPagination,
        loadingRow,
        emptyRow,
        setButtonLoading,
    };
})();
