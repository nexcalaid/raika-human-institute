@extends('layouts.admin')

@section('title', 'Kelola Akademi Admin — RAIKA Human Institute')

@section('content')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
        <h1 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Kelola Akademi</h1>
        <div class="flex items-center gap-3">
          <button type="button" onclick="document.getElementById(&#39;modal-paket&#39;).hidden = false" class="px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container transition-colors">Tambah Paket</button>
        </div>
      </header>

      <main class="p-6 lg:p-8 flex flex-col gap-6">
        <!-- Tab Navigasi Akademi (4 Submenu) -->
        <div class="flex flex-wrap items-center gap-2 border-b border-outline-variant pb-3" role="tablist">
          <button type="button" role="tab" onclick="switchTab(&#39;permanen&#39;)" id="tab-permanen" class="tab-btn px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md">Paket Permanen (5)</button>
          <button type="button" role="tab" onclick="switchTab(&#39;berlangganan&#39;)" id="tab-berlangganan" class="tab-btn px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-md hover:bg-surface-container-low">Paket Berlangganan (5)</button>
          <button type="button" role="tab" onclick="switchTab(&#39;pembelian&#39;)" id="tab-pembelian" class="tab-btn px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-md hover:bg-surface-container-low">Data Pembelian</button>
          <button type="button" role="tab" onclick="switchTab(&#39;langganan&#39;)" id="tab-langganan" class="tab-btn px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-md hover:bg-surface-container-low">Data Langganan</button>
        </div>

        <!-- Panel 1: Paket Permanen (5 Paket Resmi) -->
        <section id="panel-permanen" class="tab-panel bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
          <div class="px-6 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-headline text-headline-sm text-on-surface">Daftar Paket Permanen (Akses Seumur Hidup)</h2>
            <span class="font-label text-label-sm text-on-surface-variant">5 paket resmi aktif</span>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant font-label text-label-sm text-on-surface-variant">
                  <th class="px-6 py-3">Nama Paket</th>
                  <th class="px-6 py-3">Modul</th>
                  <th class="px-6 py-3">Harga</th>
                  <th class="px-6 py-3">Total Pembeli</th>
                  <th class="px-6 py-3">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant font-body text-body-md">
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Fondasi Kesadaran Diri</td>
                  <td class="px-6 py-4 tabular-nums">8 Modul</td>
                  <td class="px-6 py-4 tabular-nums">Rp 450.000</td>
                  <td class="px-6 py-4 tabular-nums">68 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Seni Afirmasi Harian</td>
                  <td class="px-6 py-4 tabular-nums">6 Modul</td>
                  <td class="px-6 py-4 tabular-nums">Rp 350.000</td>
                  <td class="px-6 py-4 tabular-nums">54 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Memetakan Arah Kehidupan</td>
                  <td class="px-6 py-4 tabular-nums">10 Modul</td>
                  <td class="px-6 py-4 tabular-nums">Rp 550.000</td>
                  <td class="px-6 py-4 tabular-nums">41 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Ketenangan di Tengah Tekanan</td>
                  <td class="px-6 py-4 tabular-nums">7 Modul</td>
                  <td class="px-6 py-4 tabular-nums">Rp 400.000</td>
                  <td class="px-6 py-4 tabular-nums">32 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Makna &amp; Kontribusi Sosial</td>
                  <td class="px-6 py-4 tabular-nums">8 Modul</td>
                  <td class="px-6 py-4 tabular-nums">Rp 475.000</td>
                  <td class="px-6 py-4 tabular-nums">19 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Panel 2: Paket Berlangganan (5 Paket Resmi) -->
        <section id="panel-berlangganan" hidden class="tab-panel bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
          <div class="px-6 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-headline text-headline-sm text-on-surface">Daftar Paket Berlangganan Bulanan</h2>
            <span class="font-label text-label-sm text-on-surface-variant">5 paket bulanan aktif</span>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant font-label text-label-sm text-on-surface-variant">
                  <th class="px-6 py-3">Nama Program</th>
                  <th class="px-6 py-3">Sesi / Bulan</th>
                  <th class="px-6 py-3">Biaya Bulanan</th>
                  <th class="px-6 py-3">Pelanggan Aktif</th>
                  <th class="px-6 py-3">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant font-body text-body-md">
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Afirmasi Ketenangan Pagi</td>
                  <td class="px-6 py-4 tabular-nums">12 Audio + 2 Live</td>
                  <td class="px-6 py-4 tabular-nums">Rp 149.000/bln</td>
                  <td class="px-6 py-4 tabular-nums">94 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Refleksi Mingguan Bersama Mentor</td>
                  <td class="px-6 py-4 tabular-nums">4 Sesi Live</td>
                  <td class="px-6 py-4 tabular-nums">Rp 229.000/bln</td>
                  <td class="px-6 py-4 tabular-nums">62 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Jurnal Kesadaran Harian</td>
                  <td class="px-6 py-4 tabular-nums">30 Panduan</td>
                  <td class="px-6 py-4 tabular-nums">Rp 99.000/bln</td>
                  <td class="px-6 py-4 tabular-nums">51 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Lingkar Pemahaman Diri</td>
                  <td class="px-6 py-4 tabular-nums">2 Diskusi Kelompok</td>
                  <td class="px-6 py-4 tabular-nums">Rp 179.000/bln</td>
                  <td class="px-6 py-4 tabular-nums">38 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-title text-title-sm">Pendampingan Peta Kehidupan</td>
                  <td class="px-6 py-4 tabular-nums">2 Sesi 1-on-1</td>
                  <td class="px-6 py-4 tabular-nums">Rp 349.000/bln</td>
                  <td class="px-6 py-4 tabular-nums">23 member</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Panel 3: Data Pembelian -->
        <section id="panel-pembelian" hidden class="tab-panel bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
          <div class="px-6 py-4 border-b border-outline-variant">
            <h2 class="font-headline text-headline-sm text-on-surface">Data Pembelian Paket Permanen</h2>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant font-label text-label-sm text-on-surface-variant">
                  <th class="px-6 py-3">ID Transaksi</th>
                  <th class="px-6 py-3">Member</th>
                  <th class="px-6 py-3">Paket</th>
                  <th class="px-6 py-3">Tanggal</th>
                  <th class="px-6 py-3">Nominal</th>
                  <th class="px-6 py-3">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant font-body text-body-md">
                <tr>
                  <td class="px-6 py-4 font-label tabular-nums">#INV-20261042</td>
                  <td class="px-6 py-4">Nadia Kusuma</td>
                  <td class="px-6 py-4">Fondasi Kesadaran Diri</td>
                  <td class="px-6 py-4 tabular-nums">15 Okt 2026</td>
                  <td class="px-6 py-4 tabular-nums">Rp 450.000</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Berhasil</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4 font-label tabular-nums">#INV-20261039</td>
                  <td class="px-6 py-4">Bima Santoso</td>
                  <td class="px-6 py-4">Memetakan Arah Kehidupan</td>
                  <td class="px-6 py-4 tabular-nums">14 Okt 2026</td>
                  <td class="px-6 py-4 tabular-nums">Rp 550.000</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Menunggu</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Panel 4: Data Langganan -->
        <section id="panel-langganan" hidden class="tab-panel bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
          <div class="px-6 py-4 border-b border-outline-variant">
            <h2 class="font-headline text-headline-sm text-on-surface">Data Langganan Member</h2>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant font-label text-label-sm text-on-surface-variant">
                  <th class="px-6 py-3">Member</th>
                  <th class="px-6 py-3">Program Langganan</th>
                  <th class="px-6 py-3">Perpanjangan Berikutnya</th>
                  <th class="px-6 py-3">Biaya</th>
                  <th class="px-6 py-3">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant font-body text-body-md">
                <tr>
                  <td class="px-6 py-4">Nadia Kusuma</td>
                  <td class="px-6 py-4">Afirmasi Ketenangan Pagi</td>
                  <td class="px-6 py-4 tabular-nums">25 Nov 2026</td>
                  <td class="px-6 py-4 tabular-nums">Rp 149.000</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                  <td class="px-6 py-4">Sari Wulandari</td>
                  <td class="px-6 py-4">Refleksi Mingguan Bersama Mentor</td>
                  <td class="px-6 py-4 tabular-nums">02 Nov 2026</td>
                  <td class="px-6 py-4 tabular-nums">Rp 229.000</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </main>
    </div>
  </div>

  <!-- Modal Tambah Paket (Simulasi) -->
  <div id="modal-paket" hidden class="fixed inset-0 z-50 bg-dark-navy/60 flex items-center justify-center p-4">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-md max-w-lg w-full p-6 flex flex-col gap-4">
      <div class="flex items-center justify-between border-b border-outline-variant pb-3">
        <h2 class="font-headline text-headline-sm text-on-surface">Tambah / Perbarui Paket (Simulasi)</h2>
        <button type="button" onclick="document.getElementById(&#39;modal-paket&#39;).hidden = true" class="text-on-surface-variant hover:text-on-surface">Tutup</button>
      </div>
      <form onsubmit="event.preventDefault(); document.getElementById(&#39;modal-paket&#39;).hidden = true;" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
          <label for="nama-paket" class="font-label text-label-md text-on-surface">Nama Paket</label>
          <input id="nama-paket" type="text" required placeholder="Contoh: Fondasi Kesadaran Diri" class="rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div class="flex flex-col gap-1">
            <label for="jenis-paket" class="font-label text-label-md text-on-surface">Jenis</label>
            <select id="jenis-paket" class="rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
              <option>Paket Permanen</option>
              <option>Paket Berlangganan</option>
            </select>
          </div>
          <div class="flex flex-col gap-1">
            <label for="harga-paket" class="font-label text-label-md text-on-surface">Harga (Rp)</label>
            <input id="harga-paket" type="number" required placeholder="450000" class="rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md tabular-nums">
          </div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="document.getElementById(&#39;modal-paket&#39;).hidden = true" class="px-4 py-2 rounded border border-outline-variant font-label text-label-md">Batal</button>
          <button type="submit" class="px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md">Simpan Paket</button>
        </div>
      </form>
@endsection
