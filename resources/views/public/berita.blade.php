@extends('layouts.app')

@section('title', 'Berita & Refleksi — RAIKA Human Institute')

@section('content')
<section class="bg-surface-container-low border-b border-outline-variant py-10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
    <div class="max-w-2xl flex flex-col gap-2">
      <span class="font-label text-label-sm text-secondary uppercase tracking-wider">Jurnal &amp; Berita</span>
      <h1 class="font-display text-display-md-mobile lg:text-display-md text-on-surface">Wawasan &amp; Pengumuman RAIKA</h1>
      <p class="font-body text-body-md text-on-surface-variant">Bacaan reflektif, panduan afirmasi, serta kabar kegiatan terbaru dari RAIKA Human Institute.</p>
    </div>

    <form method="GET" action="{{ route('berita') }}" class="flex flex-col sm:flex-row gap-3">
      <div class="flex-1 relative flex items-center">
        <span class="material-symbols-outlined text-on-surface-variant text-title-md absolute left-3 pointer-events-none" aria-hidden="true">search</span>
        <input name="q" value="{{ request('q') }}" type="search" placeholder="Cari artikel atau berita..." class="w-full pl-9 pr-3 py-2 rounded border border-outline-variant bg-surface-container-lowest text-body-md text-on-surface focus:border-gold focus:ring-2 focus:ring-gold/30 focus:outline-none">
      </div>
      <select name="category" onchange="this.form.submit()" class="px-3 py-2 rounded border border-outline-variant bg-surface-container-lowest text-body-md text-on-surface focus:border-gold focus:outline-none">
        <option value="">Semua Kategori</option>
        @foreach(['Refleksi', 'Afirmasi', 'Pengumuman', 'Kegiatan'] as $cat)
          <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
        @endforeach
      </select>
      <button type="submit" class="px-5 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Cari</button>
    </form>
  </div>
</section>

<section class="py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
    @if($featured && !request('q') && !request('category'))
      <article class="bg-surface-container-lowest border border-gold/40 rounded-md overflow-hidden grid grid-cols-1 md:grid-cols-12 shadow-sm">
        <div class="md:col-span-5">
          @if($featured->thumbnail)
            <img src="{{ str_starts_with($featured->thumbnail, 'http') ? $featured->thumbnail : asset('storage/' . $featured->thumbnail) }}" alt="{{ $featured->title }}" class="w-full h-56 md:h-full object-cover">
          @else
            <div class="w-full h-56 md:h-full bg-deep-navy flex items-center justify-center">
              <span class="material-symbols-outlined text-display-lg text-warm-gold/40" aria-hidden="true">article</span>
            </div>
          @endif
        </div>
        <div class="md:col-span-7 p-6 lg:p-8 flex flex-col justify-between gap-3">
          <div class="flex flex-col gap-3">
            <span class="w-fit px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Pilihan Utama • {{ $featured->category }}</span>
            <h2 class="font-headline text-headline-md text-on-surface">
              <a href="{{ route('detail.berita', $featured->slug) }}" class="hover:text-secondary transition-colors">{{ $featured->title }}</a>
            </h2>
            <p class="font-body text-body-md text-on-surface-variant">{{ $featured->excerpt }}</p>
          </div>
          <div class="flex items-center justify-between pt-2">
            <span class="font-body text-body-sm text-on-surface-variant">{{ $featured->published_at?->format('d M Y') }}</span>
            <a href="{{ route('detail.berita', $featured->slug) }}" class="font-label text-label-md text-primary hover:text-secondary">Baca Selengkapnya →</a>
          </div>
        </div>
      </article>
    @endif

    @if($articles->isEmpty())
      <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-8 text-center">
        <p class="font-body text-body-md text-on-surface-variant">Belum ada artikel yang sesuai dengan pencarian Anda.</p>
      </div>
    @else
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($articles as $article)
          <article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between shadow-sm hover:border-gold transition-colors">
            <div>
              @if($article->thumbnail)
                <img src="{{ str_starts_with($article->thumbnail, 'http') ? $article->thumbnail : asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-48 object-cover">
              @else
                <div class="w-full h-48 bg-deep-navy flex items-center justify-center">
                  <span class="material-symbols-outlined text-display-md text-warm-gold/40" aria-hidden="true">article</span>
                </div>
              @endif
              <div class="p-5 flex flex-col gap-2.5">
                <span class="w-fit px-2.5 py-0.5 rounded-full bg-surface-container-low text-secondary font-label text-label-sm">{{ $article->category }}</span>
                <h3 class="font-headline text-title-lg text-on-surface">
                  <a href="{{ route('detail.berita', $article->slug) }}" class="hover:text-secondary transition-colors">{{ $article->title }}</a>
                </h3>
                <p class="font-body text-body-sm text-on-surface-variant line-clamp-3">{{ $article->excerpt }}</p>
              </div>
            </div>
            <div class="px-5 py-3.5 flex items-center justify-between border-t border-outline-variant font-body text-body-sm text-on-surface-variant">
              <span>{{ $article->published_at?->format('d M Y') }}</span>
              <a href="{{ route('detail.berita', $article->slug) }}" class="font-label text-label-md text-primary hover:text-secondary">Baca →</a>
            </div>
          </article>
        @endforeach
      </div>

      <div class="pt-4">
        {{ $articles->links() }}
      </div>
    @endif
  </div>
</section>
@endsection
