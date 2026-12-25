@extends('layouts.app')

@section('content')
<div x-data="calendarPage" style="display:flex;flex-direction:column;height:100%;">
    {{-- Header --}}
    <header class="dash-header">
        <div class="dh-row">
            <div>
                <div class="dh-greet">KALENDER</div>
                <div class="dh-name" x-text="getMonthName(currentMonth) + ' ' + currentYear"></div>
            </div>
            <a href="/dashboard" class="dh-avatar" style="text-decoration:none;font-size:18px;">←</a>
        </div>
    </header>

    <div class="screen-body" style="padding-bottom:100px;">
        {{-- Navigasi Bulan --}}
        <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 16px;">
            <button @click="prevMonth()" style="background:var(--ink);color:var(--on-dark);border:none;padding:8px 14px;font-family:var(--font-mono);font-size:11px;letter-spacing:1px;cursor:pointer;box-shadow:var(--bs);">← SEBELUMNYA</button>
            <button @click="goToToday()" style="background:var(--punch);color:var(--on-dark);border:none;padding:8px 14px;font-family:var(--font-mono);font-size:11px;letter-spacing:1px;cursor:pointer;box-shadow:var(--bs);">HARI INI</button>
            <button @click="nextMonth()" style="background:var(--ink);color:var(--on-dark);border:none;padding:8px 14px;font-family:var(--font-mono);font-size:11px;letter-spacing:1px;cursor:pointer;box-shadow:var(--bs);">SELANJUTNYA →</button>
        </div>

        {{-- Loading --}}
        <template x-if="loading">
            <div style="padding:20px;">
                <div class="budget-card-skeleton" style="margin-bottom:12px;" x-repeat="5">
                    <div style="display:flex;gap:10px;align-items:center;">
                        <div style="width:40px;height:40px;border-radius:10px;background:var(--fill);"></div>
                        <div style="flex:1;">
                            <div style="width:70%;height:12px;background:var(--fill);border-radius:4px;margin-bottom:6px;"></div>
                            <div style="width:90%;height:10px;background:var(--fill);border-radius:4px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        {{-- Kalender Grid --}}
        <template x-if="!loading">
            <div style="padding:0 16px 16px;">
                {{-- Header Hari --}}
                <div class="cal-grid" style="display:grid;grid-template-columns:repeat(7,1fr);gap:2px;margin-bottom:4px;">
                    <template x-for="dayName in ['MIN','SEN','SEL','RAB','KAM','JUM','SAB']" :key="dayName">
                        <div style="text-align:center;font-family:var(--font-mono);font-size:11px;letter-spacing:1px;color:var(--muted);padding:6px 0;" x-text="dayName"></div>
                    </template>
                </div>

                {{-- Grid Tanggal --}}
                <div class="cal-grid" style="display:grid;grid-template-columns:repeat(7,1fr);gap:2px;">
                    <template x-for="(cell, idx) in generateCalendarDays()" :key="idx">
                        <button type="button" class="cal-cell"
                             :disabled="!cell.day"
                             :aria-label="cell.day ? 'Pilih tanggal ' + cell.dateKey : null"
                             :aria-pressed="cell.day ? (selectedDate === cell.dateKey).toString() : null"
                             :class="{
                                 'cal-cell-empty': !cell.day,
                                 'cal-cell-today': isToday(cell.dateKey),
                                 'cal-cell-selected': selectedDate === cell.dateKey,
                                 'cal-cell-has-tx': daySummary[cell.dateKey] && daySummary[cell.dateKey].count > 0
                             }"
                             @click="cell.day && selectDate(cell.dateKey)">

                            {{-- Angka Tanggal --}}
                            <span x-show="cell.day" x-text="cell.day"
                                  style="font-size:13px;font-weight:500;color:var(--text);"></span>

                            {{-- Dot Indicator --}}
                            <div x-show="daySummary[cell.dateKey] && daySummary[cell.dateKey].count > 0"
                                 style="display:flex;gap:3px;margin-top:3px;">
                                <div x-show="daySummary[cell.dateKey]?.income > 0"
                                     style="width:5px;height:5px;border-radius:50%;background:var(--mint);"></div>
                                <div x-show="daySummary[cell.dateKey]?.expense > 0"
                                     style="width:5px;height:5px;border-radius:50%;background:var(--punch);"></div>
                            </div>

                            {{-- Jumlah Transaksi --}}
                            <span x-show="daySummary[cell.dateKey]?.count > 0"
                                  x-text="daySummary[cell.dateKey]?.count"
                                  style="font-size:11px;color:var(--muted);margin-top:1px;"></span>
                        </button>
                    </template>
                </div>

                {{-- Legend --}}
                <div style="display:flex;gap:16px;justify-content:center;margin-top:12px;font-family:var(--font-mono);font-size:11px;color:var(--muted);">
                    <div style="display:flex;align-items:center;gap:4px;">
                        <div style="width:6px;height:6px;border-radius:50%;background:var(--mint);"></div>
                        <span>MASUK</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:4px;">
                        <div style="width:6px;height:6px;border-radius:50%;background:var(--punch);"></div>
                        <span>KELUAR</span>
                    </div>
                </div>

                {{-- Summary Bulanan --}}
                <div style="margin-top:16px;padding:12px;border:var(--border);background:var(--cream);box-shadow:var(--bs);">
                    <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:1px;color:var(--muted);margin-bottom:8px;">RINGKASAN BULAN INI</div>
                    <div style="display:flex;justify-content:space-between;">
                        <div>
                            <div style="font-family:var(--font-mono);font-size:11px;color:var(--muted);">MASUK</div>
                            <div style="font-size:16px;font-weight:700;color:var(--income);" x-text="'Rp ' + formatNumber(transactions.filter(t => t.type === 'income').reduce((s, t) => s + (Number(t.amount) || 0), 0))"></div>
                        </div>
                        <div style="text-align:right;">
                            <div style="font-family:var(--font-mono);font-size:11px;color:var(--muted);">KELUAR</div>
                            <div style="font-size:16px;font-weight:700;color:var(--expense);" x-text="'Rp ' + formatNumber(transactions.filter(t => t.type === 'expense').reduce((s, t) => s + (Number(t.amount) || 0), 0))"></div>
                        </div>
                    </div>
                    <div style="margin-top:8px;padding-top:8px;border-top:1.5px solid var(--line-soft);display:flex;justify-content:space-between;">
                        <div style="font-family:var(--font-mono);font-size:11px;color:var(--muted);">TOTAL TRANSAKSI</div>
                        <div style="font-family:var(--font-mono);font-size:12px;font-weight:700;" x-text="transactions.length + ' transaksi'"></div>
                    </div>
                </div>
            </div>
        </template>

        {{-- Detail Transaksi per Tanggal --}}
        <template x-if="selectedDate">
            <div style="padding:0 16px 16px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                    <div>
                        <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:1px;color:var(--muted);">TRANSAKSI TANGGAL</div>
                        <div style="font-size:16px;font-weight:700;color:var(--text);" x-text="formatDate(selectedDate)"></div>
                    </div>
                    <button @click="closeDetail()" style="background:var(--ink);color:var(--on-dark);border:none;padding:6px 12px;font-family:var(--font-mono);font-size:11px;cursor:pointer;">TUTUP</button>
                </div>

                {{-- Empty State --}}
                <template x-if="selectedTransactions.length === 0">
                    <div style="text-align:center;padding:24px;border:1.5px dashed var(--line-soft);">
                        <div style="font-size:32px;margin-bottom:8px;">📭</div>
                        <div style="font-family:var(--font-mono);font-size:11px;color:var(--muted);">Tidak ada transaksi di tanggal ini</div>
                    </div>
                </template>

                {{-- List Transaksi --}}
                <template x-if="selectedTransactions.length > 0">
                    <div>
                        <template x-for="tx in selectedTransactions" :key="tx.id">
                            <a :href="'/transactions/' + tx.id"
                               style="display:flex;align-items:center;gap:10px;padding:10px;border:1.5px solid var(--line-soft);margin-bottom:6px;text-decoration:none;color:var(--text);transition:border-color .15s;"
                               class="cal-tx">
                                <div style="font-size:20px;" x-text="tx.category_icon || getEmoji(tx.category_name)"></div>
                                <div style="flex:1;">
                                    <div style="font-size:13px;font-weight:700;" x-text="tx.description"></div>
                                    <div style="font-family:var(--font-mono);font-size:11px;color:var(--muted);" x-text="tx.category_name || 'LAINNYA'"></div>
                                </div>
                                <div style="text-align:right;">
                                    <div style="font-size:13px;font-weight:700;" :style="'color:' + (tx.type === 'income' ? 'var(--income)' : 'var(--expense)')"
                                         x-text="(tx.type === 'income' ? '+' : '−') + 'Rp ' + formatNumber(tx.amount)"></div>
                                </div>
                            </a>
                        </template>
                    </div>
                </template>
            </div>
        </template>
    </div>
</div>
@endsection
