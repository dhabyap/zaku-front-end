@extends('layouts.app')

@section('content')
<div x-data="budgetPage" style="display:flex;flex-direction:column;height:100%;">
    <header class="dash-header">
        <div class="dh-row">
            <div>
                <div class="dh-greet">BUDGET</div>
                <div class="dh-name">Batas belanja kamu</div>
            </div>
            <a href="/dashboard" class="dh-avatar" aria-label="Kembali ke beranda" style="text-decoration:none;font-size:18px;">←</a>
        </div>
    </header>

    <div class="screen-body" style="padding-bottom:100px;">
        {{-- Loading skeleton --}}
        <template x-if="loading && !hasLoaded">
            <div role="status" aria-live="polite" aria-label="Memuat budget">
                <div class="budget-card-skeleton" style="margin-bottom:12px;" x-repeat="3">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:36px;height:36px;border-radius:10px;background:var(--fill);"></div>
                            <div>
                                <div style="width:80px;height:12px;background:var(--fill);border-radius:4px;margin-bottom:6px;"></div>
                                <div style="width:50px;height:10px;background:var(--fill);border-radius:4px;"></div>
                            </div>
                        </div>
                        <div style="width:40px;height:14px;background:var(--fill);border-radius:4px;"></div>
                    </div>
                    <div style="height:6px;background:var(--fill);border-radius:3px;"></div>
                </div>
            </div>
        </template>

        <div class="data-state-refresh" x-show="loading && hasLoaded" role="status" aria-live="polite">Memperbarui budget…</div>
        <div class="data-state data-state-error" x-show="!loading && error" role="alert" aria-live="assertive">
            <p x-text="error"></p>
            <button type="button" @click="retryBudgets()" :disabled="loading">Coba lagi</button>
        </div>

        {{-- Empty state --}}
        <template x-if="hasLoaded && budgets.length === 0 && !error">
            <div class="bud-intro">
                <h2>Pasang batas, biar gak kebablasan</h2>
                <p>Kamu tentukan maksimal belanja untuk satu kategori. Setiap kali kamu mencatat pengeluaran, Zaku menghitung sisanya.</p>
                <div class="bud-example" aria-label="Contoh budget">
                    <div class="bud-example-tag">CONTOH</div>
                    <div class="bud-line"><strong>🍜 MAKANAN</strong><span>batas Rp 1.000.000 / bulan</span></div>
                    <div class="budget-track"><div class="budget-fill risk" style="width:80%"></div></div>
                    <div class="bud-line"><span>Terpakai Rp 800.000</span><strong>Sisa Rp 200.000</strong></div>
                </div>
                <p>Saat terpakai 80% dan 100%, Zaku memberi tahu lewat lonceng 🔔 di beranda. Bulan depan hitungannya mulai dari nol lagi.</p>
                <button type="button" class="bud-main" @click="openForm()">PASANG BATAS PERTAMA</button>
            </div>
        </template>

        {{-- Budget list --}}
        <template x-if="hasLoaded && budgets.length > 0">
            <div>
                {{-- Summary card --}}
                <div class="budget-summary-card" x-show="samePeriod">
                    <div class="budget-summary-row">
                        <div>
                            <div class="budget-summary-label">TOTAL BATAS</div>
                            <div class="budget-summary-val" x-text="'Rp ' + formatNumber(totalBudget)">Rp 0</div>
                        </div>
                        <div style="text-align:right;">
                            <div class="budget-summary-label">TOTAL TERPAKAI</div>
                            <div class="budget-summary-val" x-text="'Rp ' + formatNumber(totalSpent)">Rp 0</div>
                        </div>
                    </div>
                    <div class="budget-track" style="margin-top:12px;">
                        <div class="budget-fill" :class="summaryStatusClass" :style="'width:' + summaryPct + '%'"></div>
                    </div>
                    <div class="budget-foot">
                        <span x-text="summaryPct + '% terpakai'">0% terpakai</span>
                        <span x-text="'Sisa Rp ' + formatNumber(Math.max(0, totalBudget - totalSpent))">Sisa Rp 0</span>
                    </div>
                </div>

                {{-- Add button --}}
                <button class="btn-budget-add" @click="openForm()" style="margin-bottom:16px;">+ TAMBAH BATAS</button>

                {{-- Budget cards --}}
                <template x-for="b in budgets" :key="b.id">
                    <div class="budget-card">
                        <div class="budget-card-top">
                            <div class="budget-card-info">
                                <div class="budget-card-icon" x-text="b.category?.icon || getEmoji(b.category?.name)"></div>
                                <div>
                                    <div class="budget-card-name" x-text="b.category?.name || 'TANPA KATEGORI'"></div>
                                    <div class="budget-card-period" x-text="periodLabel(b.period)"></div>
                                </div>
                            </div>
                            <div class="budget-card-actions">
                                <button class="budget-card-btn" @click="openForm(b)" title="Ubah" :aria-label="'Ubah budget ' + (b.category?.name || '')">✎</button>
                                <button class="budget-card-btn danger" @click="confirmDelete(b)" title="Hapus" :aria-label="'Hapus budget ' + (b.category?.name || '')">✕</button>
                            </div>
                        </div>
                        <template x-if="progressMap[b.id]">
                            <div>
                                <div class="bud-line">
                                    <strong class="bud-left" x-text="leftText(progressMap[b.id])"></strong>
                                    <span class="budget-status-badge" :class="statusClass(progressMap[b.id].status)" x-text="statusLabel(progressMap[b.id].status)"></span>
                                </div>
                                <div class="budget-track" style="margin-top:8px;">
                                    <div class="budget-fill" :class="statusClass(progressMap[b.id].status)" :style="'width:' + Math.min(100, progressMap[b.id].percentage) + '%'"></div>
                                </div>
                                <div class="bud-used" x-text="'Terpakai Rp ' + formatNumber(progressMap[b.id].spent) + ' dari Rp ' + formatNumber(b.amount) + ' ' + periodWord(b.period)"></div>
                            </div>
                        </template>
                        <template x-if="!progressMap[b.id]">
                            <div class="budget-track" style="margin-top:8px;opacity:.3;">
                                <div class="budget-fill" style="width:0%"></div>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </template>

        {{-- Real spending makes a better starting point than an empty form --}}
        <div class="bud-suggest" x-show="hasLoaded && !error && suggestions.length" x-cloak>
            <h2 class="menu-title">BELANJA TERBESAR BULAN INI, BELUM ADA BATASNYA</h2>
            <template x-for="c in suggestions" :key="c.category_name">
                <button type="button" class="bud-suggest-row" @click="openForm(null, c.category_name)">
                    <span aria-hidden="true" x-text="c.category_icon || getEmoji(c.category_name)"></span>
                    <span class="bud-suggest-name"><strong x-text="c.category_name"></strong><small x-text="'Sudah Rp ' + formatNumber(c.amount)"></small></span>
                    <span class="bud-suggest-act">PASANG BATAS</span>
                </button>
            </template>
        </div>
    </div>

    {{-- Form Modal --}}
    <div class="modal-bg" id="m-budget-form" @click="bgClose($event, 'm-budget-form')">
        <div class="modal-sheet">
            <div class="modal-head">
                <div class="modal-head-title" x-text="editMode ? 'Ubah batas belanja' : 'Pasang batas belanja'"></div>
                <button type="button" class="modal-close" aria-label="Tutup" @click="closeForm()">✕</button>
            </div>

            <div class="field">
                <label for="bud-cat">BATASI KATEGORI</label>
                <select id="bud-cat" x-model="form.category" :disabled="editMode" class="field-select">
                    <option value="">Pilih kategori...</option>
                    <template x-for="cat in expenseCategories" :key="cat.id">
                        <option :value="cat.name" x-text="cat.name" :selected="cat.name === form.category"></option>
                    </template>
                </select>
            </div>

            <div class="field">
                <label for="bud-amount">MAKSIMAL (RP)</label>
                <input id="bud-amount" type="text" inputmode="numeric" autocomplete="off" placeholder="Misal 1.000.000" class="field-input" :value="form.amount ? formatNumber(form.amount) : ''" @input="setAmount($event.target)">
                <small class="bud-hint" x-show="formSpent > 0" x-text="'Bulan ini sudah terpakai Rp ' + formatNumber(formSpent)"></small>
            </div>

            <div class="field">
                <label>DIHITUNG ULANG SETIAP</label>
                <div class="period-select">
                    <button type="button" class="period-btn" :class="{ active: form.period === 'daily' }" @click="form.period = 'daily'" :disabled="editMode">HARI</button>
                    <button type="button" class="period-btn" :class="{ active: form.period === 'weekly' }" @click="form.period = 'weekly'" :disabled="editMode">MINGGU</button>
                    <button type="button" class="period-btn" :class="{ active: form.period === 'monthly' }" @click="form.period = 'monthly'" :disabled="editMode">BULAN</button>
                </div>
            </div>

            <button class="btn-budget-submit" @click="saveBudget()" :disabled="saving" x-text="saving ? 'MENYIMPAN...' : 'SIMPAN'"></button>
        </div>
    </div>

    @include('components.confirm-modal')
</div>
@endsection
