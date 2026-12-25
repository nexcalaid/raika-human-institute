@extends('layouts.admin')

@section('title', 'Kelola Komunitas &amp; Berita Admin — RAIKA Human Institute')

@section('content')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
        <h1 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Kelola Komunitas &amp; Berita</h1>
        <button type="button" onclick="document.getElementById(&#39;modal-berita&#39;).hidden = false" class="px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container transition-colors">Tulis Berita Baru</button>
      </header>

      <main class="p-6 lg:p-8 flex flex-col gap-6">
        <div class="flex flex-wrap items-center gap-2 border-b border-outline-variant pb-3" role="tablist">
          <button type="button" role="tab" onclick="switchTab(&#39;komunitas&#39;)" id="tab-komunitas" class="tab-btn px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md">Moderasi Komunitas</button>
          <button type="button" role="tab" onclick="switchTab(&#39;berita&#39;)" id="tab-berita" class="tab-btn px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-md hover:bg-surface-container-low">Kelola Berita</button>
        </div>

        <!-- Panel Komunitas -->
        <section id="panel-komunitas" class="tab-panel bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
          <div class="px-6 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-headline text-headline-sm text-on-surface">Daftar Postingan Komunitas</h2>
            <span class="font-label text-label-sm text-on-surface-variant">Pantau diskusi &amp; tandai jawaban terjawab</span>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant font-label text-label-sm text-on-surface-variant">
                  <th class="px-6 py-3">Judul Diskusi</th>
                  <th class="px-6 py-3">Penulis</th>
                  <th class="px-6 py-3">Kategori</th>
                  <th class="px-6 py-3">Balasan</th>
                  <th class="px-6 py-3">Status</th>
                  <th class="px-6 py-3">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant font-body text-body-md">
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Bagaimana menjaga konsistensi afirmasi pagi?</td>
                  <td class="px-6 py-4">Nadia Kusuma</td>
                  <td class="px-6 py-4">Refleksi Harian</td>
                  <td class="px-6 py-4 tabular-nums">14</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Terjawab</span></td>
                  <td class="px-6 py-4"><a href="{{ url('/detail-postingan') }}" class="font-label text-label-md text-secondary hover:underline">Tinjau</a></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Mengelola kecemasan saat transisi karier</td>
                  <td class="px-6 py-4">Raka Pratama</td>
                  <td class="px-6 py-4">Peta Kehidupan</td>
                  <td class="px-6 py-4 tabular-nums">8</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Aktif</span></td>
                  <td class="px-6 py-4"><a href="{{ url('/detail-postingan') }}" class="font-label text-label-md text-secondary hover:underline">Tinjau</a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Panel Berita -->
        <section id="panel-berita" hidden class="tab-panel bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
          <div class="px-6 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-headline text-headline-sm text-on-surface">Daftar Artikel &amp; Berita RAIKA</h2>
            <span class="font-label text-label-sm text-on-surface-variant">Publikasi dan pembaruan artikel</span>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant font-label text-label-sm text-on-surface-variant">
                  <th class="px-6 py-3">Judul Artikel</th>
                  <th class="px-6 py-3">Kategori</th>
                  <th class="px-6 py-3">Tanggal Terbit</th>
                  <th class="px-6 py-3">Status</th>
                  <th class="px-6 py-3">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant font-body text-body-md">
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Mengapa Jurnal Pagi Membantu Menjernihkan Pikiran</td>
                  <td class="px-6 py-4">Kesadaran Diri</td>
                  <td class="px-6 py-4 tabular-nums">20 Okt 2026</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Terbit</span></td>
                  <td class="px-6 py-4"><a href="{{ url('/detail-berita') }}" class="font-label text-label-md text-secondary hover:underline">Lihat</a></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Temu Komunitas RAIKA: Membangun Ruang Aman Refleksi</td>
                  <td class="px-6 py-4">Kegiatan</td>
                  <td class="px-6 py-4 tabular-nums">12 Okt 2026</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Terbit</span></td>
                  <td class="px-6 py-4"><a href="{{ url('/detail-berita') }}" class="font-label text-label-md text-secondary hover:underline">Lihat</a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </main>
    </div>
  </div>

  <!-- Modal Tulis Berita (Simulasi) -->
  <div id="modal-berita" hidden class="fixed inset-0 z-50 bg-dark-navy/60 flex items-center justify-center p-4">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-md max-w-lg w-full p-6 flex flex-col gap-4">
      <div class="flex items-center justify-between border-b border-outline-variant pb-3">
        <h2 class="font-headline text-headline-sm text-on-surface">Tulis Artikel Berita (Simulasi)</h2>
        <button type="button" onclick="document.getElementById(&#39;modal-berita&#39;).hidden = true" class="text-on-surface-variant hover:text-on-surface">Tutup</button>
      </div>
      <form onsubmit="event.preventDefault(); document.getElementById(&#39;modal-berita&#39;).hidden = true;" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
          <label for="judul-berita" class="font-label text-label-md text-on-surface">Judul Artikel</label>
          <input id="judul-berita" type="text" required placeholder="Masukkan judul berita atau artikel..." class="rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
        </div>
        <div class="flex flex-col gap-1">
          <label for="isi-berita" class="font-label text-label-md text-on-surface">Ringkasan Konten</label>
          <textarea id="isi-berita" rows="4" required placeholder="Tulis isi artikel..." class="rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md"></textarea>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="document.getElementById(&#39;modal-berita&#39;).hidden = true" class="px-4 py-2 rounded border border-outline-variant font-label text-label-md">Batal</button>
          <button type="submit" class="px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md">Publikasikan</button>
        </div>
      </form>
@endsection
