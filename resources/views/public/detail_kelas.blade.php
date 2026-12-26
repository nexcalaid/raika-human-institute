@extends('layouts.app')

@section('title', $course->title . ' — RAIKA Human Institute')

@section('content')
<section class="bg-dark-navy text-on-primary py-12 border-b border-gold/25">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
    <div class="lg:col-span-8 flex flex-col gap-4">
      <div class="flex flex-wrap items-center gap-2">
        <span class="px-3 py-1 rounded-full bg-gold text-dark-navy font-label text-label-sm">
          {{ $course->type === 'permanen' ? 'Paket Permanen' : 'Berlangganan Bulanan' }}
        </span>
        <span class="px-3 py-1 rounded-full bg-deep-navy border border-gold/30 text-warm-gold font-label text-label-sm">
          {{ ucfirst($course->category) }}
        </span>
      </div>
      <h1 class="font-display text-display-md-mobile lg:text-display-md text-off-white">{{ $course->title }}</h1>
      <div class="font-body text-body-md text-on-surface-variant prose max-w-none">{!! $course->description !!}</div>
      <div class="flex flex-wrap items-center gap-6 pt-2 font-body text-body-sm text-cream">
        <span class="flex items-center gap-1.5">
          <span class="material-symbols-outlined text-warm-gold text-title-md" aria-hidden="true">person</span>
          {{ $course->instructor_name }}
        </span>
        <span class="flex items-center gap-1.5 tabular-nums">
          <span class="material-symbols-outlined text-warm-gold text-title-md" aria-hidden="true">schedule</span>
          {{ $course->duration_minutes }} Menit
        </span>
        <span class="flex items-center gap-1.5 tabular-nums">
          <span class="material-symbols-outlined text-warm-gold text-title-md" aria-hidden="true">menu_book</span>
          {{ $course->modules->count() }} Modul
        </span>
      </div>
    </div>

    <div class="lg:col-span-4 bg-surface-container-lowest text-on-surface border border-gold/40 rounded-md p-6 flex flex-col gap-4 shadow-md">
      <div>
        <span class="font-label text-label-sm text-on-surface-variant uppercase">Investasi Pembelajaran</span>
        <div class="flex items-baseline gap-1 mt-1">
          <span class="font-display text-headline-lg text-primary tabular-nums">{{ $course->formatted_price }}</span>
          @if($course->type === 'bulanan')
            <span class="font-body text-body-sm text-on-surface-variant">/ 30 hari</span>
          @endif
        </div>
      </div>

      @auth
        @php
          $userEnrollment = \App\Models\Enrollment::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->first();
        @endphp
        @if($userEnrollment && $course->type === 'permanen')
          <a href="{{ route('belajar', $course->slug) }}" class="w-full text-center px-6 py-3 rounded bg-success text-on-success font-label text-label-lg hover:opacity-90 transition-opacity">
            Lanjutkan Belajar
          </a>
        @elseif($userEnrollment && $course->type === 'bulanan')
          <a href="{{ route('checkout', ['course_id' => $course->id]) }}" class="w-full text-center px-6 py-3 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors">
            Perpanjang Langganan
          </a>
        @else
          <a href="{{ route('checkout', ['course_id' => $course->id]) }}" class="w-full text-center px-6 py-3 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors">
            {{ $course->type === 'permanen' ? 'Beli Kelas Sekarang' : 'Berlangganan Sekarang' }}
          </a>
        @endif
      @else
        <a href="{{ route('login', ['redirect' => 'checkout']) }}" class="w-full text-center px-6 py-3 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors">
          Masuk untuk Membeli Kelas
        </a>
      @endauth

      <ul class="flex flex-col gap-2 font-body text-body-sm text-on-surface-variant pt-2 border-t border-outline-variant">
        <li class="flex items-center gap-2">
          <span class="material-symbols-outlined text-success text-title-md" aria-hidden="true">check_circle</span>
          <span>{{ $course->type === 'permanen' ? 'Akses selamanya tanpa batas waktu' : 'Akses penuh selama 30 hari' }}</span>
        </li>
        <li class="flex items-center gap-2">
          <span class="material-symbols-outlined text-success text-title-md" aria-hidden="true">check_circle</span>
          <span>{{ $course->modules->count() }} modul video, audio &amp; lembar kerja</span>
        </li>
      </ul>
    </div>
  </div>
</section>

<!-- KURIKULUM MODUL -->
<section class="py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-8 flex flex-col gap-5">
      <h2 class="font-headline text-headline-md text-on-surface">Kurikulum &amp; Daftar Modul</h2>
      <div class="flex flex-col gap-3">
        @foreach($course->modules as $index => $module)
          <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-4 flex items-start justify-between gap-4">
            <div class="flex items-start gap-3">
              <span class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md flex items-center justify-center shrink-0 tabular-nums">{{ $index + 1 }}</span>
              <div>
                <h3 class="font-title text-title-md text-on-surface">{{ $module->title }}</h3>
                @if($module->description)
                  <p class="font-body text-body-sm text-on-surface-variant mt-1">{{ $module->description }}</p>
                @endif
              </div>
            </div>
            <div class="flex items-center gap-2 shrink-0 font-label text-label-sm text-on-surface-variant">
              <span class="px-2 py-0.5 rounded bg-surface-container-low uppercase">{{ $module->content_type }}</span>
              <span class="tabular-nums">{{ $module->duration_minutes }} mnt</span>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <aside class="lg:col-span-4 flex flex-col gap-4">
      <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-3">
        <h3 class="font-headline text-headline-sm text-on-surface">Tentang Pengajar</h3>
        <p class="font-title text-title-md text-primary">{{ $course->instructor_name }}</p>
        @if($course->instructor_title)
          <p class="font-label text-label-md text-secondary">{{ $course->instructor_title }}</p>
        @endif
        @if($course->instructor_bio)
          <p class="font-body text-body-sm text-on-surface-variant">{{ $course->instructor_bio }}</p>
        @endif
      </div>
    </aside>
  </div>
</section>
@endsection
