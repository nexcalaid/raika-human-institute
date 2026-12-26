@extends('layouts.member')

@section('title', 'Kelas Saya — RAIKA Human Institute')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Kelas Saya</h1>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 flex flex-col gap-10 max-w-6xl">
  <!-- Kelas yang Sudah Dimiliki -->
  <section class="flex flex-col gap-4">
    <h2 class="font-headline text-headline-sm text-on-surface">Kelas yang Anda Miliki ({{ $enrollments->count() }})</h2>
    @if($enrollments->isEmpty())
      <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-8 text-center">
        <p class="font-body text-body-md text-on-surface-variant">Anda belum memiliki kelas aktif. Jelajahi kelas di bawah ini untuk memulai.</p>
      </div>
    @else
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($enrollments as $enrollment)
          <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-4 shadow-sm">
            <div class="flex flex-col gap-2">
              <span class="w-fit px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm uppercase">{{ $enrollment->access_type }}</span>
              <h3 class="font-headline text-title-lg text-on-surface">{{ $enrollment->course->title }}</h3>
              <div class="w-full bg-surface-container rounded-full h-2 mt-1">
                <div class="bg-gold h-2 rounded-full" style="width: {{ $enrollment->progress_percent }}%"></div>
              </div>
              <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Progres: {{ $enrollment->progress_percent }}%</span>
            </div>
            <a href="{{ route('belajar', $enrollment->course->slug) }}" class="w-full text-center px-4 py-2.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container transition-colors">
              Lanjutkan Belajar
            </a>
          </div>
        @endforeach
      </div>
    @endif
  </section>

  <!-- Jelajahi Kelas Lainnya -->
  <section class="flex flex-col gap-4 border-t border-outline-variant pt-8">
    <h2 class="font-headline text-headline-sm text-on-surface">Jelajahi Kelas Lainnya</h2>
    @if($otherCourses->isEmpty())
      <p class="font-body text-body-md text-on-surface-variant">Selamat! Anda sudah memiliki seluruh kelas yang tersedia.</p>
    @else
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($otherCourses as $course)
          <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-4 shadow-sm">
            <div class="flex flex-col gap-2">
              <span class="w-fit px-2.5 py-0.5 rounded-full bg-surface-container-low text-secondary font-label text-label-sm">{{ $course->type === 'permanen' ? 'Paket Permanen' : 'Bulanan' }}</span>
              <h3 class="font-headline text-title-lg text-on-surface">{{ $course->title }}</h3>
              <p class="font-body text-body-sm text-on-surface-variant">{{ $course->instructor_name }}</p>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-outline-variant">
              <span class="font-title text-title-md text-primary tabular-nums">{{ $course->formatted_price }}</span>
              <a href="{{ route('detail.kelas', $course->slug) }}" class="px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-md hover:bg-warm-gold">Lihat Kelas</a>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </section>
</main>
@endsection
