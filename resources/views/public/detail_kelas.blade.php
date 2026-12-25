@extends('layouts.app')

@section('title', 'Detail Kelas — Atlas Pemetaan Kehidupan — RAIKA')

@section('content')
<!-- Breadcrumb -->
      <div class="bg-surface-container-low border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center gap-2 font-label text-label-md text-on-surface-variant">
          <a href="{{ url('/akademi') }}" class="hover:text-primary flex items-center gap-1">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
            <span>Akademi</span>
          </a>
          <span>/</span>
          <span class="text-on-surface">Atlas Pemetaan Kehidupan</span>
        </div>
      </div>

      <!-- Hero Detail Kelas -->
      <section class="bg-surface-container-low border-b border-outline-variant py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

          <div class="lg:col-span-7 flex flex-col gap-5">
            <div class="rounded-md overflow-hidden border border-outline-variant bg-surface-container-lowest">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDtedynbZVFQ5RH-J0ItfxOf-Nu2hXRPGgANLibOgsNhdRmOfbRQflIn6VqD1k9JUzi-xKvt4Q37iddi1Z2I0e2RXOFAAAMbhNuaC346_bo_yy-aLmpuxxWFyOfJBMFGY77JcuJMQtfkbwdQYqpFaTty8D61AvLuyb9i2yAbHsBXwAGPUg8d0tRDl8-nGHgrhUu0VMgoJ9K4vUryzLVYbZNCwKfMObni_tGN37fAcAjMlQNL1gsbktxd04q" alt="Cover Kelas Atlas Pemetaan Kehidupan" class="w-full h-72 sm:h-80 object-cover">
            </div>
            <div class="flex flex-wrap items-center gap-2">
              <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Paket Permanen</span>
              <span class="px-3 py-1 rounded-full bg-surface-container text-on-surface font-label text-label-sm">Kesadaran Diri</span>
              <span class="px-3 py-1 rounded-full bg-surface-container text-on-surface font-label text-label-sm tabular-nums">10 Modul • 6 Jam Materi</span>
            </div>
            <h1 class="font-display text-display-md-mobile lg:text-display-md text-on-surface text-balance">Atlas Pemetaan Kehidupan</h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">
              Kelas afirmasi dan pemetaan diri komprehensif untuk mengenali nilai inti, menyelaraskan tujuan hidup, relasi keluarga, dan langkah karya jangka panjang tanpa kehilangan ketenangan batin.
            </p>
          </div>

          <!-- Purchase Card Kanan -->
          <aside class="lg:col-span-5 bg-surface-container-lowest border border-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-5">
            <div class="flex flex-col gap-1 border-b border-outline-variant pb-4">
              <span class="font-label text-label-md text-secondary">Pembelian Satu Kali • Akses Permanen</span>
              <div class="flex items-baseline gap-2">
                <span class="font-display text-headline-lg text-primary tabular-nums">Rp 590.000</span>
              </div>
              <span class="font-body text-body-sm text-on-surface-variant">Tanpa biaya bulanan. Akses materi berlaku selamanya.</span>
            </div>

            <div class="flex flex-col gap-2.5">
              <h2 class="font-title text-title-md text-on-surface">Benefit yang Anda Dapatkan</h2>
              <ul class="flex flex-col gap-2 font-body text-body-md text-on-surface-variant">
                <li class="flex items-start gap-2.5">
                  <span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check_circle</span>
                  <span>10 modul video &amp; audio afirmasi terpandu</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check_circle</span>
                  <span>Lembar kerja pemetaan kehidupan (PDF interaktif)</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check_circle</span>
                  <span>Akses permanen seluruh pembaruan materi kelas</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check_circle</span>
                  <span>Diskusi tanya-jawab di ruang Komunitas RAIKA</span>
                </li>
              </ul>
            </div>

            <div class="flex flex-col gap-2.5 pt-2">
              <a id="buy-now-btn" href="{{ auth()->check() ? url('/checkout') : url('/login?redirect=checkout') }}" class="w-full text-center px-6 py-3 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-container transition-colors">
                Beli Sekarang
              </a>
              <a href="{{ url('/akademi') }}" class="w-full text-center px-6 py-2.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">
                Kembali ke Daftar Kelas
              </a>
              <p id="auth-flow-note" class="font-body text-body-sm text-on-surface-variant text-center pt-1">
                Pengunjung belum login akan diarahkan ke halaman Masuk terlebih dahulu; pilihan paket tetap tersimpan.
              </p>
            </div>
          </aside>

        </div>
      </section>

      <!-- Daftar Materi / Modul & Informasi Instruktur -->
      <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">

          <!-- Daftar Modul -->
          <div class="lg:col-span-7 flex flex-col gap-4">
            <h2 class="font-headline text-headline-md text-on-surface">Daftar Materi &amp; Modul</h2>
            <div class="border border-outline-variant rounded-md bg-surface-container-lowest divide-y divide-outline-variant">
              <div class="p-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                  <span class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md flex items-center justify-center tabular-nums">1</span>
                  <div>
                    <h3 class="font-title text-title-md text-on-surface">Mengenali Peta Batin Saat Ini</h3>
                    <p class="font-body text-body-sm text-on-surface-variant">Video refleksi &amp; lembar audit nilai diri</p>
                  </div>
                </div>
                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">32 mnt</span>
              </div>
              <div class="p-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                  <span class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md flex items-center justify-center tabular-nums">2</span>
                  <div>
                    <h3 class="font-title text-title-md text-on-surface">Pola Keputusan &amp; Akar Emosi</h3>
                    <p class="font-body text-body-sm text-on-surface-variant">Afirmasi kejernihan pikiran</p>
                  </div>
                </div>
                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">40 mnt</span>
              </div>
              <div class="p-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                  <span class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md flex items-center justify-center tabular-nums">3</span>
                  <div>
                    <h3 class="font-title text-title-md text-on-surface">Menata Prioritas &amp; Relasi Harmonis</h3>
                    <p class="font-body text-body-sm text-on-surface-variant">Latihan komunikasi sadar &amp; batasan sehat</p>
                  </div>
                </div>
                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">45 mnt</span>
              </div>
              <div class="p-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                  <span class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md flex items-center justify-center tabular-nums">4</span>
                  <div>
                    <h3 class="font-title text-title-md text-on-surface">Merancang Kompas Kehidupan 5 Tahun</h3>
                    <p class="font-body text-body-sm text-on-surface-variant">Praktik penulisan visi &amp; afirmasi komitmen</p>
                  </div>
                </div>
                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">50 mnt</span>
              </div>
            </div>
          </div>

          <!-- Informasi Instruktur -->
          <div class="lg:col-span-5 flex flex-col gap-4">
            <h2 class="font-headline text-headline-md text-on-surface">Instruktur Kelas</h2>
            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
              <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-headline-sm shrink-0">AR</div>
                <div>
                  <h3 class="font-title text-title-lg text-on-surface">Dr. Ardiansyah Rahman</h3>
                  <p class="font-body text-body-sm text-secondary">Pembimbing Kesadaran Diri &amp; Humanistik</p>
                </div>
              </div>
              <p class="font-body text-body-md text-on-surface-variant text-pretty">
                Praktisi pengembangan manusia dengan pengalaman 14 tahun mendampingi individu dan keluarga dalam pemetaan potensi diri, resolusi konflik batin, dan praktik afirmasi reflektif.
              </p>
            </div>
          </div>

        </div>
      </section>
@endsection
