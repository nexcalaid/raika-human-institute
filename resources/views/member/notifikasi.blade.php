@extends('layouts.member')

@section('title', 'Notifikasi — RAIKA Human Institute')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Notifikasi</h1>
  <form method="POST" action="{{ route('notifikasi.read') }}">
    @csrf
    <button type="submit" class="px-4 py-2 rounded border border-outline-variant bg-surface-container-low font-label text-label-sm text-on-surface hover:bg-surface-container">
      Tandai Semua Dibaca
    </button>
  </form>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 max-w-4xl w-full flex flex-col gap-4">
  @forelse($notifications as $notif)
    <div class="p-4 rounded-md border {{ $notif->is_read ? 'border-outline-variant bg-surface-container-lowest' : 'border-gold bg-secondary-container/30' }} flex items-start justify-between gap-4">
      <div class="flex flex-col gap-1">
        <div class="flex items-center gap-2">
          @if(!$notif->is_read)
            <span class="w-2 h-2 rounded-full bg-gold shrink-0"></span>
          @endif
          <h2 class="font-title text-title-md text-on-surface">{{ $notif->title }}</h2>
          <span class="font-body text-body-sm text-on-surface-variant">• {{ $notif->created_at->diffForHumans() }}</span>
        </div>
        <p class="font-body text-body-md text-on-surface-variant">{{ $notif->body }}</p>
      </div>
      @if(!$notif->is_read)
        <form method="POST" action="{{ route('notifikasi.read.single', $notif) }}" class="shrink-0">
          @csrf
          <button type="submit" class="px-3 py-1.5 rounded border border-gold text-primary font-label text-label-sm hover:bg-secondary-container">
            Tandai Dibaca
          </button>
        </form>
      @endif
    </div>
  @empty
    <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-8 text-center">
      <p class="font-body text-body-md text-on-surface-variant">Belum ada notifikasi.</p>
    </div>
  @endforelse

  <div class="pt-2">
    {{ $notifications->links() }}
  </div>
</main>
@endsection
