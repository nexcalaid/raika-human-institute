<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Akademi Admin — RAIKA Human Institute</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'dark-navy': '#071B27',
        'deep-navy': '#102B39',
        'gold': '#B49A61',
        'warm-gold': '#D1B779',
        'cream': '#F7F4EC',
        'off-white': '#FCFBF7',
        'dark-text': '#24313A',
        'muted-gray': '#7C817F',
        'primary': '#071B27',
        'on-primary': '#FCFBF7',
        'primary-container': '#102B39',
        'on-primary-container': '#F7F4EC',
        'secondary': '#7A6334',
        'on-secondary': '#FFFFFF',
        'secondary-container': '#F5EBD6',
        'on-secondary-container': '#3F2E00',
        'background': '#FCFBF7',
        'on-background': '#24313A',
        'surface': '#FCFBF7',
        'surface-container-lowest': '#FFFFFF',
        'surface-container-low': '#F7F4EC',
        'surface-container': '#F1EDE3',
        'surface-container-high': '#EAE4D7',
        'on-surface': '#24313A',
        'on-surface-variant': '#5A656C',
        'outline': '#707573',
        'outline-variant': '#DDD6C7',
        'success': '#2D6A4F',
        'on-success': '#FFFFFF',
        'success-container': '#D8F3DC',
        'on-success-container': '#1B4332',
        'warning': '#B45309',
        'on-warning': '#FFFFFF',
        'warning-container': '#FEF3C7',
        'on-warning-container': '#78350F',
        'error': '#BA1A1A',
        'on-error': '#FFFFFF',
        'error-container': '#FFDAD6',
        'on-error-container': '#93000A',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section-sm': '48px',
        'section-lg': '72px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Playfair Display"', 'sans-serif'],
        'headline': ['"Playfair Display"', 'sans-serif'],
        'title': ['"Inter"', 'sans-serif'],
        'body': ['"Inter"', 'sans-serif'],
        'label': ['"Inter"', 'sans-serif'],
      },
      fontSize: {
        'display-lg': ['52px', { lineHeight: '60px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'display-md': ['40px', { lineHeight: '48px', letterSpacing: '-0.25px', fontWeight: '600' }],
        'display-md-mobile': ['28px', { lineHeight: '34px', letterSpacing: '0px', fontWeight: '600' }],
        'headline-lg': ['34px', { lineHeight: '42px', letterSpacing: '-0.2px', fontWeight: '600' }],
        'headline-lg-mobile': ['26px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '600' }],
        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '600' }],
        'headline-sm': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
        'title-lg': ['18px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['13px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '500' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
        'label-sm': ['12px', { lineHeight: '14px', letterSpacing: '0.4px', fontWeight: '600' }],
      },
      transitionDuration: {
        'state-change': '150ms',
        'surface-enter': '250ms',
        'surface-exit': '180ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
        'surface-exit': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
    [hidden] { display: none !important; }
  </style>
</head>
<body class="bg-surface text-on-surface font-body antialiased">
  <div class="min-h-[1024px] flex flex-col lg:flex-row" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- SIDEBAR ADMIN -->
    <aside class="w-full lg:w-64 shrink-0 bg-dark-navy text-on-primary flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-gold/25">
      <div class="p-5 flex flex-col gap-6">
        <a href="{{ route('beranda') }}" class="flex items-center gap-3">
          <svg class="w-8 h-8 text-gold shrink-0" viewBox="0 0 40 40" fill="none" aria-hidden="true">
            <path d="M20 4C17.5 11 16 17 20 26C24 17 22.5 11 20 4Z" fill="currentColor"></path>
            <path d="M20 26C13.5 21 9 14.5 9.5 8.5C14 11.5 17.5 17 20 26Z" fill="currentColor" opacity="0.8"></path>
            <path d="M20 26C26.5 21 31 14.5 30.5 8.5C26 11.5 22.5 17 20 26Z" fill="currentColor" opacity="0.8"></path>
          </svg>
          <div>
            <span class="font-headline text-title-md text-off-white block leading-tight">RAIKA</span>
            <span class="font-label text-label-sm text-warm-gold">Admin Console</span>
          </div>
        </a>

        <nav aria-label="Menu Admin" class="flex flex-col gap-1">
          <a href="{{ route('dashboard.admin') }}" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
            <span>Dashboard</span>
          </a>
          <a href="{{ url('/rekap-keuangan') }}" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">account_balance</span>
            <span>Rekap Keuangan</span>
          </a>

          <div class="flex flex-col gap-1">
            <div class="flex items-center gap-3 px-3 py-2.5 rounded bg-deep-navy text-warm-gold font-label text-label-lg border-l-2 border-gold">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
              <span>Akademi</span>
            </div>
            <div class="pl-9 flex flex-col gap-1 border-l border-gold/25 ml-5">
              <button type="button" onclick="switchTab(&#39;permanen&#39;)" class="text-left py-1.5 font-body text-body-sm text-warm-gold hover:text-warm-gold">Paket Permanen</button>
              <button type="button" onclick="switchTab(&#39;berlangganan&#39;)" class="text-left py-1.5 font-body text-body-sm text-cream hover:text-warm-gold">Paket Berlangganan</button>
              <button type="button" onclick="switchTab(&#39;pembelian&#39;)" class="text-left py-1.5 font-body text-body-sm text-cream hover:text-warm-gold">Data Pembelian</button>
              <button type="button" onclick="switchTab(&#39;langganan&#39;)" class="text-left py-1.5 font-body text-body-sm text-cream hover:text-warm-gold">Data Langganan</button>
            </div>
          </div>

          <a href="{{ url('/komunitas-berita') }}" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">forum</span>
            <span>Komunitas</span>
          </a>
          <a href="{{ url('/komunitas-berita') }}#berita" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">article</span>
            <span>Berita</span>
          </a>
          <a href="{{ url('/data-user') }}" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
            <span>Data User</span>
          </a>
          <a href="{{ url('/data-user') }}#pesan-anggota" class="flex items-center justify-between px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="flex items-center gap-3">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">inbox</span>
              <span>Pesan Anggota</span>
            </span>
            <span class="px-2 py-0.5 rounded-full bg-gold text-dark-navy font-label text-label-sm tabular-nums">4</span>
          </a>
        </nav>
      </div>

      <div class="p-5 border-t border-gold/20">
        <a href="{{ route('beranda') }}" class="flex items-center gap-3 px-3 py-2 rounded text-cream hover:bg-deep-navy font-label text-label-lg transition-colors">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
          <span>Logout</span>
        </a>
      </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
        <h1 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Kelola Akademi</h1>
        <div class="flex items-center gap-3">
          <button type="button" onclick="document.getElementById(&#39;modal-paket&#39;).hidden = false" class="px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container transition-colors">Tambah Paket</button>
        </div>
      </header>

      <main class="p-6 lg:p-8 flex flex-col gap-6">
        <!-- Tab Navigasi Akademi (4 Submenu) -->
        <div class="flex flex-wrap items-center gap-2 border-b border-outline-variant pb-3" role="tablist">
          <button type="button" role="tab" onclick="switchTab(&#39;permanen&#39;)" id="tab-permanen" class="tab-btn px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md">Paket Permanen (5)</button>
          <button type="button" role="tab" onclick="switchTab(&#39;berlangganan&#39;)" id="tab-berlangganan" class="tab-btn px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-md hover:bg-surface-container-low">Paket Berlangganan (5)</button>
          <button type="button" role="tab" onclick="switchTab(&#39;pembelian&#39;)" id="tab-pembelian" class="tab-btn px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-md hover:bg-surface-container-low">Data Pembelian</button>
          <button type="button" role="tab" onclick="switchTab(&#39;langganan&#39;)" id="tab-langganan" class="tab-btn px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-md hover:bg-surface-container-low">Data Langganan</button>
        </div>

        <!-- Panel 1: Paket Permanen (5 Paket Resmi) -->
        <section id="panel-permanen" class="tab-panel bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
          <div class="px-6 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-headline text-headline-sm text-on-surface">Daftar Paket Permanen (Akses Seumur Hidup)</h2>
            <span class="font-label text-label-sm text-on-surface-variant">5 paket resmi aktif</span>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant font-label text-label-sm text-on-surface-variant">
                  <th class="px-6 py-3">Nama Paket</th>
                  <th class="px-6 py-3">Modul</th>
                  <th class="px-6 py-3">Harga</th>
                  <th class="px-6 py-3">Total Pembeli</th>
                  <th class="px-6 py-3">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant font-body text-body-md">
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Fondasi Kesadaran Diri</td>
                  <td class="px-6 py-4 tabular-nums">8 Modul</td>
                  <td class="px-6 py-4 tabular-nums">Rp 450.000</td>
                  <td class="px-6 py-4 tabular-nums">68 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Seni Afirmasi Harian</td>
                  <td class="px-6 py-4 tabular-nums">6 Modul</td>
                  <td class="px-6 py-4 tabular-nums">Rp 350.000</td>
                  <td class="px-6 py-4 tabular-nums">54 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Memetakan Arah Kehidupan</td>
                  <td class="px-6 py-4 tabular-nums">10 Modul</td>
                  <td class="px-6 py-4 tabular-nums">Rp 550.000</td>
                  <td class="px-6 py-4 tabular-nums">41 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Ketenangan di Tengah Tekanan</td>
                  <td class="px-6 py-4 tabular-nums">7 Modul</td>
                  <td class="px-6 py-4 tabular-nums">Rp 400.000</td>
                  <td class="px-6 py-4 tabular-nums">32 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Makna &amp; Kontribusi Sosial</td>
                  <td class="px-6 py-4 tabular-nums">8 Modul</td>
                  <td class="px-6 py-4 tabular-nums">Rp 475.000</td>
                  <td class="px-6 py-4 tabular-nums">19 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Panel 2: Paket Berlangganan (5 Paket Resmi) -->
        <section id="panel-berlangganan" hidden class="tab-panel bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
          <div class="px-6 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-headline text-headline-sm text-on-surface">Daftar Paket Berlangganan Bulanan</h2>
            <span class="font-label text-label-sm text-on-surface-variant">5 paket bulanan aktif</span>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant font-label text-label-sm text-on-surface-variant">
                  <th class="px-6 py-3">Nama Program</th>
                  <th class="px-6 py-3">Sesi / Bulan</th>
                  <th class="px-6 py-3">Biaya Bulanan</th>
                  <th class="px-6 py-3">Pelanggan Aktif</th>
                  <th class="px-6 py-3">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant font-body text-body-md">
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Afirmasi Ketenangan Pagi</td>
                  <td class="px-6 py-4 tabular-nums">12 Audio + 2 Live</td>
                  <td class="px-6 py-4 tabular-nums">Rp 149.000/bln</td>
                  <td class="px-6 py-4 tabular-nums">94 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Refleksi Mingguan Bersama Mentor</td>
                  <td class="px-6 py-4 tabular-nums">4 Sesi Live</td>
                  <td class="px-6 py-4 tabular-nums">Rp 229.000/bln</td>
                  <td class="px-6 py-4 tabular-nums">62 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Jurnal Kesadaran Harian</td>
                  <td class="px-6 py-4 tabular-nums">30 Panduan</td>
                  <td class="px-6 py-4 tabular-nums">Rp 99.000/bln</td>
                  <td class="px-6 py-4 tabular-nums">51 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Lingkar Pemahaman Diri</td>
                  <td class="px-6 py-4 tabular-nums">2 Diskusi Kelompok</td>
                  <td class="px-6 py-4 tabular-nums">Rp 179.000/bln</td>
                  <td class="px-6 py-4 tabular-nums">38 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Pendampingan Peta Kehidupan</td>
                  <td class="px-6 py-4 tabular-nums">2 Sesi 1-on-1</td>
                  <td class="px-6 py-4 tabular-nums">Rp 349.000/bln</td>
                  <td class="px-6 py-4 tabular-nums">23 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Panel 3: Data Pembelian -->
        <section id="panel-pembelian" hidden class="tab-panel bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
          <div class="px-6 py-4 border-b border-outline-variant">
            <h2 class="font-headline text-headline-sm text-on-surface">Data Pembelian Paket Permanen</h2>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant font-label text-label-sm text-on-surface-variant">
                  <th class="px-6 py-3">ID Transaksi</th>
                  <th class="px-6 py-3">Member</th>
                  <th class="px-6 py-3">Paket</th>
                  <th class="px-6 py-3">Tanggal</th>
                  <th class="px-6 py-3">Nominal</th>
                  <th class="px-6 py-3">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant font-body text-body-md">
                <tr>
                  <td class="px-6 py-4 font-label tabular-nums">#INV-20261042</td>
                  <td class="px-6 py-4">Nadia Kusuma</td>
                  <td class="px-6 py-4">Fondasi Kesadaran Diri</td>
                  <td class="px-6 py-4 tabular-nums">15 Okt 2026</td>
                  <td class="px-6 py-4 tabular-nums">Rp 450.000</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Berhasil</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-label tabular-nums">#INV-20261039</td>
                  <td class="px-6 py-4">Bima Santoso</td>
                  <td class="px-6 py-4">Memetakan Arah Kehidupan</td>
                  <td class="px-6 py-4 tabular-nums">14 Okt 2026</td>
                  <td class="px-6 py-4 tabular-nums">Rp 550.000</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Menunggu</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Panel 4: Data Langganan -->
        <section id="panel-langganan" hidden class="tab-panel bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
          <div class="px-6 py-4 border-b border-outline-variant">
            <h2 class="font-headline text-headline-sm text-on-surface">Data Langganan Member</h2>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant font-label text-label-sm text-on-surface-variant">
                  <th class="px-6 py-3">Member</th>
                  <th class="px-6 py-3">Program Langganan</th>
                  <th class="px-6 py-3">Perpanjangan Berikutnya</th>
                  <th class="px-6 py-3">Biaya</th>
                  <th class="px-6 py-3">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant font-body text-body-md">
                <tr>
                  <td class="px-6 py-4">Nadia Kusuma</td>
                  <td class="px-6 py-4">Afirmasi Ketenangan Pagi</td>
                  <td class="px-6 py-4 tabular-nums">25 Nov 2026</td>
                  <td class="px-6 py-4 tabular-nums">Rp 149.000</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4">Sari Wulandari</td>
                  <td class="px-6 py-4">Refleksi Mingguan Bersama Mentor</td>
                  <td class="px-6 py-4 tabular-nums">02 Nov 2026</td>
                  <td class="px-6 py-4 tabular-nums">Rp 229.000</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </main>
    </div>
  </div>

  <!-- Modal Tambah Paket (Simulasi) -->
  <div id="modal-paket" hidden class="fixed inset-0 z-50 bg-dark-navy/60 flex items-center justify-center p-4">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-md max-w-lg w-full p-6 flex flex-col gap-4">
      <div class="flex items-center justify-between border-b border-outline-variant pb-3">
        <h2 class="font-headline text-headline-sm text-on-surface">Tambah / Perbarui Paket (Simulasi)</h2>
        <button type="button" onclick="document.getElementById(&#39;modal-paket&#39;).hidden = true" class="text-on-surface-variant hover:text-on-surface">Tutup</button>
      </div>
      <form onsubmit="event.preventDefault(); document.getElementById(&#39;modal-paket&#39;).hidden = true;" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
          <label for="nama-paket" class="font-label text-label-md text-on-surface">Nama Paket</label>
          <input id="nama-paket" type="text" required placeholder="Contoh: Fondasi Kesadaran Diri" class="rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div class="flex flex-col gap-1">
            <label for="jenis-paket" class="font-label text-label-md text-on-surface">Jenis</label>
            <select id="jenis-paket" class="rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
              <option>Paket Permanen</option>
              <option>Paket Berlangganan</option>
            </select>
          </div>
          <div class="flex flex-col gap-1">
            <label for="harga-paket" class="font-label text-label-md text-on-surface">Harga (Rp)</label>
            <input id="harga-paket" type="number" required placeholder="450000" class="rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md tabular-nums">
          </div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="document.getElementById(&#39;modal-paket&#39;).hidden = true" class="px-4 py-2 rounded border border-outline-variant font-label text-label-md">Batal</button>
          <button type="submit" class="px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md">Simpan Paket</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function switchTab(name) {
      if (!document.getElementById('panel-' + name)) return;
      document.querySelectorAll('.tab-panel').forEach(function(p) { p.hidden = true; });
      document.getElementById('panel-' + name).hidden = false;

      document.querySelectorAll('.tab-btn').forEach(function(b) {
        b.className = 'tab-btn px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-md hover:bg-surface-container-low';
      });
      document.getElementById('tab-' + name).className = 'tab-btn px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md';
    }
    function syncAkademiHash() {
      const h = window.location.hash.replace('#', '');
      if (['permanen', 'berlangganan', 'pembelian', 'langganan'].includes(h)) switchTab(h);
    }
    window.addEventListener('hashchange', syncAkademiHash);
    syncAkademiHash();
  </script>


</body></html>
