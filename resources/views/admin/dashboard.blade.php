@extends('layouts.admin')

@section('title', 'Dashboard Admin — RAIKA Human Institute')

@section('content')
<!-- Topbar Admin -->
      <header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
        <h1 class="font-headline text-headline-sm text-on-surface">Dashboard Overview</h1>
        <div class="flex items-center gap-4">
          <button type="button" aria-label="Notifikasi Admin" class="relative w-9 h-9 rounded-full border border-outline-variant flex items-center justify-center text-on-surface hover:bg-surface-container-low">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">notifications</span>
            <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-gold text-dark-navy font-label text-label-sm flex items-center justify-center tabular-nums">5</span>
          </button>
          <div class="flex items-center gap-2.5 pl-2 border-l border-outline-variant">
            <div class="w-9 h-9 rounded-full bg-deep-navy text-warm-gold flex items-center justify-center font-title text-title-md">AD</div>
            <div class="hidden sm:flex flex-col">
              <span class="font-label text-label-md text-on-surface">Admin RAIKA</span>
              <span class="font-body text-body-sm text-on-surface-variant">Administrator</span>
            </div>
          </div>
        </div>
      </header>

      <main class="p-6 lg:p-8 flex flex-col gap-8">

        <!-- Filter Periode -->
        <div class="flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-wrap items-center gap-2">
            <button type="button" class="px-3 py-1.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-md hover:bg-surface-container-low">Hari ini</button>
            <button type="button" class="px-3 py-1.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-md hover:bg-surface-container-low">7 hari terakhir</button>
            <button type="button" class="px-3 py-1.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-md hover:bg-surface-container-low">30 hari terakhir</button>
            <button type="button" class="px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md">Bulan ini</button>
            <button type="button" class="px-3 py-1.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-md hover:bg-surface-container-low">Tahun ini</button>
            <button type="button" class="px-3 py-1.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-md hover:bg-surface-container-low">Rentang tanggal khusus</button>
          </div>
        </div>

        <!-- 8 KARTU STATISTIK -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Total Pendapatan</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">Rp 148.500.000</span>
            <span class="font-body text-body-sm text-success tabular-nums">+12,4% bulan ini</span>
          </article>

          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Total Laba Bersih</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">Rp 112.340.000</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Setelah biaya &amp; operasional</span>
          </article>

          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Total Transaksi</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">482</span>
            <span class="font-body text-body-sm text-success tabular-nums">96,8% tingkat berhasil</span>
          </article>

          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Total Member</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">1.240</span>
            <span class="font-body text-body-sm text-success tabular-nums">+84 member baru</span>
          </article>

          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Total Paket Akademi</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">10 Paket</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">5 Permanen • 5 Bulanan</span>
          </article>

          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Pembelian Permanen</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">214</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">44% dari total transaksi</span>
          </article>

          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Langganan Aktif</span>
            <span class="font-headline text-headline-md text-success tabular-nums">268</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Perpanjangan otomatis</span>
          </article>

          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface-variant">Langganan Kedaluwarsa</span>
            <span class="font-headline text-headline-md text-warning tabular-nums">19</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Perlu pengingat</span>
          </article>
        </section>

        <!-- GRAFIK PENDAPATAN & PERBANDINGAN PAKET -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-8 bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between">
              <div>
                <h2 class="font-headline text-headline-sm text-on-surface">Pendapatan Bulanan &amp; Jumlah Transaksi</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Jul – Des 2026 (dalam jutaan Rupiah)</p>
              </div>
              <span class="px-2.5 py-1 rounded bg-secondary-container text-on-secondary-container font-label text-label-sm">2026</span>
            </div>
            <div class="w-full pt-2">
              <div class="grid grid-cols-6 gap-4 items-end h-48 border-b border-outline-variant pb-2">
                <div class="flex flex-col items-center gap-2 h-full justify-end">
                  <span class="font-label text-label-sm text-on-surface-variant tabular-nums">92jt</span>
                  <div class="w-full max-w-[40px] bg-primary-container rounded-t h-24"></div>
                </div>
                <div class="flex flex-col items-center gap-2 h-full justify-end">
                  <span class="font-label text-label-sm text-on-surface-variant tabular-nums">104jt</span>
                  <div class="w-full max-w-[40px] bg-primary-container rounded-t h-28"></div>
                </div>
                <div class="flex flex-col items-center gap-2 h-full justify-end">
                  <span class="font-label text-label-sm text-on-surface-variant tabular-nums">118jt</span>
                  <div class="w-full max-w-[40px] bg-primary-container rounded-t h-32"></div>
                </div>
                <div class="flex flex-col items-center gap-2 h-full justify-end">
                  <span class="font-label text-label-sm text-on-surface-variant tabular-nums">125jt</span>
                  <div class="w-full max-w-[40px] bg-primary-container rounded-t h-36"></div>
                </div>
                <div class="flex flex-col items-center gap-2 h-full justify-end">
                  <span class="font-label text-label-sm text-on-surface-variant tabular-nums">132jt</span>
                  <div class="w-full max-w-[40px] bg-primary-container rounded-t h-40"></div>
                </div>
                <div class="flex flex-col items-center gap-2 h-full justify-end">
                  <span class="font-label text-label-sm text-primary tabular-nums">148jt</span>
                  <div class="w-full max-w-[40px] bg-gold rounded-t h-44"></div>
                </div>
              </div>
              <div class="grid grid-cols-6 gap-4 text-center pt-2 font-label text-label-sm text-on-surface-variant">
                <span>Jul</span><span>Agu</span><span>Sep</span><span>Okt</span><span>Nov</span><span class="text-primary">Des</span>
              </div>
            </div>
          </div>

          <div class="lg:col-span-4 bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-4">
            <div>
              <h2 class="font-headline text-headline-sm text-on-surface">Perbandingan Paket</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Proporsi transaksi Permanen vs Bulanan</p>
            </div>
            <div class="flex flex-col gap-4">
              <div class="flex flex-col gap-1.5">
                <div class="flex justify-between font-label text-label-md tabular-nums">
                  <span>Berlangganan Bulanan</span>
                  <span>56% (268)</span>
                </div>
                <div class="w-full h-3 rounded-full bg-surface-container overflow-hidden">
                  <div class="h-full bg-primary rounded-full w-7/12"></div>
                </div>
              </div>
              <div class="flex flex-col gap-1.5">
                <div class="flex justify-between font-label text-label-md tabular-nums">
                  <span>Paket Permanen</span>
                  <span>44% (214)</span>
                </div>
                <div class="w-full h-3 rounded-full bg-surface-container overflow-hidden">
                  <div class="h-full bg-gold rounded-full w-5/12"></div>
                </div>
              </div>
            </div>
            <div class="pt-3 border-t border-outline-variant flex items-center justify-between font-body text-body-sm text-on-surface-variant tabular-nums">
              <span>Pertumbuhan Member</span>
              <span class="text-success">+18,2% YoY</span>
            </div>
          </div>
        </section>

        <!-- TRANSAKSI TERBARU, MEMBER TERBARU, AKTIVITAS TERBARU -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-7 bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
            <div class="px-5 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-2">
              <div>
                <h2 class="font-headline text-headline-sm text-on-surface">Transaksi Midtrans Terbaru</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Status mengikuti verifikasi otomatis Midtrans (tanpa ubah manual).</p>
              </div>
              <div class="flex items-center gap-2">
                <select id="admin-tx-filter" aria-label="Filter status transaksi Midtrans" class="rounded border border-outline-variant bg-surface px-2.5 py-1 font-label text-label-sm text-on-surface">
                  <option value="semua">Semua Status</option>
                  <option value="berhasil">Berhasil</option>
                  <option value="pending">Pending</option>
                  <option value="gagal">Gagal</option>
                  <option value="expired">Expired</option>
                  <option value="dibatalkan">Dibatalkan</option>
                </select>
                <a href="{{ url('/admin/rekap-keuangan') }}" class="font-label text-label-md text-secondary hover:underline">Rekap</a>
              </div>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                  <tr>
                    <th scope="col" class="px-4 py-2.5 font-label text-label-sm text-on-surface-variant">Order ID</th>
                    <th scope="col" class="px-4 py-2.5 font-label text-label-sm text-on-surface-variant">Member</th>
                    <th scope="col" class="px-4 py-2.5 font-label text-label-sm text-on-surface-variant">Paket &amp; Metode</th>
                    <th scope="col" class="px-4 py-2.5 font-label text-label-sm text-on-surface-variant text-right">Nominal</th>
                    <th scope="col" class="px-4 py-2.5 font-label text-label-sm text-on-surface-variant">Status</th>
                  </tr>
                </thead>
                <tbody id="admin-tx-tbody" class="divide-y divide-outline-variant">
                  <tr data-status="berhasil">
                    <td class="px-4 py-3 font-label text-label-sm tabular-nums">RAIKA-MID-1201</td>
                    <td class="px-4 py-3 font-body text-body-sm">Nadia Kusuma</td>
                    <td class="px-4 py-3 font-body text-body-sm text-on-surface-variant">Bulanan • VA BCA</td>
                    <td class="px-4 py-3 font-body text-body-sm tabular-nums text-right">Rp 149.000</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Berhasil</span></td>
                  </tr>
                  <tr data-status="berhasil">
                    <td class="px-4 py-3 font-label text-label-sm tabular-nums">RAIKA-MID-1198</td>
                    <td class="px-4 py-3 font-body text-body-sm">Bima Pratama</td>
                    <td class="px-4 py-3 font-body text-body-sm text-on-surface-variant">Permanen • QRIS</td>
                    <td class="px-4 py-3 font-body text-body-sm tabular-nums text-right">Rp 590.000</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Berhasil</span></td>
                  </tr>
                  <tr data-status="pending">
                    <td class="px-4 py-3 font-label text-label-sm tabular-nums">RAIKA-MID-1025</td>
                    <td class="px-4 py-3 font-body text-body-sm">Sari Wulandari</td>
                    <td class="px-4 py-3 font-body text-body-sm text-on-surface-variant">Permanen • VA Mandiri</td>
                    <td class="px-4 py-3 font-body text-body-sm tabular-nums text-right">Rp 450.000</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Pending</span></td>
                  </tr>
                  <tr data-status="expired">
                    <td class="px-4 py-3 font-label text-label-sm tabular-nums">RAIKA-MID-1011</td>
                    <td class="px-4 py-3 font-body text-body-sm">Dimas Wijaya</td>
                    <td class="px-4 py-3 font-body text-body-sm text-on-surface-variant">Bulanan • QRIS</td>
                    <td class="px-4 py-3 font-body text-body-sm tabular-nums text-right">Rp 149.000</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label text-label-sm">Expired</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="lg:col-span-5 bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-4">
            <h2 class="font-headline text-headline-sm text-on-surface">Member &amp; Aktivitas Terbaru</h2>
            <ul class="divide-y divide-outline-variant flex flex-col">
              <li class="py-3 flex items-center justify-between gap-3">
                <div>
                  <p class="font-body text-body-md text-on-surface">Raka Mahendra bergabung</p>
                  <p class="font-body text-body-sm text-on-surface-variant tabular-nums">25 Des 2026, 08:42 WIB</p>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Member Baru</span>
              </li>
              <li class="py-3 flex items-center justify-between gap-3">
                <div>
                  <p class="font-body text-body-md text-on-surface">Pesan masuk dari Nadia Kusuma</p>
                  <p class="font-body text-body-sm text-on-surface-variant">Subjek: Pertanyaan modul refleksi</p>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Open</span>
              </li>
              <li class="py-3 flex items-center justify-between gap-3">
                <div>
                  <p class="font-body text-body-md text-on-surface">Diskusi baru di Komunitas</p>
                  <p class="font-body text-body-sm text-on-surface-variant">Oleh Bima Pratama • Menunggu tinjauan</p>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface font-label text-label-sm">Moderasi</span>
              </li>
            </ul>
          </div>
        </section>

      </main>
@endsection
