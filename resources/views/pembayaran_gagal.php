<?php
// Compatible with PHP & Laravel (rename to .blade.php inside resources/views/)
?>
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pembayaran Gagal — RAIKA Human Institute</title>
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
  <div class="min-h-[1024px] flex items-center justify-center p-4 sm:p-6" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <main class="w-full max-w-lg bg-surface-container-lowest border border-outline-variant rounded-md p-8 shadow-sm flex flex-col items-center text-center gap-5">
      <div id="status-icon-wrap" class="w-16 h-16 rounded-full bg-error-container text-on-error-container flex items-center justify-center">
        <span id="status-icon" class="material-symbols-outlined text-display-md" aria-hidden="true">error</span>
      </div>
      <div class="flex flex-col gap-1.5">
        <span id="status-badge" class="px-3 py-0.5 rounded-full bg-error-container text-on-error-container font-label text-label-sm w-fit mx-auto">Midtrans • Status: Gagal</span>
        <h1 id="status-title" class="font-display text-headline-lg text-on-surface">Pembayaran Gagal</h1>
        <p id="status-desc" class="font-body text-body-md text-on-surface-variant text-pretty">
          Konfirmasi pembayaran ditolak oleh penyedia layanan. Tidak ada dana yang dipotong dari akun Anda.
        </p>
      </div>

      <div class="w-full bg-surface-container-low border border-outline-variant rounded p-4 flex flex-col gap-2 text-left font-body text-body-sm">
        <div class="flex justify-between">
          <span class="text-on-surface-variant">Nomor Transaksi</span>
          <span class="text-on-surface tabular-nums font-medium">RAIKA-MID-20261025</span>
        </div>
        <div class="flex justify-between">
          <span class="text-on-surface-variant">Kelas</span>
          <span class="text-on-surface font-medium">Atlas Pemetaan Kehidupan</span>
        </div>
        <div class="flex justify-between">
          <span class="text-on-surface-variant">Status Pembayaran</span>
          <span id="status-detail" class="text-error font-medium">Gagal</span>
        </div>
      </div>

      <div class="w-full flex flex-col sm:flex-row gap-3 pt-2">
        <a id="primary-action" href="checkout.php" class="flex-1 text-center px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-container">
          Coba Bayar Lagi
        </a>
        <a href="dashboard_member.php#riwayat-transaksi" class="flex-1 text-center px-5 py-2.5 rounded border border-outline-variant text-on-surface font-label text-label-lg hover:bg-surface-container-low">
          Riwayat Transaksi
        </a>
      </div>

      <div class="w-full border-t border-outline-variant pt-4 flex flex-wrap justify-center gap-2">
        <button type="button" onclick="setStatus('pending')" class="px-2.5 py-1 rounded border border-outline-variant font-label text-label-sm hover:bg-surface-container-low">Pending</button>
        <button type="button" onclick="setStatus('gagal')" class="px-2.5 py-1 rounded border border-outline-variant font-label text-label-sm hover:bg-surface-container-low">Gagal</button>
        <button type="button" onclick="setStatus('expired')" class="px-2.5 py-1 rounded border border-outline-variant font-label text-label-sm hover:bg-surface-container-low">Expired</button>
        <button type="button" onclick="setStatus('dibatalkan')" class="px-2.5 py-1 rounded border border-outline-variant font-label text-label-sm hover:bg-surface-container-low">Dibatalkan</button>
      </div>
    </main>
  </div>
  <script>
    const states = {
      pending: {
        icon: 'schedule',
        wrapClass: 'w-16 h-16 rounded-full bg-warning-container text-on-warning-container flex items-center justify-center',
        badge: 'Midtrans • Status: Pending',
        badgeClass: 'px-3 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm w-fit mx-auto',
        title: 'Menunggu Pembayaran',
        desc: 'Silakan selesaikan pembayaran Anda melalui Midtrans sebelum batas waktu berakhir. Akses kelas belum aktif selama status masih Pending.',
        detail: 'Menunggu Pembayaran',
        cta: 'Cek Status Pembayaran',
        href: 'dashboard_member.php#riwayat-transaksi'
      },
      gagal: {
        icon: 'error',
        wrapClass: 'w-16 h-16 rounded-full bg-error-container text-on-error-container flex items-center justify-center',
        badge: 'Midtrans • Status: Gagal',
        badgeClass: 'px-3 py-0.5 rounded-full bg-error-container text-on-error-container font-label text-label-sm w-fit mx-auto',
        title: 'Pembayaran Gagal',
        desc: 'Konfirmasi pembayaran ditolak oleh penyedia layanan. Tidak ada dana yang dipotong dari akun Anda.',
        detail: 'Gagal',
        cta: 'Coba Bayar Lagi',
        href: 'checkout.php'
      },
      expired: {
        icon: 'timer_off',
        wrapClass: 'w-16 h-16 rounded-full bg-error-container text-on-error-container flex items-center justify-center',
        badge: 'Midtrans • Status: Expired',
        badgeClass: 'px-3 py-0.5 rounded-full bg-error-container text-on-error-container font-label text-label-sm w-fit mx-auto',
        title: 'Pembayaran Kedaluwarsa',
        desc: 'Batas waktu pembayaran telah berakhir. Silakan buat transaksi baru untuk melanjutkan.',
        detail: 'Expired',
        cta: 'Coba Bayar Lagi',
        href: 'checkout.php'
      },
      dibatalkan: {
        icon: 'cancel',
        wrapClass: 'w-16 h-16 rounded-full bg-surface-container text-on-surface flex items-center justify-center',
        badge: 'Midtrans • Status: Dibatalkan',
        badgeClass: 'px-3 py-0.5 rounded-full bg-surface-container text-on-surface font-label text-label-sm w-fit mx-auto',
        title: 'Pembayaran Dibatalkan',
        desc: 'Transaksi ini telah dibatalkan. Anda dapat memilih kelas dan melakukan checkout kembali kapan saja.',
        detail: 'Dibatalkan',
        cta: 'Kembali ke Checkout',
        href: 'checkout.php'
      }
    };

    function setStatus(statusKey) {
      const s = states[statusKey] || states.gagal;
      document.getElementById('status-icon').textContent = s.icon;
      document.getElementById('status-icon-wrap').className = s.wrapClass;
      const badge = document.getElementById('status-badge');
      badge.textContent = s.badge;
      badge.className = s.badgeClass;
      document.getElementById('status-title').textContent = s.title;
      document.getElementById('status-desc').textContent = s.desc;
      document.getElementById('status-detail').textContent = s.detail;
      const cta = document.getElementById('primary-action');
      cta.textContent = s.cta;
      cta.href = s.href;
    }

    const params = new URLSearchParams(window.location.search);
    const initialStatus = params.get('status');
    if (initialStatus && states[initialStatus]) {
      setStatus(initialStatus);
    }
  </script>
</body></html>
