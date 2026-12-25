@extends('layouts.member')

@section('title', 'Dashboard Member — RAIKA Human Institute')

@section('content')
<!-- Topbar Member -->
      <header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <h1 class="font-headline text-headline-sm text-on-surface">Dashboard Member</h1>
        </div>
        <div class="flex items-center gap-4">
          <a href="{{ url('/pesan-member#notifikasi') }}" aria-label="Notifikasi" class="relative w-9 h-9 rounded-full border border-outline-variant flex items-center justify-center text-on-surface hover:bg-surface-container-low">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">notifications</span>
            <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-gold text-dark-navy font-label text-label-sm flex items-center justify-center tabular-nums">2</span>
          </a>
          <a href="{{ url('/profil-member') }}" class="flex items-center gap-2.5 pl-2 border-l border-outline-variant">
            <div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-title text-title-md">NK</div>
            <div class="hidden sm:flex flex-col">
              <span class="font-label text-label-md text-on-surface">Nadia Kusuma</span>
              <span class="font-body text-body-sm text-on-surface-variant">@nadiakusuma</span>
            </div>
          </a>
        </div>
      </header>

      <main class="p-6 lg:p-8 flex flex-col gap-8 max-w-6xl">

        <!-- Sapaan Member & Aksi Cepat -->
        <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col md:flex-row md:items-center justify-between gap-5">
          <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-headline-sm shrink-0">NK</div>
            <div class="flex flex-col gap-1">
              <h2 class="font-headline text-headline-sm text-on-surface">Selamat datang kembali, Nadia Kusuma</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Terakhir diakses: <strong>Fondasi Kesadaran Diri</strong> • Langganan berakhir dalam <span class="text-warning font-medium tabular-nums">6 hari</span></p>
            </div>
          </div>
          <div class="flex flex-wrap gap-2.5">
            <a href="{{ url('/detail-kelas') }}" class="px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Lanjutkan Belajar</a>
            <a href="#kelas-saya" class="px-4 py-2 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Lihat Kelas Saya</a>
            <a href="#langganan-saya" class="px-4 py-2 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Lihat Langganan Saya</a>
          </div>
        </section>

        <!-- Ringkasan Statistik Member -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface-variant">Total Kelas Dimiliki</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">2 Kelas</span>
          </article>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface-variant">Kelas Permanen</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">1 Kelas</span>
          </article>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface-variant">Langganan Aktif</span>
            <span class="font-headline text-headline-md text-success tabular-nums">1 Program</span>
          </article>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface-variant">Progress Pembelajaran</span>
            <span class="font-headline text-headline-md text-on-surface tabular-nums">64%</span>
          </article>
        </section>

        <!-- KELAS SAYA -->
        <section id="kelas-saya" class="flex flex-col gap-4">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
              <h2 class="font-headline text-headline-md text-on-surface">Kelas Saya</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Menampilkan kelas permanen yang telah dibeli dan kelas berlangganan yang masih aktif.</p>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
            <!-- Kelas Permanen -->
            <article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full">
              <div class="flex flex-col sm:flex-row">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrCb0Bbs8Iwds9yAGIQkEYAbu3kvV4siWljpcZyWMnfkj4_7TPf87RfAJCJ6Ba0LVjbUbUM0Y5cqCcA4RwZWNm7MfXYOtTYGEPZc73-LAdzBa5F-vjIR3H4iaJDr99agXRnHUkbnAGiJpPk6863CIi61BDuRwYwNoqwkXlu3V5GXGVKAhNMU4DDnseACJ42y4WYCcnDitdYkUTjAPLdFCjYv_Waq2shafnYj3frCplUFbz4yk2oKzM_c-g" alt="Fondasi Kesadaran Diri" class="w-full sm:w-40 h-40 sm:h-auto object-cover shrink-0">
                <div class="p-5 flex flex-col gap-2 flex-1">
                  <span class="w-fit px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Paket Permanen • Aktif</span>
                  <h3 class="font-headline text-headline-sm text-on-surface">Fondasi Kesadaran Diri</h3>
                  <p class="font-body text-body-sm text-on-surface-variant tabular-nums">Dibeli: 15 Okt 2026 • Terakhir dibuka: Hari ini</p>
                  <div class="pt-2 flex flex-col gap-1">
                    <div class="flex justify-between font-label text-label-sm text-on-surface tabular-nums">
                      <span>Progress Belajar</span>
                      <span>75% (6/8 Modul)</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
                      <div class="h-full bg-gold rounded-full w-3/4"></div>
                    </div>
                  </div>
                </div>
              </div>
              <footer class="px-5 py-3 bg-surface-container-low border-t border-outline-variant flex justify-end">
                <button type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">
                  <span>Lanjutkan Belajar</span>
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">play_arrow</span>
                </button>
              </footer>
            </article>

            <!-- Kelas Berlangganan -->
            <article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full">
              <div class="flex flex-col sm:flex-row">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrC-jj1Gl6hZxuhWyz7FSuBZXljRvQJi66esB6wxzcoIH849S3I5GtMKagMEXH9OpvoV71_iX7ABCJSsm2Ku8gx65HeT7Ku6HIVNEbZVcvvql48pIQfk2XKO_TSUgxkXKsKw6RzvAtw0p_fneBkpHdMyawEZW_d9e-jgjLpoIilhQFKKP7-elf5KySgX_rddUempHPLtzFknf3AsgpgO5-bHRAdh8rHr19rBiBAfwNBlZhFV2FA8a3MQaQ" alt="Afirmasi Pagi &amp; Ketenangan" class="w-full sm:w-40 h-40 sm:h-auto object-cover shrink-0">
                <div class="p-5 flex flex-col gap-2 flex-1">
                  <span class="w-fit px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Berlangganan Bulanan • Aktif</span>
                  <h3 class="font-headline text-headline-sm text-on-surface">Afirmasi Pagi &amp; Ketenangan</h3>
                  <p class="font-body text-body-sm text-on-surface-variant tabular-nums">Masa aktif: 01 Des – 31 Des 2026</p>
                  <div class="pt-2 flex flex-col gap-1">
                    <div class="flex justify-between font-label text-label-sm text-on-surface tabular-nums">
                      <span>Progress Bulan Ini</span>
                      <span>52% (16/30 Hari)</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
                      <div class="h-full bg-success rounded-full w-1/2"></div>
                    </div>
                  </div>
                </div>
              </div>
              <footer class="px-5 py-3 bg-surface-container-low border-t border-outline-variant flex justify-end">
                <button type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">
                  <span>Lanjutkan Belajar</span>
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">play_arrow</span>
                </button>
              </footer>
            </article>
          </div>
        </section>

        <!-- LANGGANAN SAYA -->
        <section id="langganan-saya" class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <div class="flex items-center gap-2">
              <h2 class="font-headline text-headline-sm text-on-surface">Langganan: Afirmasi Pagi &amp; Ketenangan</h2>
              <span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
              Harga: Rp 149.000/bulan • Mulai: 01 Des 2026 • Berakhir: 31 Des 2026
            </p>
          </div>
          <div class="flex items-center gap-3 shrink-0">
            <button type="button" class="px-4 py-2 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Batalkan</button>
            <button type="button" class="px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-md hover:bg-warm-gold">Perpanjang</button>
          </div>
        </section>

        <!-- RIWAYAT TRANSAKSI -->
        <section id="riwayat-transaksi" class="flex flex-col gap-4">
          <h2 class="font-headline text-headline-md text-on-surface">Riwayat Transaksi</h2>
          <div class="w-full overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded-md">
            <table class="w-full text-left border-collapse">
              <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">No. Transaksi</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">Nama Kelas</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">Jenis Paket</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">Tanggal</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">Metode</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant text-right">Total</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                <tr class="hover:bg-surface-container-low/60">
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums">TRX-20261201-09</td>
                  <td class="px-4 py-3.5 font-body text-body-md">Afirmasi Pagi &amp; Ketenangan</td>
                  <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">Berlangganan Bulanan</td>
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums">01 Des 2026</td>
                  <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">Virtual Account BCA</td>
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums text-right">Rp 149.000</td>
                  <td class="px-4 py-3.5"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Berhasil</span></td>
                </tr>
                <tr class="hover:bg-surface-container-low/60">
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums">TRX-20261015-04</td>
                  <td class="px-4 py-3.5 font-body text-body-md">Fondasi Kesadaran Diri</td>
                  <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">Paket Permanen</td>
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums">15 Okt 2026</td>
                  <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">QRIS</td>
                  <td class="px-4 py-3.5 font-body text-body-md tabular-nums text-right">Rp 450.000</td>
                  <td class="px-4 py-3.5"><span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Berhasil</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

      </main>
@endsection
