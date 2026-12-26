@extends('layouts.admin')

@section('title', 'Kelola Berita — Admin RAIKA')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Kelola Berita &amp; Artikel</h1>
  <a href="{{ route('admin.berita.create') }}" class="px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-md hover:bg-warm-gold">
    + Tulis Berita
  </a>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 flex flex-col gap-6">
  <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <div class="overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="border-b border-outline-variant text-on-surface-variant">
          <tr>
            <th class="py-2 pr-4">Judul</th>
            <th class="py-2 pr-4">Kategori</th>
            <th class="py-2 pr-4">Status</th>
            <th class="py-2 pr-4">Unggulan</th>
            <th class="py-2">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @forelse($articles as $article)
            <tr>
              <td class="py-2.5 pr-4 font-medium">{{ $article->title }}</td>
              <td class="py-2.5 pr-4">{{ $article->category }}</td>
              <td class="py-2.5 pr-4 uppercase font-label text-label-sm">{{ $article->status }}</td>
              <td class="py-2.5 pr-4">{{ $article->is_featured ? 'Ya' : 'Tidak' }}</td>
              <td class="py-2.5 flex items-center gap-3">
                <a href="{{ route('admin.berita.edit', $article) }}" class="text-secondary font-label text-label-sm hover:underline">Edit</a>
                <form method="POST" action="{{ route('admin.artikel.destroy', $article) }}" onsubmit="return confirm('Hapus artikel ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="text-error font-label text-label-sm hover:underline">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="py-4 text-center text-on-surface-variant">Belum ada artikel.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $articles->links() }}
  </section>
</main>
@endsection
