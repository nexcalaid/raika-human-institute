@extends('layouts.app')

@section('title', 'Akademi — RAIKA Human Institute')

@section('content')
<!-- HEADER AKADEMI & FILTER -->
      <section class="bg-surface-container-low border-b border-outline-variant py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
          <div class="max-w-2xl flex flex-col gap-2">
            <span class="font-label text-label-sm text-secondary uppercase tracking-wider">Akademi RAIKA</span>
            <h1 class="font-display text-display-md-mobile lg:text-display-md text-on-surface">Sistem Paket Kelas Afirmasi</h1>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">
              Pilih perjalanan pembelajaran Anda melalui dua sistem paket resmi: Paket Permanen sekali beli atau Paket Berlangganan Bulanan.
            </p>
          </div>

          <!-- Toolbar Filter Akademi -->
          <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-4 grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            <div class="md:col-span-4 relative flex items-center">
              <span class="material-symbols-outlined text-on-surface-variant text-title-md absolute left-3 pointer-events-none" aria-hidden="true">search</span>
              <input id="search-kelas" type="search" placeholder="Cari kelas afirmasi..." class="w-full pl-9 pr-3 py-2 rounded border border-outline-variant bg-surface text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
            </div>
            <div class="md:col-span-3">
              <select id="filter-paket" aria-label="Filter Jenis Paket" class="w-full px-3 py-2 rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
                <option value="all">Semua Jenis Paket (2)</option>
                <option value="permanen">Paket Permanen (5)</option>
                <option value="bulanan">Berlangganan Bulanan (5)</option>
              </select>
            </div>
            <div class="md:col-span-3">
              <select aria-label="Filter Kategori Kelas" class="w-full px-3 py-2 rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
                <option value="all">Semua Kategori</option>
                <option value="kesadaran">Kesadaran Diri</option>
                <option value="afirmasi">Afirmasi Harian</option>
                <option value="relasi">Relasi &amp; Kontribusi</option>
              </select>
            </div>
            <div class="md:col-span-2">
              <select aria-label="Urutkan Kelas" class="w-full px-3 py-2 rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
                <option value="populer">Terpopuler</option>
                <option value="harga-rendah">Harga Terendah</option>
                <option value="harga-tinggi">Harga Tertinggi</option>
              </select>
            </div>
          </div>
        </div>
      </section>

      <!-- 1. PAKET PERMANEN — 5 CARD -->
      <section id="section-permanen" class="py-12 border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
          <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
              <span class="font-label text-label-sm text-secondary uppercase tracking-wider">Pembelian Satu Kali</span>
              <h2 class="font-headline text-headline-md text-on-surface mt-1">Paket Permanen</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Bayar satu kali, akses materi seumur hidup tanpa biaya bulanan.</p>
            </div>
            <span class="font-label text-label-md text-on-surface-variant tabular-nums">5 Kelas Tersedia</span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 items-stretch">
            <!-- Permanen 1 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="fondasi kesadaran diri">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrCb0Bbs8Iwds9yAGIQkEYAbu3kvV4siWljpcZyWMnfkj4_7TPf87RfAJCJ6Ba0LVjbUbUM0Y5cqCcA4RwZWNm7MfXYOtTYGEPZc73-LAdzBa5F-vjIR3H4iaJDr99agXRnHUkbnAGiJpPk6863CIi61BDuRwYwNoqwkXlu3V5GXGVKAhNMU4DDnseACJ42y4WYCcnDitdYkUTjAPLdFCjYv_Waq2shafnYj3frCplUFbz4yk2oKzM_c-g" alt="Fondasi Kesadaran Diri" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <div class="flex flex-wrap items-center gap-1.5">
                    <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Akses Permanen</span>
                    <span class="px-2 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Sudah Dimiliki</span>
                  </div>
                  <h3 class="font-headline text-title-md text-on-surface">Fondasi Kesadaran Diri</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty">Mengenali pola pikir, emosi, dan akar keyakinan diri.</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums">Rp 450.000</span>
                <div class="flex flex-col gap-1.5">
                  <a href="{{ url('/dashboard-member') }}" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail Kelas</a>
                  <button type="button" disabled class="w-full px-3 py-1.5 rounded bg-surface-container text-on-surface-variant font-label text-label-md cursor-not-allowed">Sudah Dimiliki</button>
                </div>
              </footer>
            </article>

            <!-- Permanen 2 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="atlas pemetaan kehidupan">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDtedynbZVFQ5RH-J0ItfxOf-Nu2hXRPGgANLibOgsNhdRmOfbRQflIn6VqD1k9JUzi-xKvt4Q37iddi1Z2I0e2RXOFAAAMbhNuaC346_bo_yy-aLmpuxxWFyOfJBMFGY77JcuJMQtfkbwdQYqpFaTty8D61AvLuyb9i2yAbHsBXwAGPUg8d0tRDl8-nGHgrhUu0VMgoJ9K4vUryzLVYbZNCwKfMObni_tGN37fAcAjMlQNL1gsbktxd04q" alt="Atlas Pemetaan Kehidupan" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Akses Permanen</span>
                  <h3 class="font-headline text-title-md text-on-surface">Atlas Pemetaan Kehidupan</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty">Menyusun arah tujuan hidup dan prioritas jangka panjang.</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums">Rp 590.000</span>
                <div class="flex flex-col gap-1.5">
                  <a href="{{ url('/detail-kelas') }}" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail Kelas</a>
                  <a href="{{ url('/detail-kelas') }}" class="w-full text-center px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Beli Sekarang</a>
                </div>
              </footer>
            </article>

            <!-- Permanen 3 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="seni menerima dan memaafkan">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBnQADSbwRW1v1dzoBpVnOCkl_uCFSnpOi1EqZfHeQdNOC-QbkH9NagqxzC0WU3DjMtBKuQ8FNIKh2RmgxtzUuGRMC9-drTdd7Yj_P5JWLC3VEyBoBjXxVFoqqSq3Mylm0bJyQKHwe5fSou9z31tOl5WGJhAgRiiwfruQBVbIIe12Jz4OQ1QbA13Eowm5Vi_Z13SOjYzfoFHZ8zBbz9aDv8zAX55iBTa5IpIA6t9WiTow__eUvMKDisDY8" alt="Seni Menerima &amp; Memaafkan" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Akses Permanen</span>
                  <h3 class="font-headline text-title-md text-on-surface">Seni Menerima &amp; Memaafkan</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty">Melepaskan beban masa lalu melalui afirmasi penerimaan.</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums">Rp 420.000</span>
                <div class="flex flex-col gap-1.5">
                  <a href="{{ url('/detail-kelas') }}" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail Kelas</a>
                  <a href="{{ url('/detail-kelas') }}" class="w-full text-center px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Beli Sekarang</a>
                </div>
              </footer>
            </article>

            <!-- Permanen 4 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="arsitektur ketenangan batin">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrCYB7z6GHoHs0aavf0NGGq0MoxIxoCEdeb1zide9Ik28HNf-liE926TdsR0uomzx-TOXYMyrko3nSObxXTITe3ip-3mCnMhval-npParu_bGGDr00WEbiaGFbH97hoqp9FUBszgG1Ri1ZzqyZgux6BuK3WJBZa4JgLusjUBPoeIUK9jgtL8AExMc_lrfNgxkhKMAl3i6A29LI2yY6FD6oX9EX3WKdKUMt6-jm6b_I8CmJfkYelJ9ZquYA" alt="Arsitektur Ketenangan Batin" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Akses Permanen</span>
                  <h3 class="font-headline text-title-md text-on-surface">Arsitektur Ketenangan Batin</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty">Membangun ketahanan emosi di tengah tekanan pekerjaan.</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums">Rp 520.000</span>
                <div class="flex flex-col gap-1.5">
                  <a href="{{ url('/detail-kelas') }}" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail Kelas</a>
                  <a href="{{ url('/detail-kelas') }}" class="w-full text-center px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Beli Sekarang</a>
                </div>
              </footer>
            </article>

            <!-- Permanen 5 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="makna kontribusi dan karya">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrC99gvIg5HhXnYeIZjwyJuJpFSRLiPqDXukj2VHtblncUxr4viw8RUU66dpeU-cGPJwy4MCgDi0jpUDeCOv9KBSDdSUK1ecB5Bt25EZAD0IyL6kVMSkNO-tobOcKe6q3SuUOP8Tz5aZ8sp7yRcHDMC4YV58_3SugMjjeEYI0r4N5zm6T8AK7dHaM1HN1svfOI14AXlEwYmlcNN7I5l9NoqRHl24PE9iTXzu-9fsryKwBQemiRdcTNgNzuTt" alt="Makna Kontribusi &amp; Karya" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Akses Permanen</span>
                  <h3 class="font-headline text-title-md text-on-surface">Makna Kontribusi &amp; Karya</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty">Menemukan panggilan hidup dan kontribusi bermakna.</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums">Rp 480.000</span>
                <div class="flex flex-col gap-1.5">
                  <a href="{{ url('/detail-kelas') }}" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail Kelas</a>
                  <a href="{{ url('/detail-kelas') }}" class="w-full text-center px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Beli Sekarang</a>
                </div>
              </footer>
            </article>
          </div>
        </div>
      </section>

      <!-- 2. PAKET BERLANGGANAN BULANAN — 5 CARD -->
      <section id="section-bulanan" class="py-12 bg-surface-container-low border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
          <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
              <span class="font-label text-label-sm text-secondary uppercase tracking-wider">Pendampingan Berkala</span>
              <h2 class="font-headline text-headline-md text-on-surface mt-1">Paket Berlangganan Bulanan</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Akses berlaku selama langganan aktif setiap bulan dengan materi afirmasi terbaru.</p>
            </div>
            <span class="font-label text-label-md text-on-surface-variant tabular-nums">5 Program Bulanan</span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 items-stretch">
            <!-- Bulanan 1 -->
            <article class="kelas-card bg-surface-container-lowest border border-gold rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="afirmasi pagi dan ketenangan">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrCYB7z6GHoHs0aavf0NGGq0MoxIxoCEdeb1zide9Ik28HNf-liE926TdsR0uomzx-TOXYMyrko3nSObxXTITe3ip-3mCnMhval-npParu_bGGDr00WEbiaGFbH97hoqp9FUBszgG1Ri1ZzqyZgux6BuK3WJBZa4JgLusjUBPoeIUK9jgtL8AExMc_lrfNgxkhKMAl3i6A29LI2yY6FD6oX9EX3WKdKUMt6-jm6b_I8CmJfkYelJ9ZquYA" alt="Afirmasi Pagi &amp; Ketenangan" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Berlangganan Bulanan</span>
                  <h3 class="font-headline text-title-md text-on-surface">Afirmasi Pagi &amp; Ketenangan</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty">Audio afirmasi pagi dan jurnal refleksi harian.</p>
                  <p class="font-label text-label-sm text-success tabular-nums">Aktif: 01 Des – 31 Des 2026</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums">Rp 149.000<span class="text-body-sm text-on-surface-variant">/bln</span></span>
                <div class="flex flex-col gap-1.5">
                  <a href="{{ url('/dashboard-member') }}" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail</a>
                  <a href="{{ url('/dashboard-member') }}" class="w-full text-center px-3 py-1.5 rounded bg-gold text-dark-navy font-label text-label-md hover:bg-warm-gold">Kelola Langganan</a>
                </div>
              </footer>
            </article>

            <!-- Bulanan 2 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="ruang refleksi malam">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBoI2DrrAr3RTql1KEYEJXvcCaJ7L8tS_n6Dd1a4xqzLa7TTwRfTYNLYAjdXdbhevWwiA1G3WHrGibjeDEzVqgZq3SvcGfdwUR0IibekzzKYxRbctfYEnDfZjaxzrhY9rMXWM8Gz1AVC2NCcU2hJkPhNB_elk1n4HO-huOCEaoi2SsS2DxJIzLnSBXMyvZnz8BAY7FtcqXdiHCmGQeaCRAwW_KwRmM75thxKJ_XPBSY9WLDEdVwUoR07xA" alt="Ruang Refleksi Malam" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Berlangganan Bulanan</span>
                  <h3 class="font-headline text-title-md text-on-surface">Ruang Refleksi Malam</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty">Ritual penutupan hari untuk tidur nyenyak dan syukur.</p>
                  <p class="font-label text-label-sm text-on-surface-variant tabular-nums">Masa Aktif: 30 Hari / Siklus</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums">Rp 129.000<span class="text-body-sm text-on-surface-variant">/bln</span></span>
                <div class="flex flex-col gap-1.5">
                  <a href="{{ url('/detail-kelas') }}" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail</a>
                  <a href="{{ url('/detail-kelas') }}" class="w-full text-center px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Berlangganan</a>
                </div>
              </footer>
            </article>

            <!-- Bulanan 3 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="lingkar harmoni keluarga">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrADFqdKSLgDLNEBHMxMDjI4Dx3p0PM8q9gJRQaZew32k5H8nCp7zR2-mBlMxpJJFFDIkF0_HfbY3BSlKD9qYZSGFX07HGWfdj68r3G_PkwsaS5iSOmHGmiU_jbjRONHZprdBcpfVZgZfhAfrAz1S53qsmpCEzN_5E86yT18vGda5hTVpgC461Aq1fSfbMVOI-FLi6wANLvhgGG3b8fvhyzNhjS_sGB6ZJ_p6_gPzRXPHY9xGFXlYTNZb4KZrYc0" alt="Lingkar Harmoni Keluarga" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Berlangganan Bulanan</span>
                  <h3 class="font-headline text-title-md text-on-surface">Lingkar Harmoni Keluarga</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty">Komunikasi empatik dan pengasuhan penuh kesadaran.</p>
                  <p class="font-label text-label-sm text-on-surface-variant tabular-nums">Masa Aktif: 30 Hari / Siklus</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums">Rp 179.000<span class="text-body-sm text-on-surface-variant">/bln</span></span>
                <div class="flex flex-col gap-1.5">
                  <a href="{{ url('/detail-kelas') }}" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail</a>
                  <a href="{{ url('/detail-kelas') }}" class="w-full text-center px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Berlangganan</a>
                </div>
              </footer>
            </article>

            <!-- Bulanan 4 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="keseimbangan emosi dan kerja">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrBv6HCX_AYl57X9jZq8aZj1Wx8C-ziejG_JC9rwjESuTtg5yHCOLHCKmRPBXGLzCrz0hIr2GhN4LcDH29oavKugQmJd3PEZ-T7yxKTyltAeQVOAFb-0UIRn_oWW4VonkNSzFgSpe7A9WG73EmXXDggFl4Ua_CYgizarRJd8vDgt-XFMlvViGfF91G6V-w0l36Np-Z9Yeu3IzhAggU2R_8nY_zCCBxGUJI1BUZLk_IFicWjEsIwK5iNn" alt="Keseimbangan Emosi &amp; Kerja" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Berlangganan Bulanan</span>
                  <h3 class="font-headline text-title-md text-on-surface">Keseimbangan Emosi &amp; Kerja</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty">Mengelola stres profesional dengan jeda kesadaran.</p>
                  <p class="font-label text-label-sm text-on-surface-variant tabular-nums">Masa Aktif: 30 Hari / Siklus</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums">Rp 165.000<span class="text-body-sm text-on-surface-variant">/bln</span></span>
                <div class="flex flex-col gap-1.5">
                  <a href="{{ url('/detail-kelas') }}" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail</a>
                  <a href="{{ url('/detail-kelas') }}" class="w-full text-center px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Berlangganan</a>
                </div>
              </footer>
            </article>

            <!-- Bulanan 5 -->
            <article class="kelas-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between h-full" data-title="bimbingan afirmasi mendalam">
              <div>
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAEEeBDEKX3SRKF6StOXN7O7B4lxpc2CEp9uGhp-J6l5VuJXA7a-u6snl3J89b1pTE5GliXGBFR6WBqTID8FcaiHPdSvHcLpAyjCk89JIzMFG_qqnuyaCMNKlSHPb7Uk9eMPl6N8O62VPtc-bn1sJdpiTvQA93ijgkWVTOjAywovfYg4CN7FHWUibJ3YcEEzpRAb7BOyO6JLoKvPvmqJvKBbHQ5WjCgs3Ep2gVmVoH9lWv0kk_wYESSJZ9X5w" alt="Bimbingan Afirmasi Mendalam" class="w-full h-36 object-cover">
                <div class="p-4 flex flex-col gap-2">
                  <span class="w-fit px-2 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Berlangganan Bulanan</span>
                  <h3 class="font-headline text-title-md text-on-surface">Bimbingan Afirmasi Mendalam</h3>
                  <p class="font-body text-body-sm text-on-surface-variant text-pretty">Sesi pendalaman tematik mingguan bersama mentor.</p>
                  <p class="font-label text-label-sm text-on-surface-variant tabular-nums">Masa Aktif: 30 Hari / Siklus</p>
                </div>
              </div>
              <footer class="px-4 pb-4 pt-3 border-t border-outline-variant flex flex-col gap-2.5">
                <span class="font-title text-title-md text-primary tabular-nums">Rp 199.000<span class="text-body-sm text-on-surface-variant">/bln</span></span>
                <div class="flex flex-col gap-1.5">
                  <a href="{{ url('/detail-kelas') }}" class="w-full text-center px-3 py-1.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low">Detail</a>
                  <a href="{{ url('/detail-kelas') }}" class="w-full text-center px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Berlangganan</a>
                </div>
              </footer>
            </article>
          </div>

          <!-- Pagination -->
          <div class="pt-4 flex items-center justify-between border-t border-outline-variant">
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Menampilkan 10 dari 10 kelas resmi RAIKA</span>
            <div class="flex items-center gap-2">
              <button type="button" disabled class="px-3 py-1.5 rounded border border-outline-variant text-on-surface-variant font-label text-label-md opacity-50">Sebelumnya</button>
              <button type="button" class="px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md tabular-nums">1</button>
              <button type="button" disabled class="px-3 py-1.5 rounded border border-outline-variant text-on-surface-variant font-label text-label-md opacity-50">Berikutnya</button>
            </div>
          </div>
        </div>
      </section>
@endsection
