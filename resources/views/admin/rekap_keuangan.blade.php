@extends('layouts.admin')

@section('title', 'Rekap Keuangan Admin — RAIKA Human Institute')

@section('content')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
        <h1 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Rekap Keuangan</h1>
        <div class="flex items-center gap-4">
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-full bg-deep-navy text-warm-gold flex items-center justify-center font-title text-title-md">AD</div>
            <div class="hidden sm:flex flex-col">
              <span class="font-label text-label-md text-on-surface">Admin RAIKA</span>
              <span class="font-body text-body-sm text-on-surface-variant">Administrator</span>
            </div>
          </div>
        </div>
      </header>

      <main class="p-6 lg:p-8 flex flex-col gap-8">
        <!-- Filter Periode & Jenis -->
        <div class="flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-wrap items-center gap-2">
            <button type="button" class="period-btn px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md" data-period="bulan">Bulan Ini</button>
            <button type="button" class="period-btn px-3 py-1.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-md hover:bg-surface-container-low" data-period="kuartal">Kuartal Ini</button>
            <button type="button" class="period-btn px-3 py-1.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-md hover:bg-surface-container-low" data-period="tahun">Tahun 2026</button>
          </div>
          <span class="font-label text-label-sm text-on-surface-variant">Hanya transaksi Midtrans berstatus <strong>Berhasil</strong> yang dihitung sebagai pendapatan (Pending/Gagal dikecualikan) • Okt 2026</span>
        </div>

        <!-- Ringkasan KPI Keuangan -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Total Pendapatan Kotor</span>
            <span id="kpi-kotor" class="font-headline text-headline-md text-on-surface tabular-nums">Rp 148.500.000</span>
            <span class="font-body text-body-sm text-success tabular-nums">+12,4% dari bulan lalu</span>
          </article>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Pendapatan Paket Permanen</span>
            <span id="kpi-permanen" class="font-headline text-headline-md text-on-surface tabular-nums">Rp 85.600.000</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">214 transaksi selesai</span>
          </article>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Pendapatan Langganan</span>
            <span id="kpi-langganan" class="font-headline text-headline-md text-on-surface tabular-nums">Rp 62.900.000</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">268 perpanjangan aktif</span>
          </article>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Laba Bersih</span>
            <span id="kpi-bersih" class="font-headline text-headline-md text-success tabular-nums">Rp 112.340.000</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Margin 75,6%</span>
          </article>
        </section>

        <!-- Grafik Perbandingan Bulanan (SVG) -->
        <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
              <h2 class="font-headline text-headline-sm text-on-surface">Arus Kas Bulanan (2026)</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Perbandingan pemasukan kotor dan laba bersih 6 bulan terakhir.</p>
            </div>
            <div class="flex items-center gap-4 font-label text-label-sm">
              <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-primary inline-block"></span>Pemasukan</span>
              <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-gold inline-block"></span>Laba Bersih</span>
            </div>
          </div>

          <div class="w-full overflow-x-auto">
            <svg viewBox="0 0 640 200" class="w-full min-w-[480px] h-48" role="img" aria-label="Grafik arus kas bulanan">
              <line x1="40" y1="20" x2="620" y2="20" stroke="#DDD6C7" stroke-dasharray="4 4"></line>
              <line x1="40" y1="70" x2="620" y2="70" stroke="#DDD6C7" stroke-dasharray="4 4"></line>
              <line x1="40" y1="120" x2="620" y2="120" stroke="#DDD6C7" stroke-dasharray="4 4"></line>
              <line x1="40" y1="170" x2="620" y2="170" stroke="#707573"></line>

              <!-- Mei -->
              <rect x="65" y="75" width="22" height="95" rx="2" fill="#071B27"></rect>
              <rect x="91" y="95" width="22" height="75" rx="2" fill="#B49A61"></rect>
              <text x="89" y="190" text-anchor="middle" font-size="12" fill="#5A656C">Mei</text>

              <!-- Jun -->
              <rect x="160" y="65" width="22" height="105" rx="2" fill="#071B27"></rect>
              <rect x="186" y="88" width="22" height="82" rx="2" fill="#B49A61"></rect>
              <text x="184" y="190" text-anchor="middle" font-size="12" fill="#5A656C">Jun</text>

              <!-- Jul -->
              <rect x="255" y="58" width="22" height="112" rx="2" fill="#071B27"></rect>
              <rect x="281" y="80" width="22" height="90" rx="2" fill="#B49A61"></rect>
              <text x="279" y="190" text-anchor="middle" font-size="12" fill="#5A656C">Jul</text>

              <!-- Agu -->
              <rect x="350" y="50" width="22" height="120" rx="2" fill="#071B27"></rect>
              <rect x="376" y="74" width="22" height="96" rx="2" fill="#B49A61"></rect>
              <text x="374" y="190" text-anchor="middle" font-size="12" fill="#5A656C">Agu</text>

              <!-- Sep -->
              <rect x="445" y="42" width="22" height="128" rx="2" fill="#071B27"></rect>
              <rect x="471" y="66" width="22" height="104" rx="2" fill="#B49A61"></rect>
              <text x="469" y="190" text-anchor="middle" font-size="12" fill="#5A656C">Sep</text>

              <!-- Okt -->
              <rect x="540" y="28" width="22" height="142" rx="2" fill="#071B27"></rect>
              <rect x="566" y="54" width="22" height="116" rx="2" fill="#B49A61"></rect>
              <text x="564" y="190" text-anchor="middle" font-size="12" fill="#24313A" font-weight="600">Okt</text>
            </svg>
          </div>
        </section>

        <!-- Tabel Mutasi Keuangan -->
        <section class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
          <div class="px-6 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-headline text-headline-sm text-on-surface">Mutasi Pemasukan &amp; Biaya Operasional</h2>
            <select id="filter-jenis" aria-label="Filter jenis mutasi" class="rounded border border-outline-variant bg-surface px-3 py-1.5 font-label text-label-md text-on-surface">
              <option value="semua">Semua Mutasi</option>
              <option value="masuk">Pemasukan</option>
              <option value="keluar">Biaya Operasional</option>
            </select>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant font-label text-label-sm text-on-surface-variant">
                  <th class="px-6 py-3">Tanggal</th>
                  <th class="px-6 py-3">Keterangan</th>
                  <th class="px-6 py-3">Kategori</th>
                  <th class="px-6 py-3">Nominal</th>
                  <th class="px-6 py-3">Status</th>
                </tr>
              </thead>
              <tbody id="mutasi-tbody" class="divide-y divide-outline-variant font-body text-body-md">
                <tr data-jenis="masuk">
                  <td class="px-6 py-4 tabular-nums">24 Okt 2026</td>
                  <td class="px-6 py-4">Pembelian Paket Permanen — Fondasi Kesadaran Diri</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Pemasukan</span></td>
                  <td class="px-6 py-4 text-success font-label tabular-nums">+ Rp 450.000</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Terkonfirmasi</span></td>
                </tr>
                <tr data-jenis="masuk">
                  <td class="px-6 py-4 tabular-nums">24 Okt 2026</td>
                  <td class="px-6 py-4">Perpanjangan Langganan Bulanan — Afirmasi Ketenangan</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Pemasukan</span></td>
                  <td class="px-6 py-4 text-success font-label tabular-nums">+ Rp 149.000</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Terkonfirmasi</span></td>
                </tr>
                <tr data-jenis="keluar">
                  <td class="px-6 py-4 tabular-nums">22 Okt 2026</td>
                  <td class="px-6 py-4">Honorarium Mentor &amp; Produksi Audio Afirmasi</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label text-label-sm">Operasional</span></td>
                  <td class="px-6 py-4 text-error font-label tabular-nums">- Rp 12.500.000</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Selesai</span></td>
                </tr>
                <tr data-jenis="keluar">
                  <td class="px-6 py-4 tabular-nums">20 Okt 2026</td>
                  <td class="px-6 py-4">Infrastruktur Server &amp; Layanan Pembayaran</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label text-label-sm">Operasional</span></td>
                  <td class="px-6 py-4 text-error font-label tabular-nums">- Rp 4.800.000</td>
                  <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Selesai</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </main>
@endsection
