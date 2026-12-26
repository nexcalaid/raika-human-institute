@extends('layouts.member')

@section('title', 'Langganan Saya — RAIKA Human Institute')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Langganan Saya</h1>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 flex flex-col gap-8 max-w-6xl">
  <section class="flex flex-col gap-4">
    <h2 class="font-headline text-headline-sm text-on-surface">Paket Berlangganan Bulanan</h2>
    @if($subscriptions->isEmpty())
      <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-8 text-center">
        <p class="font-body text-body-md text-on-surface-variant">Anda belum memiliki paket berlangganan bulanan. <a href="{{ route('akademi', ['type' => 'bulanan']) }}" class="text-primary font-label underline">Lihat Paket Bulanan</a></p>
      </div>
    @else
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($subscriptions as $sub)
          @php
            $daysLeft = $sub->expires_at ? max(0, (int) now()->diffInDays($sub->expires_at, false)) : 0;
            $isActive = $sub->status === 'active' && $daysLeft > 0;
          @endphp
          <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-4 shadow-sm">
            <div class="flex flex-col gap-2">
              <div class="flex items-center justify-between">
                <span class="px-2.5 py-0.5 rounded-full {{ $isActive ? 'bg-success-container text-on-success-container' : 'bg-error-container text-on-error-container' }} font-label text-label-sm">
                  {{ $isActive ? 'Aktif' : 'Expired' }}
                </span>
                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">
                  Berakhir: {{ $sub->expires_at?->format('d M Y') ?? '-' }} ({{ $daysLeft }} hari)
                </span>
              </div>
              <h3 class="font-headline text-title-lg text-on-surface">{{ $sub->course->title }}</h3>
            </div>
            <div class="flex items-center gap-3">
              @if($isActive)
                <a href="{{ route('belajar', $sub->course->slug) }}" class="flex-1 text-center px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md">Lanjutkan Belajar</a>
              @endif
              <a href="{{ route('checkout', ['course_id' => $sub->course_id]) }}" class="flex-1 text-center px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-md hover:bg-warm-gold">Perpanjang Langganan</a>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </section>

  <!-- Riwayat Transaksi Langganan -->
  <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <h2 class="font-headline text-headline-sm text-on-surface border-b border-outline-variant pb-3">Riwayat Transaksi Langganan</h2>
    <div class="overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="border-b border-outline-variant text-on-surface-variant">
          <tr>
            <th class="py-2 pr-4">Order ID</th>
            <th class="py-2 pr-4">Kelas</th>
            <th class="py-2 pr-4">Nominal</th>
            <th class="py-2">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @forelse($transactions as $tx)
            <tr>
              <td class="py-2.5 pr-4 tabular-nums">{{ $tx->order_id }}</td>
              <td class="py-2.5 pr-4">{{ $tx->course->title ?? '-' }}</td>
              <td class="py-2.5 pr-4 tabular-nums">Rp {{ number_format($tx->net_amount, 0, ',', '.') }}</td>
              <td class="py-2.5 uppercase font-label text-label-sm">{{ $tx->status }}</td>
            </tr>
          @empty
            <tr><td colspan="4" class="py-4 text-center text-on-surface-variant">Belum ada transaksi langganan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</main>
@endsection
