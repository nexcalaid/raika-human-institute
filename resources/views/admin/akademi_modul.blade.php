@extends('layouts.admin')

@section('title', 'Kelola Modul: ' . $course->title . ' — Admin RAIKA')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <div class="flex items-center gap-3">
    <a href="{{ $course->type === 'bulanan' ? route('admin.akademi.bulanan') : route('admin.akademi.permanen') }}" class="text-on-surface-variant hover:text-primary">←</a>
    <h1 class="font-headline text-headline-sm text-on-surface truncate">Modul: {{ $course->title }}</h1>
  </div>
  <a href="{{ route('admin.akademi.modul.create', $course) }}" class="px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-md hover:bg-warm-gold">
    + Tambah Modul
  </a>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 flex flex-col gap-6">
  <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6">
    <div class="overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="border-b border-outline-variant text-on-surface-variant">
          <tr>
            <th class="py-2 pr-4">Urutan</th>
            <th class="py-2 pr-4">Judul Modul</th>
            <th class="py-2 pr-4">Tipe</th>
            <th class="py-2 pr-4">Durasi</th>
            <th class="py-2">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @forelse($modules as $module)
            <tr>
              <td class="py-2.5 pr-4 tabular-nums">{{ $module->order_index }}</td>
              <td class="py-2.5 pr-4 font-medium">{{ $module->title }}</td>
              <td class="py-2.5 pr-4 uppercase">{{ $module->content_type }}</td>
              <td class="py-2.5 pr-4 tabular-nums">{{ $module->duration_minutes }} mnt</td>
              <td class="py-2.5 flex items-center gap-3">
                <a href="{{ route('admin.akademi.modul.edit', [$course, $module]) }}" class="text-secondary font-label text-label-sm hover:underline">Edit</a>
                <form method="POST" action="{{ route('admin.akademi.modul.destroy', [$course, $module]) }}" onsubmit="return confirm('Hapus modul ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="text-error font-label text-label-sm hover:underline">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="py-4 text-center text-on-surface-variant">Belum ada modul untuk kelas ini.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</main>
@endsection
