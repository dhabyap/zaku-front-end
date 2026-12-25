@extends('layouts.guest')

@section('content')
<div style="height:100dvh;display:flex;flex-direction:column;background:var(--ink);">
    <div class="reg-top">
        <div class="reg-top-row">
            <a class="back-btn" href="/login" aria-label="Kembali ke login">←</a>
            <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:1px;color:var(--on-dark-muted)">ZAKU / DAFTAR</div>
        </div>
        <div class="reg-title">Buat Akun.</div>
        <div class="reg-sub">MULAI PERJALANAN FINANSIALMU</div>
    </div>
    <div class="reg-body" x-data="registerForm()">
        <form @submit.prevent="submit">
            <div class="field">
                <label for="rg-name">NAMA LENGKAP</label>
                <input id="rg-name" autocomplete="name" type="text" placeholder="Nama kamu" x-model="formData.name">
            </div>
            <div class="field">
                <label for="rg-email">EMAIL</label>
                <input id="rg-email" autocomplete="email" type="email" placeholder="kamu@email.com" x-model="formData.email">
            </div>
            <div class="field">
                <label for="rg-pw">PASSWORD</label>
                <div class="pw-row">
                    <input id="rg-pw" autocomplete="new-password" :type="showPassword ? 'text' : 'password'" placeholder="Min. 8 karakter" x-model="formData.password">
                    <button type="button" class="pw-eye" @click="showPassword = !showPassword" x-text="showPassword ? 'SEMBUNYIKAN' : 'LIHAT'"></button>
                </div>
            </div>
            <div class="field">
                <label for="rg-pw2">KONFIRMASI PASSWORD</label>
                <input id="rg-pw2" autocomplete="new-password" type="password" placeholder="Ulangi password" x-model="formData.password_confirmation">
            </div>
            <button type="submit" class="btn-main" :disabled="loading" style="margin-top:4px">
                <span x-show="!loading">BUAT AKUN →</span>
                <span x-show="loading" x-cloak>MEMPROSES...</span>
            </button>
        </form>
        <div class="auth-link" style="margin-top:18px">Sudah punya akun? <a href="/login">Masuk</a></div>
    </div>
</div>
@endsection
