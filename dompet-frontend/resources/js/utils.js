export function formatRupiah(value) {
    if (!value && value !== 0) return 'Rp 0';
    return 'Rp ' + Number(value).toLocaleString('id-ID');
}

export function formatDate(dateString) {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// YYYY-MM-DD in the user's own timezone. toISOString() is UTC, which is still
// yesterday in Indonesia until 07:00.
export function localDate(value = new Date()) {
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '';
    return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
}

export function parseApiError(error, fallback = 'Terjadi kesalahan. Silakan coba lagi.') {
    if (error?.response?.status === 429) {
        const data = error.response.data || {};
        const retryAfter = Number(data.retry_after || error.response.headers?.['retry-after']);
        if (data.message && data.retry_after) return data.message;
        if (Number.isFinite(retryAfter) && retryAfter > 0) {
            return `Terlalu banyak permintaan. Silakan coba lagi dalam ${retryAfter} detik.`;
        }
        return 'Terlalu banyak permintaan. Silakan coba lagi nanti.';
    }
    if (error?.response?.data?.message) {
        let msg = error.response.data.message;
        const errs = error.response.data.errors || error.response.data.data?.errors;
        if (errs) {
            const details = Object.values(errs).flat().join('\n');
            if (details) msg += '\n' + details;
        }
        return msg;
    }
    if (error?.response?.data?.detail) return error.response.data.detail;
    if (error?.message === 'Network Error') return 'Koneksi terputus. Periksa koneksi internet Anda.';
    return fallback;
}

export function handleApiError(error, fallback = 'Terjadi kesalahan. Silakan coba lagi.') {
    showToast('error', parseApiError(error, fallback));
}

export function showToast(type, message, persistent = false) {
    const el = document.getElementById('toast-el');
    if (!el) return;

    el.textContent = message;
    el.classList.add('show');
    el.onclick = () => el.classList.remove('show');

    if (el._toastTimeout) clearTimeout(el._toastTimeout);

    // Long messages stay longer; a tap closes the toast early.
    el._toastTimeout = setTimeout(() => {
        el.classList.remove('show');
    }, persistent ? 8000 : 3500);
}

async function downloadFile(path, params, type, filename) {
    const res = await window.apiClient.get(path, { params, responseType: 'blob', timeout: 60000 });
    const url = URL.createObjectURL(new Blob([res.data], { type }));
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    link.remove();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
}

export function downloadCsv(params = {}) {
    return downloadFile('/v1/export/transactions-csv', params, 'text/csv;charset=utf-8;', `zaku-transaksi-${localDate()}.csv`);
}

export function downloadRecapPdf(month, year) {
    return downloadFile('/v1/export/monthly-pdf', { month, year }, 'application/pdf', `zaku-rekap-${year}-${String(month).padStart(2, '0')}.pdf`);
}

export function greeting() {
    const h = new Date().getHours();
    if (h < 12) return 'SELAMAT PAGI ☀️';
    if (h < 15) return 'SELAMAT SIANG 🌤️';
    if (h < 18) return 'SELAMAT SORE 🌅';
    return 'SELAMAT MALAM 🌙';
}

export function confirmDialog({ title = 'Yakin?', message = '', okLabel = 'YA, LANJUTKAN', danger = false } = {}) {
    const titleEl = document.getElementById('confirm-modal-title');
    const msgEl = document.getElementById('confirm-modal-message');
    const okBtn = document.getElementById('confirm-modal-ok');

    if (!titleEl || !msgEl || !okBtn) {
        return Promise.resolve(window.confirm(`${title}\n\n${message}`));
    }

    titleEl.textContent = title;
    msgEl.textContent = message;
    okBtn.textContent = okLabel;
    okBtn.style.background = danger ? '#E53E3E' : 'var(--ink,#111010)';
    okBtn.style.borderColor = danger ? '#E53E3E' : 'var(--ink,#111010)';
    okBtn.style.color = 'var(--paper,#FFFDF7)';

    if (typeof window.__openConfirmModal === 'function') {
        window.__openConfirmModal();
    }

    return new Promise(resolve => {
        window.__confirmResolve = resolve;
    });
}

export const isDark = () => document.documentElement.getAttribute('data-theme') === 'dark';

export function setTheme(theme) {
    const dark = theme === 'dark';
    try { localStorage.setItem('zaku_theme', dark ? 'dark' : 'light'); } catch { /* ignore */ }
    if (dark) document.documentElement.setAttribute('data-theme', 'dark');
    else document.documentElement.removeAttribute('data-theme');
    showToast('success', 'Tema diubah ke ' + (dark ? 'Cyber Dark 🌙' : 'Light ☀️'));
    return dark;
}

export const toggleTheme = () => setTheme(isDark() ? 'light' : 'dark');
