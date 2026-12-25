<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ZAKU — Catat Duit, Gak Ribet</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('zaku-favicon.svg') }}">
<meta name="description" content="ZAKU — Catat keuanganmu dengan chat. Tulis seperti chat, nominal dan kategorinya langsung terisi. Gratis.">
<meta name="keywords" content="catat keuangan, finance tracker, AI finance, pengeluaran, pemasukan, aplikasi keuangan, zaku">
<meta name="author" content="ZAKU">
<meta name="robots" content="index, follow">

<!-- Open Graph -->
<meta property="og:title" content="ZAKU — Catat Duit, Gak Ribet">
<meta property="og:description" content="Catat keuanganmu dengan chat. Tanpa form ribet. AI langsung paham dan analisis.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://zaku.abysoft.my.id">
<meta property="og:image" content="https://zaku.abysoft.my.id/og-image.png">
<meta property="og:site_name" content="ZAKU">
<meta property="og:locale" content="id_ID">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="ZAKU — Catat Duit, Gak Ribet">
<meta name="twitter:description" content="Catat keuanganmu dengan chat. Tanpa form ribet. AI langsung paham dan analisis.">
<meta name="twitter:image" content="https://zaku.abysoft.my.id/og-image.png">

<!-- Canonical -->
<link rel="canonical" href="https://zaku.abysoft.my.id">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Mono:wght@400;500&family=Fraunces:ital,opsz,wght@1,9..144,300;1,9..144,700&display=swap" rel="stylesheet">

<!-- Schema.org JSON-LD for SEO -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "ZAKU",
  "applicationCategory": "FinanceApplication",
  "operatingSystem": "Web",
  "url": "https://zaku.abysoft.my.id",
  "description": "ZAKU — Catat keuanganmu dengan chat. Tulis seperti chat, nominal dan kategorinya langsung terisi. Gratis.",
  "offers": {"@type": "Offer", "price": "0", "priceCurrency": "IDR"},
  "inLanguage": "id-ID"
}
</script>

<link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
<script src="{{ asset('js/landing.js') }}?v={{ filemtime(public_path('js/landing.js')) }}"></script>
</head>
<body>

<!-- NAV -->
<nav class="nav">
  <a href="{{ url('/') }}" class="nav-logo">
    <div class="nav-logo-box">Z</div>
    <div class="nav-logo-text">ZAKU</div>
  </a>
  <ul class="nav-links" id="nav-links">
    <li><a href="#how">CARA KERJA</a></li>
    <li><a href="#features">FITUR</a></li>
    <li><a href="#pricing">HARGA</a></li>
    <li><a href="#faq">FAQ</a></li>
  </ul>
  <div class="nav-right">
    <a href="{{ url('/login') }}" class="nav-login">MASUK</a>
    <a href="{{ url('/register') }}" class="nav-cta">DAFTAR</a>
    <button type="button" class="nav-toggle" aria-label="Buka menu" aria-expanded="false" aria-controls="nav-links">☰</button>
  </div>
</nav>

<!-- ================================================================
     HERO
