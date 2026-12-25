<?php
// Compatible with PHP & Laravel (rename to .blade.php inside resources/views/)
?>
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Akademi — RAIKA Human Institute</title>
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
  <div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- NAVBAR PUBLIK (Shell parity with Beranda) -->
    <header class="sticky top-0 z-40 bg-surface-container-lowest border-b border-outline-variant">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <a href="beranda.php" class="flex items-center gap-3 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded">
          <svg class="w-9 h-9 text-gold shrink-0" viewBox="0 0 40 40" fill="none" aria-hidden="true">
            <path d="M20 4C17.5 11 16 17 20 26C24 17 22.5 11 20 4Z" fill="currentColor"></path>
            <path d="M20 26C13.5 21 9 14.5 9.5 8.5C14 11.5 17.5 17 20 26Z" fill="currentColor" opacity="0.8"></path>
            <path d="M20 26C26.5 21 31 14.5 30.5 8.5C26 11.5 22.5 17 20 26Z" fill="currentColor" opacity="0.8"></path>
            <path d="M20 27C12.5 25 6.5 20.5 5 15C10.5 16 15.5 20 20 27Z" fill="currentColor" opacity="0.55"></path>
            <path d="M20 27C27.5 25 33.5 20.5 35 15C29.5 16 24.5 20 20 27Z" fill="currentColor" opacity="0.55"></path>
            <path d="M12 31H28" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
          </svg>
          <div class="flex flex-col">
            <span class="font-headline text-title-md text-primary tracking-wide leading-tight" data-design-text-token="title-md">RAIKA</span>
            <span class="font-label text-label-sm text-on-surface-variant tracking-wider uppercase" data-design-text-token="label-sm">Human Institute</span>
          </div>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-6">
          <a href="beranda.php" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change py-1" data-design-text-token="label-lg">Beranda</a>
          <a href="akademi.php" class="font-label text-label-lg text-primary border-b-2 border-gold py-1" data-design-text-token="label-lg">Akademi</a>
          <a href="komunitas.php" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change py-1" data-design-text-token="label-lg">Komunitas</a>
          <a href="../berita/Berita.html" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change py-1" data-design-text-token="label-lg">Berita</a>
          <a href="../tentang-kami/TentangKami.html" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change py-1" data-design-text-token="label-lg">Tentang Kami</a>
        </nav>

        <div class="hidden md:flex items-center gap-3 shrink-0">
          <a href="masuk.php" class="inline-flex items-center justify-center px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
            <span data-design-text-token="label-lg">Masuk</span>
          </a>
          <a href="daftar.php" class="inline-flex items-center justify-center px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors duration-state-change">
            <span data-design-text-token="label-lg">Daftar</span>
          </a>
        </div>

        <button id="mobile-menu-btn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-outline-variant text-on-surface">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
        </button>
      </div>
    </header>

    <main class="flex-1">

      <!-- HEADER AKADEMI & FILTER (Section F.3) -->
      <section class="bg-surface-container-low border-b border-outline-variant py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
          <div class="max-w-2xl flex flex-col gap-2">
            <span class="font-label text-label-sm text-secondary uppercase tracking-wider" data-design-text-token="label-sm">Akademi RAIKA</span>
            <h1 class="font-display text-display-md-mobile lg:text-display-md text-on-surface" data-design-text-token="display-md">Sistem Paket Kelas Afirmasi</h1>
            <p class="font-body text-body-md text-on-surface-variant text-pretty" data-design-text-token="body-md">
              Pilih perjalanan pembelajaran Anda melalui dua sistem paket resmi: Paket Permanen sekali beli atau Paket Berlangganan Bulanan.
            </p>
          </div>

          <!-- Toolbar Filter Akademi -->
          <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-4 grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            <div class="md:col-span-4 relative flex items-center">
              <span class="material-symbols-outlined text-on-surface-variant text-title-md absolute left-3 pointer-events-none" aria-hidden="true">search</span>
              <input id="search-kelas" type="search" placeholder="Cari kelas afirmasi..." class="w-full pl-9 pr-3 py-2 rounded border border-outline-variant bg-surface text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
            </div>
            <div class="md:col-span-3">
              <select id="filter-paket" aria-label="Filter Jenis Paket" class="w-full px-3 py-2 rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
                <option value="all">Semua Jenis Paket (2)</option>
                <option value="permanen">Paket Permanen (5)</option>
                <option value="bulanan">Berlangganan Bulanan (5)</option>
              </select>
            </div>
            <div class="md:col-span-3">
              <select aria-label="Filter Kategori Kelas" class="w-full px-3 py-2 rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
                <option value="all">Semua Kategori</option>
                <option value="kesadaran">Kesadaran Diri</option>
                <option value="afirmasi">Afirmasi Harian</option>
                <option value="relasi">Relasi &amp; Kontribusi</option>
              </select>
            </div>
            <div class="md:col-span-2">
              <select aria-label="Urutkan Kelas" class="w-full px-3 py-2 rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
                <option value="populer">Terpopuler</option>
                <option value="harga-rendah">Harga Terendah</option>
                <option value="harga-tinggi">Harga Tertinggi</option>
              </select>
            </div>
          </div>
        </div>
      </section>

      <!-- 1. PAKET PERMANEN — TEPAT 5 CARD (Section F.1) -->
      <section id="section-permanen" class="py-12 border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
          <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
              <span class="font-label text-label-sm text-secondary uppercase tracking-wider" data-design-text-token="label-sm">Pembelian Satu Kali</span>
              <h2 class="font-headline text-headline-md text-on-surface mt-1" data-design-text-token="headline-md">Paket Permanen</h2>
              <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Bayar satu kali, akses materi seumur hidup tanpa biaya bulanan.</p>
            </div>
            <span class="font-label text-label-md text-on-surface-variant tabular-nums" data-design-text-token="label-md">5 Kelas Tersedia</span>
          </div>

          <!-- Grid Responsif: Desktop 5 card sebaris, Tablet 2-3, Mobile 1-2 -->
          <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 items-stretch">

            <!-- Permanen 1 (Sudah Dimiliki) -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="fondasi kesadaran diri">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAnqNKPhYcBB-lOu3tD2wBmxpbnmegDnWmtSFU8uIwWdh8Tzo64CTNRwH3AUaxzfXXyq-4w1m2XaW9dYNA3_liwZV9eeCnLaAt5vHk02ZVc0z7-CdDHLKaRyWima_46NMncQdkyB0QtTrfWtUspT-J1QeySgwp8FP8YU_4j4q5UiQkD834qpJleFNKBdbJC_eB3t-rZZva9yh-GWLHDpIm_21jCxdQCM-LSeo4i70OnJGb483HyK4FjIQ" alt="Fondasi Kesadaran Diri" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <div class="flex flex-wrap items-center gap-1.5">
                    <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm" data-design-text-token="label-sm">Akses Permanen</span>
                    <span class="px-2 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm" data-design-text-token="label-sm">Sudah Dimiliki</span>
                  </div>
                  <h3 class="font-headline text-title-md text-on-surface" data-design-text-token="title-md">Fondasi Kesadaran Diri</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Mengenali pola pikir, emosi, dan akar keyakinan diri.</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums" data-design-text-token="title-md">Rp 450.000</span>
                <div class="flex flex-col gap-1.5">
                  <a href="dashboard_member.php" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail Kelas</a>
                  <button type="button" disabled class="w-full px-3 py-1.5 rounded bg-surface-container text-on-surface-variant font-label text-label-md cursor-not-allowed">Sudah Dimiliki</button>
                </div>
              </footer>
            </article>

            <!-- Permanen 2 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="atlas pemetaan kehidupan">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDD-OWXzZAZTaykkxytLnedSt26TP6Tfui7Ejw7vZdjuxmFgqw7jhfu_Fq1m25jIDPlQh2-OHi6idAliu1tz88zEydIL2uHZHpAlnfVf3CFn90NX1Y8h8ddLkaYpQu4qC0G1zuXofGu1loPE4D8031_qmVUDFAO3hL8TgrCt3QqCIlsquD8gxrT9XkZvQV-ksJchweAYEaGriAWgxLZAhJzQvbuygcI2GETgI5eJ5L5twgEc2rUKMuFhLad" alt="Atlas Pemetaan Kehidupan" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm" data-design-text-token="label-sm">Akses Permanen</span>
                  <h3 class="font-headline text-title-md text-on-surface" data-design-text-token="title-md">Atlas Pemetaan Kehidupan</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Menyusun arah tujuan hidup dan prioritas jangka panjang.</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums" data-design-text-token="title-md">Rp 590.000</span>
                <div class="flex flex-col gap-1.5">
                  <a href="#" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail Kelas</a>
                  <a href="#" class="w-full text-center px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Beli Sekarang</a>
                </div>
              </footer>
            </article>

            <!-- Permanen 3 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="seni menerima dan memaafkan">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrARhhZAKy3cPcDmIHbr5XL1xMMf31dl4cJCSc-NBlSoEMKqkBi2SwdRQ5R4HBYByJwdAyXXgA6ciRUOSPpV4tfUX_SDNglFBJc-AUoe4Nc3z0kpjZ7r4HEc-63Aq6JZJ59PQlgFi63SLs2AjyYVBX1ftCdaXY4_8GRx2uItokRCY4a_0_yW58cneQF-ZdmApH5wDpSzr_Mlz0RFDjO_729HKeiTR2i1bL2dAf4MmYFm3Ofoy-RC05yZUGc" alt="Seni Menerima &amp; Memaafkan" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm" data-design-text-token="label-sm">Akses Permanen</span>
                  <h3 class="font-headline text-title-md text-on-surface" data-design-text-token="title-md">Seni Menerima &amp; Memaafkan</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Melepaskan beban masa lalu melalui afirmasi penerimaan.</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums" data-design-text-token="title-md">Rp 420.000</span>
                <div class="flex flex-col gap-1.5">
                  <a href="#" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail Kelas</a>
                  <a href="#" class="w-full text-center px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Beli Sekarang</a>
                </div>
              </footer>
            </article>

            <!-- Permanen 4 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="arsitektur ketenangan batin">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrCYB7z6GHoHs0aavf0NGGq0MoxIxoCEdeb1zide9Ik28HNf-liE926TdsR0uomzx-TOXYMyrko3nSObxXTITe3ip-3mCnMhval-npParu_bGGDr00WEbiaGFbH97hoqp9FUBszgG1Ri1ZzqyZgux6BuK3WJBZa4JgLusjUBPoeIUK9jgtL8AExMc_lrfNgxkhKMAl3i6A29LI2yY6FD6oX9EX3WKdKUMt6-jm6b_I8CmJfkYelJ9ZquYA" alt="Arsitektur Ketenangan Batin" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm" data-design-text-token="label-sm">Akses Permanen</span>
                  <h3 class="font-headline text-title-md text-on-surface" data-design-text-token="title-md">Arsitektur Ketenangan Batin</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Membangun ketahanan emosi di tengah tekanan pekerjaan.</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums" data-design-text-token="title-md">Rp 520.000</span>
                <div class="flex flex-col gap-1.5">
                  <a href="#" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail Kelas</a>
                  <a href="#" class="w-full text-center px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Beli Sekarang</a>
                </div>
              </footer>
            </article>

            <!-- Permanen 5 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="makna kontribusi dan karya">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrA0_i5FS-QrVDS7J2iYWewf5znnuV7O1dopKlqn33O8PsxvjhrynWG5EjylalIz-ESDfsxRDecqqINwVpSoEiEaCxe2rNkCvT5LNGuospG5vlZoLU7Bk_yF7O0VUqHZGCuxu_gKPXPfYsHCTM3cg6WesYpQyOqoDemHHF3BqvG9uTms5Zm3-zrWHJhZzUt7gMEQRZuV8c4JwkNIAG--MgIE3EdWPHUOLIcc1RPUUTb0GyQc0qwVg0LkmjLB" alt="Makna Kontribusi &amp; Karya" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm" data-design-text-token="label-sm">Akses Permanen</span>
                  <h3 class="font-headline text-title-md text-on-surface" data-design-text-token="title-md">Makna Kontribusi &amp; Karya</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Menemukan panggilan hidup dan kontribusi bermakna.</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums" data-design-text-token="title-md">Rp 480.000</span>
                <div class="flex flex-col gap-1.5">
                  <a href="#" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail Kelas</a>
                  <a href="#" class="w-full text-center px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Beli Sekarang</a>
                </div>
              </footer>
            </article>

          </div>
        </div>
      </section>

      <!-- 2. PAKET BERLANGGANAN BULANAN — TEPAT 5 CARD (Section F.2) -->
      <section id="section-bulanan" class="py-12 bg-surface-container-low border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
          <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
              <span class="font-label text-label-sm text-secondary uppercase tracking-wider" data-design-text-token="label-sm">Pendampingan Berkala</span>
              <h2 class="font-headline text-headline-md text-on-surface mt-1" data-design-text-token="headline-md">Paket Berlangganan Bulanan</h2>
              <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Akses berlaku selama langganan aktif setiap bulan dengan materi afirmasi terbaru.</p>
            </div>
            <span class="font-label text-label-md text-on-surface-variant tabular-nums" data-design-text-token="label-md">5 Program Bulanan</span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 items-stretch">

            <!-- Bulanan 1 (Aktif Dimiliki Member) -->
            <article class="kelas-card bg-surface-container-lowest border border-gold rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="afirmasi pagi dan ketenangan">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrCYB7z6GHoHs0aavf0NGGq0MoxIxoCEdeb1zide9Ik28HNf-liE926TdsR0uomzx-TOXYMyrko3nSObxXTITe3ip-3mCnMhval-npParu_bGGDr00WEbiaGFbH97hoqp9FUBszgG1Ri1ZzqyZgux6BuK3WJBZa4JgLusjUBPoeIUK9jgtL8AExMc_lrfNgxkhKMAl3i6A29LI2yY6FD6oX9EX3WKdKUMt6-jm6b_I8CmJfkYelJ9ZquYA" alt="Afirmasi Pagi &amp; Ketenangan" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm" data-design-text-token="label-sm">Berlangganan Bulanan</span>
                  <h3 class="font-headline text-title-md text-on-surface" data-design-text-token="title-md">Afirmasi Pagi &amp; Ketenangan</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Audio afirmasi pagi dan jurnal refleksi harian.</p>
                  <p class="font-label text-label-sm text-success tabular-nums" data-design-text-token="label-sm">Aktif: 01 Des – 31 Des 2026</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums" data-design-text-token="title-md">Rp 149.000<span class="text-body-sm text-on-surface-variant">/bln</span></span>
                <div class="flex flex-col gap-1.5">
                  <a href="dashboard_member.php" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail</a>
                  <a href="dashboard_member.php" class="w-full text-center px-3 py-1.5 rounded bg-gold text-dark-navy font-label text-label-md hover:bg-warm-gold">Kelola Langganan</a>
                </div>
              </footer>
            </article>

            <!-- Bulanan 2 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="ruang refleksi malam">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAXskFSzu8Aj0aNQsNk--B_fneoCWKckfZjExdiMTSxqulex1ASzAx_x2aUY0-9MFpq4bR6vTzf-1Z1UACqCA2YVodM5Rjqw7cnP6yLF0mrWkRdpjcehi8yxVrU9zE0NrUYGHCko3hRxtt8hin1D7oli1zXFk8xhIU5Iz7xbcdtoMv9cV_8AnM1HgGGiNoVmgAhNRRIAT3PQZLMqbJLl6gkxL21sUb4mrqgD5-Ac0fpsSyAqi894b9KNt4" alt="Ruang Refleksi Malam" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm" data-design-text-token="label-sm">Berlangganan Bulanan</span>
                  <h3 class="font-headline text-title-md text-on-surface" data-design-text-token="title-md">Ruang Refleksi Malam</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Ritual penutupan hari untuk tidur nyenyak dan syukur.</p>
                  <p class="font-label text-label-sm text-on-surface-variant tabular-nums" data-design-text-token="label-sm">Masa Aktif: 30 Hari / Siklus</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums" data-design-text-token="title-md">Rp 129.000<span class="text-body-sm text-on-surface-variant">/bln</span></span>
                <div class="flex flex-col gap-1.5">
                  <a href="#" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail</a>
                  <a href="#" class="w-full text-center px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Berlangganan</a>
                </div>
              </footer>
            </article>

            <!-- Bulanan 3 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="lingkar harmoni keluarga">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBI_Pz818q8VfzX591sDNeabM09kZyzXwG0UAqY9ouQ8l3TvrCOvJp3QlorT6cIiYO-PbyzZYksy7o5vc_dGSuvGiywJRQUGSEA53em6mATlRl_kwFHt7rnc-O1BidZl12nG8lHkH9HyhzAh_bTbama2eK2JYD_QT23VDPd6_0jKCvKFri9tOEKy_4BbWtBlKqGfS21gW49l3v2W0rCJR19hJLPIfVzg7W_ZGarDZDvJIDMkJkljaz1GFycg7Sf" alt="Lingkar Harmoni Keluarga" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm" data-design-text-token="label-sm">Berlangganan Bulanan</span>
                  <h3 class="font-headline text-title-md text-on-surface" data-design-text-token="title-md">Lingkar Harmoni Keluarga</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Komunikasi empatik dan pengasuhan penuh kesadaran.</p>
                  <p class="font-label text-label-sm text-on-surface-variant tabular-nums" data-design-text-token="label-sm">Masa Aktif: 30 Hari / Siklus</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums" data-design-text-token="title-md">Rp 179.000<span class="text-body-sm text-on-surface-variant">/bln</span></span>
                <div class="flex flex-col gap-1.5">
                  <a href="#" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail</a>
                  <a href="#" class="w-full text-center px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Berlangganan</a>
                </div>
              </footer>
            </article>

            <!-- Bulanan 4 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="keseimbangan emosi dan kerja">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBv6HCX_AYl57X9jZq8aZj1Wx8C-ziejG_JC9rwjESuTtg5yHCOLHCKmRPBXGLzCrz0hIr2GhN4LcDH29oavKugQmJd3PEZ-T7yxKTyltAeQVOAFb-0UIRn_oWW4VonkNSzFgSpe7A9WG73EmXXDggFl4Ua_CYgizarRJd8vDgt-XFMlvViGfF91G6V-w0l36Np-Z9Yeu3IzhAggU2R_8nY_zCCBxGUJI1BUZLk_IFicWjEsIwK5iNn" alt="Keseimbangan Emosi &amp; Kerja" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm" data-design-text-token="label-sm">Berlangganan Bulanan</span>
                  <h3 class="font-headline text-title-md text-on-surface" data-design-text-token="title-md">Keseimbangan Emosi &amp; Kerja</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Mengelola stres profesional dengan jeda kesadaran.</p>
                  <p class="font-label text-label-sm text-on-surface-variant tabular-nums" data-design-text-token="label-sm">Masa Aktif: 30 Hari / Siklus</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums" data-design-text-token="title-md">Rp 165.000<span class="text-body-sm text-on-surface-variant">/bln</span></span>
                <div class="flex flex-col gap-1.5">
                  <a href="#" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail</a>
                  <a href="#" class="w-full text-center px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Berlangganan</a>
                </div>
              </footer>
            </article>

            <!-- Bulanan 5 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="bimbingan afirmasi mendalam">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAEEeBDEKX3SRKF6StOXN7O7B4lxpc2CEp9uGhp-J6l5VuJXA7a-u6snl3J89b1pTE5GliXGBFR6WBqTID8FcaiHPdSvHcLpAyjCk89JIzMFG_qqnuyaCMNKlSHPb7Uk9eMPl6N8O62VPtc-bn1sJdpiTvQA93ijgkWVTOjAywovfYg4CN7FHWUibJ3YcEEzpRAb7BOyO6JLoKvPvmqJvKBbHQ5WjCgs3Ep2gVmVoH9lWv0kk_wYESSJZ9X5w" alt="Bimbingan Afirmasi Mendalam" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm" data-design-text-token="label-sm">Berlangganan Bulanan</span>
                  <h3 class="font-headline text-title-md text-on-surface" data-design-text-token="title-md">Bimbingan Afirmasi Mendalam</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Sesi pendalaman tematik mingguan bersama mentor.</p>
                  <p class="font-label text-label-sm text-on-surface-variant tabular-nums" data-design-text-token="label-sm">Masa Aktif: 30 Hari / Siklus</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums" data-design-text-token="title-md">Rp 199.000<span class="text-body-sm text-on-surface-variant">/bln</span></span>
                <div class="flex flex-col gap-1.5">
                  <a href="#" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail</a>
                  <a href="#" class="w-full text-center px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Berlangganan</a>
                </div>
              </footer>
            </article>

          </div>

          <!-- Pagination -->
          <div class="pt-4 flex items-center justify-between border-t border-outline-variant">
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Menampilkan 10 dari 10 kelas resmi RAIKA</span>
            <div class="flex items-center gap-2">
              <button type="button" disabled class="px-3 py-1.5 rounded border border-outline-variant text-on-surface-variant font-label text-label-md opacity-50">Sebelumnya</button>
              <button type="button" class="px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md tabular-nums">1</button>
              <button type="button" disabled class="px-3 py-1.5 rounded border border-outline-variant text-on-surface-variant font-label text-label-md opacity-50">Berikutnya</button>
            </div>
          </div>
        </div>
      </section>

    </main>

    <!-- FOOTER (Shell parity with Beranda) -->
    <footer class="bg-dark-navy text-on-primary border-t border-gold/30">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 font-body text-body-sm text-cream">
        <span class="tabular-nums">© 2026 RAIKA HUMAN INSTITUTE. Seluruh hak cipta dilindungi.</span>
        <span>Memahami Manusia, Memetakan Kehidupan.</span>
      </div>
    </footer>

  </div>

  <script>
    const filterSelect = document.getElementById('filter-paket');
    const secPerm = document.getElementById('section-permanen');
    const secBulan = document.getElementById('section-bulanan');
    const searchInput = document.getElementById('search-kelas');

    if (filterSelect) {
      filterSelect.addEventListener('change', (e) => {
        const val = e.target.value;
        secPerm.hidden = (val === 'bulanan');
        secBulan.hidden = (val === 'permanen');
      });
    }

    if (searchInput) {
      searchInput.addEventListener('input', (e) => {
        const q = e.target.value.toLowerCase().trim();
        document.querySelectorAll('.kelas-card').forEach(card => {
          const title = card.getAttribute('data-title') || '';
          card.hidden = q !== '' && !title.includes(q);
        });
      });
    }
  </script>


</body></html>
