@extends('layouts.app')

@section('content')
<div x-data="manualInputPage()" style="display:flex;flex-direction:column;height:100%;background:var(--paper);overflow:hidden;">

    {{-- =====================================================
         HEADER
    ====================================================== --}}
    <div class="mi-header">
        <div class="mi-header-row">
            <button class="mi-back-btn" @click="window.history.back()" aria-label="Kembali">←</button>
            <div>
                <div class="mi-title"><strong>Catat</strong> Transaksi<span style="color:var(--expense);font-style:normal">.</span></div>
                <div class="mi-sub">NOMINAL, KATEGORI, SELESAI</div>
            </div>
        </div>

        <div class="mi-type-toggle">
            <button type="button" class="mi-type-btn" :class="txType === 'expense' ? 'active-exp' : ''" :aria-pressed="(txType === 'expense').toString()" @click="setType('expense')">
                <div class="mi-tb-dot"></div><span>↓ PENGELUARAN</span>
            </button>
            <button type="button" class="mi-type-btn" :class="txType === 'income' ? 'active-inc' : ''" :aria-pressed="(txType === 'income').toString()" @click="setType('income')">
                <div class="mi-tb-dot"></div><span>↑ PEMASUKAN</span>
            </button>
        </div>
    </div>

    {{-- =====================================================
         SCROLLABLE FORM BODY
    ====================================================== --}}
    <div class="mi-body" id="mi-body">

        {{-- Amount Block --}}
        <div class="mi-amount-block">
            <div class="mi-amount-label">
                NOMINAL
                <button type="button" class="mi-amount-clear" x-show="amount > 0" x-cloak @click="amount = 0; $refs.amount.focus()">HAPUS</button>
            </div>
            <div class="mi-amount-input-row">
                <div class="mi-rp-prefix">Rp</div>
                <input class="mi-amount-input" type="text" inputmode="numeric" autocomplete="off" placeholder="0" aria-label="Nominal dalam rupiah"
                    x-ref="amount" :value="amount ? formatNumber(amount) : ''" @input="setAmount($event.target)">
            </div>
            <div class="mi-quick-amounts">
                <button class="mi-qa-chip" @click="addAmount(5000)">+5rb</button>
                <button class="mi-qa-chip" @click="addAmount(10000)">+10rb</button>
                <button class="mi-qa-chip" @click="addAmount(25000)">+25rb</button>
                <button class="mi-qa-chip" @click="addAmount(50000)">+50rb</button>
                <button class="mi-qa-chip" @click="addAmount(100000)">+100rb</button>
                <button class="mi-qa-chip" @click="addAmount(500000)">+500rb</button>
                <button class="mi-qa-chip" @click="addAmount(1000000)">+1jt</button>
            </div>
        </div>

        {{-- Category Grid --}}
        <div class="mi-cat-section">
            <div class="mi-cat-section-label">PILIH KATEGORI</div>
            <template x-if="categories.length === 0">
                <div style="font-family:var(--font-mono);font-size:11px;color:var(--muted);padding:12px 0;">Memuat kategori...</div>
            </template>
            <div class="mi-cat-grid">
                <template x-for="cat in categories" :key="cat.name">
                    <button type="button" class="mi-cat-card"
                         :class="selectedCat === cat.name ? (txType === 'income' ? 'selected inc-sel' : 'selected') : ''"
                         :aria-pressed="(selectedCat === cat.name).toString()" @click="selectedCat = cat.name">
                        <div class="mi-cat-ico" aria-hidden="true" x-text="cat.icon"></div>
                        <div class="mi-cat-name" x-text="cat.name"></div>
                    </button>
                </template>
                <button type="button" class="mi-cat-card add-new" x-show="isAdmin" x-cloak @click="openQuickAdd()">
                    <div class="mi-cat-ico" aria-hidden="true">+</div>
                    <div class="mi-cat-name">TAMBAH</div>
                </button>
            </div>
        </div>

        {{-- Note: optional, falls back to the category name --}}
        <div class="mi-field-group">
            <div class="mi-field-row">
                <label class="mi-field-label" for="mi-description">CATATAN</label>
                <input class="mi-field-input" id="mi-description" type="text" maxlength="255" placeholder="Opsional, mis. kopi susu" x-model="description">
            </div>
        </div>

        {{-- Date --}}
        <div class="mi-date-block">
            <div class="mi-date-header"><label class="mi-date-label" for="mi-date">TANGGAL</label></div>
            <div class="mi-date-row">
                <button type="button" class="mi-qa-chip" :class="{ on: dateRaw === dayOffset(0) }" @click="dateRaw = dayOffset(0)">HARI INI</button>
                <button type="button" class="mi-qa-chip" :class="{ on: dateRaw === dayOffset(-1) }" @click="dateRaw = dayOffset(-1)">KEMARIN</button>
                <input class="mi-date-native" id="mi-date" type="date" x-model="dateRaw">
            </div>
        </div>

        {{-- Submit --}}
        <div class="mi-submit-area">
            <p class="mi-missing" x-show="missing" x-text="missing" aria-live="polite"></p>
            <button class="mi-btn-submit" :class="txType === 'income' ? 'inc' : 'exp'" @click="submitForm()" :disabled="loading || !!missing">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <span x-text="loading ? 'MENYIMPAN...' : 'SIMPAN'">SIMPAN</span>
            </button>
            <button class="mi-btn-cancel" @click="window.history.back()">BATAL, KEMBALI</button>
        </div>

    </div>

    {{-- =====================================================
         SUCCESS OVERLAY
    ====================================================== --}}
    <template x-if="saved">
        <div class="mi-success-overlay">
            <div class="mi-success-icon-wrap">
                <div class="mi-success-icon-bg" x-text="savedData.icon">💰</div>
                <div class="mi-success-badge">✓</div>
            </div>
            <div class="mi-success-title" x-text="savedData.type === 'income' ? 'Cuan masuk! 🎉' : 'Tercatat! 💪'"></div>
            <div class="mi-success-sub">TRANSAKSI BERHASIL DISIMPAN</div>

            <div class="mi-success-card">
                <div class="mi-success-card-head">
                    <div class="mi-scard-ico" x-text="savedData.icon"></div>
                    <div class="mi-scard-name" x-text="savedData.description"></div>
                    <div class="mi-scard-amt" :class="savedData.type === 'income' ? 'inc' : 'exp'"
                         x-text="(savedData.type === 'income' ? '+' : '−') + 'Rp ' + formatNumber(savedData.amount)"></div>
                </div>
                <div class="mi-success-card-body">
                    <div class="mi-sc-row"><span class="mi-sc-k">NOMINAL</span><span class="mi-sc-v" x-text="(savedData.type === 'income' ? '+' : '−') + 'Rp ' + formatNumber(savedData.amount)"></span></div>
                    <div class="mi-sc-row"><span class="mi-sc-k">KATEGORI</span><span class="mi-sc-v" x-text="getCatLabel()"></span></div>
                    <div class="mi-sc-row"><span class="mi-sc-k">TANGGAL</span><span class="mi-sc-v" x-text="formatDateID(dateRaw)"></span></div>
                    <div class="mi-sc-row"><span class="mi-sc-k">TIPE</span><span class="mi-sc-v" x-text="savedData.type === 'income' ? '↑ PEMASUKAN' : '↓ PENGELUARAN'"></span></div>
                </div>
            </div>

            <div class="mi-success-actions">
                <button type="button" class="mi-btn-success-primary" @click="saved = false; resetForm();">+ CATAT LAGI</button>
                <a class="mi-btn-success-sec" href="/dashboard">KE BERANDA</a>
            </div>
        </div>
    </template>

    {{-- QUICK ADD CATEGORY MODAL --}}
    <template x-if="showQuickAdd">
        <div class="mi-success-overlay" @click.self="showQuickAdd = false">
            <div class="cat-modal" @click.stop>
                <div class="cat-modal-header">
                    <span>TAMBAH KATEGORI</span>
                    <button class="cat-modal-close" @click="showQuickAdd = false">✕</button>
                </div>
                <div class="cat-modal-body">
                    <div class="cat-form-label">ICON</div>
                    <div class="cat-icon-picker">
                        <template x-for="ico in quickAddIcons" :key="ico">
                            <button class="cat-icon-opt"
                                    :class="quickAddForm.icon === ico ? 'selected' : ''"
                                    @click="quickAddForm.icon = ico"
                                    x-text="ico"></button>
                        </template>
                    </div>
                    <div class="cat-form-label">NAMA KATEGORI</div>
                    <input class="cat-form-input" type="text" placeholder="Contoh: REJEKI" x-model="quickAddForm.name" maxlength="50" @input="quickAddForm.name = quickAddForm.name.toUpperCase()">
                    <div class="cat-form-label">TIPE</div>
                    <div class="cat-type-radio-group">
                        <button class="cat-type-radio" :class="quickAddForm.type === 'expense' ? 'selected exp' : ''" @click="quickAddForm.type = 'expense'">↓ PENGELUARAN</button>
                        <button class="cat-type-radio" :class="quickAddForm.type === 'income' ? 'selected inc' : ''" @click="quickAddForm.type = 'income'">↑ PEMASUKAN</button>
                        <button class="cat-type-radio" :class="quickAddForm.type === 'both' ? 'selected both' : ''" @click="quickAddForm.type = 'both'">↑↓ KEDUANYA</button>
                    </div>
                </div>
                <div class="cat-modal-footer">
                    <button class="mi-btn-cancel" @click="showQuickAdd = false">BATAL</button>
                    <button class="mi-btn-submit exp" @click="quickAddCategory()" :disabled="quickAddSaving || !quickAddForm.name">
                        <span x-text="quickAddSaving ? 'MENYIMPAN...' : 'TAMBAH'"></span>
                    </button>
                </div>
            </div>
        </div>
    </template>

</div>
@endsection
