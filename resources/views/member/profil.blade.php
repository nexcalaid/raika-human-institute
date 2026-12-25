@extends('layouts.member')

@section('title', 'Profil Saya — RAIKA Human Institute')

@section('content')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
        <h1 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Profil Saya</h1>
        <div class="flex items-center gap-4">
          <a href="{{ url('/pesan-member') }}#notifikasi" aria-label="Notifikasi" class="relative w-9 h-9 rounded-full border border-outline-variant flex items-center justify-center text-on-surface hover:bg-surface-container-low">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">notifications</span>
            <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-gold text-dark-navy font-label text-label-sm flex items-center justify-center tabular-nums">2</span>
          </a>
          <div class="flex items-center gap-2.5 pl-2 border-l border-outline-variant">
            <div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-title text-title-md">NK</div>
            <div class="hidden sm:flex flex-col">
              <span class="font-label text-label-md text-on-surface">Nadia Kusuma</span>
              <span class="font-body text-body-sm text-on-surface-variant">@nadiakusuma</span>
            </div>
          </div>
        </div>
      </header>

      <main class="p-6 lg:p-8 flex flex-col gap-8 max-w-5xl">
        <!-- Toast Simulasi -->
        <div id="save-toast" hidden class="bg-success-container text-on-success-container border border-success/30 rounded-md px-4 py-3 flex items-center justify-between gap-3">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
            <span class="font-label text-label-md">Perubahan profil berhasil disimpan (simulasi).</span>
          </div>
          <button type="button" onclick="document.getElementById(&#39;save-toast&#39;).hidden = true" class="font-label text-label-sm underline">Tutup</button>
        </div>

        <!-- Ringkasan Identitas -->
        <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
          <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-headline-md shrink-0">NK</div>
            <div class="flex flex-col gap-1">
              <h2 class="font-headline text-headline-sm text-on-surface">Nadia Kusuma</h2>
              <p class="font-body text-body-md text-on-surface-variant">nadia.kusuma@email.com • Member sejak 12 Okt 2026</p>
              <div class="flex flex-wrap gap-2 pt-1">
                <span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Paket Permanen Aktif</span>
                <span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Langganan Bulanan</span>
              </div>
            </div>
          </div>
        </section>

        <!-- Form Informasi Pribadi -->
        <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-6">
          <div class="border-b border-outline-variant pb-4">
            <h2 class="font-headline text-headline-sm text-on-surface">Informasi Pribadi</h2>
            <p class="font-body text-body-sm text-on-surface-variant">Perbarui data diri dan catatan perjalanan refleksi Anda.</p>
          </div>

          <form id="profile-form" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="flex flex-col gap-1.5">
              <label for="nama-lengkap" class="font-label text-label-md text-on-surface">Nama Lengkap</label>
              <input id="nama-lengkap" type="text" value="Nadia Kusuma" class="rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-primary">
            </div>

            <div class="flex flex-col gap-1.5">
              <label for="username" class="font-label text-label-md text-on-surface">Nama Pengguna</label>
              <input id="username" type="text" value="@nadiakusuma" class="rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-primary">
            </div>

            <div class="flex flex-col gap-1.5">
              <label for="email" class="font-label text-label-md text-on-surface">Email Akun (Informasi Akun)</label>
              <input id="email" type="email" value="nadia.kusuma@email.com" readonly class="rounded border border-outline-variant bg-surface-container-low px-3.5 py-2.5 font-body text-body-md text-on-surface-variant cursor-not-allowed">
            </div>

            <div class="flex flex-col gap-1.5">
              <label for="telepon" class="font-label text-label-md text-on-surface">Nomor WhatsApp</label>
              <input id="telepon" type="tel" value="0812-3456-7890" class="rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-primary">
            </div>

            <div class="md:col-span-2 flex flex-col gap-1.5">
              <label for="bio-refleksi" class="font-label text-label-md text-on-surface">Catatan Tujuan Pembelajaran</label>
              <textarea id="bio-refleksi" rows="3" class="rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-primary">Membangun ketenangan batin dan kejernihan dalam pengambilan keputusan hidup sehari-hari.</textarea>
            </div>

            <div class="md:col-span-2 flex justify-end pt-2">
              <button type="submit" class="px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container transition-colors">Simpan Perubahan</button>
            </div>
          </form>
        </section>

        <!-- Form Keamanan Akun -->
        <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-6">
          <div class="border-b border-outline-variant pb-4">
            <h2 class="font-headline text-headline-sm text-on-surface">Keamanan Kata Sandi</h2>
            <p class="font-body text-body-sm text-on-surface-variant">Gunakan kata sandi yang kuat untuk menjaga keamanan akun Anda.</p>
          </div>

          <form id="password-form" class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="flex flex-col gap-1.5">
              <label for="pw-lama" class="font-label text-label-md text-on-surface">Kata Sandi Saat Ini</label>
              <input id="pw-lama" type="password" placeholder="••••••••" class="rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-primary">
            </div>
            <div class="flex flex-col gap-1.5">
              <label for="pw-baru" class="font-label text-label-md text-on-surface">Kata Sandi Baru</label>
              <input id="pw-baru" type="password" placeholder="Minimal 8 karakter" class="rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-primary">
            </div>
            <div class="flex flex-col gap-1.5">
              <label for="pw-konfirmasi" class="font-label text-label-md text-on-surface">Konfirmasi Kata Sandi</label>
              <input id="pw-konfirmasi" type="password" placeholder="Ulangi kata sandi baru" class="rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-primary">
            </div>
            <div class="md:col-span-3 flex justify-end pt-2">
              <button type="submit" class="px-5 py-2.5 rounded border border-outline-variant bg-surface-container-low text-on-surface font-label text-label-md hover:bg-surface-container transition-colors">Perbarui Kata Sandi</button>
            </div>
          </form>
        </section>

        <!-- Riwayat Transaksi Midtrans -->
        <section id="riwayat-transaksi" class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-5">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-outline-variant pb-4">
            <div>
              <h2 class="font-headline text-headline-sm text-on-surface">Riwayat Transaksi</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Catatan pembelian paket permanen dan langganan bulanan melalui Midtrans.</p>
            </div>
            <div class="flex flex-wrap gap-2" role="group" aria-label="Filter Status Transaksi">
              <button type="button" data-filter="all" class="trx-filter px-3 py-1.5 rounded-full bg-primary text-on-primary font-label text-label-sm transition-colors">Semua</button>
              <button type="button" data-filter="berhasil" class="trx-filter px-3 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container font-label text-label-sm transition-colors">Berhasil</button>
              <button type="button" data-filter="pending" class="trx-filter px-3 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container font-label text-label-sm transition-colors">Pending</button>
              <button type="button" data-filter="gagal" class="trx-filter px-3 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container font-label text-label-sm transition-colors">Gagal / Expired</button>
            </div>
          </div>

          <div data-component-id="table-standard" data-component-type="table" data-component-variant="standard" class="w-full overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded-md">
            <table class="w-full text-left border-collapse">
              <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">Order ID Midtrans</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">Nama Kelas</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">Jenis Paket</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">Tanggal</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">Metode</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant text-right">Total</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">Status</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="trx-row hover:bg-surface-container-low/60" data-status="berhasil">
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums">RAIKA-MID-20261201</td>
                  <td class="px-4 py-3.5 font-body text-body-md">Afirmasi Pagi &amp; Ketenangan</td>
                  <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">Berlangganan Bulanan</td>
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums">01 Des 2026</td>
                  <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">Virtual Account BCA</td>
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums text-right">Rp 149.000</td>
                  <td class="px-4 py-3.5"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Berhasil</span></td>
                  <td class="px-4 py-3.5 text-right"><a href="{{ route('pembayaran.berhasil') }}" class="font-label text-label-sm text-primary hover:underline">Detail</a></td>
                </tr>
                <tr class="trx-row hover:bg-surface-container-low/60" data-status="pending">
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums">RAIKA-MID-20261128</td>
                  <td class="px-4 py-3.5 font-body text-body-md">Atlas Pemetaan Kehidupan</td>
                  <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">Paket Permanen</td>
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums">28 Nov 2026</td>
                  <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">Virtual Account Mandiri</td>
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums text-right">Rp 590.000</td>
                  <td class="px-4 py-3.5"><span class="px-2.5 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Pending</span></td>
                  <td class="px-4 py-3.5 text-right"><a href="{{ route('pembayaran.gagal') }}?status=pending" class="font-label text-label-sm text-primary hover:underline">Cek Status</a></td>
                </tr>
                <tr class="trx-row hover:bg-surface-container-low/60" data-status="berhasil">
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums">RAIKA-MID-20261015</td>
                  <td class="px-4 py-3.5 font-body text-body-md">Fondasi Kesadaran Diri</td>
                  <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">Paket Permanen</td>
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums">15 Okt 2026</td>
                  <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">QRIS</td>
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums text-right">Rp 450.000</td>
                  <td class="px-4 py-3.5"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Berhasil</span></td>
                  <td class="px-4 py-3.5 text-right"><a href="{{ route('pembayaran.berhasil') }}" class="font-label text-label-sm text-primary hover:underline">Detail</a></td>
                </tr>
                <tr class="trx-row hover:bg-surface-container-low/60" data-status="gagal">
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums">RAIKA-MID-20260920</td>
                  <td class="px-4 py-3.5 font-body text-body-md">Ketenangan Dalam Tekanan</td>
                  <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">Berlangganan Bulanan</td>
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums">20 Sep 2026</td>
                  <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">GoPay</td>
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums text-right">Rp 149.000</td>
                  <td class="px-4 py-3.5"><span class="px-2.5 py-0.5 rounded-full bg-error-container text-on-error-container font-label text-label-sm">Expired</span></td>
                  <td class="px-4 py-3.5 text-right"><a href="{{ route('pembayaran.gagal') }}?status=expired" class="font-label text-label-sm text-primary hover:underline">Detail</a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </main>
@endsection
