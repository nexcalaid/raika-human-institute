<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesan &amp; Notifikasi — RAIKA Human Institute</title>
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

    <!-- SIDEBAR MEMBER (10 exact menu items) -->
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
            <span class="font-label text-label-sm text-warm-gold">Portal Member</span>
          </div>
        </a>

        <nav aria-label="Menu Member" class="flex flex-col gap-1">
          <a href="{{ route('dashboard.member') }}" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
            <span>Dashboard Member</span>
          </a>
          <a href="{{ url('/profil-member') }}" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
            <span>Profil Saya</span>
          </a>
          <a href="{{ route('dashboard.member') }}#kelas-saya" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
            <span>Kelas Saya</span>
          </a>
          <a href="{{ route('dashboard.member') }}#langganan-saya" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">autorenew</span>
            <span>Langganan Saya</span>
          </a>
          <a href="{{ route('komunitas') }}" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">forum</span>
            <span>Komunitas</span>
          </a>
          <a href="{{ url('/berita') }}" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">article</span>
            <span>Berita</span>
          </a>
          <a href="#" aria-current="page" class="flex items-center justify-between px-3 py-2.5 rounded bg-deep-navy text-warm-gold font-label text-label-lg border-l-2 border-gold">
            <span class="flex items-center gap-3">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">mail</span>
              <span>Pesan kepada Admin</span>
            </span>
            <span id="sidebar-notif-badge" class="px-2 py-0.5 rounded-full bg-gold text-dark-navy font-label text-label-sm tabular-nums">2</span>
          </a>
        </nav>
      </div>

      <div class="p-5 border-t border-gold/20">
        <a href="{{ route('beranda') }}" onclick="localStorage.removeItem(&#39;raika_logged_in&#39;)" class="flex items-center gap-3 px-3 py-2 rounded text-cream hover:bg-deep-navy font-label text-label-lg transition-colors">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
          <span>Logout</span>
        </a>
      </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
        <h1 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Pesan &amp; Notifikasi</h1>
        <div class="flex items-center gap-4">
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-title text-title-md">NK</div>
            <div class="hidden sm:flex flex-col">
              <span class="font-label text-label-md text-on-surface">Nadia Kusuma</span>
              <span class="font-body text-body-sm text-on-surface-variant">@nadiakusuma</span>
            </div>
          </div>
        </div>
      </header>

      <main class="p-6 lg:p-8 flex flex-col gap-8 max-w-5xl">

        <!-- PESAN DENGAN ADMIN / MENTOR -->
        <section class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col">
          <div class="px-6 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
            <div>
              <h2 class="font-headline text-headline-sm text-on-surface">Pesan Pendamping &amp; Admin</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Konsultasi seputar kelas, langganan, dan materi refleksi.</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Simulasi Percakapan</span>
          </div>

          <div id="chat-thread" class="p-6 flex flex-col gap-4 bg-surface-container-low/50 max-h-96 overflow-y-auto">
            <div class="flex flex-col gap-1 max-w-lg">
              <span class="font-label text-label-sm text-on-surface-variant">Admin Akademi • 09:15 WIB</span>
              <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-3.5 font-body text-body-md text-on-surface">
                Selamat pagi Ibu Nadia. Modul ke-7 pada kelas Fondasi Kesadaran Diri sudah tersedia untuk diakses. Jika ada kendala teknis, silakan balas pesan ini.
              </div>
            </div>

            <div class="flex flex-col gap-1 max-w-lg self-end items-end">
              <span class="font-label text-label-sm text-on-surface-variant">Anda • 09:32 WIB</span>
              <div class="bg-primary text-on-primary rounded-md p-3.5 font-body text-body-md">
                Terima kasih informasinya. Apakah lembar refleksi harian bisa diunduh dalam format PDF dari halaman pembelajaran?
              </div>
            </div>

            <div class="flex flex-col gap-1 max-w-lg">
              <span class="font-label text-label-sm text-on-surface-variant">Admin Akademi • 09:40 WIB</span>
              <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-3.5 font-body text-body-md text-on-surface">
                Tentu, panduan latihan afirmasi dan lembar refleksi tersedia langsung di bagian bawah materi setiap modul.
              </div>
            </div>
          </div>

          <form id="message-form" class="p-4 border-t border-outline-variant bg-surface-container-lowest flex flex-col sm:flex-row gap-3">
            <label for="message-input" class="sr-only">Tulis pesan</label>
            <input id="message-input" type="text" required placeholder="Tulis pesan untuk admin atau mentor..." class="flex-1 rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-primary">
            <button type="submit" class="px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container transition-colors shrink-0">Kirim Pesan</button>
          </form>
        </section>

        <!-- NOTIFIKASI SISTEM -->
        <section id="notifikasi" class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col">
          <div class="px-6 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
            <div>
              <h2 class="font-headline text-headline-sm text-on-surface">Notifikasi</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Pembaruan kelas, status langganan, dan balasan komunitas.</p>
            </div>
            <button id="mark-all-read" type="button" class="px-3.5 py-1.5 rounded border border-outline-variant font-label text-label-md text-on-surface hover:bg-surface-container-low">Tandai Semua Dibaca</button>
          </div>

          <div class="divide-y divide-outline-variant" id="notif-list">
            <article class="notif-item p-5 flex items-start justify-between gap-4 bg-secondary-container/30" data-unread="true">
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-secondary mt-0.5" aria-hidden="true">school</span>
                <div class="flex flex-col gap-1">
                  <div class="flex flex-wrap items-center gap-2">
                    <h3 class="font-title text-title-sm text-on-surface">Modul Baru: Praktik Kesadaran Sehari-hari</h3>
                    <span class="unread-dot px-2 py-0.5 rounded-full bg-gold text-dark-navy font-label text-label-sm">Baru</span>
                  </div>
                  <p class="font-body text-body-sm text-on-surface-variant">Modul 7 telah ditambahkan ke kelas Fondasi Kesadaran Diri Anda.</p>
                  <span class="font-label text-label-sm text-on-surface-variant tabular-nums">Hari ini, 08:00 WIB</span>
                </div>
              </div>
              <a href="{{ url('/detail-pembelajaran') }}" class="font-label text-label-md text-secondary hover:underline shrink-0">Buka Kelas</a>
            </article>

            <article class="notif-item p-5 flex items-start justify-between gap-4 bg-secondary-container/30" data-unread="true">
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-secondary mt-0.5" aria-hidden="true">forum</span>
                <div class="flex flex-col gap-1">
                  <div class="flex flex-wrap items-center gap-2">
                    <h3 class="font-title text-title-sm text-on-surface">Balasan Baru di Komunitas</h3>
                    <span class="unread-dot px-2 py-0.5 rounded-full bg-gold text-dark-navy font-label text-label-sm">Baru</span>
                  </div>
                  <p class="font-body text-body-sm text-on-surface-variant">Raka Pratama menanggapi refleksi Anda tentang rutinitas pagi.</p>
                  <span class="font-label text-label-sm text-on-surface-variant tabular-nums">Kemarin, 19:20 WIB</span>
                </div>
              </div>
              <a href="{{ url('/detail-postingan') }}" class="font-label text-label-md text-secondary hover:underline shrink-0">Lihat Diskusi</a>
            </article>

            <article class="notif-item p-5 flex items-start justify-between gap-4" data-unread="false">
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-on-surface-variant mt-0.5" aria-hidden="true">receipt_long</span>
                <div class="flex flex-col gap-1">
                  <h3 class="font-title text-title-sm text-on-surface">Perpanjangan Langganan Berhasil</h3>
                  <p class="font-body text-body-sm text-on-surface-variant">Langganan Program Afirmasi Ketenangan aktif hingga 25 Nov 2026.</p>
                  <span class="font-label text-label-sm text-on-surface-variant tabular-nums">25 Okt 2026, 10:12 WIB</span>
                </div>
              </div>
              <a href="{{ route('dashboard.member') }}#riwayat-transaksi" class="font-label text-label-md text-on-surface-variant hover:underline shrink-0">Riwayat</a>
            </article>
          </div>
        </section>
      </main>
    </div>
  </div>

  <script>
    document.getElementById('message-form').addEventListener('submit', function(e) {
      e.preventDefault();
      const input = document.getElementById('message-input');
      const text = input.value.trim();
      if (!text) return;

      const thread = document.getElementById('chat-thread');
      const wrapper = document.createElement('div');
      wrapper.className = 'flex flex-col gap-1 max-w-lg self-end items-end';
      wrapper.innerHTML = '<span class="font-label text-label-sm text-on-surface-variant">Anda • Baru saja</span>' +
        '<div class="bg-primary text-on-primary rounded-md p-3.5 font-body text-body-md"></div>';
      wrapper.querySelector('div').textContent = text;
      thread.appendChild(wrapper);
      thread.scrollTop = thread.scrollHeight;
      input.value = '';
    });

    document.getElementById('mark-all-read').addEventListener('click', function() {
      document.querySelectorAll('.notif-item').forEach(function(item) {
        item.classList.remove('bg-secondary-container/30');
        item.dataset.unread = 'false';
      });
      document.querySelectorAll('.unread-dot').forEach(function(dot) {
        dot.hidden = true;
      });
      const badge = document.getElementById('sidebar-notif-badge');
      badge.textContent = '0';
      badge.hidden = true;
    });
  </script>


</body></html>
