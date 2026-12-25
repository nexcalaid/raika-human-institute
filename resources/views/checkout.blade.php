<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Checkout — RAIKA Human Institute</title>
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

    <!-- Task Flow Header -->
    <header class="bg-surface-container-lowest border-b border-outline-variant">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="{{ url('/detail-kelas') }}" class="inline-flex items-center gap-2 font-label text-label-lg text-on-surface hover:text-primary">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
          <span>Kembali ke Detail Kelas</span>
        </a>
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-gold text-title-md" aria-hidden="true">lock</span>
          <span class="font-label text-label-md text-on-surface-variant">Pembayaran Aman</span>
        </div>
      </div>
    </header>

    <main class="flex-1 py-10 px-4 sm:px-6 lg:px-8">
      <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Kiri: Metode Pembayaran & Voucher -->
        <div class="lg:col-span-7 flex flex-col gap-6">
          <div>
            <h1 class="font-display text-display-md-mobile lg:text-headline-lg text-on-surface">Checkout Kelas</h1>
            <p class="font-body text-body-md text-on-surface-variant mt-1">Pilih metode pembayaran dan periksa ringkasan pesanan Anda sebelum konfirmasi.</p>
          </div>

          <!-- Kode Voucher -->
          <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-3">
            <h2 class="font-title text-title-md text-on-surface">Kode Voucher</h2>
            <div class="flex gap-2">
              <input id="voucher-input" type="text" placeholder="Masukkan kode (contoh: RAIKA10)" class="flex-1 px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
              <button id="apply-voucher-btn" type="button" class="px-4 py-2 rounded border border-outline-variant bg-surface-container-low text-on-surface font-label text-label-md hover:bg-surface-container">Terapkan</button>
            </div>
            <p id="voucher-msg" hidden class="font-body text-body-sm text-success"></p>
          </section>

          <!-- Metode Pembayaran -->
          <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-4">
            <h2 class="font-title text-title-md text-on-surface">Metode Pembayaran</h2>
            <div class="flex flex-col gap-3">
              <label class="flex items-center justify-between p-3.5 rounded border border-gold bg-secondary-container/30 cursor-pointer">
                <span class="flex items-center gap-3">
                  <input type="radio" name="payment_method" value="VA BCA" checked class="text-primary focus:ring-gold">
                  <span class="font-label text-label-lg text-on-surface">Virtual Account BCA</span>
                </span>
                <span class="font-label text-label-sm text-secondary">Otomatis Terverifikasi</span>
              </label>
              <label class="flex items-center justify-between p-3.5 rounded border border-outline-variant hover:bg-surface-container-low cursor-pointer">
                <span class="flex items-center gap-3">
                  <input type="radio" name="payment_method" value="QRIS" class="text-primary focus:ring-gold">
                  <span class="font-label text-label-lg text-on-surface">QRIS (Semua E-Wallet &amp; Bank)</span>
                </span>
                <span class="font-label text-label-sm text-on-surface-variant">Instan</span>
              </label>
              <label class="flex items-center justify-between p-3.5 rounded border border-outline-variant hover:bg-surface-container-low cursor-pointer">
                <span class="flex items-center gap-3">
                  <input type="radio" name="payment_method" value="VA Mandiri" class="text-primary focus:ring-gold">
                  <span class="font-label text-label-lg text-on-surface">Virtual Account Mandiri</span>
                </span>
                <span class="font-label text-label-sm text-on-surface-variant">Otomatis</span>
              </label>
            </div>
          </section>

          <!-- Identitas Member -->
          <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-2">
            <h2 class="font-title text-title-md text-on-surface">Identitas Member</h2>
            <div class="flex flex-wrap items-center justify-between gap-2 font-body text-body-md text-on-surface-variant">
              <span>{{ auth()->user()->name ?? 'Nadia Kusuma' }} (<span class="text-on-surface">{{ auth()->user()->email ?? 'nadia.kusuma@email.com' }}</span>)</span>
              <span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Akun Terverifikasi</span>
            </div>
          </section>

          <!-- Simulasi Midtrans Snap Payment Gateway -->
          <section id="pending-panel" hidden class="bg-surface-container-lowest border-2 border-gold rounded-md p-5 flex flex-col gap-4 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant pb-3">
              <div class="flex items-center gap-2 text-primary">
                <span class="material-symbols-outlined text-title-lg text-gold" aria-hidden="true">payments</span>
                <h2 class="font-title text-title-md">Midtrans Snap — Menunggu Pembayaran</h2>
              </div>
              <span class="px-2.5 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm tabular-nums">Order ID: RAIKA-MID-20261025</span>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant text-pretty">
              Backend telah membuat transaksi dan menerima Snap Token dari Midtrans. Hak akses kelas <strong>belum aktif</strong> sebelum Midtrans mengirim notifikasi verifikasi pembayaran berhasil ke backend.
            </p>
            <div class="flex flex-wrap gap-2.5 pt-1">
              <a href="{{ url('/pembayaran-berhasil') }}" class="px-4 py-2 rounded bg-success text-on-success font-label text-label-sm">Simulasi: Berhasil</a>
              <a href="{{ url('/pembayaran-gagal?status=pending') }}" class="px-4 py-2 rounded bg-warning-container text-on-warning-container font-label text-label-sm">Simulasi: Pending</a>
              <a href="{{ url('/pembayaran-gagal?status=gagal') }}" class="px-4 py-2 rounded bg-error text-on-error font-label text-label-sm">Simulasi: Gagal</a>
              <a href="{{ url('/pembayaran-gagal?status=expired') }}" class="px-4 py-2 rounded border border-outline-variant bg-surface-container-low text-on-surface font-label text-label-sm">Simulasi: Expired</a>
              <a href="{{ url('/pembayaran-gagal?status=dibatalkan') }}" class="px-4 py-2 rounded border border-outline-variant bg-surface-container-low text-on-surface font-label text-label-sm">Simulasi: Dibatalkan</a>
            </div>
          </section>
        </div>

        <!-- Kanan: Ringkasan Pesanan -->
        <aside class="lg:col-span-5 bg-surface-container-lowest border border-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-5">
          <h2 class="font-headline text-headline-sm text-on-surface border-b border-outline-variant pb-3">Ringkasan Transaksi</h2>
          <div class="flex items-start gap-3.5">
            <img id="checkout-img" src="https://lh3.googleusercontent.com/aida/ALJJyrDtedynbZVFQ5RH-J0ItfxOf-Nu2hXRPGgANLibOgsNhdRmOfbRQflIn6VqD1k9JUzi-xKvt4Q37iddi1Z2I0e2RXOFAAAMbhNuaC346_bo_yy-aLmpuxxWFyOfJBMFGY77JcuJMQtfkbwdQYqpFaTty8D61AvLuyb9i2yAbHsBXwAGPUg8d0tRDl8-nGHgrhUu0VMgoJ9K4vUryzLVYbZNCwKfMObni_tGN37fAcAjMlQNL1gsbktxd04q" alt="Atlas Pemetaan Kehidupan" class="w-20 h-16 rounded object-cover shrink-0">
            <div class="flex flex-col gap-1">
              <span id="checkout-type" class="w-fit px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Paket Permanen</span>
              <h3 id="checkout-title" class="font-title text-title-md text-on-surface">Atlas Pemetaan Kehidupan</h3>
            </div>
          </div>

          <div class="border-t border-outline-variant pt-4 flex flex-col gap-2.5 font-body text-body-md">
            <div class="flex justify-between">
              <span class="text-on-surface-variant">Harga Paket</span>
              <span id="checkout-price" class="tabular-nums">Rp 590.000</span>
            </div>
            <div class="flex justify-between">
              <span class="text-on-surface-variant">Diskon Voucher</span>
              <span id="discount-amount" class="tabular-nums text-success">Rp 0</span>
            </div>
            <div class="flex justify-between border-t border-outline-variant pt-3 font-title text-title-lg text-primary">
              <span>Total Pembayaran</span>
              <span id="total-amount" class="tabular-nums">Rp 590.000</span>
            </div>
          </div>

          <button id="pay-now-btn" type="button" class="w-full px-6 py-3 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-container transition-colors">
            Bayar Sekarang
          </button>
          <p class="font-body text-body-sm text-on-surface-variant text-center">
            Pembayaran diproses secara aman melalui <strong>Midtrans</strong>. Akses kelas aktif setelah verifikasi berhasil.
          </p>
        </aside>

      </div>
    </main>

  </div>

  <script>
    const voucherInput = document.getElementById('voucher-input');
    const applyBtn = document.getElementById('apply-voucher-btn');
    const voucherMsg = document.getElementById('voucher-msg');
    const discountEl = document.getElementById('discount-amount');
    const totalEl = document.getElementById('total-amount');
    const payBtn = document.getElementById('pay-now-btn');
    const pendingPanel = document.getElementById('pending-panel');

    let basePriceText = 'Rp 590.000';
    let discountPriceText = 'Rp 531.000';
    let discountAmountText = '-Rp 59.000';

    const savedPkg = localStorage.getItem('raika_pending_package');
    if (savedPkg) {
      try {
        const pkg = JSON.parse(savedPkg);
        if (pkg.title) document.getElementById('checkout-title').textContent = pkg.title;
        if (pkg.type) document.getElementById('checkout-type').textContent = pkg.type;
        if (pkg.img) document.getElementById('checkout-img').src = pkg.img;
        if (pkg.priceText) {
          basePriceText = pkg.priceText;
          document.getElementById('checkout-price').textContent = basePriceText;
          totalEl.textContent = basePriceText;
        }
      } catch (err) {}
    }

    if (applyBtn) {
      applyBtn.addEventListener('click', () => {
        const code = (voucherInput.value || '').trim().toUpperCase();
        voucherMsg.removeAttribute('hidden');
        if (code === 'RAIKA10') {
          discountEl.textContent = discountAmountText;
          totalEl.textContent = discountPriceText;
          voucherMsg.textContent = 'Voucher RAIKA10 diterapkan (diskon 10%).';
          voucherMsg.className = 'font-body text-body-sm text-success';
        } else {
          discountEl.textContent = 'Rp 0';
          totalEl.textContent = basePriceText;
          voucherMsg.textContent = 'Kode voucher tidak ditemukan. Coba kode RAIKA10.';
          voucherMsg.className = 'font-body text-body-sm text-error';
        }
      });
    }

    if (payBtn && pendingPanel) {
      payBtn.addEventListener('click', () => {
        pendingPanel.removeAttribute('hidden');
        pendingPanel.scrollIntoView({ behavior: 'smooth', block: 'center' });
      });
    }
  </script>
</body>
</html>
