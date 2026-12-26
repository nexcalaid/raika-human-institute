@extends('layouts.member')

@section('title', 'Pesan kepada Admin — RAIKA Human Institute')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Pesan kepada Admin</h1>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 max-w-5xl w-full">
  <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4 shadow-sm">
    <h2 class="font-headline text-headline-sm text-on-surface border-b border-outline-variant pb-3">Percakapan dengan Admin</h2>

    <div class="flex flex-col gap-3 min-h-[340px] max-h-[480px] overflow-y-auto pr-1">
      @forelse($messages as $msg)
        @php $isMine = $msg->sender_id === $user->id; @endphp
        <div class="flex flex-col {{ $isMine ? 'items-end' : 'items-start' }}">
          <div class="max-w-[80%] rounded-lg px-4 py-2.5 {{ $isMine ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface border border-outline-variant' }}">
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
        <button type="submit" class="px-6 py-2.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Kirim Pesan</button>
      </div>
    </form>
  </section>
</main>
@endsection
