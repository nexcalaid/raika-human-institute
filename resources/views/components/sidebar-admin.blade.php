@php
  $unreadAdminMessages = auth()->check()
    ? \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count()
    : 0;
@endphp
<!-- SIDEBAR ADMIN -->
<aside class="w-full lg:w-64 shrink-0 bg-dark-navy text-on-primary flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-gold/25">
  <div class="p-5 flex flex-col gap-6">
    <a href="{{ route('beranda') }}" class="flex items-center gap-3">
      <svg class="w-8 h-8 text-gold shrink-0" viewBox="0 0 40 40" fill="none" aria-hidden="true">
        <path d="M20 4C17.5 11 16 17 20 26C24 17 22.5 11 20 4Z" fill="currentColor"></path>
        <path d="M20 26C13.5 21 9 14.5 9.5 8.5C14 11.5 17.5 17 20 26Z" fill="currentColor" opacity="0.8"></path>
        <path d="M20 26C26.5 21 31 14.5 30.5 8.5C26 11.5 22.5 17 20 26Z" fill="currentColor" opacity="0.8"></path>
      </svg>
      <div>
        <span class="font-headline text-title-md text-off-white block leading-tight">RAIKA</span>
        <span class="font-label text-label-sm text-warm-gold">Admin Console</span>
      </div>
    </a>

    <nav aria-label="Menu Admin" class="flex flex-col gap-1">
      <a href="{{ route('dashboard.admin') }}" @if(request()->routeIs('dashboard.admin')) aria-current="page" @endif class="flex items-center gap-3 px-3 py-2.5 rounded {{ request()->routeIs('dashboard.admin') ? 'bg-deep-navy text-warm-gold border-l-2 border-gold' : 'text-cream hover:bg-deep-navy/70' }} font-label text-label-lg transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
        <span>Dashboard</span>
      </a>
      <a href="{{ route('admin.rekap.keuangan') }}" @if(request()->routeIs('admin.rekap.keuangan')) aria-current="page" @endif class="flex items-center gap-3 px-3 py-2.5 rounded {{ request()->routeIs('admin.rekap.keuangan') ? 'bg-deep-navy text-warm-gold border-l-2 border-gold' : 'text-cream hover:bg-deep-navy/70' }} font-label text-label-lg transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">account_balance</span>
        <span>Rekap Keuangan</span>
      </a>

      <!-- Akademi + 4 Submenu Resmi -->
      <div class="flex flex-col gap-1">
        <a href="{{ route('admin.akademi.permanen') }}" class="flex items-center gap-3 px-3 py-2.5 rounded {{ request()->routeIs('admin.akademi*') ? 'bg-deep-navy text-warm-gold border-l-2 border-gold' : 'text-cream hover:bg-deep-navy/70' }} font-label text-label-lg">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
          <span>Akademi</span>
        </a>
        <div class="pl-9 flex flex-col gap-1 border-l border-gold/25 ml-5">
          <a href="{{ route('admin.akademi.permanen') }}" class="py-1.5 font-body text-body-sm {{ request()->routeIs('admin.akademi.permanen') ? 'text-warm-gold font-medium' : 'text-cream hover:text-warm-gold' }}">Paket Permanen</a>
          <a href="{{ route('admin.akademi.bulanan') }}" class="py-1.5 font-body text-body-sm {{ request()->routeIs('admin.akademi.bulanan') ? 'text-warm-gold font-medium' : 'text-cream hover:text-warm-gold' }}">Paket Berlangganan</a>
          <a href="{{ route('admin.akademi.pembelian') }}" class="py-1.5 font-body text-body-sm {{ request()->routeIs('admin.akademi.pembelian') ? 'text-warm-gold font-medium' : 'text-cream hover:text-warm-gold' }}">Data Pembelian</a>
          <a href="{{ route('admin.akademi.langganan') }}" class="py-1.5 font-body text-body-sm {{ request()->routeIs('admin.akademi.langganan') ? 'text-warm-gold font-medium' : 'text-cream hover:text-warm-gold' }}">Data Langganan</a>
        </div>
      </div>

      <a href="{{ route('admin.komunitas') }}" @if(request()->routeIs('admin.komunitas*')) aria-current="page" @endif class="flex items-center gap-3 px-3 py-2.5 rounded {{ request()->routeIs('admin.komunitas*') ? 'bg-deep-navy text-warm-gold border-l-2 border-gold' : 'text-cream hover:bg-deep-navy/70' }} font-label text-label-lg transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">forum</span>
        <span>Komunitas</span>
      </a>
      <a href="{{ route('admin.berita') }}" @if(request()->routeIs('admin.berita*')) aria-current="page" @endif class="flex items-center gap-3 px-3 py-2.5 rounded {{ request()->routeIs('admin.berita*') ? 'bg-deep-navy text-warm-gold border-l-2 border-gold' : 'text-cream hover:bg-deep-navy/70' }} font-label text-label-lg transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">article</span>
        <span>Berita</span>
      </a>
      <a href="{{ route('admin.users') }}" @if(request()->routeIs('admin.users')) aria-current="page" @endif class="flex items-center gap-3 px-3 py-2.5 rounded {{ request()->routeIs('admin.users') ? 'bg-deep-navy text-warm-gold border-l-2 border-gold' : 'text-cream hover:bg-deep-navy/70' }} font-label text-label-lg transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
        <span>Data User</span>
      </a>
      <a href="{{ route('admin.messages.index') }}" @if(request()->routeIs('admin.messages*')) aria-current="page" @endif class="flex items-center justify-between px-3 py-2.5 rounded {{ request()->routeIs('admin.messages*') ? 'bg-deep-navy text-warm-gold border-l-2 border-gold' : 'text-cream hover:bg-deep-navy/70' }} font-label text-label-lg transition-colors">
        <span class="flex items-center gap-3">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">inbox</span>
          <span>Pesan Anggota</span>
        </span>
        @if($unreadAdminMessages > 0)
          <span class="px-2 py-0.5 rounded-full bg-gold text-dark-navy font-label text-label-sm tabular-nums">{{ $unreadAdminMessages }}</span>
        @endif
      </a>
    </nav>
  </div>

  <div class="p-5 border-t border-gold/20">
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded text-cream hover:bg-deep-navy font-label text-label-lg transition-colors text-left">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
        <span>Logout</span>
      </button>
    </form>
  </div>
</aside>
