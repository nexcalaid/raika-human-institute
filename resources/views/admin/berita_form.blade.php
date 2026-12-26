@extends('layouts.admin')

@section('title', ($article ? 'Edit Berita' : 'Tulis Berita') . ' — Admin RAIKA')

@push('head')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
@endpush

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">{{ $article ? 'Edit Berita' : 'Tulis Berita Baru' }}</h1>
  <a href="{{ route('admin.berita') }}" class="font-label text-label-md text-on-surface-variant hover:text-primary">← Kembali</a>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 max-w-4xl">
  <form id="article-form" method="POST" action="{{ $article ? route('admin.berita.update', $article) : route('admin.artikel.store') }}" enctype="multipart/form-data" class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-5">
    @csrf
    @if($article) @method('PUT') @endif

    <div>
      <label class="block font-label text-label-md text-on-surface mb-1">Judul Berita / Artikel</label>
      <input type="text" name="title" value="{{ old('title', $article->title ?? '') }}" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Kategori</label>
        <select name="category" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
          @foreach(['Refleksi', 'Afirmasi', 'Pengumuman', 'Kegiatan'] as $cat)
            <option value="{{ $cat }}" @selected(old('category', $article->category ?? '') === $cat)>{{ $cat }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Status</label>
        <select name="status" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
          <option value="published" @selected(old('status', $article->status ?? 'published') === 'published')>Published</option>
          <option value="draft" @selected(old('status', $article->status ?? '') === 'draft')>Draft</option>
        </select>
      </div>
    </div>

    <div>
      <label class="block font-label text-label-md text-on-surface mb-1">Ringkasan (Excerpt)</label>
      <textarea name="excerpt" rows="2" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
    </div>

    <div>
      <label class="block font-label text-label-md text-on-surface mb-1">Isi Artikel</label>
      <div id="quill-body" class="bg-surface min-h-[240px]">{!! old('body', $article->body ?? '') !!}</div>
      <input type="hidden" name="body" id="body-input">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Thumbnail Artikel</label>
        @if($article && $article->thumbnail)
          <img src="{{ str_starts_with($article->thumbnail, 'http') ? $article->thumbnail : asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-36 h-24 object-cover rounded border border-outline-variant mb-2">
        @endif
        <input type="file" name="thumbnail" accept="image/*" class="w-full text-body-sm">
      </div>
      <label class="flex items-center gap-2 pt-5">
        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $article->is_featured ?? false)) class="rounded text-primary focus:ring-gold">
        <span class="font-label text-label-md text-on-surface">Jadikan Artikel Pilihan (Featured)</span>
      </label>
    </div>

    <div class="flex justify-end pt-4 border-t border-outline-variant">
      <button type="submit" class="px-6 py-2.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">
        {{ $article ? 'Simpan Perubahan' : 'Terbitkan Artikel' }}
      </button>
    </div>
  </form>
</main>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
  const quill = new Quill('#quill-body', { theme: 'snow' });
  document.getElementById('article-form').addEventListener('submit', function () {
    document.getElementById('body-input').value = quill.root.innerHTML;
  });
</script>
@endpush
