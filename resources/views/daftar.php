<?php
// Compatible with PHP & Laravel (rename to .blade.php inside resources/views/)
?>
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Anggota — RAIKA Human Institute</title>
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
<body class="bg-surface-container-low text-on-surface font-body antialiased">
  <div class="min-h-[1024px] flex flex-col justify-center items-center p-4 sm:p-6" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <main class="w-full max-w-lg bg-surface-container-lowest border border-outline-variant rounded-md p-8 shadow-sm flex flex-col gap-6">
      <div class="flex flex-col items-center text-center gap-1.5">
        <a href="beranda.php" class="font-headline text-title-lg text-primary">RAIKA HUMAN INSTITUTE</a>
        <h1 class="font-display text-headline-md text-on-surface">Daftar Anggota Baru</h1>
        <p class="font-body text-body-sm text-on-surface-variant">Lengkapi data diri Anda untuk bergabung di akademi dan komunitas.</p>
      </div>

      <div id="reg-pkg-banner" hidden class="p-3 rounded border border-gold bg-secondary-container/40 text-on-secondary-container font-body text-body-sm">
        Paket dipilih: <strong id="reg-pkg-name"></strong>. Daftar akun untuk melanjutkan ke Checkout.
      </div>

      <div id="reg-alert" hidden class="p-3 rounded border text-body-sm"></div>

      <form id="reg-form" class="grid grid-cols-1 sm:grid-cols-2 gap-4" novalidate>
        <label class="flex flex-col gap-1.5 sm:col-span-2">
          <span class="font-label text-label-md text-on-surface">Nama Lengkap</span>
          <input type="text" required placeholder="Nama lengkap Anda" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
        </label>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Username</span>
          <input type="text" required placeholder="username_unik" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
        </label>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Nomor Telepon</span>
          <input type="tel" inputmode="numeric" required placeholder="081234567890" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md tabular-nums focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
        </label>

        <label class="flex flex-col gap-1.5 sm:col-span-2">
          <span class="font-label text-label-md text-on-surface">Email</span>
          <input type="email" required placeholder="nama@email.com" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
        </label>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Password</span>
          <input id="reg-pw" type="password" required placeholder="Minimal 8 karakter" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
        </label>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Konfirmasi Password</span>
          <input id="reg-pw2" type="password" required placeholder="Ulangi password" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
        </label>

        <label class="flex items-start gap-2.5 sm:col-span-2 cursor-pointer pt-1">
          <input id="reg-terms" type="checkbox" required class="mt-0.5 rounded border-outline-variant text-primary focus:ring-gold">
          <span class="font-body text-body-sm text-on-surface-variant">Saya menyetujui syarat dan ketentuan keanggotaan RAIKA Human Institute.</span>
        </label>

        <button type="submit" class="sm:col-span-2 w-full py-2.5 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors">
          Daftar Sekarang
        </button>
      </form>

      <p class="text-center font-body text-body-sm text-on-surface-variant border-t border-outline-variant pt-4">
        Sudah memiliki akun? <a href="masuk.php" class="font-label text-secondary hover:underline">Masuk di sini</a>
      </p>
    </main>
  </div>

  <script>
    const regForm = document.getElementById('reg-form');
    const regAlert = document.getElementById('reg-alert');
    const regPendingRaw = localStorage.getItem('raika_pending_package');
    if (regPendingRaw) {
      try {
        const pkg = JSON.parse(regPendingRaw);
        document.getElementById('reg-pkg-name').textContent = pkg.title + ' (' + pkg.type + ')';
        document.getElementById('reg-pkg-banner').hidden = false;
      } catch (err) {}
    }
    if (regForm) {
      regForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const pw1 = document.getElementById('reg-pw').value;
        const pw2 = document.getElementById('reg-pw2').value;
        const terms = document.getElementById('reg-terms').checked;
        regAlert.removeAttribute('hidden');
        if (!terms) {
          regAlert.textContent = 'Harap setujui syarat dan ketentuan terlebih dahulu.';
          regAlert.className = 'p-3 rounded border border-error bg-error-container text-on-error-container text-body-sm';
        } else if (pw1.length < 8 || pw1 !== pw2) {
          regAlert.textContent = 'Password minimal 8 karakter dan konfirmasi password harus sama.';
          regAlert.className = 'p-3 rounded border border-error bg-error-container text-on-error-container text-body-sm';
        } else {
          localStorage.setItem('raika_logged_in', 'true');
          const hasPending = Boolean(localStorage.getItem('raika_pending_package'));
          regAlert.className = 'p-3 rounded border border-success bg-success-container text-on-success-container text-body-sm flex items-center justify-between gap-2';
          regAlert.innerHTML = hasPending
            ? '<span>Pendaftaran berhasil (simulasi).</span><a href="checkout.php" class="font-label underline shrink-0">Lanjut ke Checkout</a>'
            : '<span>Pendaftaran berhasil (simulasi).</span><a href="dashboard_member.php" class="font-label underline shrink-0">Buka Dashboard Member</a>';
        }
      });
    }
  </script>


</body></html>
