@extends('layouts.admin')

@section('title', 'Paket Berlangganan — Admin RAIKA')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Paket Berlangganan Bulanan</h1>
  <a href="{{ route('admin.akademi.create', ['type' => 'bulanan']) }}" class="px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-md hover:bg-warm-gold">
    + Tambah Paket Bulanan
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
            <th class="py-2 pr-4">Judul Kelas</th>
            <th class="py-2 pr-4">Kategori</th>
            <th class="py-2 pr-4">Harga/Bulan</th>
            <th class="py-2 pr-4">Modul</th>
            <th class="py-2 pr-4">Status</th>
            <th class="py-2">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @forelse($courses as $course)
            <tr>
              <td class="py-2.5 pr-4 font-medium">{{ $course->title }}</td>
              <td class="py-2.5 pr-4 uppercase">{{ $course->category }}</td>
              <td class="py-2.5 pr-4 tabular-nums">{{ $course->formatted_price }}</td>
              <td class="py-2.5 pr-4 tabular-nums">{{ $course->modules_count }}</td>
              <td class="py-2.5 pr-4">{{ $course->is_active ? 'Aktif' : 'Nonaktif' }}</td>
              <td class="py-2.5">
                <div class="flex items-center gap-1">
                  <a href="{{ route('admin.akademi.modul', $course) }}" title="Kelola Modul" class="p-2 rounded-lg text-primary hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">folder_open</span>
                  </a>
                  <a href="{{ route('admin.akademi.edit', $course) }}" title="Edit" class="p-2 rounded-lg text-secondary hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                  </a>
                  <form method="POST" action="{{ route('admin.akademi.destroy', $course) }}" onsubmit="return confirm('Hapus kelas ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" title="Hapus" class="p-2 rounded-lg text-error hover:bg-error-container/40 transition-colors">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="py-4 text-center text-on-surface-variant">Belum ada paket berlangganan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $courses->links() }}
  </section>
</main>
@endsection