============================================================== -->
<section class="hero" id="top">
  <div class="hero-bg-text">ZAKU</div>

  <div class="hero-inner">
    <div class="hero-left reveal">
      <div class="hero-eyebrow">PENCATAT KEUANGAN PRIBADI</div>
      <h1 class="hero-h1">
        Catat duit,
        <span class="hero-h1-italic">ngobrol aja.</span>
      </h1>
      <p class="hero-sub">
        Tulis <strong>"makan siang 25rb"</strong>, ZAKU yang isi nominal dan kategorinya. Kamu tinggal lihat duitnya lari ke mana.
      </p>
      <div class="hero-btns">
        <a href="{{ url('/register') }}" class="btn-primary">DAFTAR GRATIS →</a>
        <a href="#how" class="btn-ghost">LIHAT CARA KERJANYA</a>
      </div>
    </div>

    <div class="hero-right">
      <div class="phone-wrap">
        <div class="phone-glow"></div>
        <div class="phone-frame">
          <div class="phone-notch"><div class="phone-notch-pill"></div></div>
          <div class="phone-screen">
            <div class="mini-header">
              <div>
                <div class="mini-name">ZAKU AI</div>
                <div class="mini-greet">Contoh percakapan</div>
              </div>
              <div class="mini-av">AI</div>
            </div>
            <div class="mini-chat">
              <div class="mc-usr">makan siang 25rb</div>
              <div class="mc-card">
                <div class="mc-top"><span>🍜 Makan siang</span><b>-Rp 25.000</b></div>
                <div class="mc-sub">MAKANAN · Hari ini · ✓ Tercatat</div>
              </div>
              <div class="mc-usr">gajian 6,5jt</div>
              <div class="mc-card inc">
                <div class="mc-top"><span>💰 Gajian</span><b>+Rp 6.500.000</b></div>
                <div class="mc-sub">GAJI · Hari ini · ✓ Tercatat</div>
              </div>
            </div>
            <div class="mini-balance">
              <div class="mini-bal-label">SELISIH BULAN INI</div>
              <div class="mini-bal-amt">Rp 6.475.000</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="hero-stats">
    <div class="hero-stat">
      <div class="hs-num">Rp 0</div>
      <div class="hs-label">SEMUA FITUR GRATIS</div>
    </div>
    <div class="hero-stat">
      <div class="hs-num">2 cara</div>
      <div class="hs-label">CHAT ATAU FORM CEPAT</div>
    </div>
    <div class="hero-stat">
      <div class="hs-num">CSV, PDF</div>
      <div class="hs-label">DATA BISA DIUNDUH</div>
    </div>
  </div>
</section>

<!-- MARQUEE -->
<div class="marquee-wrap">
  <div class="marquee-track">
    <div class="m-item">CATAT TANPA RIBET</div>
    <div class="m-item">AI YANG NGERTI KAMU</div>
    <div class="m-item">INSIGHT PENGELUARAN</div>
    <div class="m-item">BUDGET ALERT OTOMATIS</div>
    <div class="m-item">LAPORAN BULANAN</div>
    <div class="m-item">TRANSAKSI BERULANG</div>
    <div class="m-item">CATAT TANPA RIBET</div>
    <div class="m-item">AI YANG NGERTI KAMU</div>
    <div class="m-item">INSIGHT PENGELUARAN</div>
    <div class="m-item">BUDGET ALERT OTOMATIS</div>
    <div class="m-item">LAPORAN BULANAN</div>
    <div class="m-item">TRANSAKSI BERULANG</div>
  </div>
</div>

<!-- ================================================================
     PROBLEM
============================================================== -->
<div class="problem-bg">
  <div class="section">
    <div class="problem-grid">
      <div class="reveal">
        <div class="eyebrow">MASALAHNYA</div>
        <h2 class="prob-heading">Kenapa kamu selalu <em>gagal</em> catat keuangan?</h2>
        <p class="prob-desc">Bukan karena kamu males. Tapi karena tool yang ada sekarang terlalu ribet untuk dipakai setiap hari.</p>
      </div>
      <div class="prob-list">
        <div class="prob-item reveal">
          <div class="prob-icon">😩</div>
          <div>
            <div class="prob-title">Form panjang itu menyiksa</div>
            <div class="prob-text-desc">Buka app → pilih kategori → ketik nominal → pilih tanggal → simpan. Siapa yang mau lakuin itu tiap habis jajan 15 ribu?</div>
          </div>
        </div>
        <div class="prob-item reveal">
          <div class="prob-icon">📊</div>
          <div>
            <div class="prob-title">Spreadsheet keren, tapi gak kepake</div>
            <div class="prob-text-desc">Semangat awal bulan, minggu kedua sudah lupa. Akhir bulan bengong duit kemana perginya.</div>
          </div>
        </div>
        <div class="prob-item reveal">
          <div class="prob-icon">🤖</div>
          <div>
            <div class="prob-title">Bot chat cuma mencatat</div>
            <div class="prob-text-desc">Data masuk, tapi kamu tetap buta soal kondisi keuanganmu. Gak ada ringkasan, gak ada batas budget.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ================================================================
     HOW IT WORKS
