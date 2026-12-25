@extends('layouts.app')

@section('title', 'Detail Berita — RAIKA Human Institute')

@section('content')
<article class="max-w-3xl mx-auto flex flex-col gap-6">
        <header class="flex flex-col gap-3">
          <span class="w-fit px-3 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Refleksi</span>
          <h1 class="font-display text-display-md-mobile lg:text-display-md text-on-surface text-balance">
            Refleksi Akhir Tahun: Menata Peta Kehidupan dengan Welas Asih
          </h1>
          <div class="flex items-center gap-3 font-body text-body-sm text-on-surface-variant tabular-nums">
            <span>Oleh Tim Editorial RAIKA</span>
            <span>•</span>
            <span>22 Des 2026</span>
          </div>
        </header>

        <img src="https://lh3.googleusercontent.com/aida/ALJJyrAXskFSzu8Aj0aNQsNk--B_fneoCWKckfZjExdiMTSxqulex1ASzAx_x2aUY0-9MFpq4bR6vTzf-1Z1UACqCA2YVodM5Rjqw7cnP6yLF0mrWkRdpjcehi8yxVrU9zE0NrUYGHCko3hRxtt8hin1D7oli1zXFk8xhIU5Iz7xbcdtoMv9cV_8AnM1HgGGiNoVmgAhNRRIAT3PQZLMqbJLl6gkxL21sUb4mrqgD5-Ac0fpsSyAqi894b9KNt4" alt="Jurnal refleksi akhir tahun" class="w-full h-72 sm:h-80 object-cover rounded-md border border-outline-variant">

        <div class="flex flex-col gap-4 font-body text-body-lg text-on-surface text-pretty">
          <p>
            Menjelang akhir tahun, banyak orang terdorong untuk langsung menyusun daftar resolusi baru. Padahal, tanpa jeda untuk menengok ke belakang, rencana baru sering kali hanya mengulang pola lama dengan kemasan berbeda.
          </p>
          <p>
            Di RAIKA Human Institute, refleksi dipahami bukan sebagai ajang menghakimi diri atas hal yang belum tercapai, melainkan ruang hening untuk mengenali pelajaran batin, menjaga syukur, dan memetakan langkah berikutnya secara sadar.
          </p>
        </div>

        <!-- Kolom Komentar (I.2 & I.3) -->
        <section class="border-t border-outline-variant pt-8 flex flex-col gap-4">
          <h2 class="font-headline text-headline-md text-on-surface">Komentar Pembaca</h2>
          <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-3">
            <div class="flex justify-between">
              <span class="font-label text-label-lg text-on-surface">Nadia Kusuma</span>
              <span class="font-body text-body-sm text-on-surface-variant tabular-nums">23 Des 2026</span>
            </div>
            <p class="font-body text-body-md text-on-surface-variant">Artikel yang sangat menenangkan. Poin tentang memaafkan diri sebelum menyusun target baru sangat mengena.</p>
            <div class="pl-4 border-l-2 border-gold flex flex-col gap-1">
              <span class="font-label text-label-md text-secondary">Admin RAIKA</span>
              <p class="font-body text-body-sm text-on-surface-variant">Terima kasih Mbak Nadia. Semoga proses refleksi akhir tahun ini membawa ketenangan baru.</p>
            </div>
          </div>

          <div id="comment-auth-notice" class="p-3.5 rounded border border-outline-variant bg-surface-container-low font-body text-body-sm text-on-surface-variant flex flex-wrap items-center justify-between gap-2">
            <span>Pengunjung dapat membaca berita. Untuk memberikan komentar atau membalas, silakan masuk terlebih dahulu.</span>
            <div class="flex gap-2">
              <a href="{{ route('login') }}" class="font-label text-label-md text-secondary hover:underline">Masuk</a>
              <span>•</span>
              <a href="{{ route('register') }}" class="font-label text-label-md text-secondary hover:underline">Daftar</a>
            </div>
          </div>

          <form id="news-comment-form" class="flex flex-col gap-3 pt-2">
            <textarea id="news-comment-input" rows="3" placeholder="Tulis komentar Anda..." class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-body-md"></textarea>
            <div class="flex justify-end">
              <button type="submit" class="px-5 py-2 rounded bg-primary text-on-primary font-label text-label-md">Kirim Komentar</button>
            </div>
          </form>
        </section>
      </article>
@endsection
