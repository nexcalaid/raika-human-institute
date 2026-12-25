<?php
// Compatible with PHP & Laravel (rename to .blade.php inside resources/views/)
?>
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Member — RAIKA Human Institute</title>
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

    <!-- SIDEBAR MEMBER (Section K: 10 exact menu items) -->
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
            <span class="font-label text-label-sm text-warm-gold">Portal Member</span>
          </div>
        </a>

        <nav aria-label="Menu Member" class="flex flex-col gap-1">
          <a href="#" aria-current="page" class="flex items-center gap-3 px-3 py-2.5 rounded bg-deep-navy text-warm-gold font-label text-label-lg border-l-2 border-gold">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
            <span>Dashboard Member</span>
          </a>
          <a href="../member-profil/ProfilMember.html" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
            <span>Profil Saya</span>
          </a>
          <a href="#kelas-saya" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
            <span>Kelas Saya</span>
          </a>
          <a href="#langganan-saya" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">autorenew</span>
            <span>Langganan Saya</span>
          </a>
          <a href="komunitas.php" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">forum</span>
            <span>Komunitas</span>
          </a>
          <a href="../berita/Berita.html" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">article</span>
            <span>Berita</span>
          </a>
          <a href="../member-pesan/PesanMember.html" class="flex items-center justify-between px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="flex items-center gap-3">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">mail</span>
              <span>Pesan kepada Admin</span>
            </span>
            <span class="px-2 py-0.5 rounded-full bg-gold text-dark-navy font-label text-label-sm tabular-nums">2</span>
          </a>
        </nav>
      </div>

      <div class="p-5 border-t border-gold/20">
        <a href="beranda.php" onclick="localStorage.removeItem(&#39;raika_logged_in&#39;)" class="flex items-center gap-3 px-3 py-2 rounded text-cream hover:bg-deep-navy font-label text-label-lg transition-colors">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
          <span>Logout</span>
        </a>
      </div>
    </aside>

    <!-- KONTEN UTAMA MEMBER -->
    <div class="flex-1 flex flex-col min-w-0">

      <!-- Topbar Member -->
      <header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <h1 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Dashboard Member</h1>
        </div>
        <div class="flex items-center gap-4">
          <a href="../member-pesan/PesanMember.html#notifikasi" aria-label="Notifikasi" class="relative w-9 h-9 rounded-full border border-outline-variant flex items-center justify-center text-on-surface hover:bg-surface-container-low">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">notifications</span>
            <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-gold text-dark-navy font-label text-label-sm flex items-center justify-center tabular-nums">2</span>
          </a>
          <a href="../member-profil/ProfilMember.html" class="flex items-center gap-2.5 pl-2 border-l border-outline-variant">
            <div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-title text-title-md">NK</div>
            <div class="hidden sm:flex flex-col">
              <span class="font-label text-label-md text-on-surface">Nadia Kusuma</span>
              <span class="font-body text-body-sm text-on-surface-variant">@nadiakusuma</span>
            </div>
          </a>
        </div>
      </header>

      <main class="p-6 lg:p-8 flex flex-col gap-8 max-w-6xl">

        <!-- Sapaan Member & Aksi Cepat -->
        <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col md:flex-row md:items-center justify-between gap-5">
          <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-headline-sm shrink-0">NK</div>
            <div class="flex flex-col gap-1">
              <h2 class="font-headline text-headline-sm text-on-surface">Selamat datang kembali, Nadia Kusuma</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Terakhir diakses: <strong>Fondasi Kesadaran Diri</strong> • Langganan berakhir dalam <span class="text-warning font-medium tabular-nums">6 hari</span></p>
            </div>
          </div>
          <div class="flex flex-wrap gap-2.5">
            <a href="detail_pembelajaran.php" class="px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Lanjutkan Belajar</a>
            <a href="#kelas-saya" class="px-4 py-2 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Lihat Kelas Saya</a>
            <a href="#langganan-saya" class="px-4 py-2 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Lihat Langganan Saya</a>
          </div>
        </section>

        <!-- Ringkasan Statistik Member -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface-variant">Total Kelas Dimiliki</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">2 Kelas</span>
          </article>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface-variant">Kelas Permanen</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">1 Kelas</span>
          </article>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface-variant">Langganan Aktif</span>
            <span class="font-headline text-headline-md text-success tabular-nums">1 Program</span>
          </article>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface-variant">Progress Pembelajaran</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">64%</span>
          </article>
        </section>

        <!-- KELAS SAYA (Hanya kelas milik member, dipisah Permanen & Berlangganan) -->
        <section id="kelas-saya" class="flex flex-col gap-4">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
              <h2 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Kelas Saya</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Menampilkan kelas permanen yang telah dibeli dan kelas berlangganan yang masih aktif.</p>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
            <!-- Kelas Permanen -->
            <article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full">
              <div class="flex flex-col sm:flex-row">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAnqNKPhYcBB-lOu3tD2wBmxpbnmegDnWmtSFU8uIwWdh8Tzo64CTNRwH3AUaxzfXXyq-4w1m2XaW9dYNA3_liwZV9eeCnLaAt5vHk02ZVc0z7-CdDHLKaRyWima_46NMncQdkyB0QtTrfWtUspT-J1QeySgwp8FP8YU_4j4q5UiQkD834qpJleFNKBdbJC_eB3t-rZZva9yh-GWLHDpIm_21jCxdQCM-LSeo4i70OnJGb483HyK4FjIQ" alt="Fondasi Kesadaran Diri" class="w-full sm:w-40 h-40 sm:h-auto object-cover shrink-0">
                <div class="p-5 flex flex-col gap-2 flex-1">
                  <span class="w-fit px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Paket Permanen • Aktif</span>
                  <h3 class="font-headline text-headline-sm text-on-surface">Fondasi Kesadaran Diri</h3>
                  <p class="font-body text-body-sm text-on-surface-variant tabular-nums">Dibeli: 15 Okt 2026 • Terakhir dibuka: Hari ini</p>
                  <div class="pt-2 flex flex-col gap-1">
                    <div class="flex justify-between font-label text-label-sm text-on-surface tabular-nums">
                      <span>Progress Belajar</span>
                      <span>75% (6/8 Modul)</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
                      <div class="h-full bg-gold rounded-full w-3/4"></div>
                    </div>
                  </div>
                </div>
              </div>
              <footer class="px-5 py-3 bg-surface-container-low border-t border-outline-variant flex justify-end">
                <button type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">
                  <span>Lanjutkan Belajar</span>
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">play_arrow</span>
                </button>
              </footer>
            </article>

            <!-- Kelas Berlangganan -->
            <article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full">
              <div class="flex flex-col sm:flex-row">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrCYB7z6GHoHs0aavf0NGGq0MoxIxoCEdeb1zide9Ik28HNf-liE926TdsR0uomzx-TOXYMyrko3nSObxXTITe3ip-3mCnMhval-npParu_bGGDr00WEbiaGFbH97hoqp9FUBszgG1Ri1ZzqyZgux6BuK3WJBZa4JgLusjUBPoeIUK9jgtL8AExMc_lrfNgxkhKMAl3i6A29LI2yY6FD6oX9EX3WKdKUMt6-jm6b_I8CmJfkYelJ9ZquYA" alt="Afirmasi Pagi &amp; Ketenangan" class="w-full sm:w-40 h-40 sm:h-auto object-cover shrink-0">
                <div class="p-5 flex flex-col gap-2 flex-1">
                  <span class="w-fit px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Berlangganan Bulanan • Aktif</span>
                  <h3 class="font-headline text-headline-sm text-on-surface">Afirmasi Pagi &amp; Ketenangan</h3>
                  <p class="font-body text-body-sm text-on-surface-variant tabular-nums">Masa aktif: 01 Des – 31 Des 2026</p>
                  <div class="pt-2 flex flex-col gap-1">
                    <div class="flex justify-between font-label text-label-sm text-on-surface tabular-nums">
                      <span>Progress Bulan Ini</span>
                      <span>52% (16/30 Hari)</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
                      <div class="h-full bg-success rounded-full w-1/2"></div>
                    </div>
                  </div>
                </div>
              </div>
              <footer class="px-5 py-3 bg-surface-container-low border-t border-outline-variant flex justify-end">
                <button type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">
                  <span>Lanjutkan Belajar</span>
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">play_arrow</span>
                </button>
              </footer>
            </article>
          </div>
        </section>

        <!-- LANGGANAN SAYA (Section K) -->
        <section id="langganan-saya" class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <div class="flex items-center gap-2">
              <h2 class="font-headline text-headline-sm text-on-surface">Langganan: Afirmasi Pagi &amp; Ketenangan</h2>
              <span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
              Harga: Rp 149.000/bulan • Mulai: 01 Des 2026 • Berakhir: 31 Des 2026
            </p>
          </div>
          <div class="flex items-center gap-3 shrink-0">
            <button type="button" class="px-4 py-2 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Batalkan</button>
            <button type="button" class="px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-md hover:bg-warm-gold">Perpanjang</button>
          </div>
        </section>

        <!-- RIWAYAT TRANSAKSI (Section K) -->
        <section id="riwayat-transaksi" class="flex flex-col gap-4">
          <h2 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Riwayat Transaksi</h2>
          <div data-component-id="table-standard" data-component-type="table" data-component-variant="standard" class="w-full overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded-md">
            <table class="w-full text-left border-collapse">
              <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">No. Transaksi</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">Nama Kelas</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">Jenis Paket</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">Tanggal</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">Metode</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant text-right">Total</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface-container-low/60">
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums">TRX-20261201-09</td>
                  <td class="px-4 py-3.5 font-body text-body-md">Afirmasi Pagi &amp; Ketenangan</td>
                  <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">Berlangganan Bulanan</td>
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums">01 Des 2026</td>
                  <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">Virtual Account BCA</td>
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums text-right">Rp 149.000</td>
                  <td class="px-4 py-3.5"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Berhasil</span></td>
                </tr>
                <tr class="hover:bg-surface-container-low/60">
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums">TRX-20261015-04</td>
                  <td class="px-4 py-3.5 font-body text-body-md">Fondasi Kesadaran Diri</td>
                  <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">Paket Permanen</td>
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums">15 Okt 2026</td>
                  <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">QRIS</td>
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums text-right">Rp 450.000</td>
                  <td class="px-4 py-3.5"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Berhasil</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

      </main>
    </div>

  </div>


</body></html>