============================================================== -->
<div class="how-bg section-full" id="how">
  <div class="section-inner">
    <div class="section" style="padding-bottom:0">
      <div class="eyebrow" style="color:rgba(255,255,255,.68)">CARA KERJA</div>
      <h2 class="how-heading">Semudah kirim pesan.</h2>
      <p class="how-sub">Tiga langkah. Gak perlu tutorial. Langsung jalan.</p>
    </div>
    <div style="padding: 0 var(--pad) var(--space);">
      <div class="steps-grid reveal">
        <div class="step-card">
          <div class="step-num">1</div>
          <div class="step-tag">INPUT</div>
          <div class="step-title">Ketik apa yang terjadi</div>
          <div class="step-desc">Pakai bahasa kamu sendiri, sesantai chat WA. Gak perlu format khusus, gak perlu singkatan aneh.</div>
          <div class="step-chat">
            <div class="sc-bubble usr">"Tadi beli makan siang 35rb di warteg"</div>
            <div class="sc-bubble usr">"Gajian bulan ini 6.5 juta udah masuk"</div>
          </div>
        </div>
        <div class="step-card">
          <div class="step-num">2</div>
          <div class="step-tag">DIPROSES</div>
          <div class="step-title">ZAKU ngerti & langsung catat</div>
          <div class="step-desc">Nominal, kategori, dan jenis transaksinya terisi otomatis. Ada yang keliru? Tinggal diedit.</div>
          <div class="step-chat">
            <div class="sc-bubble ai">✓ Dicatat: Makan siang −Rp 35.000 · MAKANAN</div>
          </div>
        </div>
        <div class="step-card">
          <div class="step-num">3</div>
          <div class="step-tag">DASHBOARD</div>
          <div class="step-title">Lihat duitnya lari ke mana</div>
          <div class="step-desc">Selisih bulan ini, pengeluaran per kategori, dan sisa budget langsung ikut berubah di beranda.</div>
          <div class="step-chat">
            <div class="sc-bubble ai">MAKANAN 42%<br>TRANSPORTASI 25%<br>TAGIHAN 18%</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ================================================================
     VS COMPARISON
============================================================== -->
<div class="vs-bg section-full">
  <div class="section-inner">
    <div class="section">
      <div class="vs-grid">
        <div class="reveal">
          <div class="eyebrow" style="color:var(--ink)">PERBANDINGAN</div>
          <h2 class="vs-heading">Beda banget sama bot chat biasa.</h2>
          <p class="vs-sub">Bot berhenti di mencatat. ZAKU <strong>merangkum, memantau budget, dan memberi peringatan</strong> sebelum kebablasan.</p>
          <div class="sc-bubble ai" style="border-color:var(--ink);background:var(--white);color:var(--ink);font-size:13px;max-width:100%">
            🔔 Budget TRANSPORTASI sudah terpakai 80%.
          </div>
          <div style="margin-top:8px;font-family:'DM Mono',monospace;font-size:11px;letter-spacing:1px;color:rgba(17,16,16,.75)">CONTOH NOTIFIKASI BUDGET</div>
          <p class="vs-note">*Bot pencatat pada umumnya. Fitur tiap bot bisa berbeda.</p>
        </div>
        <div class="vs-table reveal">
          <div class="vs-head">
            <div class="vs-hcell">FITUR</div>
            <div class="vs-hcell">ZAKU</div>
            <div class="vs-hcell">BOT*</div>
          </div>
          <div class="vs-row hl">
            <div class="vs-cell">Catat transaksi via chat</div>
            <div class="vs-cell chk">✓</div>
            <div class="vs-cell chk">✓</div>
          </div>
          <div class="vs-row">
            <div class="vs-cell">Ringkasan di beranda</div>
            <div class="vs-cell chk">✓</div>
            <div class="vs-cell crs">✗</div>
          </div>
          <div class="vs-row">
            <div class="vs-cell">Insight pengeluaran</div>
            <div class="vs-cell chk">✓</div>
            <div class="vs-cell crs">✗</div>
          </div>
          <div class="vs-row">
            <div class="vs-cell">Peringatan budget 80% dan 100%</div>
            <div class="vs-cell chk">✓</div>
            <div class="vs-cell crs">✗</div>
          </div>
          <div class="vs-row">
            <div class="vs-cell">Grafik per kategori</div>
            <div class="vs-cell chk">✓</div>
            <div class="vs-cell crs">✗</div>
          </div>
          <div class="vs-row">
            <div class="vs-cell">Laporan PDF bulanan</div>
            <div class="vs-cell chk">✓</div>
            <div class="vs-cell crs">✗</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ================================================================
     FEATURES
