@extends('layouts.app')

@section('content')
<div x-data="profilePage" style="display:flex;flex-direction:column;height:100%;">
    <div class="screen-body" style="padding-top:0;padding-bottom:90px">
        <div class="data-state-refresh" x-show="loading" x-text="hasLoaded ? 'Memperbarui profil…' : 'Memuat profil…'" role="status" aria-live="polite"></div>
        <div class="data-state data-state-error" x-show="!loading && error" role="alert" aria-live="assertive">
            <p x-text="error"></p>
            <button type="button" @click="retryProfile()" :disabled="loading">Coba lagi</button>
        </div>

        <div class="prof-hero" x-show="user">
            <div class="prof-av" x-text="(user?.name?.charAt(0) || '?').toUpperCase()"></div>
            <div class="prof-name" x-text="user?.name || 'Teman'"></div>
            <div class="prof-email" x-text="user?.email || ''"></div>
            <div class="prof-badge">MEMBER AKTIF</div>
        </div>

        <div class="stats-grid" x-show="hasLoaded">
            <div class="stat-box">
                <div class="stat-box-label">TOTAL TRANSAKSI</div>
                <div class="stat-box-val" x-text="stats.total || '0'">47</div>
            </div>
            <div class="stat-box">
                <div class="stat-box-label">BULAN INI</div>
                <div class="stat-box-val" x-text="stats.month || '0'">12</div>
            </div>
            <div class="stat-box">
                <div class="stat-box-label">TERBESAR</div>
                <div class="stat-box-val big" x-text="'Rp ' + formatNumber(stats.biggest)">Rp 7,5jt</div>
            </div>
            <div class="stat-box">
                <div class="stat-box-label">KATEGORI</div>
                <div class="stat-box-val" x-text="stats.categories || '0'">8</div>
            </div>
        </div>

        <div class="budget-box" x-show="hasLoaded">
            <div class="budget-top">
                <div>
                    <div class="budget-label">BATAS TOTAL SEBULAN</div>
                    <div class="budget-amount" x-text="'Rp ' + formatNumber(budget.limit)">Rp 6.000.000</div>
                </div>
                <div class="budget-pct" x-text="budget.pct + '%'">67%</div>
            </div>
            <div class="budget-track">
                <div class="budget-fill" :style="'width:' + budget.pct + '%'"></div>
            </div>
            <div class="budget-foot">
                <span x-text="'TERPAKAI Rp ' + formatNumber(budget.used)">TERPAKAI Rp 4.025.000</span>
                <span x-text="'SISA Rp ' + formatNumber(budget.left)">SISA Rp 1.975.000</span>
            </div>
        </div>

        <h2 class="menu-title">KEUANGAN</h2>
        <div class="menu-block">
            <button type="button" class="menu-row" @click="openModal('m-budget')">
                <div class="menu-ico" aria-hidden="true">💰</div>
                <span>Batas total sebulan</span>
                <div class="menu-arr" aria-hidden="true">→</div>
            </button>
            <a href="/budgets" class="menu-row">
                <div class="menu-ico" aria-hidden="true">🎯</div>
                <span>Batas per kategori</span>
                <div class="menu-arr" aria-hidden="true">→</div>
            </a>
            <a href="/recurring" class="menu-row">
                <div class="menu-ico" aria-hidden="true">🔁</div>
                <span>Transaksi berulang</span>
                <div class="menu-arr" aria-hidden="true">→</div>
            </a>
            <a href="/categories" class="menu-row">
                <div class="menu-ico" aria-hidden="true">🏷️</div>
                <span>Kategori</span>
                <div class="menu-arr" aria-hidden="true">→</div>
            </a>
        </div>

        <h2 class="menu-title">LAPORAN</h2>
        <div class="menu-block">
            <a href="/monthly-recap" class="menu-row">
                <div class="menu-ico" aria-hidden="true">📊</div>
                <span>Rekap bulanan</span>
                <div class="menu-arr" aria-hidden="true">→</div>
            </a>
            <a href="/insights" class="menu-row">
                <div class="menu-ico" aria-hidden="true">💡</div>
                <span>Insight</span>
                <div class="menu-arr" aria-hidden="true">→</div>
            </a>
            <button type="button" class="menu-row" @click="exportData()">
                <div class="menu-ico" aria-hidden="true">↓</div>
                <span>Export Data CSV</span>
                <div class="menu-arr" aria-hidden="true">→</div>
            </button>
        </div>

        <h2 class="menu-title">AKUN</h2>
        <div class="menu-block">
            <button type="button" class="menu-row" @click="openModal('m-edit')">
                <div class="menu-ico" aria-hidden="true">✎</div>
                <span>Edit profil</span>
                <div class="menu-arr" aria-hidden="true">→</div>
            </button>
            <a href="/settings" class="menu-row">
                <div class="menu-ico" aria-hidden="true">🔔</div>
                <span>Pengaturan dan notifikasi</span>
                <div class="menu-arr" aria-hidden="true">→</div>
            </a>
            <a href="/changelogs" class="menu-row">
                <div class="menu-ico" aria-hidden="true">📋</div>
                <span>Yang baru di Zaku</span>
                <div class="menu-arr" aria-hidden="true">→</div>
            </a>
            <button type="button" class="menu-row danger" @click="logout()">
                <div class="menu-ico" aria-hidden="true">↩</div>
                <span>Keluar</span>
                <div class="menu-arr" aria-hidden="true">→</div>
            </button>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal-bg" id="m-edit" @click="bgClose($event,'m-edit')">
        <div class="modal-sheet">
            <div class="modal-head">
                <div class="modal-head-title">// EDIT PROFIL</div>
                <button type="button" aria-label="Tutup" class="modal-close" @click="closeModal('m-edit')">✕</button>
            </div>
            <div class="field">
                <label>NAMA LENGKAP</label>
                <input type="text" x-model="editForm.name">
            </div>
            <div class="field">
                <label>EMAIL</label>
                <input type="email" x-model="editForm.email">
            </div>
            <button class="btn-main" @click="saveProfile()">SIMPAN PERUBAHAN →</button>
        </div>
    </div>

    <!-- Budget Modal -->
    <div class="modal-bg" id="m-budget" @click="bgClose($event,'m-budget')">
        <div class="modal-sheet">
            <div class="modal-head">
                <div class="modal-head-title">Batas total sebulan</div>
                <button type="button" aria-label="Tutup" class="modal-close" @click="closeModal('m-budget')">✕</button>
            </div>
            <div class="field">
                <label>MAKSIMAL BELANJA SEBULAN (RP)</label>
                <input type="number" inputmode="numeric" min="0" x-model="budgetInput">
            </div>
            <button class="btn-main" @click="saveBudget()">SIMPAN</button>
        </div>
    </div>
</div>

@endsection
