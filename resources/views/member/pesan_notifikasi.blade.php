@extends('layouts.member')

@section('title', 'Pesan &amp; Notifikasi — RAIKA Human Institute')

@section('content')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
        <h1 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Pesan &amp; Notifikasi</h1>
        <div class="flex items-center gap-4">
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-title text-title-md">NK</div>
            <div class="hidden sm:flex flex-col">
              <span class="font-label text-label-md text-on-surface">Nadia Kusuma</span>
              <span class="font-body text-body-sm text-on-surface-variant">@nadiakusuma</span>
            </div>
          </div>
        </div>
      </header>

      <main class="p-6 lg:p-8 flex flex-col gap-8 max-w-5xl">

        <!-- PESAN DENGAN ADMIN / MENTOR -->
        <section class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col">
          <div class="px-6 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
            <div>
              <h2 class="font-headline text-headline-sm text-on-surface">Pesan Pendamping &amp; Admin</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Konsultasi seputar kelas, langganan, dan materi refleksi.</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Simulasi Percakapan</span>
          </div>

          <div id="chat-thread" class="p-6 flex flex-col gap-4 bg-surface-container-low/50 max-h-96 overflow-y-auto">
            <div class="flex flex-col gap-1 max-w-lg">
              <span class="font-label text-label-sm text-on-surface-variant">Admin Akademi • 09:15 WIB</span>
              <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-3.5 font-body text-body-md text-on-surface">
                Selamat pagi Ibu Nadia. Modul ke-7 pada kelas Fondasi Kesadaran Diri sudah tersedia untuk diakses. Jika ada kendala teknis, silakan balas pesan ini.
              </div>
            </div>

            <div class="flex flex-col gap-1 max-w-lg self-end items-end">
              <span class="font-label text-label-sm text-on-surface-variant">Anda • 09:32 WIB</span>
              <div class="bg-primary text-on-primary rounded-md p-3.5 font-body text-body-md">
                Terima kasih informasinya. Apakah lembar refleksi harian bisa diunduh dalam format PDF dari halaman pembelajaran?
              </div>
            </div>

            <div class="flex flex-col gap-1 max-w-lg">
              <span class="font-label text-label-sm text-on-surface-variant">Admin Akademi • 09:40 WIB</span>
              <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-3.5 font-body text-body-md text-on-surface">
                Tentu, panduan latihan afirmasi dan lembar refleksi tersedia langsung di bagian bawah materi setiap modul.
              </div>
            </div>
          </div>

          <form id="message-form" class="p-4 border-t border-outline-variant bg-surface-container-lowest flex flex-col sm:flex-row gap-3">
            <label for="message-input" class="sr-only">Tulis pesan</label>
            <input id="message-input" type="text" required placeholder="Tulis pesan untuk admin atau mentor..." class="flex-1 rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-primary">
            <button type="submit" class="px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container transition-colors shrink-0">Kirim Pesan</button>
          </form>
        </section>

        <!-- NOTIFIKASI SISTEM -->
        <section id="notifikasi" class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col">
          <div class="px-6 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
            <div>
              <h2 class="font-headline text-headline-sm text-on-surface">Notifikasi</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Pembaruan kelas, status langganan, dan balasan komunitas.</p>
            </div>
            <button id="mark-all-read" type="button" class="px-3.5 py-1.5 rounded border border-outline-variant font-label text-label-md text-on-surface hover:bg-surface-container-low">Tandai Semua Dibaca</button>
          </div>

          <div class="divide-y divide-outline-variant" id="notif-list">
            <article class="notif-item p-5 flex items-start justify-between gap-4 bg-secondary-container/30" data-unread="true">
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-secondary mt-0.5" aria-hidden="true">school</span>
                <div class="flex flex-col gap-1">
                  <div class="flex flex-wrap items-center gap-2">
                    <h3 class="font-title text-title-sm text-on-surface">Modul Baru: Praktik Kesadaran Sehari-hari</h3>
                    <span class="unread-dot px-2 py-0.5 rounded-full bg-gold text-dark-navy font-label text-label-sm">Baru</span>
                  </div>
                  <p class="font-body text-body-sm text-on-surface-variant">Modul 7 telah ditambahkan ke kelas Fondasi Kesadaran Diri Anda.</p>
                  <span class="font-label text-label-sm text-on-surface-variant tabular-nums">Hari ini, 08:00 WIB</span>
                </div>
              </div>
              <a href="{{ url('/detail-pembelajaran') }}" class="font-label text-label-md text-secondary hover:underline shrink-0">Buka Kelas</a>
            </article>

            <article class="notif-item p-5 flex items-start justify-between gap-4 bg-secondary-container/30" data-unread="true">
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-secondary mt-0.5" aria-hidden="true">forum</span>
                <div class="flex flex-col gap-1">
                  <div class="flex flex-wrap items-center gap-2">
                    <h3 class="font-title text-title-sm text-on-surface">Balasan Baru di Komunitas</h3>
                    <span class="unread-dot px-2 py-0.5 rounded-full bg-gold text-dark-navy font-label text-label-sm">Baru</span>
                  </div>
                  <p class="font-body text-body-sm text-on-surface-variant">Raka Pratama menanggapi refleksi Anda tentang rutinitas pagi.</p>
                  <span class="font-label text-label-sm text-on-surface-variant tabular-nums">Kemarin, 19:20 WIB</span>
                </div>
              </div>
              <a href="{{ url('/detail-postingan') }}" class="font-label text-label-md text-secondary hover:underline shrink-0">Lihat Diskusi</a>
            </article>

            <article class="notif-item p-5 flex items-start justify-between gap-4" data-unread="false">
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-on-surface-variant mt-0.5" aria-hidden="true">receipt_long</span>
                <div class="flex flex-col gap-1">
                  <h3 class="font-title text-title-sm text-on-surface">Perpanjangan Langganan Berhasil</h3>
                  <p class="font-body text-body-sm text-on-surface-variant">Langganan Program Afirmasi Ketenangan aktif hingga 25 Nov 2026.</p>
                  <span class="font-label text-label-sm text-on-surface-variant tabular-nums">25 Okt 2026, 10:12 WIB</span>
                </div>
              </div>
              <a href="{{ route('dashboard.member') }}#riwayat-transaksi" class="font-label text-label-md text-on-surface-variant hover:underline shrink-0">Riwayat</a>
            </article>
          </div>
        </section>
      </main>
@endsection
