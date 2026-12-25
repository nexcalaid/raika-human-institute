@extends('layouts.app')

@section('title', 'Komunitas — RAIKA Human Institute')

@section('content')
<section class="bg-surface-container-low border-b border-outline-variant py-10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
      <div class="max-w-2xl flex flex-col gap-2">
        <span class="font-label text-label-sm text-secondary uppercase tracking-wider">Ruang Diskusi</span>
        <h1 class="font-display text-display-md-mobile lg:text-display-md text-on-surface">Komunitas RAIKA</h1>
        <p class="font-body text-body-md text-on-surface-variant">Berbagi refleksi, ajukan pertanyaan kelas, dan saling menguatkan dalam perjalanan kesadaran.</p>
      </div>
      @auth
        <button type="button" onclick="document.getElementById('new-post-modal').removeAttribute('hidden')" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors shrink-0">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_comment</span>
          <span>Buat Postingan</span>
        </button>
      @else
        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors shrink-0">
          <span>Masuk untuk Berdiskusi</span>
        </a>
      @endauth
    </div>

    <form method="GET" action="{{ route('komunitas') }}" class="flex flex-col sm:flex-row gap-3">
      <div class="flex-1 relative flex items-center">
        <span class="material-symbols-outlined text-on-surface-variant text-title-md absolute left-3 pointer-events-none" aria-hidden="true">search</span>
        <input name="q" value="{{ request('q') }}" type="search" placeholder="Cari topik diskusi..." class="w-full pl-9 pr-3 py-2 rounded border border-outline-variant bg-surface-container-lowest text-body-md text-on-surface focus:border-gold focus:outline-none">
      </div>
      <select name="category" onchange="this.form.submit()" class="px-3 py-2 rounded border border-outline-variant bg-surface-container-lowest text-body-md text-on-surface focus:border-gold focus:outline-none">
        <option value="">Semua Kategori</option>
        @foreach(['Refleksi Diri', 'Pertanyaan Kelas', 'Pengalaman Nyata', 'Relasi & Keluarga'] as $cat)
          <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
        @endforeach
      </select>
      <button type="submit" class="px-5 py-2 rounded bg-primary text-on-primary font-label text-label-md">Filter</button>
    </form>
  </div>
</section>

<section class="py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-5">
    @forelse($posts as $post)
      <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-3 shadow-sm hover:border-gold transition-colors">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">{{ $post->category }}</span>
            @if($post->is_answered)
              <span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Terjawab</span>
            @endif
          </div>
          <span class="font-body text-body-sm text-on-surface-variant">{{ $post->created_at->diffForHumans() }}</span>
        </div>

        <h2 class="font-headline text-title-lg text-on-surface">
          <a href="{{ route('detail.postingan', $post->id) }}" class="hover:text-secondary transition-colors">{{ $post->title }}</a>
        </h2>
        <p class="font-body text-body-md text-on-surface-variant line-clamp-2">{{ $post->body }}</p>

        <div class="flex items-center justify-between pt-3 border-t border-outline-variant font-body text-body-sm text-on-surface-variant">
          <span>Oleh <strong class="text-on-surface">{{ $post->user->name }}</strong></span>
          <div class="flex items-center gap-4 tabular-nums">
            <span class="flex items-center gap-1">
              <span class="material-symbols-outlined text-title-sm" aria-hidden="true">favorite</span>
              {{ $post->likes_count }}
            </span>
            <span class="flex items-center gap-1">
              <span class="material-symbols-outlined text-title-sm" aria-hidden="true">chat_bubble</span>
              {{ $post->all_comments_count }}
            </span>
            <a href="{{ route('detail.postingan', $post->id) }}" class="font-label text-label-md text-primary hover:text-secondary">Lihat Diskusi →</a>
          </div>
        </div>
      </article>
    @empty
      <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-8 text-center">
        <p class="font-body text-body-md text-on-surface-variant">Belum ada postingan komunitas.</p>
      </div>
    @endforelse

    <div class="pt-4">
      {{ $posts->links() }}
    </div>
  </div>
</section>

@auth
<!-- Modal Buat Postingan -->
<div id="new-post-modal" hidden class="fixed inset-0 z-50 bg-dark-navy/60 flex items-center justify-center p-4">
  <div class="bg-surface-container-lowest border border-outline-variant rounded-md max-w-lg w-full p-6 flex flex-col gap-4 shadow-xl">
    <div class="flex items-center justify-between border-b border-outline-variant pb-3">
      <h2 class="font-headline text-headline-sm text-on-surface">Buat Postingan Komunitas</h2>
      <button type="button" onclick="document.getElementById('new-post-modal').setAttribute('hidden', '')" class="text-on-surface-variant hover:text-on-surface">
        <span class="material-symbols-outlined" aria-hidden="true">close</span>
      </button>
    </div>
    <form method="POST" action="{{ route('komunitas.store') }}" class="flex flex-col gap-4">
      @csrf
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Judul Diskusi</label>
        <input type="text" name="title" required value="{{ old('title') }}" class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      </div>
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Kategori</label>
        <select name="category" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
          @foreach(['Refleksi Diri', 'Pertanyaan Kelas', 'Pengalaman Nyata', 'Relasi & Keluarga'] as $cat)
            <option value="{{ $cat }}">{{ $cat }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Isi Postingan</label>
        <textarea name="body" rows="4" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">{{ old('body') }}</textarea>
      </div>
      <div class="flex justify-end gap-3 pt-2">
        <button type="button" onclick="document.getElementById('new-post-modal').setAttribute('hidden', '')" class="px-4 py-2 rounded border border-outline-variant font-label text-label-md">Batal</button>
        <button type="submit" class="px-5 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Terbitkan</button>
      </div>
    </form>
  </div>
</div>
@endauth
@endsection
