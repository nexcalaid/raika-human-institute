<!-- NAVBAR PUBLIK -->
<header class="sticky top-0 z-40 bg-surface-container-lowest border-b border-outline-variant">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
    <!-- Logo Kiri -->
    <a href="{{ route('beranda') }}" class="flex items-center gap-3 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded">
      <svg class="w-9 h-9 text-gold shrink-0" viewBox="0 0 40 40" fill="none" aria-hidden="true">
        <path d="M20 4C17.5 11 16 17 20 26C24 17 22.5 11 20 4Z" fill="currentColor"></path>
        <path d="M20 26C13.5 21 9 14.5 9.5 8.5C14 11.5 17.5 17 20 26Z" fill="currentColor" opacity="0.8"></path>
        <path d="M20 26C26.5 21 31 14.5 30.5 8.5C26 11.5 22.5 17 20 26Z" fill="currentColor" opacity="0.8"></path>
        <path d="M20 27C12.5 25 6.5 20.5 5 15C10.5 16 15.5 20 20 27Z" fill="currentColor" opacity="0.55"></path>
        <path d="M20 27C27.5 25 33.5 20.5 35 15C29.5 16 24.5 20 20 27Z" fill="currentColor" opacity="0.55"></path>
        <path d="M12 31H28" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
      </svg>
      <div class="flex flex-col">
        <span class="font-headline text-title-md text-primary tracking-wide leading-tight">RAIKA</span>
        <span class="font-label text-label-sm text-on-surface-variant tracking-wider uppercase">Human Institute</span>
      </div>
    </a>

    <!-- Menu Tengah (Desktop) -->
    <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-6">
      <a href="{{ route('beranda') }}" class="font-label text-label-lg {{ request()->routeIs('beranda') ? 'text-primary border-b-2 border-gold' : 'text-on-surface-variant hover:text-primary' }} transition-colors duration-state-change py-1">Beranda</a>
      <a href="{{ route('akademi') }}" class="font-label text-label-lg {{ request()->routeIs('akademi', 'detail.kelas') ? 'text-primary border-b-2 border-gold' : 'text-on-surface-variant hover:text-primary' }} transition-colors duration-state-change py-1">Akademi</a>
      <a href="{{ route('komunitas') }}" class="font-label text-label-lg {{ request()->routeIs('komunitas', 'detail.postingan') ? 'text-primary border-b-2 border-gold' : 'text-on-surface-variant hover:text-primary' }} transition-colors duration-state-change py-1">Komunitas</a>
      <a href="{{ route('berita') }}" class="font-label text-label-lg {{ request()->routeIs('berita', 'detail.berita') ? 'text-primary border-b-2 border-gold' : 'text-on-surface-variant hover:text-primary' }} transition-colors duration-state-change py-1">Berita</a>
      <a href="{{ route('tentang.kami') }}" class="font-label text-label-lg {{ request()->routeIs('tentang.kami') ? 'text-primary border-b-2 border-gold' : 'text-on-surface-variant hover:text-primary' }} transition-colors duration-state-change py-1">Tentang Kami</a>
    </nav>

    <!-- Tombol Masuk & Daftar Kanan -->
    <div class="hidden md:flex items-center gap-3 shrink-0">
      @auth
        @if(auth()->user()->role === 'admin')
          <a href="{{ route('dashboard.admin') }}" class="inline-flex items-center justify-center px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors duration-state-change">
            <span>Dashboard Admin</span>
          </a>
        @else
          <a href="{{ route('dashboard.member') }}" class="inline-flex items-center justify-center px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors duration-state-change">
            <span>Dashboard Member</span>
          </a>
        @endif
      @else
        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
          <span>Masuk</span>
        </a>
        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-lg hover:bg-warm-gold transition-colors duration-state-change">
          <span>Daftar</span>
        </a>
      @endauth
    </div>

    <!-- Mobile Hamburger Button -->
    <button id="mobile-menu-btn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-outline-variant text-on-surface hover:bg-surface-container-low">
      <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
    </button>
  </div>

  <!-- Mobile Menu Drawer -->
  <div id="mobile-menu" hidden class="md:hidden bg-surface-container-lowest border-t border-outline-variant px-4 py-4 flex flex-col gap-3">
    <a href="{{ route('beranda') }}" class="font-label text-label-lg {{ request()->routeIs('beranda') ? 'text-primary' : 'text-on-surface-variant' }} py-1.5">Beranda</a>
    <a href="{{ route('akademi') }}" class="font-label text-label-lg {{ request()->routeIs('akademi', 'detail.kelas') ? 'text-primary' : 'text-on-surface-variant' }} py-1.5">Akademi</a>
    <a href="{{ route('komunitas') }}" class="font-label text-label-lg {{ request()->routeIs('komunitas', 'detail.postingan') ? 'text-primary' : 'text-on-surface-variant' }} py-1.5">Komunitas</a>
    <a href="{{ route('berita') }}" class="font-label text-label-lg {{ request()->routeIs('berita', 'detail.berita') ? 'text-primary' : 'text-on-surface-variant' }} py-1.5">Berita</a>
    <a href="{{ route('tentang.kami') }}" class="font-label text-label-lg {{ request()->routeIs('tentang.kami') ? 'text-primary' : 'text-on-surface-variant' }} py-1.5">Tentang Kami</a>
    <div class="pt-3 border-t border-outline-variant flex items-center gap-3">
      @auth
        @if(auth()->user()->role === 'admin')
          <a href="{{ route('dashboard.admin') }}" class="flex-1 text-center px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-lg">Dashboard Admin</a>
        @else
          <a href="{{ route('dashboard.member') }}" class="flex-1 text-center px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-lg">Dashboard Member</a>
        @endif
      @else
        <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2 rounded border border-outline-variant text-on-surface font-label text-label-lg">Masuk</a>
        <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-lg">Daftar</a>
      @endauth
    </div>
  </div>
</header>
