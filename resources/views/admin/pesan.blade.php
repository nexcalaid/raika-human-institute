@extends('layouts.admin')

@section('title', 'Pesan Anggota — Admin RAIKA')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Pesan Anggota</h1>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 flex-1 flex flex-col">
  <div class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[580px] shadow-sm">
    <!-- Kolom Kiri: Daftar Member -->
    <aside class="lg:col-span-4 border-b lg:border-b-0 lg:border-r border-outline-variant flex flex-col bg-surface-container-low/40">
      <form method="GET" action="{{ route('admin.messages.index') }}" class="p-3 border-b border-outline-variant">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama member..." class="w-full px-3 py-2 rounded border border-outline-variant bg-surface text-body-sm focus:border-gold focus:outline-none">
      </form>
      <div class="flex-1 overflow-y-auto divide-y divide-outline-variant">
        @forelse($contacts as $contact)
          @php $isSelected = $activeMember && $activeMember->id === $contact->id; @endphp
          <a href="{{ route('admin.messages.index', ['member_id' => $contact->id]) }}" class="p-4 flex items-start justify-between gap-3 hover:bg-surface-container-low transition-colors {{ $isSelected ? 'bg-secondary-container/50 border-l-4 border-gold' : '' }}">
            <div class="min-w-0 flex-1">
              <div class="flex items-center justify-between gap-2">
                <p class="font-title text-title-md text-on-surface truncate">{{ $contact->name }}</p>
                <span class="font-body text-body-sm text-on-surface-variant shrink-0">{{ $contact->last_message?->created_at?->format('H:i') }}</span>
              </div>
              <p class="font-body text-body-sm text-on-surface-variant truncate mt-0.5">{{ $contact->last_message?->body ?? 'Belum ada pesan' }}</p>
            </div>
            @if($contact->unread_count > 0)
              <span class="px-2 py-0.5 rounded-full bg-gold text-dark-navy font-label text-label-sm tabular-nums shrink-0">{{ $contact->unread_count }}</span>
            @endif
          </a>
        @empty
          <p class="p-6 text-center font-body text-body-sm text-on-surface-variant">Belum ada percakapan dari member.</p>
        @endforelse
      </div>
    </aside>

    <!-- Kolom Kanan: Ruang Percakapan -->
    <section class="lg:col-span-8 flex flex-col justify-between bg-surface">
      @if($activeMember)
        <div class="px-5 py-3.5 border-b border-outline-variant bg-surface-container-lowest flex items-center gap-3">
          <div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-title text-title-md">{{ $activeMember->initials }}</div>
          <div>
            <h2 class="font-title text-title-md text-on-surface">{{ $activeMember->name }}</h2>
            <p class="font-body text-body-sm text-on-surface-variant">{{ $activeMember->email }}</p>
          </div>
        </div>

        <div class="flex-1 p-5 overflow-y-auto flex flex-col gap-3 max-h-[420px]">
          @foreach($messages as $msg)
            @php $isAdmin = $msg->sender_id === $admin->id; @endphp
            <div class="flex flex-col {{ $isAdmin ? 'items-end' : 'items-start' }}">
              <div class="max-w-[75%] rounded-lg px-4 py-2.5 {{ $isAdmin ? 'bg-dark-navy text-off-white' : 'bg-surface-container-lowest border border-outline-variant text-on-surface' }}">
                <p class="font-body text-body-md">{{ $msg->body }}</p>
              </div>
              <span class="font-body text-body-sm text-on-surface-variant mt-1">{{ $msg->created_at->format('d M, H:i') }}</span>
            </div>
          @endforeach
        </div>

        <form id="admin-chat-form" method="POST" action="{{ route('admin.messages.store') }}" class="p-4 border-t border-outline-variant bg-surface-container-lowest flex items-center gap-3">
          @csrf
          <input type="hidden" name="receiver_id" value="{{ $activeMember->id }}">
          <input id="admin-chat-input" type="text" name="body" required placeholder="Ketik balasan untuk {{ $activeMember->name }}..." class="flex-1 px-4 py-2.5 rounded-full border border-outline-variant bg-surface text-body-md focus:border-gold focus:outline-none">
          <button type="submit" class="px-5 py-2.5 rounded-full bg-gold text-dark-navy font-label text-label-md hover:bg-warm-gold">Kirim</button>
        </form>
      @else
        <div class="flex-1 flex items-center justify-center p-8 text-center">
          <p class="font-body text-body-md text-on-surface-variant">Pilih member di sebelah kiri untuk membuka percakapan.</p>
        </div>
      @endif
    </section>
  </div>
</main>
@endsection
