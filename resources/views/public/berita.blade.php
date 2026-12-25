@extends('layouts.app')

@section('title', 'Berita &amp; Artikel — RAIKA Human Institute')

@section('content')
<!-- Banner Berita (I.1) -->
      <section class="bg-surface-container-low border-b border-outline-variant py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
          <div class="flex flex-col gap-2 max-w-2xl">
            <span class="font-label text-label-sm text-secondary uppercase tracking-wider">Publikasi Resmi</span>
            <h1 class="font-display text-display-md-mobile lg:text-display-md text-on-surface">Berita &amp; Artikel RAIKA</h1>
            <p class="font-body text-body-md text-on-surface-variant">Pemikiran, panduan refleksi, dan informasi kegiatan terbaru dari tim RAIKA Human Institute.</p>
          </div>
          <div class="flex flex-wrap gap-3 w-full md:w-auto">
            <input type="search" placeholder="Cari artikel..." class="w-full sm:w-auto px-3.5 py-2 rounded border border-outline-variant bg-surface-container-lowest text-body-md">
            <select aria-label="Filter kategori berita" class="w-full sm:w-auto px-3.5 py-2 rounded border border-outline-variant bg-surface-container-lowest text-body-md">
              <option>Semua Kategori</option>
              <option>Refleksi</option>
              <option>Afirmasi</option>
              <option>Pengumuman</option>
            </select>
          </div>
        </div>
      </section>

      <!-- Berita Unggulan -->
      <section class="py-10 border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden grid grid-cols-1 lg:grid-cols-12 shadow-sm">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAXskFSzu8Aj0aNQsNk--B_fneoCWKckfZjExdiMTSxqulex1ASzAx_x2aUY0-9MFpq4bR6vTzf-1Z1UACqCA2YVodM5Rjqw7cnP6yLF0mrWkRdpjcehi8yxVrU9zE0NrUYGHCko3hRxtt8hin1D7oli1zXFk8xhIU5Iz7xbcdtoMv9cV_8AnM1HgGGiNoVmgAhNRRIAT3PQZLMqbJLl6gkxL21sUb4mrqgD5-Ac0fpsSyAqi894b9KNt4" alt="Berita Unggulan RAIKA" class="lg:col-span-6 w-full h-72 lg:h-full object-cover">
            <div class="lg:col-span-6 p-6 sm:p-8 flex flex-col justify-between gap-4">
              <div class="flex flex-col gap-2.5">
                <span class="w-fit px-3 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Berita Unggulan • Refleksi</span>
                <span class="font-label text-label-md text-on-surface-variant tabular-nums">22 Des 2026</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-md text-on-surface">Refleksi Akhir Tahun: Menata Peta Kehidupan dengan Welas Asih</h2>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">
                  Menjelang pergantian tahun, banyak orang terburu-buru membuat daftar target baru tanpa terlebih dahulu memahami perjalanan batin yang telah dilalui.
                </p>
              </div>
              <div>
                <a href="{{ url('/detail-berita') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">
                  <span>Baca Selengkapnya</span>
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
              </div>
            </div>
          </article>
        </div>
      </section>

      <!-- Daftar Artikel -->
      <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between h-full">
            <div>
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrARhhZAKy3cPcDmIHbr5XL1xMMf31dl4cJCSc-NBlSoEMKqkBi2SwdRQ5R4HBYByJwdAyXXgA6ciRUOSPpV4tfUX_SDNglFBJc-AUoe4Nc3z0kpjZ7r4HEc-63Aq6JZJ59PQlgFi63SLs2AjyYVBX1ftCdaXY4_8GRx2uItokRCY4a_0_yW58cneQF-ZdmApH5wDpSzr_Mlz0RFDjO_729HKeiTR2i1bL2dAf4MmYFm3Ofoy-RC05yZUGc" alt="Artikel Afirmasi" class="w-full h-44 object-cover">
              <div class="p-5 flex flex-col gap-2">
                <span class="font-label text-label-sm text-secondary tabular-nums">18 Des 2026 • Afirmasi</span>
                <h3 class="font-headline text-headline-sm text-on-surface">Mengapa Afirmasi Membutuhkan Kesadaran</h3>
                <p class="font-body text-body-sm text-on-surface-variant text-pretty">Memahami perbedaan antara pengulangan kata dan penghayatan makna dalam diri.</p>
              </div>
            </div>
            <div class="px-5 pb-5">
              <a href="{{ url('/detail-berita') }}" class="font-label text-label-md text-primary hover:text-secondary">Baca Selengkapnya →</a>
            </div>
          </article>

          <article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between h-full">
            <div>
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrCe7321RUAm1AYF62T2_FJ_OhZXWVgJVzn1A-nYT0aRnMJnmtnGiOz2Zt-4rU11DSrT8AYLdbf0rg6_gKRikqiouHlw8bnZx2_6SwmpeZkAiwvvm2YX9D7Ane9Aa4w5JjssfFOHC-74WJ9es_qPtbb2RXSS0ygr3JisI67vboa4uxe__tmK7afdSau14Em6Fy_F0L4yT5skyINwb8_9E7UYHLpUIm_euJ58Omng2kZJFA8JYKQ4uDLF" alt="Artikel Pertumbuhan Diri" class="w-full h-44 object-cover">
              <div class="p-5 flex flex-col gap-2">
                <span class="font-label text-label-sm text-secondary tabular-nums">14 Des 2026 • Refleksi</span>
                <h3 class="font-headline text-headline-sm text-on-surface">Ritme Pertumbuhan Manusia yang Alami</h3>
                <p class="font-body text-body-sm text-on-surface-variant text-pretty">Belajar dari benih yang bertumbuh perlahan tanpa tergesa-gesa.</p>
              </div>
            </div>
            <div class="px-5 pb-5">
              <a href="{{ url('/detail-berita') }}" class="font-label text-label-md text-primary hover:text-secondary">Baca Selengkapnya →</a>
            </div>
          </article>

          <article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between h-full">
            <div>
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrBI_Pz818q8VfzX591sDNeabM09kZyzXwG0UAqY9ouQ8l3TvrCOvJp3QlorT6cIiYO-PbyzZYksy7o5vc_dGSuvGiywJRQUGSEA53em6mATlRl_kwFHt7rnc-O1BidZl12nG8lHkH9HyhzAh_bTbama2eK2JYD_QT23VDPd6_0jKCvKFri9tOEKy_4BbWtBlKqGfS21gW49l3v2W0rCJR19hJLPIfVzg7W_ZGarDZDvJIDMkJkljaz1GFycg7Sf" alt="Artikel Komunitas" class="w-full h-44 object-cover">
              <div class="p-5 flex flex-col gap-2">
                <span class="font-label text-label-sm text-secondary tabular-nums">09 Des 2026 • Pengumuman</span>
                <h3 class="font-headline text-headline-sm text-on-surface">Pembukaan Kelas Bulanan Periode Januari</h3>
                <p class="font-body text-body-sm text-on-surface-variant text-pretty">Rangkaian sesi pendampingan afirmasi baru siap diikuti seluruh member aktif.</p>
              </div>
            </div>
            <div class="px-5 pb-5">
              <a href="{{ url('/detail-berita') }}" class="font-label text-label-md text-primary hover:text-secondary">Baca Selengkapnya →</a>
            </div>
          </article>
        </div>
      </section>
@endsection
