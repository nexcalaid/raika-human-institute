@extends('layouts.app')

@section('title', 'Komunitas — RAIKA Human Institute')

@section('content')
<!-- Banner Komunitas -->
      <section class="relative bg-dark-navy text-on-primary overflow-hidden">
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrADFqdKSLgDLNEBHMxMDjI4Dx3p0PM8q9gJRQaZew32k5H8nCp7zR2-mBlMxpJJFFDIkF0_HfbY3BSlKD9qYZSGFX07HGWfdj68r3G_PkwsaS5iSOmHGmiU_jbjRONHZprdBcpfVZgZfhAfrAz1S53qsmpCEzN_5E86yT18vGda5hTVpgC461Aq1fSfbMVOI-FLi6wANLvhgGG3b8fvhyzNhjS_sGB6ZJ_p6_gPzRXPHY9xGFXlYTNZb4KZrYc0" alt="Anggota Komunitas RAIKA berdiskusi bersama" class="absolute inset-0 w-full h-full object-cover opacity-35">
        <div class="absolute inset-0 bg-gradient-to-r from-dark-navy via-dark-navy/85 to-dark-navy/40"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 flex flex-col md:flex-row md:items-center justify-between gap-6">
          <div class="max-w-2xl flex flex-col gap-2">
            <span class="font-label text-label-sm text-warm-gold uppercase tracking-wider">Ruang Diskusi Anggota</span>
            <h1 class="font-display text-display-md-mobile lg:text-display-md text-off-white">Komunitas RAIKA</h1>
            <p class="font-body text-body-md text-cream text-pretty">
              Tempat anggota yang telah mendaftar untuk bertanya, berbagi pengalaman refleksi, dan bertumbuh bersama.
            </p>
            <div class="flex items-center gap-4 pt-1 font-label text-label-md text-warm-gold tabular-nums">
              <span>1.240 Anggota Terdaftar</span>
              <span>•</span>
              <span>312 Diskusi Terjawab</span>
            </div>
          </div>
          <button id="open-post-modal" type="button" class="shrink-0 inline-flex items-center gap-2 px-5 py-3 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit_square</span>
            <span>Buat Postingan</span>
          </button>
        </div>
      </section>

      <!-- Filter & Daftar Postingan -->
      <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">

          <!-- Sidebar Kategori -->
          <aside class="lg:col-span-3 flex flex-col gap-4">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-4 flex flex-col gap-2">
              <h2 class="font-title text-title-md text-on-surface pb-2 border-b border-outline-variant">Kategori Diskusi</h2>
              <button type="button" class="text-left px-3 py-2 rounded bg-secondary-container text-on-secondary-container font-label text-label-md">Semua Topik</button>
              <button type="button" class="text-left px-3 py-2 rounded text-on-surface-variant hover:bg-surface-container-low font-label text-label-md">Refleksi Diri</button>
              <button type="button" class="text-left px-3 py-2 rounded text-on-surface-variant hover:bg-surface-container-low font-label text-label-md">Pertanyaan Kelas</button>
              <button type="button" class="text-left px-3 py-2 rounded text-on-surface-variant hover:bg-surface-container-low font-label text-label-md">Pengalaman Nyata</button>
              <button type="button" class="text-left px-3 py-2 rounded text-on-surface-variant hover:bg-surface-container-low font-label text-label-md">Relasi &amp; Keluarga</button>
            </div>
          </aside>

          <!-- Feed Postingan -->
          <div class="lg:col-span-9 flex flex-col gap-5">
            <div class="flex flex-col sm:flex-row gap-3">
              <div class="relative flex-1 flex items-center">
                <span class="material-symbols-outlined text-on-surface-variant text-title-md absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                <input type="search" placeholder="Cari diskusi atau pertanyaan..." class="w-full pl-9 pr-3 py-2 rounded border border-outline-variant bg-surface-container-lowest text-body-md focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
              </div>
              <select aria-label="Urutkan postingan" class="px-3.5 py-2 rounded border border-outline-variant bg-surface-container-lowest text-body-md">
                <option>Terbaru</option>
                <option>Terpopuler</option>
              </select>
            </div>

            <!-- Post 1 -->
            <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-3">
              <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-title text-title-md">NK</div>
                  <div>
                    <span class="font-label text-label-lg text-on-surface block">Nadia Kusuma</span>
                    <span class="font-body text-body-sm text-on-surface-variant tabular-nums">25 Des 2026 • Refleksi Diri</span>
                  </div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Terjawab</span>
              </div>
              <h3 class="font-headline text-headline-sm text-on-surface">
                <a href="{{ url('/komunitas') }}" class="hover:text-secondary">Bagaimana menjaga konsistensi afirmasi pagi saat jadwal padat?</a>
              </h3>
              <p class="font-body text-body-md text-on-surface-variant text-pretty">
                Saya sudah mengikuti Modul 3 kelas Afirmasi Pagi &amp; Ketenangan, namun di hari kerja sering terburu-buru. Apakah ada ritme praktis 5 menit yang teman-teman terapkan?
              </p>
              <div class="pt-3 border-t border-outline-variant flex items-center justify-between text-label-md text-on-surface-variant">
                <div class="flex items-center gap-5 tabular-nums">
                  <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-title-md text-gold" aria-hidden="true">favorite</span> 24 Suka</span>
                  <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-title-md" aria-hidden="true">chat_bubble</span> 8 Komentar</span>
                </div>
                <a href="{{ url('/komunitas') }}" class="font-label text-label-md text-primary hover:text-secondary">Lihat Diskusi</a>
              </div>
            </article>

            <!-- Post 2 -->
            <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-3">
              <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full bg-deep-navy text-warm-gold flex items-center justify-center font-title text-title-md">BP</div>
                  <div>
                    <span class="font-label text-label-lg text-on-surface block">Bima Pratama</span>
                    <span class="font-body text-body-sm text-on-surface-variant tabular-nums">23 Des 2026 • Pengalaman Nyata</span>
                  </div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Berbagi</span>
              </div>
              <h3 class="font-headline text-headline-sm text-on-surface">
                <a href="{{ url('/komunitas') }}" class="hover:text-secondary">Perubahan pola komunikasi keluarga setelah menyusun Atlas Kehidupan</a>
              </h3>
              <p class="font-body text-body-md text-on-surface-variant text-pretty">
                Setelah memetakan nilai inti di kelas Atlas Pemetaan Kehidupan, saya belajar mendengarkan pasangan tanpa langsung bereaksi defensif.
              </p>
              <div class="pt-3 border-t border-outline-variant flex items-center justify-between text-label-md text-on-surface-variant">
                <div class="flex items-center gap-5 tabular-nums">
                  <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-title-md text-gold" aria-hidden="true">favorite</span> 41 Suka</span>
                  <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-title-md" aria-hidden="true">chat_bubble</span> 12 Komentar</span>
                </div>
                <a href="{{ url('/komunitas') }}" class="font-label text-label-md text-primary hover:text-secondary">Lihat Diskusi</a>
              </div>
            </article>

            <!-- Pagination -->
            <div class="pt-2 flex items-center justify-between">
              <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Halaman 1 dari 12</span>
              <div class="flex items-center gap-2">
                <button type="button" disabled class="px-3 py-1.5 rounded border border-outline-variant text-on-surface-variant font-label text-label-md opacity-50">Sebelumnya</button>
                <button type="button" class="px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md tabular-nums">1</button>
                <button type="button" class="px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Berikutnya</button>
              </div>
            </div>
          </div>

        </div>
      </section>
@endsection
