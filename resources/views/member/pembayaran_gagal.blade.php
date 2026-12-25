@extends('layouts.auth')

@section('title', 'Pembayaran Gagal — RAIKA Human Institute')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 sm:p-6">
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
        <a id="primary-action" href="{{ url('/checkout') }}" class="flex-1 text-center px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-container">
          Coba Bayar Lagi
        </a>
        <a href="{{ url('/dashboard-member#riwayat-transaksi') }}" class="flex-1 text-center px-5 py-2.5 rounded border border-outline-variant text-on-surface font-label text-label-lg hover:bg-surface-container-low">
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
    const checkoutUrl = "{{ url('/checkout') }}";
    const historyUrl = "{{ url('/dashboard-member#riwayat-transaksi') }}";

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
        href: historyUrl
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
        href: checkoutUrl
      },
      expired: {
        icon: 'timer_off',
        wrapClass: 'w-16 h-16 rounded-full bg-warning-container text-on-warning-container flex items-center justify-center',
        badge: 'Midtrans • Status: Expired',
        badgeClass: 'px-3 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm w-fit mx-auto',
        title: 'Pembayaran Kedaluwarsa',
        desc: 'Batas waktu pembayaran Midtrans telah berakhir. Silakan buat transaksi baru untuk melanjutkan pembelian kelas.',
        detail: 'Kedaluwarsa',
        cta: 'Buat Transaksi Baru',
        href: checkoutUrl
      },
      dibatalkan: {
        icon: 'cancel',
        wrapClass: 'w-16 h-16 rounded-full bg-surface-container text-on-surface flex items-center justify-center',
        badge: 'Midtrans • Status: Dibatalkan',
        badgeClass: 'px-3 py-0.5 rounded-full bg-surface-container text-on-surface font-label text-label-sm w-fit mx-auto',
        title: 'Pembayaran Dibatalkan',
        desc: 'Transaksi dibatalkan sebelum pembayaran diselesaikan. Anda dapat membuat transaksi baru kapan saja.',
        detail: 'Dibatalkan',
        cta: 'Buat Transaksi Baru',
        href: checkoutUrl
      }
    };

    function setStatus(key) {
      const s = states[key] || states.gagal;
      document.getElementById('status-icon').textContent = s.icon;
      document.getElementById('status-icon-wrap').className = s.wrapClass;
      document.getElementById('status-badge').textContent = s.badge;
      document.getElementById('status-badge').className = s.badgeClass;
      document.getElementById('status-title').textContent = s.title;
      document.getElementById('status-desc').textContent = s.desc;
      document.getElementById('status-detail').textContent = s.detail;
      const cta = document.getElementById('primary-action');
      cta.textContent = s.cta;
      cta.href = s.href;
    }

    const params = new URLSearchParams(window.location.search);
    if (params.get('status')) setStatus(params.get('status'));
  </script>
@endsection
