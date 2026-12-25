<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Komunitas — RAIKA Human Institute</title>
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
  <div class="min-h-screen flex flex-col">

    <!-- NAVBAR PUBLIK -->
    <header class="sticky top-0 z-40 bg-surface-container-lowest border-b border-outline-variant">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0">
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
          <a href="{{ url('/') }}" class="font-label text-label-lg text-on-surface-variant hover:text-primary py-1">Beranda</a>
          <a href="{{ url('/akademi') }}" class="font-label text-label-lg text-on-surface-variant hover:text-primary py-1">Akademi</a>
          <a href="{{ url('/komunitas') }}" class="font-label text-label-lg text-primary border-b-2 border-gold py-1">Komunitas</a>
          <a href="{{ url('/#berita') }}" class="font-label text-label-lg text-on-surface-variant hover:text-primary py-1">Berita</a>
          <a href="{{ url('/#tentang-kami') }}" class="font-label text-label-lg text-on-surface-variant hover:text-primary py-1">Tentang Kami</a>
        </nav>
        <div class="hidden md:flex items-center gap-3 shrink-0">
          <a href="{{ url('/login') }}" class="px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-lg hover:bg-surface-container-low">Masuk</a>
          <a href="{{ url('/register') }}" class="px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold">Daftar</a>
        </div>
      </div>
    </header>

    <main class="flex-1">
      <!-- Banner Komunitas -->
      <section class="relative bg-dark-navy text-on-primary overflow-hidden">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrADFqdKSLgDLNEBHMxMDjI4Dx3p0PM8q9gJRQaZew32k5H8nCp7zR2-mBlMxpJJFFDIkF0_HfbY3BSlKD9qYZSGFX07HGWfdj68r3G_PkwsaS5iSOmHGmiU_jbjRONHZprdBcpfVZgZfhAfrAz1S53qsmpCEzN_5E86yT18vGda5hTVpgC461Aq1fSfbMVOI-FLi6wANLvhgGG3b8fvhyzNhjS_sGB6ZJ_p6_gPzRXPHY9xGFXlYTNZb4KZrYc0" alt="Anggota Komunitas RAIKA berdiskusi bersama" class="absolute inset-0 w-full h-full object-cover opacity-35">
        <div class="absolute inset-0 bg-gradient-to-r from-dark-navy via-dark-navy/85 to-dark-navy/40"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 flex flex-col md:flex-row md:items-center justify-between gap-6">
          <div class="max-w-2xl flex flex-col gap-2">
            <span class="font-label text-label-sm text-warm-gold uppercase tracking-wider">Ruang Diskusi Anggota</span>
            <h1 class="font-display text-display-md-mobile lg:text-display-md text-off-white">Komunitas RAIKA</h1>
            <p class="font-body text-body-md text-cream text-pretty">
              Tempat anggota yang telah mendaftar untuk bertanya, berbagi pengalaman refleksi, dan bertumbuh bersama.
            </p>
            <div class="flex items-center gap-4 pt-1 font-label text-label-md text-warm-gold tabular-nums">
              <span>1.240 Anggota Terdaftar</span>
              <span>•</span>
              <span>312 Diskusi Terjawab</span>
            </div>
          </div>
          <button id="open-post-modal" type="button" class="shrink-0 inline-flex items-center gap-2 px-5 py-3 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit_square</span>
            <span>Buat Postingan</span>
          </button>
        </div>
      </section>

      <!-- Filter & Daftar Postingan -->
      <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">

          <!-- Sidebar Kategori -->
          <aside class="lg:col-span-3 flex flex-col gap-4">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-4 flex flex-col gap-2">
              <h2 class="font-title text-title-md text-on-surface pb-2 border-b border-outline-variant">Kategori Diskusi</h2>
              <button type="button" class="text-left px-3 py-2 rounded bg-secondary-container text-on-secondary-container font-label text-label-md">Semua Topik</button>
              <button type="button" class="text-left px-3 py-2 rounded text-on-surface-variant hover:bg-surface-container-low font-label text-label-md">Refleksi Diri</button>
              <button type="button" class="text-left px-3 py-2 rounded text-on-surface-variant hover:bg-surface-container-low font-label text-label-md">Pertanyaan Kelas</button>
              <button type="button" class="text-left px-3 py-2 rounded text-on-surface-variant hover:bg-surface-container-low font-label text-label-md">Pengalaman Nyata</button>
              <button type="button" class="text-left px-3 py-2 rounded text-on-surface-variant hover:bg-surface-container-low font-label text-label-md">Relasi &amp; Keluarga</button>
            </div>
          </aside>

          <!-- Feed Postingan -->
          <div class="lg:col-span-9 flex flex-col gap-5">
            <div class="flex flex-col sm:flex-row gap-3">
              <div class="relative flex-1 flex items-center">
                <span class="material-symbols-outlined text-on-surface-variant text-title-md absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                <input type="search" placeholder="Cari diskusi atau pertanyaan..." class="w-full pl-9 pr-3 py-2 rounded border border-outline-variant bg-surface-container-lowest text-body-md focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
              </div>
              <select aria-label="Urutkan postingan" class="px-3.5 py-2 rounded border border-outline-variant bg-surface-container-lowest text-body-md">
                <option>Terbaru</option>
                <option>Terpopuler</option>
              </select>
            </div>

            <!-- Post 1 -->
            <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-3">
              <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-title text-title-md">NK</div>
                  <div>
                    <span class="font-label text-label-lg text-on-surface block">Nadia Kusuma</span>
                    <span class="font-body text-body-sm text-on-surface-variant tabular-nums">25 Des 2026 • Refleksi Diri</span>
                  </div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Terjawab</span>
              </div>
              <h3 class="font-headline text-headline-sm text-on-surface">
                <a href="{{ url('/komunitas') }}" class="hover:text-secondary">Bagaimana menjaga konsistensi afirmasi pagi saat jadwal padat?</a>
              </h3>
              <p class="font-body text-body-md text-on-surface-variant text-pretty">
                Saya sudah mengikuti Modul 3 kelas Afirmasi Pagi &amp; Ketenangan, namun di hari kerja sering terburu-buru. Apakah ada ritme praktis 5 menit yang teman-teman terapkan?
              </p>
              <div class="pt-3 border-t border-outline-variant flex items-center justify-between text-label-md text-on-surface-variant">
                <div class="flex items-center gap-5 tabular-nums">
                  <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-title-md text-gold" aria-hidden="true">favorite</span> 24 Suka</span>
                  <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-title-md" aria-hidden="true">chat_bubble</span> 8 Komentar</span>
                </div>
                <a href="{{ url('/komunitas') }}" class="font-label text-label-md text-primary hover:text-secondary">Lihat Diskusi</a>
              </div>
            </article>

            <!-- Post 2 -->
            <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-3">
              <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full bg-deep-navy text-warm-gold flex items-center justify-center font-title text-title-md">BP</div>
                  <div>
                    <span class="font-label text-label-lg text-on-surface block">Bima Pratama</span>
                    <span class="font-body text-body-sm text-on-surface-variant tabular-nums">23 Des 2026 • Pengalaman Nyata</span>
                  </div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Berbagi</span>
              </div>
              <h3 class="font-headline text-headline-sm text-on-surface">
                <a href="{{ url('/komunitas') }}" class="hover:text-secondary">Perubahan pola komunikasi keluarga setelah menyusun Atlas Kehidupan</a>
              </h3>
              <p class="font-body text-body-md text-on-surface-variant text-pretty">
                Setelah memetakan nilai inti di kelas Atlas Pemetaan Kehidupan, saya belajar mendengarkan pasangan tanpa langsung bereaksi defensif.
              </p>
              <div class="pt-3 border-t border-outline-variant flex items-center justify-between text-label-md text-on-surface-variant">
                <div class="flex items-center gap-5 tabular-nums">
                  <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-title-md text-gold" aria-hidden="true">favorite</span> 41 Suka</span>
                  <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-title-md" aria-hidden="true">chat_bubble</span> 12 Komentar</span>
                </div>
                <a href="{{ url('/komunitas') }}" class="font-label text-label-md text-primary hover:text-secondary">Lihat Diskusi</a>
              </div>
            </article>

            <!-- Pagination -->
            <div class="pt-2 flex items-center justify-between">
              <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Halaman 1 dari 12</span>
              <div class="flex items-center gap-2">
                <button type="button" disabled class="px-3 py-1.5 rounded border border-outline-variant text-on-surface-variant font-label text-label-md opacity-50">Sebelumnya</button>
                <button type="button" class="px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md tabular-nums">1</button>
                <button type="button" class="px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Berikutnya</button>
              </div>
            </div>
          </div>

        </div>
      </section>
    </main>

    <!-- Modal Buat Postingan (Member) -->
    <div id="post-modal" hidden class="fixed inset-0 z-50 bg-dark-navy/60 flex items-center justify-center p-4">
      <div class="w-full max-w-lg bg-surface-container-lowest border border-outline-variant rounded-md p-6 shadow-lg flex flex-col gap-4">
        <div class="flex items-center justify-between border-b border-outline-variant pb-3">
          <h2 class="font-headline text-headline-sm text-on-surface">Buat Postingan / Pertanyaan</h2>
          <button id="close-post-modal" type="button" aria-label="Tutup modal" class="text-on-surface-variant hover:text-on-surface">
            <span class="material-symbols-outlined" aria-hidden="true">close</span>
          </button>
        </div>
        <form method="POST" action="{{ url('/komunitas') }}" class="flex flex-col gap-3">
          @csrf
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-md">Judul</span>
            <input type="text" name="title" placeholder="Tulis judul diskusi Anda..." class="w-full px-3 py-2 rounded border border-outline-variant bg-surface text-body-md">
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-md">Kategori</span>
            <select name="category" class="w-full px-3 py-2 rounded border border-outline-variant bg-surface text-body-md">
              <option value="Refleksi Diri">Refleksi Diri</option>
              <option value="Pertanyaan Kelas">Pertanyaan Kelas</option>
              <option value="Pengalaman Nyata">Pengalaman Nyata</option>
            </select>
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-md">Isi Postingan</span>
            <textarea name="body" rows="4" placeholder="Bagikan cerita atau pertanyaan Anda..." class="w-full px-3 py-2 rounded border border-outline-variant bg-surface text-body-md"></textarea>
          </label>
          <div class="flex justify-end gap-2 pt-2">
            <button id="cancel-post-modal" type="button" class="px-4 py-2 rounded border border-outline-variant text-on-surface font-label text-label-md">Batal</button>
            <button type="submit" class="px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md">Terbitkan</button>
          </div>
        </form>
      </div>
    </div>

    <footer class="bg-dark-navy text-on-primary border-t border-gold/30">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 font-body text-body-sm text-cream">
        <span class="tabular-nums">© 2026 RAIKA HUMAN INSTITUTE. Seluruh hak cipta dilindungi.</span>
        <span>Memahami Manusia, Memetakan Kehidupan.</span>
      </div>
    </footer>

  </div>

  <script>
    const modal = document.getElementById('post-modal');
    const openBtn = document.getElementById('open-post-modal');
    const closeBtn = document.getElementById('close-post-modal');
    const cancelBtn = document.getElementById('cancel-post-modal');
    if (openBtn && modal) {
      openBtn.addEventListener('click', () => {
        modal.removeAttribute('hidden');
      });
    }
    if (closeBtn && modal) closeBtn.addEventListener('click', () => modal.setAttribute('hidden', ''));
    if (cancelBtn && modal) cancelBtn.addEventListener('click', () => modal.setAttribute('hidden', ''));
  </script>
</body>
</html>
