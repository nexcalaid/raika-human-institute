@extends('layouts.member')

@section('title', 'Checkout — RAIKA Human Institute')

@push('head')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
@endpush

@section('content')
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
        </div>

        <!-- Kanan: Ringkasan Pesanan -->
        <aside class="lg:col-span-5 bg-surface-container-lowest border border-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-5">
          <h2 class="font-headline text-headline-sm text-on-surface border-b border-outline-variant pb-3">Ringkasan Transaksi</h2>
          <div class="flex items-start gap-3.5">
            <img id="checkout-img" src="{{ $course->thumbnail ?? 'https://lh3.googleusercontent.com/aida/ALJJyrDtedynbZVFQ5RH-J0ItfxOf-Nu2hXRPGgANLibOgsNhdRmOfbRQflIn6VqD1k9JUzi-xKvt4Q37iddi1Z2I0e2RXOFAAAMbhNuaC346_bo_yy-aLmpuxxWFyOfJBMFGY77JcuJMQtfkbwdQYqpFaTty8D61AvLuyb9i2yAbHsBXwAGPUg8d0tRDl8-nGHgrhUu0VMgoJ9K4vUryzLVYbZNCwKfMObni_tGN37fAcAjMlQNL1gsbktxd04q' }}" alt="{{ $course->title }}" class="w-20 h-16 rounded object-cover shrink-0">
            <div class="flex flex-col gap-1">
              <span id="checkout-type" class="w-fit px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">
                {{ $course->type === 'permanen' ? 'Paket Permanen' : 'Berlangganan Bulanan' }}
              </span>
              <h3 id="checkout-title" class="font-title text-title-md text-on-surface">{{ $course->title }}</h3>
            </div>
          </div>

          <div class="border-t border-outline-variant pt-4 flex flex-col gap-2.5 font-body text-body-md">
            <div class="flex justify-between">
              <span class="text-on-surface-variant">Harga Paket</span>
              <span id="checkout-price" class="tabular-nums">{{ $course->formatted_price }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-on-surface-variant">Diskon Voucher</span>
              <span id="discount-amount" class="tabular-nums text-success">Rp 0</span>
            </div>
            <div class="flex justify-between border-t border-outline-variant pt-3 font-title text-title-lg text-primary">
              <span>Total Pembayaran</span>
              <span id="total-amount" class="tabular-nums">{{ $course->formatted_price }}</span>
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
@endsection

@push('scripts')
<script>
  const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  const courseId = {{ $course->id }};
  let appliedVoucher = '';

  const formatRupiah = (amount) => 'Rp ' + Number(amount).toLocaleString('id-ID');

  document.getElementById('apply-voucher-btn')?.addEventListener('click', async () => {
    const code = document.getElementById('voucher-input').value.trim();
    const msgEl = document.getElementById('voucher-msg');
    if (!code) return;

    const res = await fetch("{{ route('checkout.voucher') }}", {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json',
      },
      body: JSON.stringify({ code, course_id: courseId }),
    });
    const data = await res.json();
    msgEl.removeAttribute('hidden');

    if (res.ok && data.valid) {
      appliedVoucher = data.code;
      msgEl.className = 'font-body text-body-sm text-success';
      msgEl.textContent = data.message;
      document.getElementById('discount-amount').textContent = '- ' + formatRupiah(data.discount_amount);
      document.getElementById('total-amount').textContent = formatRupiah(data.net_amount);
    } else {
      appliedVoucher = '';
      msgEl.className = 'font-body text-body-sm text-error';
      msgEl.textContent = data.message || 'Kode voucher tidak valid.';
    }
  });

  document.getElementById('pay-now-btn')?.addEventListener('click', async () => {
    const btn = document.getElementById('pay-now-btn');
    btn.disabled = true;
    btn.textContent = 'Memproses...';

    try {
      const res = await fetch("{{ route('checkout.process') }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json',
        },
        body: JSON.stringify({
          course_id: courseId,
          voucher_code: appliedVoucher || null,
        }),
      });
      const data = await res.json();

      if (!res.ok || !data.snap_token) {
        alert(data.message || 'Gagal membuat transaksi Midtrans.');
        btn.disabled = false;
        btn.textContent = 'Bayar Sekarang';
        return;
      }

      window.snap.pay(data.snap_token, {
        onSuccess: function () {
          window.location.href = "{{ route('pembayaran.berhasil') }}?order_id=" + encodeURIComponent(data.order_id);
        },
        onPending: function () {
          window.location.href = "{{ route('pembayaran.gagal') }}?status=pending&order_id=" + encodeURIComponent(data.order_id);
        },
        onError: function () {
          window.location.href = "{{ route('pembayaran.gagal') }}?status=gagal&order_id=" + encodeURIComponent(data.order_id);
        },
        onClose: function () {
          btn.disabled = false;
          btn.textContent = 'Bayar Sekarang';
        }
      });
    } catch (err) {
      alert('Terjadi kesalahan jaringan.');
      btn.disabled = false;
      btn.textContent = 'Bayar Sekarang';
    }
  });
</script>
@endpush
