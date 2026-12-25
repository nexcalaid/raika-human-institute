@extends('layouts.auth')

@section('title', 'Daftar Anggota — RAIKA Human Institute')

@section('content')
<div class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-6">
    <main class="w-full max-w-lg bg-surface-container-lowest border border-outline-variant rounded-md p-8 shadow-sm flex flex-col gap-6">
      <div class="flex flex-col items-center text-center gap-1.5">
        <a href="{{ route('beranda') }}" class="font-headline text-title-lg text-primary">RAIKA HUMAN INSTITUTE</a>
        <h1 class="font-display text-headline-md text-on-surface">Daftar Anggota Baru</h1>
        <p class="font-body text-body-sm text-on-surface-variant">Lengkapi data diri Anda untuk bergabung di akademi dan komunitas.</p>
      </div>

      <div id="reg-pkg-banner" hidden class="p-3 rounded border border-gold bg-secondary-container/40 text-on-secondary-container font-body text-body-sm">
        Paket dipilih: <strong id="reg-pkg-name"></strong>. Daftar akun untuk melanjutkan ke Checkout.
      </div>

      <div id="reg-alert" hidden class="p-3 rounded border text-body-sm"></div>

      @include('components.flash-messages')
      <form id="reg-form" method="POST" action="{{ route('register.post') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4" novalidate>
        @csrf
        <label class="flex flex-col gap-1.5 sm:col-span-2">
          <span class="font-label text-label-md text-on-surface">Nama Lengkap</span>
          <input type="text" name="name" required placeholder="Nama lengkap Anda" value="{{ old('name') }}" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
        </label>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Username</span>
          <input type="text" name="username" required placeholder="username_unik" value="{{ old('username') }}" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
        </label>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Nomor Telepon</span>
          <input type="tel" name="phone" inputmode="numeric" required placeholder="081234567890" value="{{ old('phone') }}" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md tabular-nums focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
        </label>

        <label class="flex flex-col gap-1.5 sm:col-span-2">
          <span class="font-label text-label-md text-on-surface">Email</span>
          <input type="email" name="email" required placeholder="nama@email.com" value="{{ old('email') }}" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
        </label>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Password</span>
          <input id="reg-pw" name="password" type="password" required placeholder="Minimal 8 karakter" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
        </label>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Konfirmasi Password</span>
          <input id="reg-pw2" name="password_confirmation" type="password" required placeholder="Ulangi password" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
        </label>

        <label class="flex items-start gap-2.5 sm:col-span-2 cursor-pointer pt-1">
          <input id="reg-terms" name="terms" type="checkbox" required class="mt-0.5 rounded border-outline-variant text-primary focus:ring-gold">
          <span class="font-body text-body-sm text-on-surface-variant">Saya menyetujui syarat dan ketentuan keanggotaan RAIKA Human Institute.</span>
        </label>

        <button type="submit" class="sm:col-span-2 w-full py-2.5 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors">
          Daftar Sekarang
        </button>
      </form>

      <p class="text-center font-body text-body-sm text-on-surface-variant border-t border-outline-variant pt-4">
        Sudah memiliki akun? <a href="{{ route('login') }}" class="font-label text-secondary hover:underline">Masuk di sini</a>
      </p>
    </main>
  </div>

  <script>
    const regPendingRaw = localStorage.getItem('raika_pending_package');
    if (regPendingRaw) {
      try {
        const pkg = JSON.parse(regPendingRaw);
        document.getElementById('reg-pkg-name').textContent = pkg.title + ' (' + pkg.type + ')';
        document.getElementById('reg-pkg-banner').hidden = false;
      } catch (err) {}
    }
  </script>
@endsection
