@extends('layouts.admin')

@section('title', 'Data User — Admin RAIKA')

@section('topbar')
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
  <h1 class="font-headline text-headline-sm text-on-surface">Data User</h1>
</header>
@endsection

@section('content')
<main class="p-6 lg:p-8 flex flex-col gap-6">
  <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-outline-variant pb-3">
      <h2 class="font-headline text-headline-sm text-on-surface">Daftar Pengguna</h2>
      <form method="GET" action="{{ route('admin.users') }}" class="flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama/email..." class="px-3 py-1.5 rounded border border-outline-variant bg-surface text-body-sm">
        <select name="role" onchange="this.form.submit()" class="px-3 py-1.5 rounded border border-outline-variant bg-surface text-body-sm">
          <option value="">Semua Role</option>
          <option value="member" @selected(request('role') === 'member')>Member</option>
          <option value="admin" @selected(request('role') === 'admin')>Admin</option>
        </select>
        <button type="submit" class="px-4 py-1.5 rounded bg-primary text-on-primary font-label text-label-sm">Cari</button>
      </form>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="border-b border-outline-variant text-on-surface-variant">
          <tr>
            <th class="py-2 pr-4">Nama</th>
            <th class="py-2 pr-4">Email</th>
            <th class="py-2 pr-4">Role</th>
            <th class="py-2">Kelas Diikuti</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @foreach($users as $u)
            <tr>
              <td class="py-2.5 pr-4 font-medium">{{ $u->name }}</td>
              <td class="py-2.5 pr-4">{{ $u->email }}</td>
              <td class="py-2.5 pr-4 uppercase font-label text-label-sm">{{ $u->role }}</td>
              <td class="py-2.5 tabular-nums">{{ $u->enrollments_count }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $users->links() }}
  </section>
</main>
@endsection
