@extends('layouts.guest')

@section('content')
    <div x-data="loginForm()"
        style="height:100dvh;display:flex;flex-direction:column;background:var(--punch);justify-content:flex-end;position:relative;">
        <div style="position:absolute;inset:0;overflow:hidden;pointer-events:none;">
            <div
                style="position:absolute;inset:0;background-image:linear-gradient(var(--ink) 1px, transparent 1px),linear-gradient(90deg, var(--ink) 1px, transparent 1px);background-size:40px 40px;opacity:.08;">
            </div>
        </div>

        <div
            style="position:absolute;top:0;left:0;right:0;padding: calc(24px + env(safe-area-inset-top, 0px)) 28px 0;display:flex;flex-direction:column;gap:10px;">
            <div style="display:flex;align-items:center;gap:14px;">
                <div class="wordmark-icon">💸</div>
                <div class="wordmark-text">ZAKU</div>
            </div>
            <div
                style="font-family:var(--font-mono);font-size:12px;letter-spacing:1px;color:var(--muted);padding-left:2px;">
                TRACK · CONTROL · THRIVE</div>
        </div>

        <div
            style="font-family:var(--font-serif);font-size:96px;font-weight:300;font-style:italic;color:var(--line-soft);line-height:1;letter-spacing:-4px;position:absolute;right:20px;top:44px;pointer-events:none;">
            Rp</div>

        <div class="login-sheet">
            <div class="sheet-label">// MASUK KE AKUN</div>

            <form @submit.prevent="submit" novalidate>
                <div class="field">
                    <label for="li-email">EMAIL</label>
                    <input type="email" id="li-email" autocomplete="email" placeholder="kamu@email.com" x-model="formData.email">
                    <div class="field-error" x-show="errors.email" x-text="errors.email" x-cloak></div>
                </div>
                <div class="field">
                    <label for="li-pw">PASSWORD</label>
                    <div class="pw-row">
                        <input :type="showPassword ? 'text' : 'password'" placeholder="••••••••" id="li-pw" autocomplete="current-password" x-model="formData.password">
                        <button type="button" class="pw-eye" @click="showPassword = !showPassword" x-text="showPassword ? 'SEMBUNYIKAN' : 'LIHAT'"></button>
                    </div>
                    <div class="field-error" x-show="errors.password" x-text="errors.password" x-cloak></div>
                </div>

                <label for="remember-login" style="display:flex;align-items:center;gap:8px;margin:4px 0 16px;font-size:13px;cursor:pointer;">
                    <input id="remember-login" type="checkbox" x-model="formData.remember" style="width:16px;height:16px;accent-color:var(--ink);">
                    <span>Ingat saya <span style="opacity:.65">(tetap masuk hingga 30 hari)</span></span>
                </label>

                <button type="submit" class="btn-main" :disabled="loading">
                    <span x-show="!loading">MASUK SEKARANG →</span>
                    <span x-show="loading" x-cloak>MEMPROSES...</span>
                </button>
            </form>

            <a class="btn-main alt" href="/register">BUAT AKUN BARU</a>

            <div class="auth-link"><a href="/forgot-password">Lupa password?</a></div>
        </div>
    </div>
@endsection