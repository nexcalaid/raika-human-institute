@extends('layouts.member')

@section('title', 'Pesan & Notifikasi — RAIKA Human Institute')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Pesan &amp; Notifikasi</h1>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 max-w-6xl">
  <!-- Pesan kepada Admin -->
  <section class="lg:col-span-7 bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <h2 class="font-headline text-headline-sm text-on-surface border-b border-outline-variant pb-3">Percakapan dengan Admin</h2>

    <div class="flex flex-col gap-3 max-h-96 overflow-y-auto pr-1">
      @forelse($messages as $msg)
        @php $isMine = $msg->sender_id === $user->id; @endphp
        <div class="flex flex-col {{ $isMine ? 'items-end' : 'items-start' }}">
          <div class="max-w-[85%] rounded-md px-4 py-2.5 {{ $isMine ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface border border-outline-variant' }}">
            <p class="font-body text-body-md">{{ $msg->body }}</p>
          </div>
          <span class="font-body text-body-sm text-on-surface-variant mt-1">{{ $msg->created_at->format('d M, H:i') }}</span>
        </div>
      @empty
        <p class="font-body text-body-sm text-on-surface-variant">Belum ada percakapan. Kirim pesan pertama Anda kepada Admin.</p>
      @endforelse
    </div>

    <form method="POST" action="{{ route('pesan.member.send') }}" class="border-t border-outline-variant pt-4 flex flex-col gap-3">
      @csrf
      @if($admin)
        <input type="hidden" name="receiver_id" value="{{ $admin->id }}">
      @endif
      <textarea name="body" rows="3" required placeholder="Tulis pesan untuk Admin RAIKA..." class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md focus:border-gold focus:outline-none"></textarea>
      <div class="flex justify-end">
        <button type="submit" class="px-5 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Kirim Pesan</button>
      </div>
    </form>
  </section>

  <!-- Notifikasi -->
  <section id="notifikasi" class="lg:col-span-5 bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4 h-fit">
    <div class="flex items-center justify-between border-b border-outline-variant pb-3">
      <h2 class="font-headline text-headline-sm text-on-surface">Notifikasi</h2>
      <form method="POST" action="{{ route('notifikasi.read') }}">
        @csrf
        <button type="submit" class="font-label text-label-sm text-secondary hover:underline">Tandai Semua Dibaca</button>
      </form>
    </div>

    <div class="flex flex-col gap-3">
      @forelse($notifications as $notif)
        <div class="p-3.5 rounded border {{ $notif->is_read ? 'border-outline-variant bg-surface' : 'border-gold bg-secondary-container/30' }} flex flex-col gap-1">
          <div class="flex items-center justify-between gap-2">
            <span class="font-title text-title-md text-on-surface">{{ $notif->title }}</span>
            <span class="font-body text-body-sm text-on-surface-variant">{{ $notif->created_at->diffForHumans() }}</span>
          </div>
          <p class="font-body text-body-sm text-on-surface-variant">{{ $notif->body }}</p>
        </div>
      @empty
        <p class="font-body text-body-sm text-on-surface-variant">Tidak ada notifikasi.</p>
      @endforelse
    </div>
  </section>
</main>
@endsection
