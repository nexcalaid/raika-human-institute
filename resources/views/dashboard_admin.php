<?php
// Compatible with PHP & Laravel (rename to .blade.php inside resources/views/)
?>
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin — RAIKA Human Institute</title>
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

    <!-- SIDEBAR ADMIN (Section L: exact 8 items + 4 Akademi submenus) -->
    <aside class="w-full lg:w-64 shrink-0 bg-dark-navy text-on-primary flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-gold/25">
      <div class="p-5 flex flex-col gap-6">
        <a href="beranda.php" class="flex items-center gap-3">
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
          <a href="#" aria-current="page" class="flex items-center gap-3 px-3 py-2.5 rounded bg-deep-navy text-warm-gold font-label text-label-lg border-l-2 border-gold">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
            <span>Dashboard</span>
          </a>
          <a href="../admin-keuangan/RekapKeuangan.html" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">account_balance</span>
            <span>Rekap Keuangan</span>
          </a>

          <!-- Akademi + 4 Submenu Resmi -->
          <div class="flex flex-col gap-1">
            <div class="flex items-center gap-3 px-3 py-2.5 rounded text-cream font-label text-label-lg">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
              <span>Akademi</span>
            </div>
            <div class="pl-9 flex flex-col gap-1 border-l border-gold/25 ml-5">
              <a href="../admin-akademi/Kelolaakademi.php" class="py-1.5 font-body text-body-sm text-cream hover:text-warm-gold">Paket Permanen</a>
              <a href="../admin-akademi/Kelolaakademi.php#berlangganan" class="py-1.5 font-body text-body-sm text-cream hover:text-warm-gold">Paket Berlangganan</a>
              <a href="../admin-akademi/Kelolaakademi.php#pembelian" class="py-1.5 font-body text-body-sm text-cream hover:text-warm-gold">Data Pembelian</a>
              <a href="../admin-akademi/Kelolaakademi.php#langganan" class="py-1.5 font-body text-body-sm text-cream hover:text-warm-gold">Data Langganan</a>
            </div>
          </div>

          <a href="../admin-konten/KelolaKonten.html" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">forum</span>
            <span>Komunitas</span>
          </a>
          <a href="../admin-konten/KelolaKonten.html#berita" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">article</span>
            <span>Berita</span>
          </a>
          <a href="../admin-user/DataUser.html" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
            <span>Data User</span>
          </a>
          <a href="../admin-user/DataUser.html#pesan-anggota" class="flex items-center justify-between px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="flex items-center gap-3">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">inbox</span>
              <span>Pesan Anggota</span>
            </span>
            <span class="px-2 py-0.5 rounded-full bg-gold text-dark-navy font-label text-label-sm tabular-nums">4</span>
          </a>
        </nav>
      </div>

      <div class="p-5 border-t border-gold/20">
        <a href="beranda.php" class="flex items-center gap-3 px-3 py-2 rounded text-cream hover:bg-deep-navy font-label text-label-lg transition-colors">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
          <span>Logout</span>
        </a>
      </div>
    </aside>

    <!-- KONTEN UTAMA ADMIN -->
    <div class="flex-1 flex flex-col min-w-0">

      <!-- Topbar Admin -->
      <header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
        <h1 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Dashboard Overview</h1>
        <div class="flex items-center gap-4">
          <button type="button" aria-label="Notifikasi Admin" class="relative w-9 h-9 rounded-full border border-outline-variant flex items-center justify-center text-on-surface hover:bg-surface-container-low">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">notifications</span>
            <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-gold text-dark-navy font-label text-label-sm flex items-center justify-center tabular-nums">5</span>
          </button>
          <div class="flex items-center gap-2.5 pl-2 border-l border-outline-variant">
            <div class="w-9 h-9 rounded-full bg-deep-navy text-warm-gold flex items-center justify-center font-title text-title-md">AD</div>
            <div class="hidden sm:flex flex-col">
              <span class="font-label text-label-md text-on-surface">Admin RAIKA</span>
              <span class="font-body text-body-sm text-on-surface-variant">Administrator</span>
            </div>
          </div>
        </div>
      </header>

      <main class="p-6 lg:p-8 flex flex-col gap-8">

        <!-- Filter Periode (Section M) -->
        <div class="flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-wrap items-center gap-2">
            <button type="button" class="px-3 py-1.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-md hover:bg-surface-container-low">Hari ini</button>
            <button type="button" class="px-3 py-1.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-md hover:bg-surface-container-low">7 hari terakhir</button>
            <button type="button" class="px-3 py-1.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-md hover:bg-surface-container-low">30 hari terakhir</button>
            <button type="button" class="px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md">Bulan ini</button>
            <button type="button" class="px-3 py-1.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-md hover:bg-surface-container-low">Tahun ini</button>
            <button type="button" class="px-3 py-1.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-md hover:bg-surface-container-low">Rentang tanggal khusus</button>
          </div>
        </div>

        <!-- 8 KARTU STATISTIK (Section M) -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Total Pendapatan</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">Rp 148.500.000</span>
            <span class="font-body text-body-sm text-success tabular-nums">+12,4% bulan ini</span>
          </article>

          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Total Laba Bersih</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">Rp 112.340.000</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Setelah biaya &amp; operasional</span>
          </article>

          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Total Transaksi</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">482</span>
            <span class="font-body text-body-sm text-success tabular-nums">96,8% tingkat berhasil</span>
          </article>

          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Total Member</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">1.240</span>
            <span class="font-body text-body-sm text-success tabular-nums">+84 member baru</span>
          </article>

          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Total Paket Akademi</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">10 Paket</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">5 Permanen • 5 Bulanan</span>
          </article>

          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Pembelian Permanen</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">214</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">44% dari total transaksi</span>
          </article>

          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Langganan Aktif</span>
            <span class="font-headline text-headline-md text-success tabular-nums">268</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Perpanjangan otomatis</span>
          </article>

          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Langganan Kedaluwarsa</span>
            <span class="font-headline text-headline-md text-warning tabular-nums">19</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Perlu pengingat</span>
          </article>
        </section>

        <!-- GRAFIK PENDAPATAN & PERBANDINGAN PAKET (Section M) -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-8 bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between">
              <div>
                <h2 class="font-headline text-headline-sm text-on-surface">Pendapatan Bulanan &amp; Jumlah Transaksi</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Jul – Des 2026 (dalam jutaan Rupiah)</p>
              </div>
              <span class="px-2.5 py-1 rounded bg-secondary-container text-on-secondary-container font-label text-label-sm">2026</span>
            </div>
            <!-- Clean Bar Chart SVG -->
            <div class="w-full pt-2">
              <div class="grid grid-cols-6 gap-4 items-end h-48 border-b border-outline-variant pb-2">
                <div class="flex flex-col items-center gap-2 h-full justify-end">
                  <span class="font-label text-label-sm text-on-surface-variant tabular-nums">92jt</span>
                  <div class="w-full max-w-[40px] bg-primary-container rounded-t h-24"></div>
                </div>
                <div class="flex flex-col items-center gap-2 h-full justify-end">
                  <span class="font-label text-label-sm text-on-surface-variant tabular-nums">104jt</span>
                  <div class="w-full max-w-[40px] bg-primary-container rounded-t h-28"></div>
                </div>
                <div class="flex flex-col items-center gap-2 h-full justify-end">
                  <span class="font-label text-label-sm text-on-surface-variant tabular-nums">118jt</span>
                  <div class="w-full max-w-[40px] bg-primary-container rounded-t h-32"></div>
                </div>
                <div class="flex flex-col items-center gap-2 h-full justify-end">
                  <span class="font-label text-label-sm text-on-surface-variant tabular-nums">125jt</span>
                  <div class="w-full max-w-[40px] bg-primary-container rounded-t h-36"></div>
                </div>
                <div class="flex flex-col items-center gap-2 h-full justify-end">
                  <span class="font-label text-label-sm text-on-surface-variant tabular-nums">132jt</span>
                  <div class="w-full max-w-[40px] bg-primary-container rounded-t h-40"></div>
                </div>
                <div class="flex flex-col items-center gap-2 h-full justify-end">
                  <span class="font-label text-label-sm text-primary tabular-nums">148jt</span>
                  <div class="w-full max-w-[40px] bg-gold rounded-t h-44"></div>
                </div>
              </div>
              <div class="grid grid-cols-6 gap-4 text-center pt-2 font-label text-label-sm text-on-surface-variant">
                <span>Jul</span><span>Agu</span><span>Sep</span><span>Okt</span><span>Nov</span><span class="text-primary">Des</span>
              </div>
            </div>
          </div>

          <div class="lg:col-span-4 bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-4">
            <div>
              <h2 class="font-headline text-headline-sm text-on-surface">Perbandingan Paket</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Proporsi transaksi Permanen vs Bulanan</p>
            </div>
            <div class="flex flex-col gap-4">
              <div class="flex flex-col gap-1.5">
                <div class="flex justify-between font-label text-label-md tabular-nums">
                  <span>Berlangganan Bulanan</span>
                  <span>56% (268)</span>
                </div>
                <div class="w-full h-3 rounded-full bg-surface-container overflow-hidden">
                  <div class="h-full bg-primary rounded-full w-7/12"></div>
                </div>
              </div>
              <div class="flex flex-col gap-1.5">
                <div class="flex justify-between font-label text-label-md tabular-nums">
                  <span>Paket Permanen</span>
                  <span>44% (214)</span>
                </div>
                <div class="w-full h-3 rounded-full bg-surface-container overflow-hidden">
                  <div class="h-full bg-gold rounded-full w-5/12"></div>
                </div>
              </div>
            </div>
            <div class="pt-3 border-t border-outline-variant flex items-center justify-between font-body text-body-sm text-on-surface-variant tabular-nums">
              <span>Pertumbuhan Member</span>
              <span class="text-success">+18,2% YoY</span>
            </div>
          </div>
        </section>

        <!-- TRANSAKSI TERBARU, MEMBER TERBARU, AKTIVITAS TERBARU (Section M) -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-7 bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
            <div class="px-5 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-2">
              <div>
                <h2 class="font-headline text-headline-sm text-on-surface">Transaksi Midtrans Terbaru</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Status mengikuti verifikasi otomatis Midtrans (tanpa ubah manual).</p>
              </div>
              <div class="flex items-center gap-2">
                <select id="admin-tx-filter" aria-label="Filter status transaksi Midtrans" class="rounded border border-outline-variant bg-surface px-2.5 py-1 font-label text-label-sm text-on-surface">
                  <option value="semua">Semua Status</option>
                  <option value="berhasil">Berhasil</option>
                  <option value="pending">Pending</option>
                  <option value="gagal">Gagal</option>
                  <option value="expired">Expired</option>
                  <option value="dibatalkan">Dibatalkan</option>
                </select>
                <a href="../admin-keuangan/RekapKeuangan.html" class="font-label text-label-md text-secondary hover:underline">Rekap</a>
              </div>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                  <tr>
                    <th scope="col" class="px-4 py-2.5 font-label text-label-sm text-on-surface-variant">Order ID</th>
                    <th scope="col" class="px-4 py-2.5 font-label text-label-sm text-on-surface-variant">Member</th>
                    <th scope="col" class="px-4 py-2.5 font-label text-label-sm text-on-surface-variant">Paket &amp; Metode</th>
                    <th scope="col" class="px-4 py-2.5 font-label text-label-sm text-on-surface-variant text-right">Nominal</th>
                    <th scope="col" class="px-4 py-2.5 font-label text-label-sm text-on-surface-variant">Status</th>
                  </tr>
                </thead>
                <tbody id="admin-tx-tbody" class="divide-y divide-outline-variant">
                  <tr data-status="berhasil">
                    <td class="px-4 py-3 font-label text-label-sm tabular-nums">RAIKA-MID-1201</td>
                    <td class="px-4 py-3 font-body text-body-sm">Nadia Kusuma</td>
                    <td class="px-4 py-3 font-body text-body-sm text-on-surface-variant">Bulanan • VA BCA</td>
                    <td class="px-4 py-3 font-body text-body-sm tabular-nums text-right">Rp 149.000</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Berhasil</span></td>
                  </tr>
                  <tr data-status="berhasil">
                    <td class="px-4 py-3 font-label text-label-sm tabular-nums">RAIKA-MID-1198</td>
                    <td class="px-4 py-3 font-body text-body-sm">Bima Pratama</td>
                    <td class="px-4 py-3 font-body text-body-sm text-on-surface-variant">Permanen • QRIS</td>
                    <td class="px-4 py-3 font-body text-body-sm tabular-nums text-right">Rp 590.000</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Berhasil</span></td>
                  </tr>
                  <tr data-status="pending">
                    <td class="px-4 py-3 font-label text-label-sm tabular-nums">RAIKA-MID-1025</td>
                    <td class="px-4 py-3 font-body text-body-sm">Sari Wulandari</td>
                    <td class="px-4 py-3 font-body text-body-sm text-on-surface-variant">Permanen • VA Mandiri</td>
                    <td class="px-4 py-3 font-body text-body-sm tabular-nums text-right">Rp 450.000</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Pending</span></td>
                  </tr>
                  <tr data-status="expired">
                    <td class="px-4 py-3 font-label text-label-sm tabular-nums">RAIKA-MID-1011</td>
                    <td class="px-4 py-3 font-body text-body-sm">Dimas Wijaya</td>
                    <td class="px-4 py-3 font-body text-body-sm text-on-surface-variant">Bulanan • QRIS</td>
                    <td class="px-4 py-3 font-body text-body-sm tabular-nums text-right">Rp 149.000</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label text-label-sm">Expired</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="lg:col-span-5 bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-4">
            <h2 class="font-headline text-headline-sm text-on-surface">Member &amp; Aktivitas Terbaru</h2>
            <ul class="divide-y divide-outline-variant flex flex-col">
              <li class="py-3 flex items-center justify-between gap-3">
                <div>
                  <p class="font-body text-body-md text-on-surface">Raka Mahendra bergabung</p>
                  <p class="font-body text-body-sm text-on-surface-variant tabular-nums">25 Des 2026, 08:42 WIB</p>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Member Baru</span>
              </li>
              <li class="py-3 flex items-center justify-between gap-3">
                <div>
                  <p class="font-body text-body-md text-on-surface">Pesan masuk dari Nadia Kusuma</p>
                  <p class="font-body text-body-sm text-on-surface-variant">Subjek: Pertanyaan modul refleksi</p>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Open</span>
              </li>
              <li class="py-3 flex items-center justify-between gap-3">
                <div>
                  <p class="font-body text-body-md text-on-surface">Diskusi baru di Komunitas</p>
                  <p class="font-body text-body-sm text-on-surface-variant">Oleh Bima Pratama • Menunggu tinjauan</p>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface font-label text-label-sm">Moderasi</span>
              </li>
            </ul>
          </div>
        </section>

      </main>
    </div>

  </div>
  <script>
    const txFilter = document.getElementById('admin-tx-filter');
    if (txFilter) {
      txFilter.addEventListener('change', (e) => {
        const val = e.target.value;
        document.querySelectorAll('#admin-tx-tbody tr').forEach((row) => {
          row.hidden = val !== 'semua' && row.dataset.status !== val;
        });
      });
    }
  </script>


</body></html>
