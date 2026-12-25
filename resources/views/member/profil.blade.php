@extends('layouts.member')

@section('title', 'Profil Saya — RAIKA Human Institute')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Profil Saya</h1>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 flex flex-col gap-8 max-w-5xl">
  <!-- Update Profil -->
  <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-5">
    <h2 class="font-headline text-headline-sm text-on-surface border-b border-outline-variant pb-3">Informasi Pribadi</h2>
    <form method="POST" action="{{ route('profil.member.update') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @csrf
      @method('PUT')
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      </div>
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Username</label>
        <input type="text" name="username" value="{{ old('username', $user->username) }}" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      </div>
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      </div>
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">No. Telepon</label>
        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      </div>
      <div class="md:col-span-2">
        <label class="block font-label text-label-md text-on-surface mb-1">Bio Singkat</label>
        <textarea name="bio" rows="3" class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">{{ old('bio', $user->bio) }}</textarea>
      </div>
      <div class="md:col-span-2">
        <label class="block font-label text-label-md text-on-surface mb-1">Foto Profil (Opsional)</label>
        <input type="file" name="avatar" accept="image/*" class="w-full text-body-sm text-on-surface-variant">
      </div>
      <div class="md:col-span-2 flex justify-end">
        <button type="submit" class="px-6 py-2.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Simpan Perubahan</button>
      </div>
    </form>
  </section>

  <!-- Ubah Password -->
  <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-5">
    <h2 class="font-headline text-headline-sm text-on-surface border-b border-outline-variant pb-3">Ubah Kata Sandi</h2>
    <form method="POST" action="{{ route('profil.member.password') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
      @csrf
      @method('PUT')
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Kata Sandi Saat Ini</label>
        <input type="password" name="current_password" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      </div>
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Kata Sandi Baru</label>
        <input type="password" name="password" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      </div>
      <div>
        <label class="block font-label text-label-md text-on-surface mb-1">Konfirmasi Kata Sandi</label>
        <input type="password" name="password_confirmation" required class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md">
      </div>
      <div class="md:col-span-3 flex justify-end">
        <button type="submit" class="px-6 py-2.5 rounded bg-gold text-dark-navy font-label text-label-md hover:bg-warm-gold">Perbarui Kata Sandi</button>
      </div>
    </form>
  </section>

  <!-- Riwayat Transaksi -->
  <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <h2 class="font-headline text-headline-sm text-on-surface border-b border-outline-variant pb-3">Riwayat Transaksi</h2>
    <div class="overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="border-b border-outline-variant text-on-surface-variant">
          <tr>
            <th class="py-2 pr-4">Order ID</th>
            <th class="py-2 pr-4">Kelas</th>
            <th class="py-2 pr-4">Total</th>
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
            <tr>
              <td colspan="4" class="py-4 text-center text-on-surface-variant">Belum ada transaksi.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</main>
@endsection
