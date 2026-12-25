@extends('layouts.admin')

@section('title', 'Data User &amp; Pesan Anggota — RAIKA Human Institute')

@section('content')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
        <h1 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Data User &amp; Pesan Anggota</h1>
        <div class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-full bg-deep-navy text-warm-gold flex items-center justify-center font-title text-title-md">AD</div>
          <div class="hidden sm:flex flex-col">
            <span class="font-label text-label-md text-on-surface">Admin RAIKA</span>
            <span class="font-body text-body-sm text-on-surface-variant">Administrator</span>
          </div>
        </div>
      </header>

      <main class="p-6 lg:p-8 flex flex-col gap-6">
        <div class="flex flex-wrap items-center gap-2 border-b border-outline-variant pb-3" role="tablist">
          <button type="button" role="tab" onclick="switchTab(&#39;user&#39;)" id="tab-user" class="tab-btn px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md">Data User (1.240)</button>
          <button type="button" role="tab" onclick="switchTab(&#39;pesan&#39;)" id="tab-pesan" class="tab-btn px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-md hover:bg-surface-container-low">Pesan Anggota (4)</button>
        </div>

        <!-- Panel Data User -->
        <section id="panel-user" class="tab-panel bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
          <div class="px-6 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-headline text-headline-sm text-on-surface">Daftar Member Terdaftar</h2>
            <input id="search-user" type="search" placeholder="Cari nama atau email member..." class="w-full sm:w-64 rounded border border-outline-variant bg-surface px-3 py-1.5 font-body text-body-sm">
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant font-label text-label-sm text-on-surface-variant">
                  <th class="px-6 py-3">Nama Member</th>
                  <th class="px-6 py-3">Email</th>
                  <th class="px-6 py-3">Kepemilikan</th>
                  <th class="px-6 py-3">Bergabung</th>
                  <th class="px-6 py-3">Status</th>
                </tr>
              </thead>
              <tbody id="user-tbody" class="divide-y divide-outline-variant font-body text-body-md">
                <tr data-search="nadia kusuma nadia.kusuma@email.com">
                  <td class="px-6 py-4 font-title text-title-sm">Nadia Kusuma</td>
                  <td class="px-6 py-4">nadia.kusuma@email.com</td>
                  <td class="px-6 py-4">1 Permanen • 1 Langganan</td>
                  <td class="px-6 py-4 tabular-nums">12 Okt 2026</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr data-search="raka pratama raka.p@email.com">
                  <td class="px-6 py-4 font-title text-title-sm">Raka Pratama</td>
                  <td class="px-6 py-4">raka.p@email.com</td>
                  <td class="px-6 py-4">2 Permanen</td>
                  <td class="px-6 py-4 tabular-nums">08 Okt 2026</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr data-search="sari wulandari sari.w@email.com">
                  <td class="px-6 py-4 font-title text-title-sm">Sari Wulandari</td>
                  <td class="px-6 py-4">sari.w@email.com</td>
                  <td class="px-6 py-4">1 Langganan</td>
                  <td class="px-6 py-4 tabular-nums">01 Okt 2026</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Panel Pesan Anggota -->
        <section id="panel-pesan" hidden class="tab-panel grid grid-cols-1 lg:grid-cols-3 gap-6">
          <div class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden divide-y divide-outline-variant">
            <div class="p-4 bg-surface-container-low">
              <h2 class="font-headline text-title-md text-on-surface">Kotak Masuk Anggota</h2>
            </div>
            <button type="button" class="w-full text-left p-4 bg-secondary-container/40 hover:bg-surface-container-low flex flex-col gap-1">
              <div class="flex items-center justify-between">
                <span class="font-title text-title-sm text-on-surface">Nadia Kusuma</span>
                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">09:32</span>
              </div>
              <p class="font-body text-body-sm text-on-surface-variant truncate">Apakah lembar refleksi harian bisa diunduh dalam format PDF?</p>
            </button>
            <button type="button" class="w-full text-left p-4 hover:bg-surface-container-low flex flex-col gap-1">
              <div class="flex items-center justify-between">
                <span class="font-title text-title-sm text-on-surface">Bima Santoso</span>
                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">Kemarin</span>
              </div>
              <p class="font-body text-body-sm text-on-surface-variant truncate">Konfirmasi transfer virtual account untuk paket Memetakan Arah Kehidupan.</p>
            </button>
          </div>

          <div class="lg:col-span-2 bg-surface-container-lowest border border-outline-variant rounded-md flex flex-col justify-between">
            <div class="p-5 border-b border-outline-variant flex items-center justify-between">
              <div>
                <h3 class="font-headline text-title-md text-on-surface">Nadia Kusuma</h3>
                <span class="font-body text-body-sm text-on-surface-variant">nadia.kusuma@email.com</span>
              </div>
              <span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Simulasi Balas</span>
            </div>
            <div id="admin-chat-log" class="p-5 flex flex-col gap-3 min-h-[220px] bg-surface-container-low/40">
              <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-3.5 max-w-md font-body text-body-md">
                Apakah lembar refleksi harian bisa diunduh dalam format PDF dari halaman pembelajaran?
              </div>
            </div>
            <form id="admin-reply-form" class="p-4 border-t border-outline-variant flex flex-col sm:flex-row gap-3">
              <label for="admin-reply-input" class="sr-only">Balas pesan anggota</label>
              <input id="admin-reply-input" type="text" required placeholder="Tulis balasan untuk Nadia Kusuma..." class="flex-1 rounded border border-outline-variant bg-surface px-3.5 py-2 font-body text-body-md">
              <button type="submit" class="px-5 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Kirim Balasan</button>
            </form>
          </div>
        </section>
      </main>
@endsection
