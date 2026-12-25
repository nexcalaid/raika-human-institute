<?php
// Compatible with PHP & Laravel (rename to .blade.php inside resources/views/)
?>
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RAIKA Human Institute — Memahami Manusia, Memetakan Kehidupan</title>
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
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,500&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
    [hidden] { display: none !important; }
  </style>
</head>
<body class="bg-surface text-on-surface font-body antialiased">
  <div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- NAVBAR PUBLIK (Section C) -->
    <header class="sticky top-0 z-40 bg-surface-container-lowest border-b border-outline-variant">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <!-- Logo Kiri -->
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

        <!-- Menu Tengah (Desktop) -->
        <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-6">
          <a href="beranda.php" class="font-label text-label-lg text-primary border-b-2 border-gold py-1" data-design-text-token="label-lg">Beranda</a>
          <a href="akademi.php" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change py-1" data-design-text-token="label-lg">Akademi</a>
          <a href="komunitas.php" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change py-1" data-design-text-token="label-lg">Komunitas</a>
          <a href="../berita/Berita.html" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change py-1" data-design-text-token="label-lg">Berita</a>
          <a href="../tentang-kami/TentangKami.html" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change py-1" data-design-text-token="label-lg">Tentang Kami</a>
        </nav>

        <!-- Tombol Masuk & Daftar Kanan -->
        <div class="hidden md:flex items-center gap-3 shrink-0">
          <a href="masuk.php" data-component-id="button-tertiary" data-component-type="button" data-component-variant="tertiary" class="inline-flex items-center justify-center px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
            <span data-design-text-token="label-lg">Masuk</span>
          </a>
          <a href="daftar.php" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors duration-state-change">
            <span data-design-text-token="label-lg">Daftar</span>
          </a>
        </div>

        <!-- Mobile Hamburger Button -->
        <button id="mobile-menu-btn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-outline-variant text-on-surface hover:bg-surface-container-low">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
        </button>
      </div>

      <!-- Mobile Menu Drawer -->
      <div id="mobile-menu" hidden class="md:hidden bg-surface-container-lowest border-t border-outline-variant px-4 py-4 flex flex-col gap-3">
        <a href="beranda.php" class="font-label text-label-lg text-primary py-1.5" data-design-text-token="label-lg">Beranda</a>
        <a href="akademi.php" class="font-label text-label-lg text-on-surface-variant py-1.5" data-design-text-token="label-lg">Akademi</a>
        <a href="komunitas.php" class="font-label text-label-lg text-on-surface-variant py-1.5" data-design-text-token="label-lg">Komunitas</a>
        <a href="../berita/Berita.html" class="font-label text-label-lg text-on-surface-variant py-1.5" data-design-text-token="label-lg">Berita</a>
        <a href="../tentang-kami/TentangKami.html" class="font-label text-label-lg text-on-surface-variant py-1.5" data-design-text-token="label-lg">Tentang Kami</a>
        <div class="pt-3 border-t border-outline-variant flex items-center gap-3">
          <a href="masuk.php" class="flex-1 text-center px-4 py-2 rounded border border-outline-variant text-on-surface font-label text-label-lg">Masuk</a>
          <a href="daftar.php" class="flex-1 text-center px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-lg">Daftar</a>
        </div>
      </div>
    </header>

    <main class="flex-1">

      <!-- 2. HERO SECTION (D.2) -->
      <section class="relative bg-dark-navy text-on-primary overflow-hidden">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrANMhkgF7LQBjIDF-Gt-Ff3GHGbACBU9MX4UqX_rUHC8EL1uXG4y3Ko1kcWqhouKY-R-YXpZjp_-2KrZtgSlRiYmnMZwIedUSLhfrievQMEYHPzcqdZaK6TnHN7HVhRCN5glF3CGNjlMITOV2kQ8Mgm1VnM27L4b_mdigTxOs3hyy2lG7WWM6Jh_iBFrbig2IsjePl-hoPl2REjlCrg2jqVWOg8SeroINw12868AkBHYA2EEQg2X2GL2brB13z4CgE" alt="Pemandangan pegunungan dan danau berkabut saat matahari terbit" class="absolute inset-0 w-full h-full object-cover object-center opacity-75">
        <div class="absolute inset-0 bg-gradient-to-r from-dark-navy via-dark-navy/85 to-dark-navy/25"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-28">
          <div class="max-w-2xl flex flex-col gap-5">
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-off-white text-balance" data-design-text-token="display-lg">
              RAIKA HUMAN INSTITUTE
            </h1>
            <p class="font-headline text-headline-md text-warm-gold text-balance" data-design-text-token="headline-md">
              Memahami Manusia, Memetakan Kehidupan.
            </p>
            <p class="font-body text-body-lg text-cream text-pretty max-w-prose" data-design-text-token="body-lg">
              Platform kelas afirmasi dan pengembangan diri yang dirancang untuk membantu Anda mengenali pola batin, membangun ketenangan pikiran, dan menata langkah kehidupan secara sadar.
            </p>
            <div class="flex flex-wrap items-center gap-4 pt-2">
              <a href="akademi.php" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center gap-2 px-6 py-3 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors duration-state-change">
                <span data-design-text-token="label-lg">Mulai Perjalanan</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
              <a href="akademi.php" class="inline-flex items-center gap-2 px-6 py-3 rounded border border-warm-gold/60 bg-deep-navy/80 text-off-white font-label text-label-lg hover:bg-deep-navy transition-colors duration-state-change">
                <span data-design-text-token="label-lg">Jelajahi Akademi</span>
              </a>
            </div>
          </div>
        </div>
      </section>

      <!-- 3. KEUNGGULAN RAIKA (D.3) -->
      <section class="bg-deep-navy text-on-primary-container border-t border-gold/25">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:divide-x lg:divide-gold/20">
            <div class="flex items-start gap-3.5 lg:pr-4">
              <span class="material-symbols-outlined text-warm-gold text-headline-md shrink-0" aria-hidden="true">menu_book</span>
              <div class="flex flex-col gap-1">
                <h2 class="font-title text-title-md text-off-white" data-design-text-token="title-md">Belajar</h2>
                <p class="font-body text-body-sm text-cream" data-design-text-token="body-sm">Pengetahuan diri yang mendalam dan terstruktur.</p>
              </div>
            </div>
            <div class="flex items-start gap-3.5 lg:px-4">
              <span class="material-symbols-outlined text-warm-gold text-headline-md shrink-0" aria-hidden="true">groups</span>
              <div class="flex flex-col gap-1">
                <h2 class="font-title text-title-md text-off-white" data-design-text-token="title-md">Berbagi</h2>
                <p class="font-body text-body-sm text-cream" data-design-text-token="body-sm">Ruang refleksi dan pengalaman nyata bersama anggota.</p>
              </div>
            </div>
            <div class="flex items-start gap-3.5 lg:px-4">
              <span class="material-symbols-outlined text-warm-gold text-headline-md shrink-0" aria-hidden="true">spa</span>
              <div class="flex flex-col gap-1">
                <h2 class="font-title text-title-md text-off-white" data-design-text-token="title-md">Bertumbuh</h2>
                <p class="font-body text-body-sm text-cream" data-design-text-token="body-sm">Membangun versi terbaik diri dengan afirmasi harian.</p>
              </div>
            </div>
            <div class="flex items-start gap-3.5 lg:pl-4">
              <span class="material-symbols-outlined text-warm-gold text-headline-md shrink-0" aria-hidden="true">public</span>
              <div class="flex flex-col gap-1">
                <h2 class="font-title text-title-md text-off-white" data-design-text-token="title-md">Berkontribusi</h2>
                <p class="font-body text-body-sm text-cream" data-design-text-token="body-sm">Menghadirkan dampak positif bagi keluarga dan sesama.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 4. MENGAPA RAIKA? (D.4) -->
      <section id="tentang-kami" class="bg-surface-container-low py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          <div class="lg:col-span-5 flex flex-col gap-4">
            <span class="font-label text-label-sm text-secondary uppercase tracking-wider" data-design-text-token="label-sm">Tentang RAIKA Human Institute</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface" data-design-text-token="headline-lg">Mengapa RAIKA?</h2>
            <p class="font-body text-body-md text-on-surface-variant text-pretty" data-design-text-token="body-md">
              Manusia sering mencari jawaban tentang kehidupan di luar dirinya, sementara banyak pola yang menentukan kebahagiaan dan ketenangan justru bekerja di dalam diri sendiri. RAIKA memadukan filosofi pembelajaran humanis, afirmasi terarah, dan refleksi terstruktur.
            </p>
            <div class="pt-2">
              <a href="#tentang-kami" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors duration-state-change">
                <span data-design-text-token="label-lg">Pelajari Lebih Lanjut</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            </div>
          </div>

          <div class="lg:col-span-4 flex flex-col items-center text-center px-4 py-6 border-y lg:border-y-0 lg:border-x border-outline-variant">
            <blockquote class="font-headline italic text-headline-sm text-on-surface text-balance" data-design-text-token="headline-sm">
              “Ketika manusia memahami dirinya, ia dapat mengubah hidupnya, keluarganya, dan dunia di sekitarnya.”
            </blockquote>
            <div class="mt-4 flex items-center gap-2 text-gold" aria-hidden="true">
              <span class="w-8 h-px bg-gold"></span>
              <span class="material-symbols-outlined text-title-md">eco</span>
              <span class="w-8 h-px bg-gold"></span>
            </div>
          </div>

          <div class="lg:col-span-3">
            <div class="rounded-md overflow-hidden border border-outline-variant bg-surface-container-lowest shadow-sm">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrBv6HCX_AYl57X9jZq8aZj1Wx8C-ziejG_JC9rwjESuTtg5yHCOLHCKmRPBXGLzCrz0hIr2GhN4LcDH29oavKugQmJd3PEZ-T7yxKTyltAeQVOAFb-0UIRn_oWW4VonkNSzFgSpe7A9WG73EmXXDggFl4Ua_CYgizarRJd8vDgt-XFMlvViGfF91G6V-w0l36Np-Z9Yeu3IzhAggU2R_8nY_zCCBxGUJI1BUZLk_IFicWjEsIwK5iNn" alt="Tanaman muda yang sedang tumbuh di tanah subur" class="w-full h-56 object-cover">
            </div>
          </div>
        </div>
      </section>

      <!-- 5. PERJALANAN PEMBELAJARAN (D.5) -->
      <section class="relative bg-dark-navy text-on-primary py-section-sm lg:py-section-lg overflow-hidden">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrAEEeBDEKX3SRKF6StOXN7O7B4lxpc2CEp9uGhp-J6l5VuJXA7a-u6snl3J89b1pTE5GliXGBFR6WBqTID8FcaiHPdSvHcLpAyjCk89JIzMFG_qqnuyaCMNKlSHPb7Uk9eMPl6N8O62VPtc-bn1sJdpiTvQA93ijgkWVTOjAywovfYg4CN7FHWUibJ3YcEEzpRAb7BOyO6JLoKvPvmqJvKBbHQ5WjCgs3Ep2gVmVoH9lWv0kk_wYESSJZ9X5w" alt="Seseorang bermeditasi dengan tenang di puncak gunung saat matahari terbit" class="absolute inset-0 w-full h-full object-cover opacity-35">
        <div class="absolute inset-0 bg-dark-navy/75"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-10">
          <div class="max-w-2xl flex flex-col gap-2">
            <span class="font-label text-label-sm text-warm-gold uppercase tracking-wider" data-design-text-token="label-sm">Perjalanan Pembelajaran</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-off-white" data-design-text-token="headline-lg">Dari Pengetahuan Menuju Kehidupan Nyata</h2>
            <p class="font-body text-body-md text-cream" data-design-text-token="body-md">Lima tahap pembelajaran terintegrasi untuk menumbuhkan kesadaran diri secara bertahap.</p>
          </div>

          <!-- 5 Lingkaran & Garis Penghubung -->
          <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-5 gap-6 items-center">
            <div class="flex flex-col items-center text-center gap-3 relative">
              <div class="w-24 h-24 rounded-full bg-deep-navy border-2 border-warm-gold flex flex-col items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-warm-gold text-headline-md" aria-hidden="true">auto_stories</span>
                <span class="font-label text-label-sm text-off-white mt-1 tabular-nums" data-design-text-token="label-sm">Tahap 1</span>
              </div>
              <div>
                <h3 class="font-title text-title-md text-off-white" data-design-text-token="title-md">Belajar</h3>
                <p class="font-body text-body-sm text-cream" data-design-text-token="body-sm">Memahami konsep &amp; afirmasi</p>
              </div>
            </div>

            <div class="flex flex-col items-center text-center gap-3 relative">
              <div class="w-24 h-24 rounded-full bg-deep-navy border-2 border-warm-gold flex flex-col items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-warm-gold text-headline-md" aria-hidden="true">explore</span>
                <span class="font-label text-label-sm text-off-white mt-1 tabular-nums" data-design-text-token="label-sm">Tahap 2</span>
              </div>
              <div>
                <h3 class="font-title text-title-md text-off-white" data-design-text-token="title-md">Mengalami</h3>
                <p class="font-body text-body-sm text-cream" data-design-text-token="body-sm">Merasakan kesadaran batin</p>
              </div>
            </div>

            <div class="flex flex-col items-center text-center gap-3 relative">
              <div class="w-24 h-24 rounded-full bg-deep-navy border-2 border-warm-gold flex flex-col items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-warm-gold text-headline-md" aria-hidden="true">self_improvement</span>
                <span class="font-label text-label-sm text-off-white mt-1 tabular-nums" data-design-text-token="label-sm">Tahap 3</span>
              </div>
              <div>
                <h3 class="font-title text-title-md text-off-white" data-design-text-token="title-md">Mempraktikkan</h3>
                <p class="font-body text-body-sm text-cream" data-design-text-token="body-sm">Latihan dalam keseharian</p>
              </div>
            </div>

            <div class="flex flex-col items-center text-center gap-3 relative">
              <div class="w-24 h-24 rounded-full bg-gold border-2 border-off-white flex flex-col items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-dark-navy text-headline-md" aria-hidden="true">edit_note</span>
                <span class="font-label text-label-sm text-dark-navy mt-1 tabular-nums" data-design-text-token="label-sm">Tahap 4</span>
              </div>
              <div>
                <h3 class="font-title text-title-md text-off-white" data-design-text-token="title-md">Refleksi</h3>
                <p class="font-body text-body-sm text-cream" data-design-text-token="body-sm">Mencatat &amp; memaknai proses</p>
              </div>
            </div>

            <div class="flex flex-col items-center text-center gap-3 relative">
              <div class="w-24 h-24 rounded-full bg-deep-navy border-2 border-warm-gold flex flex-col items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-warm-gold text-headline-md" aria-hidden="true">park</span>
                <span class="font-label text-label-sm text-off-white mt-1 tabular-nums" data-design-text-token="label-sm">Tahap 5</span>
              </div>
              <div>
                <h3 class="font-title text-title-md text-off-white" data-design-text-token="title-md">Bertumbuh</h3>
                <p class="font-body text-body-sm text-cream" data-design-text-token="body-sm">Hidup lebih selaras &amp; utuh</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 6. PREVIEW AKADEMI (D.6) -->
      <section class="bg-surface py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
          <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="flex flex-col gap-1.5">
              <span class="font-label text-label-sm text-secondary uppercase tracking-wider" data-design-text-token="label-sm">Akademi RAIKA</span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface" data-design-text-token="headline-lg">Kelas Pilihan untuk Perjalanan Anda</h2>
            </div>
            <a href="akademi.php" class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:text-secondary transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Lihat Semua Kelas</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
            <!-- Card 1: Paket Permanen -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAnqNKPhYcBB-lOu3tD2wBmxpbnmegDnWmtSFU8uIwWdh8Tzo64CTNRwH3AUaxzfXXyq-4w1m2XaW9dYNA3_liwZV9eeCnLaAt5vHk02ZVc0z7-CdDHLKaRyWima_46NMncQdkyB0QtTrfWtUspT-J1QeySgwp8FP8YU_4j4q5UiQkD834qpJleFNKBdbJC_eB3t-rZZva9yh-GWLHDpIm_21jCxdQCM-LSeo4i70OnJGb483HyK4FjIQ" alt="Jalur hutan berkabut di pagi hari" class="w-full h-48 object-cover">
                <div class="p-5 flex flex-col gap-2.5">
                  <span class="inline-flex w-fit items-center px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm" data-design-text-token="label-sm">Paket Permanen</span>
                  <h3 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Fondasi Kesadaran Diri</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Memetakan pola pikir, emosi, dan nilai inti kehidupan secara mendalam.</p>
                </div>
              </div>
              <footer class="px-5 pb-5 pt-3 border-t border-outline-variant flex items-center justify-between gap-3">
                <span class="font-title text-title-md text-primary tabular-nums" data-design-text-token="title-md">Rp 450.000</span>
                <a href="akademi.php" class="px-4 py-2 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low transition-colors duration-state-change">Detail</a>
              </footer>
            </article>

            <!-- Card 2: Paket Permanen -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDD-OWXzZAZTaykkxytLnedSt26TP6Tfui7Ejw7vZdjuxmFgqw7jhfu_Fq1m25jIDPlQh2-OHi6idAliu1tz88zEydIL2uHZHpAlnfVf3CFn90NX1Y8h8ddLkaYpQu4qC0G1zuXofGu1loPE4D8031_qmVUDFAO3hL8TgrCt3QqCIlsquD8gxrT9XkZvQV-ksJchweAYEaGriAWgxLZAhJzQvbuygcI2GETgI5eJ5L5twgEc2rUKMuFhLad" alt="Kompas kuningan di atas peta kertas" class="w-full h-48 object-cover">
                <div class="p-5 flex flex-col gap-2.5">
                  <span class="inline-flex w-fit items-center px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm" data-design-text-token="label-sm">Paket Permanen</span>
                  <h3 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Atlas Pemetaan Kehidupan</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Menyusun arah tujuan hidup, relasi, dan prioritas jangka panjang.</p>
                </div>
              </div>
              <footer class="px-5 pb-5 pt-3 border-t border-outline-variant flex items-center justify-between gap-3">
                <span class="font-title text-title-md text-primary tabular-nums" data-design-text-token="title-md">Rp 590.000</span>
                <a href="akademi.php" class="px-4 py-2 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low transition-colors duration-state-change">Detail</a>
              </footer>
            </article>

            <!-- Card 3: Berlangganan Bulanan -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrCYB7z6GHoHs0aavf0NGGq0MoxIxoCEdeb1zide9Ik28HNf-liE926TdsR0uomzx-TOXYMyrko3nSObxXTITe3ip-3mCnMhval-npParu_bGGDr00WEbiaGFbH97hoqp9FUBszgG1Ri1ZzqyZgux6BuK3WJBZa4JgLusjUBPoeIUK9jgtL8AExMc_lrfNgxkhKMAl3i6A29LI2yY6FD6oX9EX3WKdKUMt6-jm6b_I8CmJfkYelJ9ZquYA" alt="Batu sungai seimbang di tepi danau" class="w-full h-48 object-cover">
                <div class="p-5 flex flex-col gap-2.5">
                  <span class="inline-flex w-fit items-center px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm" data-design-text-token="label-sm">Berlangganan Bulanan</span>
                  <h3 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Afirmasi Pagi &amp; Ketenangan</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Latihan afirmasi audio dan jurnal refleksi harian setiap bulan.</p>
                </div>
              </div>
              <footer class="px-5 pb-5 pt-3 border-t border-outline-variant flex items-center justify-between gap-3">
                <span class="font-title text-title-md text-primary tabular-nums" data-design-text-token="title-md">Rp 149.000/bln</span>
                <a href="akademi.php" class="px-4 py-2 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low transition-colors duration-state-change">Detail</a>
              </footer>
            </article>
          </div>
        </div>
      </section>

      <!-- 7. PREVIEW KOMUNITAS (D.7) & 8. PREVIEW BERITA (D.8) -->
      <section class="bg-surface-container-low py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

          <!-- Preview Komunitas -->
          <div id="komunitas" class="lg:col-span-5 bg-dark-navy text-on-primary rounded-md overflow-hidden border border-gold/30 shadow-sm flex flex-col">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrBI_Pz818q8VfzX591sDNeabM09kZyzXwG0UAqY9ouQ8l3TvrCOvJp3QlorT6cIiYO-PbyzZYksy7o5vc_dGSuvGiywJRQUGSEA53em6mATlRl_kwFHt7rnc-O1BidZl12nG8lHkH9HyhzAh_bTbama2eK2JYD_QT23VDPd6_0jKCvKFri9tOEKy_4BbWtBlKqGfS21gW49l3v2W0rCJR19hJLPIfVzg7W_ZGarDZDvJIDMkJkljaz1GFycg7Sf" alt="Komunitas RAIKA berdiskusi bersama di bukit saat matahari terbit" class="w-full h-56 object-cover">
            <div class="p-6 flex flex-col gap-3">
              <span class="font-label text-label-sm text-warm-gold uppercase tracking-wider" data-design-text-token="label-sm">Komunitas RAIKA</span>
              <h2 class="font-headline text-headline-md text-off-white" data-design-text-token="headline-md">Belajar dari Pengalaman Nyata</h2>
              <p class="font-body text-body-md text-cream text-pretty" data-design-text-token="body-md">
                Ruang aman bagi anggota untuk berdiskusi, mengajukan pertanyaan refleksi, dan saling menguatkan dalam perjalanan hidup.
              </p>
              <div class="flex items-center gap-4 text-label-md text-warm-gold tabular-nums py-1">
                <span>1.240 Anggota Aktif</span>
                <span>•</span>
                <span>48 Diskusi Minggu Ini</span>
              </div>
              <div class="pt-2">
                <a href="#komunitas" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors duration-state-change">
                  <span data-design-text-token="label-lg">Kunjungi Komunitas</span>
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
              </div>
            </div>
          </div>

          <!-- Preview Berita -->
          <div id="berita" class="lg:col-span-7 flex flex-col gap-5">
            <div class="flex items-end justify-between gap-4">
              <div>
                <span class="font-label text-label-sm text-secondary uppercase tracking-wider" data-design-text-token="label-sm">Berita &amp; Artikel</span>
                <h2 class="font-headline text-headline-md text-on-surface mt-1" data-design-text-token="headline-md">Terbaru dari RAIKA</h2>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-stretch">
              <article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between h-full">
                <div>
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrAXskFSzu8Aj0aNQsNk--B_fneoCWKckfZjExdiMTSxqulex1ASzAx_x2aUY0-9MFpq4bR6vTzf-1Z1UACqCA2YVodM5Rjqw7cnP6yLF0mrWkRdpjcehi8yxVrU9zE0NrUYGHCko3hRxtt8hin1D7oli1zXFk8xhIU5Iz7xbcdtoMv9cV_8AnM1HgGGiNoVmgAhNRRIAT3PQZLMqbJLl6gkxL21sUb4mrqgD5-Ac0fpsSyAqi894b9KNt4" alt="Jurnal terbuka dan teh hangat di meja kayu" class="w-full h-40 object-cover">
                  <div class="p-4 flex flex-col gap-2">
                    <span class="font-label text-label-sm text-secondary tabular-nums" data-design-text-token="label-sm">22 Des 2026</span>
                    <h3 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Refleksi Akhir Tahun: Menata Peta Kehidupan</h3>
                    <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Panduan praktis mengevaluasi perjalanan batin dengan welas asih sebelum memasuki tahun baru.</p>
                  </div>
                </div>
                <div class="px-4 pb-4">
                  <a href="#berita" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:text-secondary">
                    <span data-design-text-token="label-md">Baca Selengkapnya</span>
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
                  </a>
                </div>
              </article>

              <article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between h-full">
                <div>
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrARhhZAKy3cPcDmIHbr5XL1xMMf31dl4cJCSc-NBlSoEMKqkBi2SwdRQ5R4HBYByJwdAyXXgA6ciRUOSPpV4tfUX_SDNglFBJc-AUoe4Nc3z0kpjZ7r4HEc-63Aq6JZJ59PQlgFi63SLs2AjyYVBX1ftCdaXY4_8GRx2uItokRCY4a_0_yW58cneQF-ZdmApH5wDpSzr_Mlz0RFDjO_729HKeiTR2i1bL2dAf4MmYFm3Ofoy-RC05yZUGc" alt="Danau tenang memantulkan cahaya matahari pagi" class="w-full h-40 object-cover">
                  <div class="p-4 flex flex-col gap-2">
                    <span class="font-label text-label-sm text-secondary tabular-nums" data-design-text-token="label-sm">18 Des 2026</span>
                    <h3 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Mengapa Afirmasi Membutuhkan Kesadaran</h3>
                    <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Memahami perbedaan antara pengulangan kata dan penghayatan makna dalam diri.</p>
                  </div>
                </div>
                <div class="px-4 pb-4">
                  <a href="#berita" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:text-secondary">
                    <span data-design-text-token="label-md">Baca Selengkapnya</span>
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
                  </a>
                </div>
              </article>
            </div>
          </div>

        </div>
      </section>

      <!-- 9. CTA BERGABUNG (D.9) -->
      <section class="bg-surface py-section-sm">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="bg-surface-container-low border border-gold/40 rounded-lg p-8 sm:p-10 flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">
            <div class="flex flex-col gap-2 max-w-xl">
              <span class="font-label text-label-sm text-secondary uppercase tracking-wider" data-design-text-token="label-sm">Gabung Sekarang</span>
              <h2 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Mulai Perjalanan Anda Hari Ini</h2>
              <p class="font-body text-body-md text-on-surface-variant text-pretty" data-design-text-token="body-md">
                Bergabunglah sebagai anggota RAIKA Human Institute untuk mengakses kelas afirmasi, berdiskusi di komunitas, dan memetakan pertumbuhan diri Anda.
              </p>
            </div>
            <a href="dashboard_member.php" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="shrink-0 inline-flex items-center gap-2 px-6 py-3 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Daftar Sekarang</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
          </div>
        </div>
      </section>

    </main>

    <!-- 10. FOOTER (D.10) — Tanpa newsletter, toko, atau perpustakaan -->
    <footer class="bg-dark-navy text-on-primary border-t border-gold/30">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="flex flex-col gap-3">
          <div class="flex items-center gap-2.5">
            <svg class="w-8 h-8 text-gold shrink-0" viewBox="0 0 40 40" fill="none" aria-hidden="true">
              <path d="M20 4C17.5 11 16 17 20 26C24 17 22.5 11 20 4Z" fill="currentColor"></path>
              <path d="M20 26C13.5 21 9 14.5 9.5 8.5C14 11.5 17.5 17 20 26Z" fill="currentColor" opacity="0.8"></path>
              <path d="M20 26C26.5 21 31 14.5 30.5 8.5C26 11.5 22.5 17 20 26Z" fill="currentColor" opacity="0.8"></path>
            </svg>
            <span class="font-headline text-title-lg text-off-white" data-design-text-token="title-lg">RAIKA Human Institute</span>
          </div>
          <p class="font-body text-body-sm text-cream text-pretty" data-design-text-token="body-sm">
            Platform pembelajaran kehidupan dan kelas afirmasi untuk memahami manusia dan memetakan kehidupan secara sadar.
          </p>
        </div>

        <div class="flex flex-col gap-2.5">
          <h3 class="font-title text-title-md text-warm-gold" data-design-text-token="title-md">Navigasi</h3>
          <ul class="flex flex-col gap-2 font-body text-body-sm text-cream">
            <li><a href="beranda.php" class="hover:text-warm-gold transition-colors">Beranda</a></li>
            <li><a href="akademi.php" class="hover:text-warm-gold transition-colors">Akademi</a></li>
            <li><a href="komunitas.php" class="hover:text-warm-gold transition-colors">Komunitas</a></li>
            <li><a href="../berita/Berita.html" class="hover:text-warm-gold transition-colors">Berita</a></li>
            <li><a href="../tentang-kami/TentangKami.html" class="hover:text-warm-gold transition-colors">Tentang Kami</a></li>
          </ul>
        </div>

        <div class="flex flex-col gap-2.5">
          <h3 class="font-title text-title-md text-warm-gold" data-design-text-token="title-md">Kontak</h3>
          <ul class="flex flex-col gap-2 font-body text-body-sm text-cream">
            <li>salam@raikainstitute.id</li>
            <li class="tabular-nums">+62 21 5550 1842</li>
            <li>Jakarta Selatan, Indonesia</li>
          </ul>
        </div>

        <div class="flex flex-col gap-2.5">
          <h3 class="font-title text-title-md text-warm-gold" data-design-text-token="title-md">Media Sosial</h3>
          <div class="flex items-center gap-3 pt-1">
            <a href="#" aria-label="Instagram RAIKA" class="w-9 h-9 rounded-full bg-deep-navy border border-gold/30 flex items-center justify-center text-cream hover:text-warm-gold">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">photo_camera</span>
            </a>
            <a href="#" aria-label="YouTube RAIKA" class="w-9 h-9 rounded-full bg-deep-navy border border-gold/30 flex items-center justify-center text-cream hover:text-warm-gold">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">play_circle</span>
            </a>
            <a href="#" aria-label="LinkedIn RAIKA" class="w-9 h-9 rounded-full bg-deep-navy border border-gold/30 flex items-center justify-center text-cream hover:text-warm-gold">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">share</span>
            </a>
          </div>
        </div>
      </div>
      <div class="border-t border-gold/20 py-4 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 font-body text-body-sm text-cream">
          <span class="tabular-nums">© 2026 RAIKA HUMAN INSTITUTE. Seluruh hak cipta dilindungi.</span>
          <span>Memahami Manusia, Memetakan Kehidupan.</span>
        </div>
      </div>
    </footer>

  </div>

  <script>
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    if (btn && menu) {
      btn.addEventListener('click', () => {
        const isHidden = menu.hasAttribute('hidden');
        if (isHidden) {
          menu.removeAttribute('hidden');
          btn.setAttribute('aria-expanded', 'true');
        } else {
          menu.setAttribute('hidden', '');
          btn.setAttribute('aria-expanded', 'false');
        }
      });
    }
  </script>


</body></html>