============================================================== -->
<div class="feat-bg section-full" id="features">
  <div class="section-inner">
    <div class="section" style="padding-bottom:0">
      <div class="eyebrow">FITUR</div>
      <h2 class="feat-heading">Lebih dari <em>sekadar catat.</em></h2>
      <p class="feat-sub">Semua yang kamu butuh untuk kontrol keuangan ada di satu tempat.</p>
    </div>
    <div style="padding: 0 var(--pad) var(--space);">
      <div class="feat-grid reveal">
        <div class="feat-card c-orange">
          <div class="feat-bg-num">01</div>
          <div class="feat-tag">CATAT</div>
          <span class="feat-ico">💬</span>
          <div class="feat-title">Catat lewat chat</div>
          <div class="feat-desc">Ketik pakai bahasa sehari-hari. "Habis makan 25rb" langsung tersimpan lengkap dengan nominal dan kategorinya.</div>
        </div>
        <div class="feat-card c-yellow">
          <div class="feat-bg-num">02</div>
          <div class="feat-tag">PANTAU</div>
          <span class="feat-ico">📊</span>
          <div class="feat-title">Beranda yang jelas</div>
          <div class="feat-desc">Pemasukan, pengeluaran, dan kategori terbesar bulan ini ada di satu layar.</div>
        </div>
        <div class="feat-card c-green">
          <div class="feat-bg-num">03</div>
          <div class="feat-tag">PAHAMI</div>
          <span class="feat-ico">🧠</span>
          <div class="feat-title">Insight pengeluaran</div>
          <div class="feat-desc">ZAKU menunjukkan kategori dan transaksi yang paling banyak makan uang kamu bulan ini.</div>
        </div>
        <div class="feat-card c-blue">
          <div class="feat-bg-num">04</div>
          <div class="feat-tag">JAGA</div>
          <span class="feat-ico">⚠️</span>
          <div class="feat-title">Budget per kategori</div>
          <div class="feat-desc">Pasang batas per kategori. ZAKU memberi tahu saat terpakai 80% dan 100%.</div>
        </div>
      </div>

      <div class="feat-grid-2">
        <div class="feat-card-2 reveal">
          <div class="feat-card-2-ico">📄</div>
          <div>
            <div class="feat-card-2-title">Laporan bulanan PDF</div>
            <div class="feat-card-2-desc">Unduh ringkasan bulanan: pemasukan, pengeluaran per kategori, dan lima pengeluaran terbesar.</div>
          </div>
        </div>
        <div class="feat-card-2 reveal">
          <div class="feat-card-2-ico">🔄</div>
          <div>
            <div class="feat-card-2-title">Transaksi berulang</div>
            <div class="feat-card-2-desc">Atur sekali untuk gaji, kos, atau langganan. ZAKU mencatatnya otomatis tiap hari, minggu, bulan, atau tahun.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ================================================================
     PRICING
============================================================== -->
<div class="price-bg section-full" id="pricing">
  <div class="section-inner">
    <div class="section">
      <div class="reveal">
        <div class="eyebrow price-eyebrow">HARGA</div>
        <h2 class="price-heading">Gratis, semua fiturnya.</h2>
        <p class="price-sub">Semua yang ada di ZAKU saat ini bisa langsung kamu pakai.</p>
      </div>
      <div class="price-one reveal">
        <div>
          <div class="p-price">Rp 0</div>
          <p class="p-desc">Tanpa kartu kredit dan tanpa masa percobaan.</p>
          <a href="{{ url('/register') }}" class="p-btn fill">DAFTAR GRATIS</a>
        </div>
        <div class="price-one-feats">
          <div class="p-feat"><span class="p-feat-dot"></span> Catat lewat chat atau form cepat</div>
          <div class="p-feat"><span class="p-feat-dot"></span> Budget per kategori dan peringatannya</div>
          <div class="p-feat"><span class="p-feat-dot"></span> Transaksi berulang otomatis</div>
          <div class="p-feat"><span class="p-feat-dot"></span> Insight dan rekap bulanan</div>
          <div class="p-feat"><span class="p-feat-dot"></span> Unduh CSV dan PDF</div>
          <div class="p-feat"><span class="p-feat-dot"></span> Bisa dipakai di HP dan laptop</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ================================================================
     FAQ SECTION
