@extends('layouts.admin')

@section('title', 'Komunitas & Berita — Admin RAIKA')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Kelola Komunitas &amp; Berita</h1>
  <button type="button" onclick="document.getElementById('add-article-modal').removeAttribute('hidden')" class="px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-md hover:bg-warm-gold">
    + Tulis Berita
  </button>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 flex flex-col gap-8">
  <!-- Berita -->
  <section id="berita" class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <h2 class="font-headline text-headline-sm text-on-surface border-b border-outline-variant pb-3">Daftar Berita &amp; Artikel</h2>
    <div class="overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="border-b border-outline-variant text-on-surface-variant">
          <tr>
            <th class="py-2 pr-4">Judul</th>
            <th class="py-2 pr-4">Kategori</th>
            <th class="py-2 pr-4">Status</th>
            <th class="py-2">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @foreach($articles as $article)
            <tr>
              <td class="py-2.5 pr-4 font-medium">{{ $article->title }}</td>
              <td class="py-2.5 pr-4">{{ $article->category }}</td>
              <td class="py-2.5 pr-4 uppercase">{{ $article->status }}</td>
              <td class="py-2.5">
                <form method="POST" action="{{ route('admin.artikel.destroy', $article) }}" onsubmit="return confirm('Hapus artikel ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="text-error font-label text-label-sm hover:underline">Hapus</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $articles->links() }}
  </section>

  <!-- Moderasi Komunitas -->
  <section id="komunitas" class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <h2 class="font-headline text-headline-sm text-on-surface border-b border-outline-variant pb-3">Moderasi Postingan Komunitas</h2>
    <div class="overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="border-b border-outline-variant text-on-surface-variant">
          <tr>
            <th class="py-2 pr-4">Judul</th>
            <th class="py-2 pr-4">Penulis</th>
            <th class="py-2 pr-4">Kategori</th>
            <th class="py-2">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @foreach($posts as $post)
            <tr>
              <td class="py-2.5 pr-4 font-medium">{{ $post->title }}</td>
              <td class="py-2.5 pr-4">{{ $post->user->name ?? '-' }}</td>
              <td class="py-2.5 pr-4">{{ $post->category }}</td>
              <td class="py-2.5">
                <form method="POST" action="{{ route('admin.post.destroy', $post) }}" onsubmit="return confirm('Hapus postingan ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="text-error font-label text-label-sm hover:underline">Hapus</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $posts->links() }}
  </section>
</main>

<!-- Modal Tambah Berita -->
<div id="add-article-modal" hidden class="fixed inset-0 z-50 bg-dark-navy/60 flex items-center justify-center p-4">
  <div class="bg-surface-container-lowest border border-outline-variant rounded-md max-w-lg w-full p-6 flex flex-col gap-4 shadow-xl">
    <div class="flex items-center justify-between border-b border-outline-variant pb-3">
      <h2 class="font-headline text-headline-sm text-on-surface">Tulis Berita / Artikel</h2>
      <button type="button" onclick="document.getElementById('add-article-modal').setAttribute('hidden', '')" class="text-on-surface-variant">
        <span class="material-symbols-outlined" aria-hidden="true">close</span>
      </button>
    </div>
    <form method="POST" action="{{ route('admin.artikel.store') }}" class="flex flex-col gap-3">
      @csrf
      <input type="text" name="title" placeholder="Judul Artikel" required class="px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      <div class="grid grid-cols-2 gap-3">
        <select name="category" required class="px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
          <option value="Refleksi">Refleksi</option>
          <option value="Afirmasi">Afirmasi</option>
          <option value="Pengumuman">Pengumuman</option>
          <option value="Kegiatan">Kegiatan</option>
        </select>
        <select name="status" required class="px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
          <option value="published">Published</option>
          <option value="draft">Draft</option>
        </select>
      </div>
      <textarea name="excerpt" rows="2" placeholder="Ringkasan singkat" required class="px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md"></textarea>
      <textarea name="body" rows="5" placeholder="Isi artikel lengkap" required class="px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md"></textarea>
      <div class="flex justify-end gap-3 pt-2">
        <button type="button" onclick="document.getElementById('add-article-modal').setAttribute('hidden', '')" class="px-4 py-2 rounded border border-outline-variant font-label text-label-md">Batal</button>
        <button type="submit" class="px-5 py-2 rounded bg-primary text-on-primary font-label text-label-md">Simpan Artikel</button>
      </div>
    </form>
  </div>
</div>
@endsection
