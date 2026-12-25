<?php
// Compatible with PHP & Laravel (rename to .blade.php inside resources/views/)
?>
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Pembelajaran — Fondasi Kesadaran Diri — RAIKA</title>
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
  <style>.material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
</head>
<body class="bg-surface text-on-surface font-body antialiased">
  <div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Topbar Pembelajaran (Section G) -->
    <header class="h-16 bg-dark-navy text-on-primary px-4 sm:px-6 flex items-center justify-between gap-4 border-b border-gold/30">
      <div class="flex items-center gap-4">
        <a href="dashboard_member.php" class="inline-flex items-center gap-1.5 font-label text-label-md text-warm-gold hover:text-off-white">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
          <span>Kelas Saya</span>
        </a>
        <span class="hidden sm:inline text-gold/40">|</span>
        <h1 class="font-headline text-title-md text-off-white truncate">Fondasi Kesadaran Diri</h1>
      </div>
      <div class="flex items-center gap-3">
        <span id="progress-label" class="font-label text-label-md text-cream tabular-nums">Progress: 75% (6/8 Modul)</span>
      </div>
    </header>

    <div class="flex-1 grid grid-cols-1 lg:grid-cols-12">

      <!-- Area Konten Pembelajaran Utama -->
      <main class="lg:col-span-8 p-6 lg:p-8 flex flex-col gap-6">
        <div class="relative rounded-md overflow-hidden bg-dark-navy border border-outline-variant">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrAnqNKPhYcBB-lOu3tD2wBmxpbnmegDnWmtSFU8uIwWdh8Tzo64CTNRwH3AUaxzfXXyq-4w1m2XaW9dYNA3_liwZV9eeCnLaAt5vHk02ZVc0z7-CdDHLKaRyWima_46NMncQdkyB0QtTrfWtUspT-J1QeySgwp8FP8YU_4j4q5UiQkD834qpJleFNKBdbJC_eB3t-rZZva9yh-GWLHDpIm_21jCxdQCM-LSeo4i70OnJGb483HyK4FjIQ" alt="Visual materi modul kesadaran diri" class="w-full h-72 sm:h-96 object-cover opacity-70">
          <div class="absolute inset-0 bg-dark-navy/40 flex flex-col items-center justify-center gap-3 text-center p-6">
            <button type="button" aria-label="Putar materi" class="w-16 h-16 rounded-full bg-gold text-dark-navy flex items-center justify-center shadow-lg hover:bg-warm-gold">
              <span class="material-symbols-outlined text-display-md" aria-hidden="true">play_arrow</span>
            </button>
            <span class="font-label text-label-lg text-off-white">Modul 7: Mengamati Pikiran Tanpa Menghakimi (28 Menit)</span>
          </div>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
              <span class="font-label text-label-sm text-secondary uppercase">Modul 7 dari 8</span>
              <h2 class="font-headline text-headline-md text-on-surface mt-0.5">Mengamati Pikiran Tanpa Menghakimi</h2>
            </div>
            <button id="mark-done-btn" type="button" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
              <span>Tandai Selesai</span>
            </button>
          </div>
          <p class="font-body text-body-md text-on-surface-variant text-pretty">
            Pada sesi ini, Anda diajak berlatih mengambil jarak yang sehat dari dialog batin yang kritis. Dengarkan audio afirmasi dengan posisi duduk nyaman dan catat refleksi Anda di jurnal pribadi.
          </p>
        </div>

        <!-- Navigasi Sebelumnya & Selanjutnya -->
        <div class="flex items-center justify-between pt-2">
          <button type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-md hover:bg-surface-container-low">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
            <span>Materi Sebelumnya</span>
          </button>
          <button type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-md hover:bg-warm-gold">
            <span>Materi Selanjutnya</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
          </button>
        </div>
      </main>

      <!-- Daftar Modul Kanan -->
      <aside class="lg:col-span-4 bg-surface-container-low border-t lg:border-t-0 lg:border-l border-outline-variant p-6 flex flex-col gap-4">
        <h2 class="font-headline text-headline-sm text-on-surface">Daftar Modul Kelas</h2>
        <div class="flex flex-col gap-2">
          <div class="p-3.5 rounded border border-outline-variant bg-surface-container-lowest flex items-center justify-between gap-2">
            <span class="font-body text-body-sm text-on-surface">1. Pengantar Kesadaran Diri</span>
            <span class="material-symbols-outlined text-success text-title-md" aria-hidden="true">check_circle</span>
          </div>
          <div class="p-3.5 rounded border border-outline-variant bg-surface-container-lowest flex items-center justify-between gap-2">
            <span class="font-body text-body-sm text-on-surface">2. Mengenali Pola Emosi</span>
            <span class="material-symbols-outlined text-success text-title-md" aria-hidden="true">check_circle</span>
          </div>
          <div class="p-3.5 rounded border border-outline-variant bg-surface-container-lowest flex items-center justify-between gap-2">
            <span class="font-body text-body-sm text-on-surface">6. Afirmasi Penerimaan Diri</span>
            <span class="material-symbols-outlined text-success text-title-md" aria-hidden="true">check_circle</span>
          </div>
          <div class="p-3.5 rounded border-2 border-gold bg-secondary-container/40 flex items-center justify-between gap-2">
            <span class="font-label text-label-md text-primary">7. Mengamati Pikiran Tanpa Menghakimi</span>
            <span class="font-label text-label-sm text-secondary">Aktif</span>
          </div>
          <div class="p-3.5 rounded border border-outline-variant bg-surface-container-lowest flex items-center justify-between gap-2">
            <span class="font-body text-body-sm text-on-surface-variant">8. Integrasi dalam Keseharian</span>
            <span class="font-label text-label-sm text-on-surface-variant tabular-nums">22 mnt</span>
          </div>
        </div>
      </aside>

    </div>

  </div>

  <script>
    const markBtn = document.getElementById('mark-done-btn');
    const progLabel = document.getElementById('progress-label');
    if (markBtn && progLabel) {
      markBtn.addEventListener('click', () => {
        markBtn.innerHTML = '<span class="material-symbols-outlined text-title-md">task_alt</span><span>Selesai Dipelajari</span>';
        markBtn.className = 'inline-flex items-center gap-2 px-5 py-2.5 rounded bg-success text-on-success font-label text-label-md';
        progLabel.textContent = 'Progress: 88% (7/8 Modul)';
      });
    }
  </script>


</body></html>
