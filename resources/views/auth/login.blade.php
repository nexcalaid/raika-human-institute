@extends('layouts.auth')

@section('title', 'Masuk — RAIKA Human Institute')

@section('content')
<div class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-6">
    <main class="w-full max-w-md bg-surface-container-lowest border border-outline-variant rounded-md p-8 shadow-sm flex flex-col gap-6">
      <div class="flex flex-col items-center text-center gap-2">
        <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
          <svg class="w-9 h-9 text-gold" viewBox="0 0 40 40" fill="none" aria-hidden="true">
            <path d="M20 4C17.5 11 16 17 20 26C24 17 22.5 11 20 4Z" fill="currentColor"></path>
            <path d="M20 26C13.5 21 9 14.5 9.5 8.5C14 11.5 17.5 17 20 26Z" fill="currentColor" opacity="0.8"></path>
            <path d="M20 26C26.5 21 31 14.5 30.5 8.5C26 11.5 22.5 17 20 26Z" fill="currentColor" opacity="0.8"></path>
          </svg>
          <span class="font-headline text-title-lg text-primary">RAIKA</span>
        </a>
        <h1 class="font-display text-headline-md text-on-surface mt-2">Masuk ke Akun Anda</h1>
        <p class="font-body text-body-sm text-on-surface-variant">Lanjutkan perjalanan pembelajaran dan afirmasi harian Anda.</p>
      </div>

      <div id="pending-pkg-banner" hidden class="p-3 rounded border border-gold bg-secondary-container/40 text-on-secondary-container font-body text-body-sm">
        Paket dipilih: <strong id="pending-pkg-name"></strong>. Masuk untuk melanjutkan ke Checkout.
      </div>

      <div id="login-alert" hidden class="p-3 rounded border text-body-sm"></div>

      @include('components.flash-messages')
      <form id="login-form" method="POST" action="{{ route('login.post', ['redirect' => $redirect ?? request('redirect')]) }}" class="flex flex-col gap-4" novalidate>
        @csrf
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Email</span>
          <input id="login-email" name="email" type="email" required placeholder="nama@email.com" value="{{ old('email') }}" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
        </label>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Password</span>
          <div class="relative flex items-center">
            <input id="login-password" name="password" type="password" required placeholder="Masukkan password" class="w-full pl-3.5 pr-10 py-2.5 rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
            <button id="toggle-pw" type="button" aria-label="Tampilkan atau sembunyikan password" class="absolute right-3 text-on-surface-variant hover:text-on-surface">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
            </button>
          </div>
        </label>

        <div class="flex items-center justify-between text-body-sm">
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="remember" class="rounded border-outline-variant text-primary focus:ring-gold">
            <span class="text-on-surface-variant">Remember Me</span>
          </label>
          <a href="{{ route('lupa.password') }}" class="font-label text-label-md text-secondary hover:underline">Lupa Password?</a>
        </div>

        <button id="login-submit" type="submit" class="w-full py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-container transition-colors">
          Masuk
        </button>
      </form>

      <p class="text-center font-body text-body-sm text-on-surface-variant border-t border-outline-variant pt-4">
        Belum punya akun? <a href="{{ route('register') }}" class="font-label text-secondary hover:underline">Daftar Sekarang</a>
      </p>
    </main>
  </div>

  <script>
    const togglePw = document.getElementById('toggle-pw');
    const pwInput = document.getElementById('login-password');
    const pendingRaw = localStorage.getItem('raika_pending_package');
    if (pendingRaw) {
      try {
        const pkg = JSON.parse(pendingRaw);
        document.getElementById('pending-pkg-name').textContent = pkg.title + ' (' + pkg.type + ')';
        document.getElementById('pending-pkg-banner').hidden = false;
      } catch (err) {}
    }

    if (togglePw && pwInput) {
      togglePw.addEventListener('click', () => {
        const isPw = pwInput.type === 'password';
        pwInput.type = isPw ? 'text' : 'password';
      });
    }
  </script>
@endsection
