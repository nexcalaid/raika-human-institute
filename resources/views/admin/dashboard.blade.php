@extends('layouts.admin')

@section('title', 'Dashboard Admin — RAIKA Human Institute')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Dashboard Overview</h1>
  <div class="flex items-center gap-2.5">
    <div class="w-9 h-9 rounded-full bg-deep-navy text-warm-gold flex items-center justify-center font-title text-title-md">AD</div>
    <span class="font-label text-label-md text-on-surface hidden sm:inline">{{ auth()->user()->name }}</span>
  </div>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 flex flex-col gap-8">
  <!-- Statistik Utama -->
  <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1">
      <span class="font-label text-label-sm text-on-surface-variant uppercase">Total Member</span>
      <span class="font-display text-headline-lg text-primary tabular-nums">{{ $totalMembers }}</span>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1">
      <span class="font-label text-label-sm text-on-surface-variant uppercase">Enrollment Aktif</span>
      <span class="font-display text-headline-lg text-primary tabular-nums">{{ $activeEnrollments }}</span>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1">
      <span class="font-label text-label-sm text-on-surface-variant uppercase">Total Pendapatan</span>
      <span class="font-display text-headline-lg text-success tabular-nums">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-1">
      <span class="font-label text-label-sm text-on-surface-variant uppercase">Total Kelas</span>
      <span class="font-display text-headline-lg text-primary tabular-nums">{{ $totalCourses }}</span>
    </div>
  </section>

  <!-- Transaksi Terbaru -->
  <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <div class="flex items-center justify-between border-b border-outline-variant pb-3">
      <h2 class="font-headline text-headline-sm text-on-surface">Transaksi Terbaru</h2>
      <a href="{{ route('admin.rekap.keuangan') }}" class="font-label text-label-md text-secondary hover:underline">Lihat Semua →</a>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="border-b border-outline-variant text-on-surface-variant">
          <tr>
            <th class="py-2 pr-4">Order ID</th>
            <th class="py-2 pr-4">Member</th>
            <th class="py-2 pr-4">Kelas</th>
            <th class="py-2 pr-4">Nominal</th>
            <th class="py-2">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @forelse($recentTransactions as $tx)
            <tr>
              <td class="py-2.5 pr-4 tabular-nums">{{ $tx->order_id }}</td>
              <td class="py-2.5 pr-4">{{ $tx->user->name ?? '-' }}</td>
              <td class="py-2.5 pr-4">{{ $tx->course->title ?? '-' }}</td>
              <td class="py-2.5 pr-4 tabular-nums">Rp {{ number_format($tx->net_amount, 0, ',', '.') }}</td>
              <td class="py-2.5 uppercase font-label text-label-sm">{{ $tx->status }}</td>
            </tr>
          @empty
            <tr><td colspan="5" class="py-4 text-center text-on-surface-variant">Belum ada transaksi.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</main>
@endsection
