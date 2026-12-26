@extends('layouts.member')

@section('title', $course->title . ' — Ruang Belajar RAIKA')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <div class="flex items-center gap-3">
    <a href="{{ route('dashboard.member') }}" class="text-on-surface-variant hover:text-primary">
      <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
    </a>
    <h1 class="font-headline text-headline-sm text-on-surface truncate">{{ $course->title }}</h1>
  </div>
  <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm tabular-nums">
    Progres: {{ $enrollment->progress_percent }}%
  </span>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 max-w-7xl">
  <!-- Konten Modul Aktif -->
  <section class="lg:col-span-8 flex flex-col gap-5">
    @if($activeModule)
      <div class="bg-dark-navy text-on-primary rounded-md p-6 lg:p-8 flex flex-col gap-4 border border-gold/30">
        <div class="flex items-center justify-between">
          <span class="px-2.5 py-0.5 rounded bg-deep-navy text-warm-gold font-label text-label-sm uppercase">{{ $activeModule->content_type }}</span>
          <span class="font-body text-body-sm text-cream tabular-nums">{{ $activeModule->duration_minutes }} Menit</span>
        </div>
        <h2 class="font-headline text-headline-md text-off-white">{{ $activeModule->title }}</h2>
        @if($activeModule->description)
          <p class="font-body text-body-md text-cream">{{ $activeModule->description }}</p>
        @endif
        @if($activeModule->media_url)
          @php
            $url = $activeModule->media_url;
            $embedUrl = null;
            if ($activeModule->content_type === 'video') {
                if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([A-Za-z0-9_-]+)/', $url, $m)) {
                    $embedUrl = 'https://www.youtube.com/embed/' . $m[1];
                }
            } elseif ($activeModule->content_type === 'pdf') {
                if (preg_match('/drive\.google\.com\/file\/d\/([A-Za-z0-9_-]+)/', $url, $m)) {
                    $embedUrl = 'https://drive.google.com/file/d/' . $m[1] . '/preview';
                } else {
                    $embedUrl = $url;
                }
            } elseif ($activeModule->content_type === 'audio' && preg_match('/drive\.google\.com\/file\/d\/([A-Za-z0-9_-]+)/', $url, $m)) {
                $embedUrl = 'https://drive.google.com/file/d/' . $m[1] . '/preview';
            }
          @endphp

          @if($activeModule->content_type === 'video' && $embedUrl)
            <div class="mt-2 aspect-video w-full rounded overflow-hidden border border-gold/25 bg-black">
              <iframe src="{{ $embedUrl }}" class="w-full h-full" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
            </div>
          @elseif($activeModule->content_type === 'pdf' && $embedUrl)
            <div class="mt-2 w-full h-[520px] rounded overflow-hidden border border-gold/25 bg-white">
              <iframe src="{{ $embedUrl }}" class="w-full h-full"></iframe>
            </div>
          @elseif($activeModule->content_type === 'audio')
            @if($embedUrl)
              <div class="mt-2 w-full h-[160px] rounded-md overflow-hidden border border-gold/25 bg-[#1f1f1f]">
                <iframe src="{{ $embedUrl }}" class="w-full h-full border-0" allow="autoplay"></iframe>
              </div>
              <div class="flex justify-end">
                <a href="{{ $embedUrl }}" target="_blank" rel="noopener" class="font-body text-body-sm text-warm-gold hover:underline">
                  Buka di tab baru jika audio kurang jelas →
                </a>
              </div>
            @else
              <div class="mt-2 p-4 rounded-md bg-deep-navy border border-gold/25">
                <audio controls preload="metadata" class="w-full">
                  <source src="{{ $url }}">
                  Browser Anda tidak mendukung pemutar audio.
                </audio>
              </div>
            @endif
          @else
            <div class="mt-2 p-4 rounded bg-deep-navy border border-gold/20 flex items-center justify-between gap-4">
              <span class="font-body text-body-sm text-cream truncate">{{ $url }}</span>
              <a href="{{ $url }}" target="_blank" rel="noopener" class="px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-sm shrink-0">Buka Materi</a>
            </div>
          @endif
        @endif
      </div>

      <div class="flex items-center justify-between bg-surface-container-lowest border border-outline-variant rounded-md p-4">
        @if(in_array($activeModule->id, $completedModuleIds, true))
          <span class="inline-flex items-center gap-2 text-success font-label text-label-md">
            <span class="material-symbols-outlined" aria-hidden="true">check_circle</span>
            Modul ini sudah Anda selesaikan
          </span>
        @else
          <span class="font-body text-body-sm text-on-surface-variant">Sudah menyelesaikan materi ini?</span>
          <form method="POST" action="{{ route('modul.selesai', $activeModule) }}">
            @csrf
            <button type="submit" class="px-5 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container transition-colors">
              Tandai Modul Selesai
            </button>
          </form>
        @endif
      </div>
    @endif
  </section>

  <!-- Daftar Modul -->
  <aside class="lg:col-span-4 bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-3 h-fit">
    <h3 class="font-headline text-headline-sm text-on-surface border-b border-outline-variant pb-3">Daftar Modul</h3>
    <div class="flex flex-col gap-2">
      @foreach($course->modules as $index => $module)
        @php
          $isDone = in_array($module->id, $completedModuleIds, true);
          $isActive = $activeModule && $activeModule->id === $module->id;
        @endphp
        <a href="{{ route('belajar', ['slug' => $course->slug, 'modul' => $module->id]) }}" class="p-3 rounded border {{ $isActive ? 'border-gold bg-secondary-container/40' : 'border-outline-variant hover:bg-surface-container-low' }} flex items-start justify-between gap-3 transition-colors">
          <div class="flex items-start gap-2.5">
            <span class="material-symbols-outlined text-title-md {{ $isDone ? 'text-success' : 'text-on-surface-variant' }}" aria-hidden="true">
              {{ $isDone ? 'check_circle' : 'play_circle' }}
            </span>
            <div>
              <p class="font-label text-label-md text-on-surface">{{ $index + 1 }}. {{ $module->title }}</p>
              <span class="font-body text-body-sm text-on-surface-variant uppercase">{{ $module->content_type }} • {{ $module->duration_minutes }} mnt</span>
            </div>
          </div>
        </a>
      @endforeach
    </div>
  </aside>
</main>
@endsection