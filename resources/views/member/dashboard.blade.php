@extends('layouts.member')

@section('title', 'Dashboard Member — RAIKA Human Institute')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Dashboard Member</h1>
  <div class="flex items-center gap-4">
    <a href="{{ route('member.notifications') }}#notifikasi" aria-label="Notifikasi" class="relative w-9 h-9 rounded-full border border-outline-variant flex items-center justify-center text-on-surface hover:bg-surface-container-low">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">notifications</span>
      @if($notifications->where('is_read', false)->count() > 0)
        <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-gold text-dark-navy font-label text-label-sm flex items-center justify-center tabular-nums">{{ $notifications->where('is_read', false)->count() }}</span>
      @endif
    </a>
    <a href="{{ route('profil.member') }}" class="flex items-center gap-2.5 pl-2 border-l border-outline-variant">
      <div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-title text-title-md">{{ $user->initials }}</div>
      <div class="hidden sm:flex flex-col">
        <span class="font-label text-label-md text-on-surface">{{ $user->name }}</span>
        <span class="font-body text-body-sm text-on-surface-variant">{{ '@' . $user->username }}</span>
      </div>
    </a>
  </div>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 flex flex-col gap-8 max-w-6xl">
  <!-- Sapaan Member -->
  <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col md:flex-row md:items-center justify-between gap-5">
    <div class="flex items-center gap-4">
      <div class="w-14 h-14 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-headline-sm shrink-0">{{ $user->initials }}</div>
      <div class="flex flex-col gap-1">
        <h2 class="font-headline text-headline-sm text-on-surface">Selamat datang kembali, {{ $user->name }}</h2>
        <p class="font-body text-body-sm text-on-surface-variant">
          Anda memiliki <strong>{{ $permanenEnrollments->count() }}</strong> kelas permanen dan <strong>{{ $bulananEnrollments->count() }}</strong> langganan bulanan aktif.
        </p>
      </div>
    </div>
    <a href="{{ route('akademi') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors shrink-0">
      <span>Jelajahi Kelas Baru</span>
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
    </a>
  </section>

  <!-- Kelas Permanen Saya -->
  <section id="kelas-saya" class="flex flex-col gap-4">
    <h2 class="font-headline text-headline-sm text-on-surface">Kelas Permanen Saya</h2>
    @if($permanenEnrollments->isEmpty())
      <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 text-center">
        <p class="font-body text-body-md text-on-surface-variant">Anda belum memiliki kelas permanen. <a href="{{ route('akademi') }}" class="text-primary font-label underline">Lihat Katalog Akademi</a></p>
      </div>
    @else
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($permanenEnrollments as $enrollment)
          <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-4 shadow-sm">
            <div class="flex flex-col gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Permanen</span>
                <span class="font-label text-label-sm text-success">Akses Seumur Hidup</span>
              </div>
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

  <!-- Langganan Bulanan Saya -->
  <section id="langganan-saya" class="flex flex-col gap-4">
    <h2 class="font-headline text-headline-sm text-on-surface">Langganan Bulanan Saya</h2>
    @if($bulananEnrollments->isEmpty())
      <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 text-center">
        <p class="font-body text-body-md text-on-surface-variant">Anda belum memiliki langganan bulanan aktif.</p>
      </div>
    @else
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($bulananEnrollments as $enrollment)
          @php
            $daysLeft = $enrollment->expires_at ? max(0, (int) now()->diffInDays($enrollment->expires_at, false)) : 0;
          @endphp
          <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-4 shadow-sm">
            <div class="flex flex-col gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="px-2.5 py-0.5 rounded-full bg-gold/20 text-secondary font-label text-label-sm">Bulanan</span>
                <span class="font-label text-label-sm {{ $daysLeft <= 7 ? 'text-warning' : 'text-success' }} tabular-nums">
                  {{ $daysLeft > 0 ? "Sisa {$daysLeft} hari" : 'Berakhir' }}
                </span>
              </div>
              <h3 class="font-headline text-title-lg text-on-surface">{{ $enrollment->course->title }}</h3>
              <div class="w-full bg-surface-container rounded-full h-2 mt-1">
                <div class="bg-gold h-2 rounded-full" style="width: {{ $enrollment->progress_percent }}%"></div>
              </div>
              <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Progres: {{ $enrollment->progress_percent }}%</span>
            </div>
            <div class="flex items-center gap-3">
              <a href="{{ route('belajar', $enrollment->course->slug) }}" class="flex-1 text-center px-4 py-2.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container transition-colors">
                Lanjutkan Belajar
              </a>
              <a href="{{ route('checkout', ['course_id' => $enrollment->course_id]) }}" class="px-4 py-2.5 rounded border border-gold text-primary font-label text-label-md hover:bg-secondary-container transition-colors">
                Perpanjang Kelas
              </a>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </section>
</main>
@endsection
