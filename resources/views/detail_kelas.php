<?php
// Compatible with PHP & Laravel (rename to .blade.php inside resources/views/)
?>
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Kelas — Atlas Pemetaan Kehidupan — RAIKA</title>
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

    <!-- NAVBAR PUBLIK (Shell parity) -->
    <header class="sticky top-0 z-40 bg-surface-container-lowest border-b border-outline-variant">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <a href="beranda.php" class="flex items-center gap-3 shrink-0">
          <svg class="w-9 h-9 text-gold shrink-0" viewBox="0 0 40 40" fill="none" aria-hidden="true">
            <path d="M20 4C17.5 11 16 17 20 26C24 17 22.5 11 20 4Z" fill="currentColor"></path>
            <path d="M20 26C13.5 21 9 14.5 9.5 8.5C14 11.5 17.5 17 20 26Z" fill="currentColor" opacity="0.8"></path>
            <path d="M20 26C26.5 21 31 14.5 30.5 8.5C26 11.5 22.5 17 20 26Z" fill="currentColor" opacity="0.8"></path>
            <path d="M12 31H28" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
          </svg>
          <div class="flex flex-col">
            <span class="font-headline text-title-md text-primary tracking-wide leading-tight">RAIKA</span>
            <span class="font-label text-label-sm text-on-surface-variant tracking-wider uppercase">Human Institute</span>
          </div>
        </a>
        <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-6">
          <a href="beranda.php" class="font-label text-label-lg text-on-surface-variant hover:text-primary py-1">Beranda</a>
          <a href="akademi.php" class="font-label text-label-lg text-primary border-b-2 border-gold py-1">Akademi</a>
          <a href="komunitas.php" class="font-label text-label-lg text-on-surface-variant hover:text-primary py-1">Komunitas</a>
          <a href="../berita/Berita.html" class="font-label text-label-lg text-on-surface-variant hover:text-primary py-1">Berita</a>
          <a href="../tentang-kami/TentangKami.html" class="font-label text-label-lg text-on-surface-variant hover:text-primary py-1">Tentang Kami</a>
        </nav>
        <div class="hidden md:flex items-center gap-3 shrink-0">
          <a href="masuk.php" class="px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-lg hover:bg-surface-container-low">Masuk</a>
          <a href="daftar.php" class="px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold">Daftar</a>
        </div>
      </div>
    </header>

    <main class="flex-1">
      <!-- Breadcrumb -->
      <div class="bg-surface-container-low border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center gap-2 font-label text-label-md text-on-surface-variant">
          <a href="akademi.php" class="hover:text-primary flex items-center gap-1">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
            <span>Akademi</span>
          </a>
          <span>/</span>
          <span class="text-on-surface">Atlas Pemetaan Kehidupan</span>
        </div>
      </div>

      <!-- Hero Detail Kelas (F.4) -->
      <section class="bg-surface-container-low border-b border-outline-variant py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

          <div class="lg:col-span-7 flex flex-col gap-5">
            <div class="rounded-md overflow-hidden border border-outline-variant bg-surface-container-lowest">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDD-OWXzZAZTaykkxytLnedSt26TP6Tfui7Ejw7vZdjuxmFgqw7jhfu_Fq1m25jIDPlQh2-OHi6idAliu1tz88zEydIL2uHZHpAlnfVf3CFn90NX1Y8h8ddLkaYpQu4qC0G1zuXofGu1loPE4D8031_qmVUDFAO3hL8TgrCt3QqCIlsquD8gxrT9XkZvQV-ksJchweAYEaGriAWgxLZAhJzQvbuygcI2GETgI5eJ5L5twgEc2rUKMuFhLad" alt="Cover Kelas Atlas Pemetaan Kehidupan" class="w-full h-72 sm:h-80 object-cover">
            </div>
            <div class="flex flex-wrap items-center gap-2">
              <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Paket Permanen</span>
              <span class="px-3 py-1 rounded-full bg-surface-container text-on-surface font-label text-label-sm">Kesadaran Diri</span>
              <span class="px-3 py-1 rounded-full bg-surface-container text-on-surface font-label text-label-sm tabular-nums">10 Modul • 6 Jam Materi</span>
            </div>
            <h1 class="font-display text-display-md-mobile lg:text-display-md text-on-surface text-balance">Atlas Pemetaan Kehidupan</h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">
              Kelas afirmasi dan pemetaan diri komprehensif untuk mengenali nilai inti, menyelaraskan tujuan hidup, relasi keluarga, dan langkah karya jangka panjang tanpa kehilangan ketenangan batin.
            </p>
          </div>

          <!-- Purchase Card Kanan -->
          <aside class="lg:col-span-5 bg-surface-container-lowest border border-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-5">
            <div class="flex flex-col gap-1 border-b border-outline-variant pb-4">
              <span class="font-label text-label-md text-secondary">Pembelian Satu Kali • Akses Permanen</span>
              <div class="flex items-baseline gap-2">
                <span class="font-display text-headline-lg text-primary tabular-nums">Rp 590.000</span>
              </div>
              <span class="font-body text-body-sm text-on-surface-variant">Tanpa biaya bulanan. Akses materi berlaku selamanya.</span>
            </div>

            <div class="flex flex-col gap-2.5">
              <h2 class="font-title text-title-md text-on-surface">Benefit yang Anda Dapatkan</h2>
              <ul class="flex flex-col gap-2 font-body text-body-md text-on-surface-variant">
                <li class="flex items-start gap-2.5">
                  <span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check_circle</span>
                  <span>10 modul video &amp; audio afirmasi terpandu</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check_circle</span>
                  <span>Lembar kerja pemetaan kehidupan (PDF interaktif)</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check_circle</span>
                  <span>Akses permanen seluruh pembaruan materi kelas</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check_circle</span>
                  <span>Diskusi tanya-jawab di ruang Komunitas RAIKA</span>
                </li>
              </ul>
            </div>

            <div class="flex flex-col gap-2.5 pt-2">
              <a id="buy-now-btn" href="masuk.php?redirect=checkout" class="w-full text-center px-6 py-3 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-container transition-colors">
                Beli Sekarang
              </a>
              <a href="akademi.php" class="w-full text-center px-6 py-2.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">
                Kembali ke Daftar Kelas
              </a>
              <p id="auth-flow-note" class="font-body text-body-sm text-on-surface-variant text-center pt-1">
                Pengunjung belum login akan diarahkan ke halaman Masuk terlebih dahulu; pilihan paket tetap tersimpan.
              </p>
            </div>
          </aside>

        </div>
      </section>

      <!-- Daftar Materi / Modul & Informasi Instruktur (F.4) -->
      <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">

          <!-- Daftar Modul -->
          <div class="lg:col-span-7 flex flex-col gap-4">
            <h2 class="font-headline text-headline-md text-on-surface">Daftar Materi &amp; Modul</h2>
            <div class="border border-outline-variant rounded-md bg-surface-container-lowest divide-y divide-outline-variant">
              <div class="p-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                  <span class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md flex items-center justify-center tabular-nums">1</span>
                  <div>
                    <h3 class="font-title text-title-md text-on-surface">Mengenali Peta Batin Saat Ini</h3>
                    <p class="font-body text-body-sm text-on-surface-variant">Video refleksi &amp; lembar audit nilai diri</p>
                  </div>
                </div>
                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">32 mnt</span>
              </div>
              <div class="p-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                  <span class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md flex items-center justify-center tabular-nums">2</span>
                  <div>
                    <h3 class="font-title text-title-md text-on-surface">Pola Keputusan &amp; Akar Emosi</h3>
                    <p class="font-body text-body-sm text-on-surface-variant">Afirmasi kejernihan pikiran</p>
                  </div>
                </div>
                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">40 mnt</span>
              </div>
              <div class="p-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                  <span class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md flex items-center justify-center tabular-nums">3</span>
                  <div>
                    <h3 class="font-title text-title-md text-on-surface">Menata Prioritas &amp; Relasi Harmonis</h3>
                    <p class="font-body text-body-sm text-on-surface-variant">Latihan komunikasi sadar &amp; batasan sehat</p>
                  </div>
                </div>
                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">45 mnt</span>
              </div>
              <div class="p-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                  <span class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md flex items-center justify-center tabular-nums">4</span>
                  <div>
                    <h3 class="font-title text-title-md text-on-surface">Merancang Kompas Kehidupan 5 Tahun</h3>
                    <p class="font-body text-body-sm text-on-surface-variant">Praktik penulisan visi &amp; afirmasi komitmen</p>
                  </div>
                </div>
                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">50 mnt</span>
              </div>
            </div>
          </div>

          <!-- Informasi Instruktur -->
          <div class="lg:col-span-5 flex flex-col gap-4">
            <h2 class="font-headline text-headline-md text-on-surface">Instruktur Kelas</h2>
            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
              <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-headline-sm shrink-0">AR</div>
                <div>
                  <h3 class="font-title text-title-lg text-on-surface">Dr. Ardiansyah Rahman</h3>
                  <p class="font-body text-body-sm text-secondary">Pembimbing Kesadaran Diri &amp; Humanistik</p>
                </div>
              </div>
              <p class="font-body text-body-md text-on-surface-variant text-pretty">
                Praktisi pengembangan manusia dengan pengalaman 14 tahun mendampingi individu dan keluarga dalam pemetaan potensi diri, resolusi konflik batin, dan praktik afirmasi reflektif.
              </p>
            </div>
          </div>

        </div>
      </section>
    </main>

    <!-- FOOTER -->
    <footer class="bg-dark-navy text-on-primary border-t border-gold/30">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 font-body text-body-sm text-cream">
        <span class="tabular-nums">© 2026 RAIKA HUMAN INSTITUTE. Seluruh hak cipta dilindungi.</span>
        <span>Memahami Manusia, Memetakan Kehidupan.</span>
      </div>
    </footer>

  </div>
  <script data-stitch-original-script="212f366cc84003b7===../../images/class_peta_hidup.jpg">
    const buyBtn = document.getElementById('buy-now-btn');
    if (buyBtn) {
      const isLoggedIn = localStorage.getItem('raika_logged_in') === 'true';
      buyBtn.setAttribute('href', isLoggedIn ? 'checkout.php' : 'masuk.php?redirect=checkout');
      buyBtn.addEventListener('click', () => {
        const pkg = {
          title: 'Atlas Pemetaan Kehidupan',
          type: 'Paket Permanen',
          price: 590000,
          priceText: 'Rp 590.000',
          img: 'https://lh3.googleusercontent.com/aida/ALJJyrDD-OWXzZAZTaykkxytLnedSt26TP6Tfui7Ejw7vZdjuxmFgqw7jhfu_Fq1m25jIDPlQh2-OHi6idAliu1tz88zEydIL2uHZHpAlnfVf3CFn90NX1Y8h8ddLkaYpQu4qC0G1zuXofGu1loPE4D8031_qmVUDFAO3hL8TgrCt3QqCIlsquD8gxrT9XkZvQV-ksJchweAYEaGriAWgxLZAhJzQvbuygcI2GETgI5eJ5L5twgEc2rUKMuFhLad'
        };
        localStorage.setItem('raika_pending_package', JSON.stringify(pkg));
      });
    }
  </script>


</body></html>
