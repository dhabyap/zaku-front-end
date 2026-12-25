@extends('layouts.app')

@section('content')
    <div x-data="dashboardHome()" style="display:flex;flex-direction:column;height:100%;">
        <header class="dash-header" x-data="{ user: window.auth.getUser() }">
            <div class="dh-row">
                <div>
                    <div class="dh-greet" x-text="window.utils.greeting()"></div>
                    <div class="dh-name" x-text="user?.name || 'Teman'"></div>
                </div>
                <div style="display:flex;align-items:center;gap:12px;">
                    <button type="button" :aria-label="showAmount ? 'Sembunyikan nominal saldo' : 'Tampilkan nominal saldo'" :aria-pressed="(!showAmount).toString()" @click="showAmount = !showAmount; localStorage.setItem('zaku_hide_amount', showAmount)" style="background:none;border:none;cursor:pointer;font-size:20px;min-width:36px;min-height:36px;padding:0;">
                        <span aria-hidden="true" x-text="showAmount ? '👁️' : '🙈'"></span>
                    </button>
                    <div class="notification-inbox" x-data="notificationInbox()">
                        <button type="button" class="notification-bell" aria-label="Notifikasi" :aria-label="unreadCount ? 'Notifikasi, ' + unreadCount + ' belum dibaca' : 'Notifikasi'" :aria-expanded="isOpen.toString()" aria-controls="notification-panel" @click="togglePanel()">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg>
                            <span class="notification-badge" x-show="unreadCount > 0" x-text="unreadCount > 99 ? '99+' : unreadCount" aria-live="polite"></span>
                        </button>
                        <template x-teleport="body">
                            <div class="notification-panel-backdrop" x-cloak x-show="isOpen" x-transition.opacity @click.self="closePanel()" @keydown.escape.window="closePanel()">
                                <section class="notification-panel" id="notification-panel" role="dialog" aria-modal="true" aria-labelledby="notification-panel-title" @click.stop @keydown.tab="trapFocus($event)">
                                    <div class="notification-panel-header">
                                        <div>
                                            <h2 id="notification-panel-title">Notifikasi</h2>
                                            <p x-text="unreadCount + ' belum dibaca'"></p>
                                        </div>
                                        <button id="notification-panel-close" type="button" class="notification-close" aria-label="Tutup notifikasi" @click="closePanel()">×</button>
                                    </div>
                                    <button type="button" class="notification-read-all" x-show="unreadCount > 0" :disabled="markingAll" @click="markAllRead()" x-text="markingAll ? 'MEMPROSES...' : 'TANDAI SEMUA DIBACA'"></button>
                                    <div class="notification-panel-body" aria-live="polite">
                                        <div class="notification-state" x-show="loading" role="status">Memuat notifikasi...</div>
                                        <div class="notification-error" x-show="!loading && error" role="alert">
                                            <p x-text="error"></p>
                                            <button type="button" @click="fetchNotifications()">Coba lagi</button>
                                        </div>
                                        <div class="notification-state" x-show="!loading && !error && items.length === 0">Belum ada notifikasi. Peringatan budget muncul di sini saat pengeluaran mencapai 80% atau 100%.</div>
                                        <template x-for="item in items" :key="item.id">
                                            <article class="notification-item" :class="{ unread: !item.is_read }">
                                                <div class="notification-item-copy">
                                                    <h3 x-text="item.title || 'Notifikasi'"></h3>
                                                    <p x-text="item.message || ''"></p>
                                                    <time x-text="formatNotificationDate(item.created_at)" :datetime="item.created_at"></time>
                                                    <a x-show="item.data?.budget_id" href="/budgets" class="notification-budget-link">Lihat budget</a>
                                                </div>
                                                <button type="button" class="notification-mark-read" x-show="!item.is_read" :disabled="markingId !== null" @click="markRead(item)" :aria-label="'Tandai ' + (item.title || 'notifikasi') + ' sudah dibaca'" x-text="markingId === item.id ? '...' : 'BACA'"></button>
                                                <span class="notification-read-label" x-show="item.is_read">DIBACA</span>
                                            </article>
                                        </template>
                                    </div>
                                </section>
                            </div>
                        </template>
                    </div>
                    <button type="button" @click="toggleTheme()" class="dh-theme-toggle" aria-label="Ganti Tema" title="Ganti Tema" style="background:var(--paper);border:2px solid var(--line);width:36px;height:36px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:16px;box-shadow:2px 2px 0 var(--ink);">
                        <span x-text="isDark ? '☀️' : '🌙'">🌙</span>
                    </button>
                    <a href="/profile" class="dh-avatar" aria-label="Buka Profil" title="Profil" x-text="user?.name?.charAt(0).toUpperCase() || '?'"></a>
                </div>
            </div>
        </header>

        <div class="screen-body dash-grid">
            <div class="balance-card">
                <div class="bc-label">SELISIH BULAN INI</div>
                <template x-if="loading.balance">
                    <div class="bc-amount" style="background:var(--fill);height:44px;width:60%;"></div>
                </template>
                <template x-if="!loading.balance">
                    <div class="bc-amount" x-text="showAmount ? 'Rp ' + formatNumber(balance) : 'Rp ••••••'">Rp 3.250.000</div>
                </template>
                <div class="bc-stats">
                    <div class="bc-stat">
                        <div class="bc-stat-label">
                            <div class="dot" style="background:#00A36B;border-color:#00A36B"></div>PEMASUKAN
                        </div>
                        <div class="bc-stat-val" x-text="showAmount ? 'Rp ' + formatNumber(income) : 'Rp ••••••'">Rp 7.500.000</div>
                    </div>
                    <div class="bc-stat">
                        <div class="bc-stat-label">
                            <div class="dot" style="background:var(--ink);border-color:var(--ink)"></div>PENGELUARAN
                        </div>
                        <div class="bc-stat-val" x-text="showAmount ? 'Rp ' + formatNumber(expense) : 'Rp ••••••'">Rp 4.250.000</div>
                    </div>
                </div>
            </div>

            {{-- First visit: one clear next step instead of several empty boxes --}}
            <template x-if="isNew">
                <div class="start-card">
                    <h2>Mulai dari satu transaksi</h2>
                    <p>Catat apa saja yang kamu beli hari ini. Ringkasan, insight, dan grafik kategori muncul setelah itu.</p>
                    <a class="start-main" href="/manual-input">CATAT PENGELUARAN</a>
                    <div class="start-alt">
                        <a href="/manual-input?type=income">CATAT PEMASUKAN</a>
                        <a href="/chat">LEWAT AI CHAT</a>
                    </div>
                </div>
            </template>

            <div class="budget-box budget-health-box" x-show="!isNew">
                {{-- Loading skeleton --}}
                <template x-if="budgetHealthLoading">
                    <div>
                        <div class="budget-top">
                            <div>
                                <div class="budget-label">BATAS BELANJA</div>
                                <div class="budget-amount" style="background:var(--fill);height:24px;width:150px;margin-top:6px;"></div>
                            </div>
                            <div class="budget-pct" style="background:var(--fill);width:64px;height:44px;"></div>
                        </div>
                        <div class="budget-track">
                            <div class="budget-fill" style="width:40%;opacity:.35;"></div>
                        </div>
                    </div>
                </template>

                {{-- Load failed: show a real error state instead of an empty state --}}
                <template x-if="!budgetHealthLoading && budgetHealthError">
                    <div class="budget-empty">
                        <div>
                            <div class="budget-label">BATAS BELANJA</div>
                            <div class="budget-health-note" x-text="budgetHealthError"></div>
                        </div>
                        <button type="button" class="btn-tiny" @click="retryBudgetHealth()">COBA LAGI</button>
                    </div>
                </template>

                {{-- Per-category budgets exist --}}
                <template x-if="!budgetHealthLoading && !budgetHealthError && budgetHealthLoaded && catBudgets.length > 0">
                    <div>
                        <div class="budget-top">
                            <div>
                                <div class="budget-label">BATAS BELANJA</div>
                                <div class="budget-amount" x-text="catBudgetStatus.text">AMAN</div>
                            </div>
                            <div class="budget-pct" x-text="catBudgetPct + '%'">80%</div>
                        </div>
                        <div class="budget-track">
                            <div class="budget-fill" :class="catBudgetStatus.cls" :style="'width:' + catBudgetPct + '%'"></div>
                        </div>
                        <div class="budget-foot">
                            <span x-text="'TERPAKAI Rp ' + formatNumber(catTotalSpent)">TERPAKAI Rp 0</span>
                            <span x-text="(catTotalRemaining < 0 ? 'LEWAT Rp ' : 'SISA Rp ') + formatNumber(Math.abs(catTotalRemaining))">SISA Rp 0</span>
                        </div>
                        <div class="budget-health-note" x-text="catBudgetInsight"></div>

                        {{-- Per-category mini bars --}}
                        <div class="cat-budget-mini-list">
                            <template x-for="cb in catTopBudgets" :key="cb.name">
                                <div class="cat-budget-mini">
                                    <div class="cat-budget-mini-top">
                                        <span class="cat-budget-mini-name">
                                            <span x-text="cb.icon || getEmoji(cb.name)"></span>
                                            <span x-text="cb.name"></span>
                                        </span>
                                        <span class="cat-budget-mini-amt" x-text="'Rp ' + formatNumber(cb.spent) + ' / Rp ' + formatNumber(cb.amount)"></span>
                                    </div>
                                    <div class="budget-track" style="height:6px;">
                                        <div class="budget-fill" :class="{ 'safe': cb.status === 'aman', 'watch': cb.status === 'waspada', 'risk': cb.status === 'boros' || cb.status === 'melebihi' }" :style="'width:' + Math.min(100, cb.pct) + '%'"></div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <a href="/budgets" class="btn-tiny budget-manage-btn">LIHAT SEMUA BATAS</a>
                    </div>
                </template>

                {{-- No budgets yet --}}
                <template x-if="!budgetHealthLoading && !budgetHealthError && budgetHealthLoaded && catBudgets.length === 0">
                    <div class="budget-empty">
                        <div>
                            <div class="budget-label">BATAS BELANJA</div>
                            <div class="budget-amount" x-text="maxCategory ? maxCategory.name + ' mau dibatasi?' : 'Mau belanja dibatasi?'"></div>
                            <div class="budget-health-note" x-text="(maxCategory ? 'Bulan ini sudah Rp ' + formatNumber(maxCategoryAmount) + '. ' : '') + 'Tentukan maksimalnya, Zaku memberi tahu saat hampir habis.'"></div>
                        </div>
                        <a :href="'/budgets' + (maxCategory ? '?category=' + encodeURIComponent(maxCategory.name) : '')" class="btn-tiny budget-setup-btn">PASANG</a>
                    </div>
                </template>
            </div>

            <div class="insight-strip" x-show="!isNew">
                <div class="insight-icon" x-text="insightType === 'warning' ? '⚠️' : '💡'">💡</div>
                <div class="insight-text">
                    <template x-if="loading.categories || budgetHealthLoading">
                        <div style="opacity:.5">Memuat insight...</div>
                    </template>
                    <template x-if="!loading.categories && !budgetHealthLoading">
                        <div>
                        <div x-text="insightText">Belum ada insight. Mulai catat transaksimu agar Zaku bisa memberikan insight.</div>
                        <template x-if="insightDetail">
                            <span x-text="insightDetail" style="display:block;margin-top:6px;font-size:12px;color:var(--muted)"></span>
                        </template>
                        </div>
                    </template>
                </div>
            </div>

            <nav class="quick-links" aria-label="Menu keuangan">
                <a href="/budgets"><span aria-hidden="true">🎯</span>Budget</a>
                <a href="/monthly-recap"><span aria-hidden="true">📊</span>Rekap</a>
                <a href="/recurring"><span aria-hidden="true">🔁</span>Berulang</a>
                <a href="/insights"><span aria-hidden="true">💡</span>Insight</a>
            </nav>

            <div class="section" x-show="!isNew">
                <div class="section-row">
                    <div class="section-title">TRANSAKSI TERAKHIR</div>
                    <a class="btn-tiny" href="/transactions">LIHAT SEMUA</a>
                </div>
                <div class="tx-list">
                    <template x-if="loading.transactions">
                        <div>
                            <x-loading-skeleton count="3" />
                        </div>
                    </template>
                    <template x-if="!loading.transactions && transactions.length === 0">
                        <div class="tx" style="justify-content:center;padding:24px;background:var(--cream);">
                            <span style="font-family:var(--font-mono);font-size:11px;color:var(--muted);">BELUM ADA
                                TRANSAKSI</span>
                        </div>
                    </template>
                    <template x-for="trx in transactions" :key="trx.id">
                        <a :href="'/transactions/' + trx.id" class="tx"
                            :class="trx.type === 'income' ? 'income' : 'expense'"
                            style="text-decoration:none;cursor:pointer;">
                            <div class="tx-cat-icon" x-text="trx.category_icon || getEmoji(trx.category_name)">📄</div>
                            <div class="tx-info">
                                <div class="tx-desc" x-text="trx.description"></div>
                                <div class="tx-meta">
                                    <span x-text="trx.category_name || 'UMUM'"></span>
                                    <span class="tx-meta-sep">·</span>
                                    <span x-text="trx.date_formatted"></span>
                                </div>
                            </div>
                            <div class="tx-amt"
                                x-text="showAmount ? (trx.type === 'expense' ? '-' : '+') + 'Rp ' + formatNumber(trx.amount) : 'Rp ••••••'"></div>
                        </a>
                    </template>
                </div>
            </div>

            <div class="section mt16 dash-cats" x-show="!isNew">
                <div class="section-row">
                    <div class="section-title">PENGELUARAN PER KATEGORI</div>
                </div>
                <div class="cat-bars">
                    <template x-if="!loading.categories && categories.length > 0">
                        <template x-for="cat in categories" :key="cat.name">
                            <div class="cat-bar" :class="cat.amount === maxCategoryAmount ? 'cat-bar-highlighted' : ''">
                                <div class="cat-bar-top">
                                    <div class="cat-bar-name"><span class="emo" x-text="cat.category_icon || cat.emoji">🍜</span> <span
                                            x-text="cat.name">MAKANAN</span></div>
                                    <div class="cat-bar-meta">
                                        <div class="cat-bar-amount" x-text="showAmount ? 'Rp ' + formatNumber(cat.amount) : 'Rp ••••••'">Rp 0</div>
                                        <div class="cat-bar-pct" x-text="cat.pct + '%'">42%</div>
                                    </div>
                                </div>
                                <div class="cat-bar-track">
                                    <div class="cat-bar-fill" :class="cat.amount === maxCategoryAmount ? 'highlighted' : ''" :style="'width:' + cat.pct + '%'"></div>
                                </div>
                            </div>
                        </template>
                    </template>
                    <template x-if="!categories || categories.length === 0">
                        <div class="cat-bar" style="justify-content:center;padding:24px;text-align:center;">
                            <span style="font-family:var(--font-mono);font-size:11px;color:var(--muted);">BELUM ADA PENGELUARAN BULAN INI</span>
                        </div>
                    </template>
                </div>
            </div>

@endsection