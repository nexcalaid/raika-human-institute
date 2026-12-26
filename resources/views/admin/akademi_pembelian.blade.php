@extends('layouts.admin')

@section('title', 'Data Pembelian Permanen — Admin RAIKA')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Data Pembelian Paket Permanen</h1>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 flex flex-col gap-6">
  <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <div class="overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="border-b border-outline-variant text-on-surface-variant">
          <tr>
            <th class="py-2 pr-4">Order ID</th>
            <th class="py-2 pr-4">Member</th>
            <th class="py-2 pr-4">Kelas</th>
            <th class="py-2 pr-4">Nominal</th>
            <th class="py-2 pr-4">Status</th>
            <th class="py-2">Tanggal</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @forelse($purchases as $tx)
            <tr>
              <td class="py-2.5 pr-4 tabular-nums">{{ $tx->order_id }}</td>
              <td class="py-2.5 pr-4">{{ $tx->user->name ?? '-' }}</td>
              <td class="py-2.5 pr-4">{{ $tx->course->title ?? '-' }}</td>
              <td class="py-2.5 pr-4 tabular-nums">Rp {{ number_format($tx->net_amount, 0, ',', '.') }}</td>
              <td class="py-2.5 pr-4 uppercase font-label text-label-sm">{{ $tx->status }}</td>
              <td class="py-2.5">{{ $tx->created_at->format('d M Y') }}</td>
            </tr>
          @empty
            <tr><td colspan="6" class="py-4 text-center text-on-surface-variant">Belum ada data pembelian.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $purchases->links() }}
  </section>
</main>
@endsection
