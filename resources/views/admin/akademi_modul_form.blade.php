@extends('layouts.admin')

@section('title', ($module ? 'Edit Modul' : 'Tambah Modul') . ' — Admin RAIKA')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">{{ $module ? 'Edit Modul' : 'Tambah Modul Baru' }}</h1>
  <a href="{{ route('admin.akademi.modul', $course) }}" class="font-label text-label-md text-on-surface-variant hover:text-primary">← Kembali</a>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 max-w-3xl">
  <form method="POST" action="{{ $module ? route('admin.akademi.modul.update', [$course, $module]) : route('admin.akademi.modul.store', $course) }}" class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    @csrf
    @if($module) @method('PUT') @endif

    <div>
      <label class="block font-label text-label-md text-on-surface mb-1">Judul Modul</label>
      <input type="text" name="title" value="{{ old('title', $module->title ?? '') }}" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Tipe Konten</label>
        <select name="content_type" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
          <option value="video" @selected(old('content_type', $module->content_type ?? '') === 'video')>Video (YouTube / URL)</option>
          <option value="audio" @selected(old('content_type', $module->content_type ?? '') === 'audio')>Audio</option>
          <option value="pdf" @selected(old('content_type', $module->content_type ?? '') === 'pdf')>PDF (Google Drive / URL)</option>
        </select>
      </div>
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Durasi (Menit)</label>
        <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $module->duration_minutes ?? 15) }}" min="0" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      </div>
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Urutan</label>
        <input type="number" name="order_index" value="{{ old('order_index', $module->order_index ?? $nextOrder ?? 1) }}" min="1" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      </div>
    </div>

    <div>
      <label class="block font-label text-label-md text-on-surface mb-1">Media URL (YouTube / Google Drive / Audio URL)</label>
      <input type="url" name="media_url" value="{{ old('media_url', $module->media_url ?? '') }}" placeholder="https://www.youtube.com/watch?v=... atau https://drive.google.com/file/d/.../view" class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
    </div>

    <div>
      <label class="block font-label text-label-md text-on-surface mb-1">Deskripsi Modul</label>
      <textarea name="description" rows="3" class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">{{ old('description', $module->description ?? '') }}</textarea>
    </div>

    <div class="flex justify-end pt-3 border-t border-outline-variant">
      <button type="submit" class="px-6 py-2.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">
        {{ $module ? 'Simpan Perubahan' : 'Simpan Modul' }}
      </button>
    </div>
  </form>
</main>
@endsection
