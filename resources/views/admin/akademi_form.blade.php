@extends('layouts.admin')

@section('title', ($course ? 'Edit Kelas' : 'Tambah Kelas') . ' — Admin RAIKA')

@push('head')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
@endpush

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">{{ $course ? 'Edit Kelas: ' . $course->title : 'Tambah Kelas Baru' }}</h1>
  <a href="{{ route('admin.akademi.permanen') }}" class="font-label text-label-md text-on-surface-variant hover:text-primary">← Kembali</a>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 max-w-4xl">
  <form id="course-form" method="POST" action="{{ $course ? route('admin.akademi.update', $course) : route('admin.akademi.store') }}" enctype="multipart/form-data" class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-5">
    @csrf
    @if($course) @method('PUT') @endif

    <div>
      <label class="block font-label text-label-md text-on-surface mb-1">Judul Kelas</label>
      <input type="text" name="title" value="{{ old('title', $course->title ?? '') }}" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Tipe Paket</label>
        <select name="type" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
          <option value="permanen" @selected(old('type', $course->type ?? $defaultType ?? 'permanen') === 'permanen')>Paket Permanen</option>
          <option value="bulanan" @selected(old('type', $course->type ?? $defaultType ?? 'permanen') === 'bulanan')>Berlangganan Bulanan</option>
        </select>
      </div>
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Kategori</label>
        <select name="category" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
          <option value="kesadaran" @selected(old('category', $course->category ?? '') === 'kesadaran')>Kesadaran</option>
          <option value="afirmasi" @selected(old('category', $course->category ?? '') === 'afirmasi')>Afirmasi</option>
          <option value="relasi" @selected(old('category', $course->category ?? '') === 'relasi')>Relasi</option>
        </select>
      </div>
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Harga (Rp)</label>
        <input type="number" name="price" value="{{ old('price', $course->price ?? 0) }}" min="0" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Nama Pengajar</label>
        <input type="text" name="instructor_name" value="{{ old('instructor_name', $course->instructor_name ?? '') }}" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      </div>
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Gelar / Jabatan Pengajar</label>
        <input type="text" name="instructor_title" value="{{ old('instructor_title', $course->instructor_title ?? '') }}" class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      </div>
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Durasi Total (Menit)</label>
        <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $course->duration_minutes ?? 0) }}" min="0" class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      </div>
    </div>

    <div>
      <label class="block font-label text-label-md text-on-surface mb-1">Bio Singkat Pengajar</label>
      <textarea name="instructor_bio" rows="2" class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">{{ old('instructor_bio', $course->instructor_bio ?? '') }}</textarea>
    </div>

    <div>
      <label class="block font-label text-label-md text-on-surface mb-1">Deskripsi Kelas</label>
      <div id="quill-description" class="bg-surface min-h-[180px]">{!! old('description', $course->description ?? '') !!}</div>
      <input type="hidden" name="description" id="description-input">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Thumbnail Kelas</label>
        @if($course && $course->thumbnail)
          <img src="{{ str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="w-36 h-24 object-cover rounded border border-outline-variant mb-2">
        @endif
        <input type="file" name="thumbnail" accept="image/*" class="w-full text-body-sm">
      </div>
      <label class="flex items-center gap-2 pt-5">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->is_active ?? true)) class="rounded text-primary focus:ring-gold">
        <span class="font-label text-label-md text-on-surface">Kelas Aktif (Tampil di Publik)</span>
      </label>
    </div>

    <div class="flex justify-end gap-3 pt-4 border-t border-outline-variant">
      <button type="submit" class="px-6 py-2.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">
        {{ $course ? 'Simpan Perubahan' : 'Simpan Kelas' }}
      </button>
    </div>
  </form>
</main>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
  const quill = new Quill('#quill-description', { theme: 'snow' });
  document.getElementById('course-form').addEventListener('submit', function () {
    document.getElementById('description-input').value = quill.root.innerHTML;
  });
</script>
@endpush
