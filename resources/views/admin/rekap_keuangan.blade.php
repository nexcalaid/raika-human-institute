@extends('layouts.admin')

@section('title', 'Rekap Keuangan — Admin RAIKA')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Rekap Keuangan</h1>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 flex flex-col gap-8">
  <section class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5">
      <span class="font-label text-label-sm text-on-surface-variant uppercase">Total Berhasil</span>
      <p class="font-display text-headline-md text-success tabular-nums mt-1">Rp {{ number_format($totalSuccess, 0, ',', '.') }}</p>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5">
      <span class="font-label text-label-sm text-on-surface-variant uppercase">Menunggu Pembayaran</span>
      <p class="font-display text-headline-md text-warning tabular-nums mt-1">Rp {{ number_format($totalPending, 0, ',', '.') }}</p>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5">
      <span class="font-label text-label-sm text-on-surface-variant uppercase">Total Diskon Voucher</span>
      <p class="font-display text-headline-md text-primary tabular-nums mt-1">Rp {{ number_format($totalDiscount, 0, ',', '.') }}</p>
    </div>
  </section>

  <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <form method="GET" action="{{ route('admin.rekap.keuangan') }}" class="flex flex-wrap gap-3 items-end border-b border-outline-variant pb-4">
      <div>
        <label class="block font-label text-label-sm text-on-surface-variant mb-1">Dari Tanggal</label>
        <input type="date" name="from" value="{{ request('from') }}" class="px-3 py-1.5 rounded border border-outline-variant bg-surface text-body-sm">
      </div>
      <div>
        <label class="block font-label text-label-sm text-on-surface-variant mb-1">Sampai Tanggal</label>
        <input type="date" name="to" value="{{ request('to') }}" class="px-3 py-1.5 rounded border border-outline-variant bg-surface text-body-sm">
      </div>
      <div>
        <label class="block font-label text-label-sm text-on-surface-variant mb-1">Status</label>
        <select name="status" class="px-3 py-1.5 rounded border border-outline-variant bg-surface text-body-sm">
          <option value="">Semua Status</option>
          @foreach(['pending', 'success', 'failed', 'expired', 'cancelled'] as $st)
            <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
          @endforeach
        </select>
      </div>
      <button type="submit" class="px-4 py-1.5 rounded bg-primary text-on-primary font-label text-label-sm">Filter</button>
    </form>

    <div class="overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="border-b border-outline-variant text-on-surface-variant">
          <tr>
            <th class="py-2 pr-4">Order ID</th>
            <th class="py-2 pr-4">Member</th>
            <th class="py-2 pr-4">Kelas</th>
            <th class="py-2 pr-4">Total</th>
            <th class="py-2">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @forelse($transactions as $tx)
            <tr>
              <td class="py-2.5 pr-4 tabular-nums">{{ $tx->order_id }}</td>
              <td class="py-2.5 pr-4">{{ $tx->user->name ?? '-' }}</td>
              <td class="py-2.5 pr-4">{{ $tx->course->title ?? '-' }}</td>
              <td class="py-2.5 pr-4 tabular-nums">Rp {{ number_format($tx->net_amount, 0, ',', '.') }}</td>
              <td class="py-2.5 uppercase font-label text-label-sm">{{ $tx->status }}</td>
            </tr>
          @empty
            <tr><td colspan="5" class="py-4 text-center text-on-surface-variant">Tidak ada transaksi.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $transactions->links() }}
  </section>
</main>
@endsection
