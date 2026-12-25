@extends('layouts.auth')

@section('title', 'Pembayaran Berhasil — RAIKA Human Institute')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 sm:p-6">
    <main class="w-full max-w-lg bg-surface-container-lowest border border-outline-variant rounded-md p-8 shadow-sm flex flex-col items-center text-center gap-5">
      <div class="w-16 h-16 rounded-full bg-success-container text-on-success-container flex items-center justify-center">
        <span class="material-symbols-outlined text-display-md" aria-hidden="true">check_circle</span>
      </div>
      <div class="flex flex-col gap-1.5">
        <span class="px-3 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm w-fit mx-auto">Midtrans • Status: Berhasil</span>
        <h1 class="font-display text-headline-lg text-on-surface">Pembayaran Terkonfirmasi</h1>
        <p class="font-body text-body-md text-on-surface-variant text-pretty">
          Notifikasi pembayaran dari Midtrans telah diverifikasi oleh sistem. Akses kelas Anda kini aktif di portal member.
        </p>
      </div>

      <div class="w-full bg-surface-container-low border border-outline-variant rounded p-4 flex flex-col gap-2 text-left font-body text-body-sm">
        <div class="flex justify-between">
          <span class="text-on-surface-variant">Nomor Transaksi</span>
          <span class="text-on-surface tabular-nums font-medium">RAIKA-MID-20261025</span>
        </div>
        <div class="flex justify-between">
          <span class="text-on-surface-variant">Kelas</span>
          <span class="text-on-surface font-medium">Atlas Pemetaan Kehidupan</span>
        </div>
        <div class="flex justify-between">
          <span class="text-on-surface-variant">Jenis Paket</span>
          <span class="text-on-surface">Paket Permanen</span>
        </div>
        <div class="flex justify-between">
          <span class="text-on-surface-variant">Total Dibayar</span>
          <span class="text-primary font-semibold tabular-nums">Rp 590.000</span>
        </div>
      </div>

      <div class="w-full flex flex-col sm:flex-row gap-3 pt-2">
        <a href="{{ url('/dashboard-member#kelas-saya') }}" class="flex-1 text-center px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-container">
          Lihat Kelas Saya
        </a>
        <a href="{{ url('/dashboard-member#riwayat-transaksi') }}" class="flex-1 text-center px-5 py-2.5 rounded border border-outline-variant text-on-surface font-label text-label-lg hover:bg-surface-container-low">
          Riwayat Transaksi
        </a>
      </div>
    </main>
  </div>
@endsection
