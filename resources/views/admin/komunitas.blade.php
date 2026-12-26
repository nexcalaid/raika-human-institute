@extends('layouts.admin')

@section('title', 'Moderasi Komunitas — Admin RAIKA')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Moderasi Komunitas</h1>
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
            <th class="py-2 pr-4">Penulis</th>
            <th class="py-2 pr-4">Kategori</th>
            <th class="py-2 pr-4">Status</th>
            <th class="py-2">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @forelse($posts as $post)
            <tr>
              <td class="py-2.5 pr-4 font-medium">{{ $post->title }}</td>
              <td class="py-2.5 pr-4">{{ $post->user->name ?? '-' }}</td>
              <td class="py-2.5 pr-4">{{ $post->category }}</td>
              <td class="py-2.5 pr-4">{{ $post->is_answered ? 'Terjawab' : 'Terbuka' }}</td>
              <td class="py-2.5 flex items-center gap-3">
                <form method="POST" action="{{ route('admin.komunitas.answered', $post) }}">
                  @csrf
                  <button type="submit" class="text-secondary font-label text-label-sm hover:underline">
                    {{ $post->is_answered ? 'Buka Kembali' : 'Tandai Terjawab' }}
                  </button>
                </form>
                <form method="POST" action="{{ route('admin.post.destroy', $post) }}" onsubmit="return confirm('Hapus postingan ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="text-error font-label text-label-sm hover:underline">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="py-4 text-center text-on-surface-variant">Belum ada postingan komunitas.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $posts->links() }}
  </section>
</main>
@endsection
