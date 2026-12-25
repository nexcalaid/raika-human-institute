<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rekap Keuangan Admin — RAIKA Human Institute</title>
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

    <!-- SIDEBAR ADMIN (8 exact items + 4 Akademi submenus) -->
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
          <a href="#" aria-current="page" class="flex items-center gap-3 px-3 py-2.5 rounded bg-deep-navy text-warm-gold font-label text-label-lg border-l-2 border-gold">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">account_balance</span>
            <span>Rekap Keuangan</span>
          </a>

          <div class="flex flex-col gap-1">
            <div class="flex items-center gap-3 px-3 py-2.5 rounded text-cream font-label text-label-lg">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
              <span>Akademi</span>
            </div>
            <div class="pl-9 flex flex-col gap-1 border-l border-gold/25 ml-5">
              <a href="{{ url('/kelola-akademi-admin') }}" class="py-1.5 font-body text-body-sm text-cream hover:text-warm-gold">Paket Permanen</a>
              <a href="{{ url('/kelola-akademi-admin') }}#berlangganan" class="py-1.5 font-body text-body-sm text-cream hover:text-warm-gold">Paket Berlangganan</a>
              <a href="{{ url('/kelola-akademi-admin') }}#pembelian" class="py-1.5 font-body text-body-sm text-cream hover:text-warm-gold">Data Pembelian</a>
              <a href="{{ url('/kelola-akademi-admin') }}#langganan" class="py-1.5 font-body text-body-sm text-cream hover:text-warm-gold">Data Langganan</a>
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
        <h1 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Rekap Keuangan</h1>
        <div class="flex items-center gap-4">
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-full bg-deep-navy text-warm-gold flex items-center justify-center font-title text-title-md">AD</div>
            <div class="hidden sm:flex flex-col">
              <span class="font-label text-label-md text-on-surface">Admin RAIKA</span>
              <span class="font-body text-body-sm text-on-surface-variant">Administrator</span>
            </div>
          </div>
        </div>
      </header>

      <main class="p-6 lg:p-8 flex flex-col gap-8">
        <!-- Filter Periode & Jenis -->
        <div class="flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-wrap items-center gap-2">
            <button type="button" class="period-btn px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md" data-period="bulan">Bulan Ini</button>
            <button type="button" class="period-btn px-3 py-1.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-md hover:bg-surface-container-low" data-period="kuartal">Kuartal Ini</button>
            <button type="button" class="period-btn px-3 py-1.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-md hover:bg-surface-container-low" data-period="tahun">Tahun 2026</button>
          </div>
          <span class="font-label text-label-sm text-on-surface-variant">Hanya transaksi Midtrans berstatus <strong>Berhasil</strong> yang dihitung sebagai pendapatan (Pending/Gagal dikecualikan) • Okt 2026</span>
        </div>

        <!-- Ringkasan KPI Keuangan -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Total Pendapatan Kotor</span>
            <span id="kpi-kotor" class="font-headline text-headline-md text-on-surface tabular-nums">Rp 148.500.000</span>
            <span class="font-body text-body-sm text-success tabular-nums">+12,4% dari bulan lalu</span>
          </article>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Pendapatan Paket Permanen</span>
            <span id="kpi-permanen" class="font-headline text-headline-md text-on-surface tabular-nums">Rp 85.600.000</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">214 transaksi selesai</span>
          </article>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Pendapatan Langganan</span>
            <span id="kpi-langganan" class="font-headline text-headline-md text-on-surface tabular-nums">Rp 62.900.000</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">268 perpanjangan aktif</span>
          </article>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Laba Bersih</span>
            <span id="kpi-bersih" class="font-headline text-headline-md text-success tabular-nums">Rp 112.340.000</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Margin 75,6%</span>
          </article>
        </section>

        <!-- Grafik Perbandingan Bulanan (SVG) -->
        <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
              <h2 class="font-headline text-headline-sm text-on-surface">Arus Kas Bulanan (2026)</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Perbandingan pemasukan kotor dan laba bersih 6 bulan terakhir.</p>
            </div>
            <div class="flex items-center gap-4 font-label text-label-sm">
              <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-primary inline-block"></span>Pemasukan</span>
              <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-gold inline-block"></span>Laba Bersih</span>
            </div>
          </div>

          <div class="w-full overflow-x-auto">
            <svg viewBox="0 0 640 200" class="w-full min-w-[480px] h-48" role="img" aria-label="Grafik arus kas bulanan">
              <line x1="40" y1="20" x2="620" y2="20" stroke="#DDD6C7" stroke-dasharray="4 4"></line>
              <line x1="40" y1="70" x2="620" y2="70" stroke="#DDD6C7" stroke-dasharray="4 4"></line>
              <line x1="40" y1="120" x2="620" y2="120" stroke="#DDD6C7" stroke-dasharray="4 4"></line>
              <line x1="40" y1="170" x2="620" y2="170" stroke="#707573"></line>

              <!-- Mei -->
              <rect x="65" y="75" width="22" height="95" rx="2" fill="#071B27"></rect>
              <rect x="91" y="95" width="22" height="75" rx="2" fill="#B49A61"></rect>
              <text x="89" y="190" text-anchor="middle" font-size="12" fill="#5A656C">Mei</text>

              <!-- Jun -->
              <rect x="160" y="65" width="22" height="105" rx="2" fill="#071B27"></rect>
              <rect x="186" y="88" width="22" height="82" rx="2" fill="#B49A61"></rect>
              <text x="184" y="190" text-anchor="middle" font-size="12" fill="#5A656C">Jun</text>

              <!-- Jul -->
              <rect x="255" y="58" width="22" height="112" rx="2" fill="#071B27"></rect>
              <rect x="281" y="80" width="22" height="90" rx="2" fill="#B49A61"></rect>
              <text x="279" y="190" text-anchor="middle" font-size="12" fill="#5A656C">Jul</text>

              <!-- Agu -->
              <rect x="350" y="50" width="22" height="120" rx="2" fill="#071B27"></rect>
              <rect x="376" y="74" width="22" height="96" rx="2" fill="#B49A61"></rect>
              <text x="374" y="190" text-anchor="middle" font-size="12" fill="#5A656C">Agu</text>

              <!-- Sep -->
              <rect x="445" y="42" width="22" height="128" rx="2" fill="#071B27"></rect>
              <rect x="471" y="66" width="22" height="104" rx="2" fill="#B49A61"></rect>
              <text x="469" y="190" text-anchor="middle" font-size="12" fill="#5A656C">Sep</text>

              <!-- Okt -->
              <rect x="540" y="28" width="22" height="142" rx="2" fill="#071B27"></rect>
              <rect x="566" y="54" width="22" height="116" rx="2" fill="#B49A61"></rect>
              <text x="564" y="190" text-anchor="middle" font-size="12" fill="#24313A" font-weight="600">Okt</text>
            </svg>
          </div>
        </section>

        <!-- Tabel Mutasi Keuangan -->
        <section class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
          <div class="px-6 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-headline text-headline-sm text-on-surface">Mutasi Pemasukan &amp; Biaya Operasional</h2>
            <select id="filter-jenis" aria-label="Filter jenis mutasi" class="rounded border border-outline-variant bg-surface px-3 py-1.5 font-label text-label-md text-on-surface">
              <option value="semua">Semua Mutasi</option>
              <option value="masuk">Pemasukan</option>
              <option value="keluar">Biaya Operasional</option>
            </select>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant font-label text-label-sm text-on-surface-variant">
                  <th class="px-6 py-3">Tanggal</th>
                  <th class="px-6 py-3">Keterangan</th>
                  <th class="px-6 py-3">Kategori</th>
                  <th class="px-6 py-3">Nominal</th>
                  <th class="px-6 py-3">Status</th>
                </tr>
              </thead>
              <tbody id="mutasi-tbody" class="divide-y divide-outline-variant font-body text-body-md">
                <tr data-jenis="masuk">
                  <td class="px-6 py-4 tabular-nums">24 Okt 2026</td>
                  <td class="px-6 py-4">Pembelian Paket Permanen — Fondasi Kesadaran Diri</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Pemasukan</span></td>
                  <td class="px-6 py-4 text-success font-label tabular-nums">+ Rp 450.000</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Terkonfirmasi</span></td>
                </tr>
                <tr data-jenis="masuk">
                  <td class="px-6 py-4 tabular-nums">24 Okt 2026</td>
                  <td class="px-6 py-4">Perpanjangan Langganan Bulanan — Afirmasi Ketenangan</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Pemasukan</span></td>
                  <td class="px-6 py-4 text-success font-label tabular-nums">+ Rp 149.000</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Terkonfirmasi</span></td>
                </tr>
                <tr data-jenis="keluar">
                  <td class="px-6 py-4 tabular-nums">22 Okt 2026</td>
                  <td class="px-6 py-4">Honorarium Mentor &amp; Produksi Audio Afirmasi</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label text-label-sm">Operasional</span></td>
                  <td class="px-6 py-4 text-error font-label tabular-nums">- Rp 12.500.000</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Selesai</span></td>
                </tr>
                <tr data-jenis="keluar">
                  <td class="px-6 py-4 tabular-nums">20 Okt 2026</td>
                  <td class="px-6 py-4">Infrastruktur Server &amp; Layanan Pembayaran</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label text-label-sm">Operasional</span></td>
                  <td class="px-6 py-4 text-error font-label tabular-nums">- Rp 4.800.000</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Selesai</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </main>
    </div>
  </div>

  <script>
    const periodData = {
      bulan: { kotor: 'Rp 148.500.000', permanen: 'Rp 85.600.000', langganan: 'Rp 62.900.000', bersih: 'Rp 112.340.000' },
      kuartal: { kotor: 'Rp 412.800.000', permanen: 'Rp 238.400.000', langganan: 'Rp 174.400.000', bersih: 'Rp 315.200.000' },
      tahun: { kotor: 'Rp 1.284.000.000', permanen: 'Rp 740.000.000', langganan: 'Rp 544.000.000', bersih: 'Rp 980.500.000' }
    };

    document.querySelectorAll('.period-btn').forEach(function(btn) {
      btn.addEventListener('click', function() {
        document.querySelectorAll('.period-btn').forEach(function(b) {
          b.className = 'period-btn px-3 py-1.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-md hover:bg-surface-container-low';
        });
        btn.className = 'period-btn px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md';
        const d = periodData[btn.dataset.period];
        document.getElementById('kpi-kotor').textContent = d.kotor;
        document.getElementById('kpi-permanen').textContent = d.permanen;
        document.getElementById('kpi-langganan').textContent = d.langganan;
        document.getElementById('kpi-bersih').textContent = d.bersih;
      });
    });

    document.getElementById('filter-jenis').addEventListener('change', function(e) {
      const val = e.target.value;
      document.querySelectorAll('#mutasi-tbody tr').forEach(function(row) {
        row.hidden = val !== 'semua' && row.dataset.jenis !== val;
      });
    });
  </script>


</body></html>
