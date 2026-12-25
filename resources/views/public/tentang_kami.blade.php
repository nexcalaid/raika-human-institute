@extends('layouts.app')

@section('title', 'Tentang Kami — RAIKA Human Institute')

@section('content')
<!-- Profil & Sejarah (Section J) -->
      <section class="bg-surface-container-low border-b border-outline-variant py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          <div class="lg:col-span-7 flex flex-col gap-4">
            <span class="font-label text-label-sm text-secondary uppercase tracking-wider">Profil Lembaga</span>
            <h1 class="font-display text-display-md-mobile lg:text-display-md text-on-surface">RAIKA HUMAN INSTITUTE</h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">
              Didirikan sebagai lembaga pembelajaran kehidupan yang berfokus pada pemahaman diri, afirmasi reflektif, dan pemetaan potensi manusia secara utuh.
            </p>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">
              Berawal dari lingkar diskusi kecil para pendidik dan praktisi kesadaran diri, RAIKA berkembang menjadi platform edukasi terstruktur yang mempertemukan materi akademi dengan komunitas suportif.
            </p>
          </div>
          <div class="lg:col-span-5">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCe7321RUAm1AYF62T2_FJ_OhZXWVgJVzn1A-nYT0aRnMJnmtnGiOz2Zt-4rU11DSrT8AYLdbf0rg6_gKRikqiouHlw8bnZx2_6SwmpeZkAiwvvm2YX9D7Ane9Aa4w5JjssfFOHC-74WJ9es_qPtbb2RXSS0ygr3JisI67vboa4uxe__tmK7afdSau14Em6Fy_F0L4yT5skyINwb8_9E7UYHLpUIm_euJ58Omng2kZJFA8JYKQ4uDLF" alt="Filosofi pertumbuhan alami RAIKA" class="w-full h-72 object-cover rounded-md border border-outline-variant">
          </div>
        </div>
      </section>

      <!-- Visi, Misi, Filosofi, Tujuan (Section J) -->
      <section class="py-14 border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-6">
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-2">
            <h2 class="font-headline text-headline-sm text-on-surface">Visi</h2>
            <p class="font-body text-body-md text-on-surface-variant">Menjadi pusat pembelajaran kehidupan yang melahirkan manusia sadar, tenang, dan bermakna bagi sesama.</p>
          </article>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-2">
            <h2 class="font-headline text-headline-sm text-on-surface">Misi</h2>
            <p class="font-body text-body-md text-on-surface-variant">Menyediakan kelas afirmasi yang membumi, membangun komunitas refleksi yang sehat, dan mendampingi proses bertumbuh setiap anggota.</p>
          </article>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-2">
            <h2 class="font-headline text-headline-sm text-on-surface">Filosofi</h2>
            <p class="font-body text-body-md text-on-surface-variant">Perubahan kehidupan dimulai dari pemahaman jujur terhadap diri sendiri, dipraktikkan melalui langkah kecil setiap hari.</p>
          </article>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-2">
            <h2 class="font-headline text-headline-sm text-on-surface">Nilai-Nilai Utama</h2>
            <p class="font-body text-body-md text-on-surface-variant">Belajar dengan rendah hati, Berbagi dengan tulus, Bertumbuh secara konsisten, dan Berkontribusi dengan nyata.</p>
          </article>
        </div>
      </section>

      <!-- Tim & Kontak -->
      <section class="bg-surface-container-low py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
          <h2 class="font-headline text-headline-md text-on-surface">Tim Pengajar &amp; Kontak Resmi</h2>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-2">
              <h3 class="font-title text-title-md text-on-surface">Dr. Ardiansyah Rahman</h3>
              <p class="font-body text-body-sm text-secondary">Pendiri &amp; Pembimbing Utama</p>
              <p class="font-body text-body-sm text-on-surface-variant">Fokus pada pemetaan kesadaran diri dan filosofi kehidupan.</p>
            </div>
            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-2">
              <h3 class="font-title text-title-md text-on-surface">Larasati Dewi, M.Psi.</h3>
              <p class="font-body text-body-sm text-secondary">Direktur Kurikulum Afirmasi</p>
              <p class="font-body text-body-sm text-on-surface-variant">Merancang modul afirmasi harian dan kesehatan emosi.</p>
            </div>
            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-2">
              <h3 class="font-title text-title-md text-on-surface">Kontak Lembaga</h3>
              <p class="font-body text-body-sm text-on-surface-variant">Email: salam@raikainstitute.id</p>
              <p class="font-body text-body-sm text-on-surface-variant tabular-nums">Telepon: +62 21 5550 1842</p>
              <p class="font-body text-body-sm text-on-surface-variant">Jakarta Selatan, Indonesia</p>
            </div>
          </div>
        </div>
      </section>
@endsection
