@extends('layouts.admin')

@section('title', 'Kelola Akademi — Admin RAIKA')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Kelola Akademi</h1>
  <button type="button" onclick="document.getElementById('add-course-modal').removeAttribute('hidden')" class="px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-md hover:bg-warm-gold">
    + Tambah Kelas
  </button>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 flex flex-col gap-8">
  <!-- Paket Permanen -->
  <section id="permanen" class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <h2 class="font-headline text-headline-sm text-on-surface border-b border-outline-variant pb-3">Paket Permanen ({{ $permanenCourses->count() }})</h2>
    <div class="overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="border-b border-outline-variant text-on-surface-variant">
          <tr>
            <th class="py-2 pr-4">Judul Kelas</th>
            <th class="py-2 pr-4">Kategori</th>
            <th class="py-2 pr-4">Harga</th>
            <th class="py-2 pr-4">Modul</th>
            <th class="py-2">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @foreach($permanenCourses as $course)
            <tr>
              <td class="py-2.5 pr-4 font-medium">{{ $course->title }}</td>
              <td class="py-2.5 pr-4 uppercase">{{ $course->category }}</td>
              <td class="py-2.5 pr-4 tabular-nums">{{ $course->formatted_price }}</td>
              <td class="py-2.5 pr-4 tabular-nums">{{ $course->modules_count }}</td>
              <td class="py-2.5">
                <form method="POST" action="{{ route('admin.akademi.destroy', $course) }}" onsubmit="return confirm('Hapus kelas ini?')">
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
  </section>

  <!-- Paket Berlangganan -->
  <section id="berlangganan" class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <h2 class="font-headline text-headline-sm text-on-surface border-b border-outline-variant pb-3">Paket Berlangganan Bulanan ({{ $bulananCourses->count() }})</h2>
    <div class="overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="border-b border-outline-variant text-on-surface-variant">
          <tr>
            <th class="py-2 pr-4">Judul Kelas</th>
            <th class="py-2 pr-4">Kategori</th>
            <th class="py-2 pr-4">Harga/Bulan</th>
            <th class="py-2 pr-4">Modul</th>
            <th class="py-2">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @foreach($bulananCourses as $course)
            <tr>
              <td class="py-2.5 pr-4 font-medium">{{ $course->title }}</td>
              <td class="py-2.5 pr-4 uppercase">{{ $course->category }}</td>
              <td class="py-2.5 pr-4 tabular-nums">{{ $course->formatted_price }}</td>
              <td class="py-2.5 pr-4 tabular-nums">{{ $course->modules_count }}</td>
              <td class="py-2.5">
                <form method="POST" action="{{ route('admin.akademi.destroy', $course) }}" onsubmit="return confirm('Hapus kelas ini?')">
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
  </section>
</main>

<!-- Modal Tambah Kelas -->
<div id="add-course-modal" hidden class="fixed inset-0 z-50 bg-dark-navy/60 flex items-center justify-center p-4">
  <div class="bg-surface-container-lowest border border-outline-variant rounded-md max-w-lg w-full p-6 flex flex-col gap-4 shadow-xl">
    <div class="flex items-center justify-between border-b border-outline-variant pb-3">
      <h2 class="font-headline text-headline-sm text-on-surface">Tambah Kelas Baru</h2>
      <button type="button" onclick="document.getElementById('add-course-modal').setAttribute('hidden', '')" class="text-on-surface-variant">
        <span class="material-symbols-outlined" aria-hidden="true">close</span>
      </button>
    </div>
    <form method="POST" action="{{ route('admin.akademi.store') }}" class="flex flex-col gap-3">
      @csrf
      <input type="text" name="title" placeholder="Judul Kelas" required class="px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      <div class="grid grid-cols-2 gap-3">
        <select name="type" required class="px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
          <option value="permanen">Paket Permanen</option>
          <option value="bulanan">Berlangganan Bulanan</option>
        </select>
        <select name="category" required class="px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
          <option value="kesadaran">Kesadaran</option>
          <option value="afirmasi">Afirmasi</option>
          <option value="relasi">Relasi</option>
        </select>
      </div>
      <input type="number" name="price" placeholder="Harga (Rp)" required min="0" class="px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      <input type="text" name="instructor_name" placeholder="Nama Pengajar" required class="px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      <textarea name="description" rows="3" placeholder="Deskripsi Kelas" required class="px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md"></textarea>
      <div class="flex justify-end gap-3 pt-2">
        <button type="button" onclick="document.getElementById('add-course-modal').setAttribute('hidden', '')" class="px-4 py-2 rounded border border-outline-variant font-label text-label-md">Batal</button>
        <button type="submit" class="px-5 py-2 rounded bg-primary text-on-primary font-label text-label-md">Simpan Kelas</button>
      </div>
    </form>
  </div>
</div>
@endsection
