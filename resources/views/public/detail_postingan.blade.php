@extends('layouts.app')

@section('title', 'Detail Postingan Komunitas — RAIKA Human Institute')

@section('content')
<div class="max-w-4xl mx-auto flex flex-col gap-8">

        <!-- Postingan Utama (H.3 & H.4) -->
        <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 sm:p-8 flex flex-col gap-4">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-title text-title-md">NK</div>
              <div>
                <span class="font-label text-label-lg text-on-surface block">Nadia Kusuma</span>
                <span class="font-body text-body-sm text-on-surface-variant tabular-nums">25 Des 2026 • Kategori: Refleksi Diri</span>
              </div>
            </div>
            <span class="px-3 py-1 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Pertanyaan Terjawab</span>
          </div>

          <h1 class="font-display text-headline-lg-mobile lg:text-headline-lg text-on-surface">
            Bagaimana menjaga konsistensi afirmasi pagi saat jadwal padat?
          </h1>

          <p class="font-body text-body-lg text-on-surface-variant text-pretty">
            Saya sudah mengikuti Modul 3 kelas Afirmasi Pagi &amp; Ketenangan, namun di hari kerja sering terburu-buru. Apakah ada ritme praktis 5 menit yang teman-teman terapkan sebelum memulai aktivitas kantor?
          </p>

          <div class="pt-4 border-t border-outline-variant flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
              <button id="like-btn" type="button" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">
                <span class="material-symbols-outlined text-gold text-title-md" aria-hidden="true">favorite</span>
                <span id="like-count" class="tabular-nums">24 Suka</span>
              </button>
              <span class="font-label text-label-md text-on-surface-variant tabular-nums">8 Komentar</span>
            </div>
            <button type="button" class="px-3.5 py-1.5 rounded border border-success text-success font-label text-label-md">
              Ditandai Terjawab
            </button>
          </div>
        </article>

        <!-- Komentar & Balasan (H.3 & H.4) -->
        <section class="flex flex-col gap-4">
          <h2 class="font-headline text-headline-md text-on-surface">Jawaban &amp; Komentar Anggota</h2>

          <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-4">
            <div class="flex items-start gap-3">
              <div class="w-9 h-9 rounded-full bg-deep-navy text-warm-gold flex items-center justify-center font-title text-title-md shrink-0">BP</div>
              <div class="flex-1 flex flex-col gap-1.5">
                <div class="flex items-center justify-between">
                  <span class="font-label text-label-lg text-on-surface">Bima Pratama</span>
                  <span class="font-body text-body-sm text-on-surface-variant tabular-nums">25 Des 2026, 07:30</span>
                </div>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">
                  Saya biasanya memutar audio afirmasi 5 menit sambil duduk tenang setelah bangun sebelum menyentuh ponsel. Cukup tiga napas dalam dan satu kalimat niat hari ini.
                </p>

                <!-- Balasan -->
                <div class="mt-3 pl-4 border-l-2 border-gold flex flex-col gap-1.5">
                  <span class="font-label text-label-md text-on-surface">Nadia Kusuma <span class="text-on-surface-variant font-body">• Pembuat Postingan</span></span>
                  <p class="font-body text-body-sm text-on-surface-variant">Terima kasih sarannya Mas Bima, menunda buka ponsel di pagi hari sangat membantu!</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Form Tambah Komentar -->
          <form class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-3">
            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-md text-on-surface">Tulis Komentar atau Jawaban</span>
              <textarea rows="3" placeholder="Bagikan tanggapan Anda dengan tenang dan suportif..." class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface text-body-md focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none"></textarea>
            </label>
            <div class="flex justify-end">
              <button type="button" class="px-5 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Kirim Komentar</button>
            </div>
          </form>
        </section>

      </div>
@endsection
