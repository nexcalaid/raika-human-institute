@extends('layouts.admin')

@section('title', 'Data Langganan Bulanan — Admin RAIKA')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Data Langganan Bulanan</h1>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 flex flex-col gap-6">
  <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <div class="overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="border-b border-outline-variant text-on-surface-variant">
          <tr>
            <th class="py-2 pr-4">Member</th>
            <th class="py-2 pr-4">Kelas</th>
            <th class="py-2 pr-4">Status</th>
            <th class="py-2 pr-4">Berakhir</th>
            <th class="py-2">Sisa Hari</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @forelse($subscriptions as $sub)
            @php
              $daysLeft = $sub->expires_at ? max(0, (int) now()->diffInDays($sub->expires_at, false)) : 0;
            @endphp
            <tr>
              <td class="py-2.5 pr-4">{{ $sub->user->name ?? '-' }}</td>
              <td class="py-2.5 pr-4">{{ $sub->course->title ?? '-' }}</td>
              <td class="py-2.5 pr-4 uppercase font-label text-label-sm">{{ $sub->status }}</td>
              <td class="py-2.5 pr-4">{{ $sub->expires_at?->format('d M Y') ?? '-' }}</td>
              <td class="py-2.5 tabular-nums">{{ $daysLeft }} hari</td>
            </tr>
          @empty
            <tr><td colspan="5" class="py-4 text-center text-on-surface-variant">Belum ada data langganan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $subscriptions->links() }}
  </section>
</main>
@endsection
