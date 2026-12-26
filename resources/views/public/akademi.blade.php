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
    <form method="GET" action="{{ route('akademi') }}" class="bg-surface-container-lowest border border-outline-variant rounded-md p-4 grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
      <div class="md:col-span-4 relative flex items-center">
        <span class="material-symbols-outlined text-on-surface-variant text-title-md absolute left-3 pointer-events-none" aria-hidden="true">search</span>
        <input name="q" value="{{ request('q') }}" type="search" placeholder="Cari kelas afirmasi..." class="w-full pl-9 pr-3 py-2 rounded border border-outline-variant bg-surface text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
      </div>
      <div class="md:col-span-3">
        <select name="type" onchange="this.form.submit()" aria-label="Filter Jenis Paket" class="w-full px-3 py-2 rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
          <option value="">Semua Jenis Paket</option>
          <option value="permanen" @selected(request('type') === 'permanen')>Paket Permanen</option>
          <option value="bulanan" @selected(request('type') === 'bulanan')>Berlangganan Bulanan</option>
        </select>
      </div>
      <div class="md:col-span-3">
        <select name="category" onchange="this.form.submit()" aria-label="Filter Kategori Kelas" class="w-full px-3 py-2 rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
          <option value="">Semua Kategori</option>
          <option value="kesadaran" @selected(request('category') === 'kesadaran')>Kesadaran Diri</option>
          <option value="afirmasi" @selected(request('category') === 'afirmasi')>Afirmasi Harian</option>
          <option value="relasi" @selected(request('category') === 'relasi')>Relasi &amp; Kontribusi</option>
        </select>
      </div>
      <div class="md:col-span-2">
        <select name="sort" onchange="this.form.submit()" aria-label="Urutkan Kelas" class="w-full px-3 py-2 rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
          <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
          <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga Terendah</option>
          <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga Tertinggi</option>
        </select>
      </div>
    </form>
  </div>
</section>

<!-- DAFTAR KELAS -->
<section class="py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
      <div>
        <span class="font-label text-label-sm text-secondary uppercase tracking-wider">Katalog Pembelajaran</span>
        <h2 class="font-headline text-headline-md text-on-surface mt-1">Kelas Tersedia</h2>
      </div>
      <span class="font-label text-label-md text-on-surface-variant tabular-nums">{{ $courses->total() }} Kelas Ditemukan</span>
    </div>

    @if($courses->isEmpty())
      <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-10 text-center flex flex-col items-center gap-3">
        <span class="material-symbols-outlined text-display-md text-on-surface-variant" aria-hidden="true">search_off</span>
        <p class="font-body text-body-md text-on-surface-variant">Tidak ada kelas yang sesuai dengan filter Anda.</p>
        <a href="{{ route('akademi') }}" class="px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md">Reset Filter</a>
      </div>
    @else
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($courses as $course)
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between shadow-sm hover:border-gold transition-colors">
            <div>
              <div class="h-44 bg-deep-navy relative flex items-center justify-center overflow-hidden">
                @if($course->thumbnail)
                  <img src="{{ str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                @else
                  <span class="material-symbols-outlined text-display-lg text-warm-gold/40" aria-hidden="true">auto_stories</span>
                @endif
                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full {{ $course->type === 'permanen' ? 'bg-secondary-container text-on-secondary-container' : 'bg-gold text-dark-navy' }} font-label text-label-sm">
                  {{ $course->type === 'permanen' ? 'Paket Permanen' : 'Berlangganan Bulanan' }}
                </span>
              </div>
              <div class="p-5 flex flex-col gap-2.5">
                <span class="font-label text-label-sm text-secondary uppercase tracking-wider">{{ ucfirst($course->category) }}</span>
                <h3 class="font-headline text-title-lg text-on-surface">{{ $course->title }}</h3>
                <p class="font-body text-body-sm text-on-surface-variant line-clamp-2">{{ $course->description }}</p>
                <p class="font-body text-body-sm text-on-surface-variant pt-1">
                  Pengajar: <strong class="text-on-surface">{{ $course->instructor_name }}</strong>
                </p>
              </div>
            </div>
            <div class="px-5 py-4 border-t border-outline-variant bg-surface-container-low/50 flex items-center justify-between gap-3">
              <div>
                <span class="font-title text-title-md text-primary tabular-nums">{{ $course->formatted_price }}</span>
                @if($course->type === 'bulanan')
                  <span class="font-body text-body-sm text-on-surface-variant">/bulan</span>
                @endif
              </div>
              <a href="{{ route('detail.kelas', $course->slug) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container transition-colors">
                <span>Lihat Detail</span>
                <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_forward</span>
              </a>
            </div>
          </article>
        @endforeach
      </div>

      <div class="pt-4">
        {{ $courses->links() }}
      </div>
    @endif
  </div>
</section>
@endsection
