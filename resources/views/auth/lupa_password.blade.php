@extends('layouts.auth')

@section('title', 'Lupa Password — RAIKA Human Institute')

@section('content')
<div class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-6">
    <main class="w-full max-w-md bg-surface-container-lowest border border-outline-variant rounded-md p-8 shadow-sm flex flex-col gap-6">
      <div class="flex flex-col gap-1.5">
        <a href="{{ route('login') }}" class="inline-flex items-center gap-1 font-label text-label-md text-on-surface-variant hover:text-primary mb-2">
          <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
          <span>Kembali ke Masuk</span>
        </a>
        <h1 class="font-display text-headline-md text-on-surface">Atur Ulang Password</h1>
        <p class="font-body text-body-sm text-on-surface-variant">Masukkan email terdaftar Anda untuk menerima tautan reset password.</p>
      </div>

      <div id="reset-msg" hidden class="p-3 rounded border text-body-sm"></div>

      <!-- Langkah 1: Form Email -->
      @include('components.flash-messages')
      <form id="request-form" method="POST" action="{{ route('lupa.password.post') }}" class="flex flex-col gap-4">
        @csrf
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Email Terdaftar</span>
          <input id="reset-email" name="email" type="email" required placeholder="nama@email.com" value="{{ old('email') }}" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
        </label>
        <button type="submit" class="w-full py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-container transition-colors">
          Kirim Permintaan Reset
        </button>
      </form>

      <!-- Langkah 2: Reset Password Baru -->
      <form id="new-pw-form" method="POST" action="{{ url('/reset-password') }}" hidden class="flex flex-col gap-4 border-t border-outline-variant pt-4">
        @csrf
        <h2 class="font-title text-title-md text-on-surface">Buat Password Baru</h2>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Password Baru</span>
          <input id="new-pw-1" name="password" type="password" required placeholder="Minimal 8 karakter" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Konfirmasi Password Baru</span>
          <input id="new-pw-2" name="password_confirmation" type="password" required placeholder="Ulangi password baru" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
        </label>
        <button type="submit" class="w-full py-2.5 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors">
          Simpan Password Baru
        </button>
      </form>
    </main>
  </div>
@endsection