============================================================== -->
<div class="faq-bg section-full" id="faq">
  <div class="section-inner">
    <div class="section">
      <div class="reveal">
        <div class="eyebrow">FAQ</div>
        <h2 class="faq-heading">Pertanyaan yang <em>sering ditanya.</em></h2>
      </div>
      <div class="faq-grid reveal">
        <details class="faq-item">
          <summary class="faq-question">Beneran gratis?<span class="faq-icon" aria-hidden="true">▼</span></summary>
          <div class="faq-answer"><p>Ya. Semua fitur yang ada saat ini gratis, tanpa kartu kredit dan tanpa masa percobaan.</p></div>
        </details>
        <details class="faq-item">
          <summary class="faq-question">Harus selalu lewat chat?<span class="faq-icon" aria-hidden="true">▼</span></summary>
          <div class="faq-answer"><p>Enggak. Ada form cepat: isi nominal, pilih kategori, simpan.</p></div>
        </details>
        <details class="faq-item">
          <summary class="faq-question">Kalau AI salah catat gimana?<span class="faq-icon" aria-hidden="true">▼</span></summary>
          <div class="faq-answer"><p>Hasilnya langsung terlihat setelah dicatat. Kamu bisa mengubah atau menghapusnya kapan saja.</p></div>
        </details>
        <details class="faq-item">
          <summary class="faq-question">Data keuangan aman gak?<span class="faq-icon" aria-hidden="true">▼</span></summary>
          <div class="faq-answer"><p>Koneksi ke ZAKU memakai HTTPS dan password disimpan dalam bentuk hash. ZAKU tidak meminta nomor rekening, PIN, atau akses ke bank kamu.</p></div>
        </details>
        <details class="faq-item">
          <summary class="faq-question">Bisa pakai di HP & laptop bareng?<span class="faq-icon" aria-hidden="true">▼</span></summary>
          <div class="faq-answer"><p>Bisa. ZAKU jalan di browser. Login dengan akun yang sama, datanya ikut.</p></div>
        </details>
        <details class="faq-item">
          <summary class="faq-question">Datanya bisa diambil?<span class="faq-icon" aria-hidden="true">▼</span></summary>
          <div class="faq-answer"><p>Bisa. Unduh semua transaksi sebagai CSV, atau rekap bulanan sebagai PDF.</p></div>
        </details>
      </div>
    </div>
  </div>
</div>

<!-- ================================================================
     FINAL CTA
============================================================== -->
<div class="cta-bg section-full">
  <div class="section-inner">
    <div class="section">
      <div class="cta-inner reveal">
        <div>
          <h2 class="cta-heading">Mulai catat duit <em>hari ini.</em></h2>
          <p class="cta-note">Buat akun, tulis satu transaksi, langsung kelihatan hasilnya.</p>
        </div>
        <div class="cta-right">
          <a href="{{ url('/register') }}" class="btn-cta-big">DAFTAR GRATIS →</a>
          <a href="{{ url('/login') }}" class="btn-cta-login">SUDAH PUNYA AKUN? MASUK</a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ================================================================
     FOOTER
============================================================== -->
<footer class="footer">
  <div class="foot-logo">
    <div class="foot-logo-box">Z</div>
    <div class="foot-logo-text">ZAKU</div>
  </div>
  <ul class="foot-links">
    <li><a href="#features">Fitur</a></li>
    <li><a href="#pricing">Harga</a></li>
    <li><a href="#faq">FAQ</a></li>
    <li><a href="/changelogs">Yang baru</a></li>
  </ul>
  <div class="foot-copy">© {{ date('Y') }} ZAKU. Dibangun dengan ❤️ di Indonesia.</div>
</footer>

</body>
</html>
