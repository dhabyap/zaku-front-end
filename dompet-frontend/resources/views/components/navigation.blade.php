<nav class="bottom-nav" id="bottom-nav">
    <a href="/dashboard" class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}" id="nav-dashboard" aria-label="Beranda" @if(request()->is('dashboard')) aria-current="page" @endif>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        <span>BERANDA</span>
    </a>
    <a href="/transactions" class="nav-item {{ request()->is('transactions*') ? 'active' : '' }}" id="nav-history" aria-label="Riwayat" @if(request()->is('transactions*')) aria-current="page" @endif>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
        <span>RIWAYAT</span>
    </a>
    <a href="/manual-input" class="nav-item chat-fab-btn {{ request()->is('manual-input') ? 'active' : '' }}" id="nav-add" aria-label="Catat transaksi" @if(request()->is('manual-input')) aria-current="page" @endif>
        <div class="chat-fab-inner">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        </div>
        <span>CATAT</span>
    </a>
    <a href="/calendar" class="nav-item {{ request()->is('calendar') ? 'active' : '' }}" id="nav-calendar" aria-label="Kalender" @if(request()->is('calendar')) aria-current="page" @endif>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        <span>KALENDER</span>
    </a>
    <a href="/chat" class="nav-item {{ request()->is('chat') ? 'active' : '' }}" id="nav-chat" aria-label="AI Chat" @if(request()->is('chat')) aria-current="page" @endif>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        <span>AI CHAT</span>
    </a>
</nav>
