@extends('layouts.guest')

@section('content')
<div x-data="resetPasswordForm()" style="height:100dvh;display:flex;flex-direction:column;background:var(--ink);justify-content:center;padding:24px;">
    <div style="max-width:400px;width:100%;margin:0 auto;background:var(--paper);border:var(--border);box-shadow:var(--bs-xl);padding:28px 24px;">
        <div style="text-align:center;margin-bottom:20px;">
            <div style="width:64px;height:64px;background:var(--punch-2);border:var(--border);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--ink)" stroke-width="2.5">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
                </svg>
            </div>
            <div class="reg-title" style="font-size:24px;color:var(--text);margin-bottom:8px;">Password Baru</div>
            <div style="font-family:var(--font-mono);font-size:11px;color:var(--muted);line-height:1.6;">
                Buat password baru untuk akun Zaku Anda.
            </div>
        </div>

        <div x-show="!validLink" x-cloak role="alert" style="border:var(--border);background:var(--cream);padding:14px;font-size:14px;line-height:1.5;">
            Tautan ini tidak lengkap atau sudah dipakai. <a href="/forgot-password" style="color:var(--text);font-weight:700;">Minta tautan baru</a>
        </div>

        <form x-show="validLink" @submit.prevent="submit">
            <input type="email" autocomplete="username" :value="formData.email" hidden>
            <div class="field">
                <label for="rp-pw">PASSWORD BARU</label>
                <div class="pw-row">
                    <input id="rp-pw" autocomplete="new-password" :type="showPassword ? 'text' : 'password'" placeholder="Min. 8 karakter" x-model="formData.password">
                    <button type="button" class="pw-eye" @click="showPassword = !showPassword" x-text="showPassword ? 'SEMBUNYIKAN' : 'LIHAT'"></button>
                </div>
            </div>
            <div class="field">
                <label for="rp-pw2">KONFIRMASI PASSWORD</label>
                <input id="rp-pw2" autocomplete="new-password" type="password" placeholder="Ulangi password" x-model="formData.password_confirmation">
            </div>
            <button type="submit" class="btn-main" :disabled="loading">
                <span x-show="!loading">SIMPAN PASSWORD →</span>
                <span x-show="loading" x-cloak>MEMPROSES...</span>
            </button>
        </form>

        <div style="margin-top:20px;padding-top:16px;border-top:var(--border);text-align:center;">
            <div class="auth-link">
                <a href="/login">Kembali ke Halaman Login</a>
            </div>
        </div>
    </div>
</div>
@endsection
