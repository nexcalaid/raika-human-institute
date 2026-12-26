@php
  $unreadMessages = auth()->check()
    ? \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count()
    : 0;
  $unreadNotifications = auth()->check()
    ? \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count()
    : 0;
@endphp
<!-- SIDEBAR MEMBER -->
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
        <span class="font-label text-label-sm text-warm-gold">Portal Member</span>
      </div>
    </a>

    <nav aria-label="Menu Member" class="flex flex-col gap-1">
      <a href="{{ route('dashboard.member') }}" @if(request()->routeIs('dashboard.member')) aria-current="page" @endif class="flex items-center gap-3 px-3 py-2.5 rounded {{ request()->routeIs('dashboard.member') ? 'bg-deep-navy text-warm-gold border-l-2 border-gold' : 'text-cream hover:bg-deep-navy/70' }} font-label text-label-lg transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
        <span>Dashboard Member</span>
      </a>
      <a href="{{ route('profil.member') }}" @if(request()->routeIs('profil.member')) aria-current="page" @endif class="flex items-center gap-3 px-3 py-2.5 rounded {{ request()->routeIs('profil.member') ? 'bg-deep-navy text-warm-gold border-l-2 border-gold' : 'text-cream hover:bg-deep-navy/70' }} font-label text-label-lg transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
        <span>Profil Saya</span>
      </a>
      <a href="{{ route('member.courses') }}" @if(request()->routeIs('member.courses')) aria-current="page" @endif class="flex items-center gap-3 px-3 py-2.5 rounded {{ request()->routeIs('member.courses') ? 'bg-deep-navy text-warm-gold border-l-2 border-gold' : 'text-cream hover:bg-deep-navy/70' }} font-label text-label-lg transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
        <span>Kelas Saya</span>
      </a>
      <a href="{{ route('member.subscriptions') }}" @if(request()->routeIs('member.subscriptions')) aria-current="page" @endif class="flex items-center gap-3 px-3 py-2.5 rounded {{ request()->routeIs('member.subscriptions') ? 'bg-deep-navy text-warm-gold border-l-2 border-gold' : 'text-cream hover:bg-deep-navy/70' }} font-label text-label-lg transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">autorenew</span>
        <span>Langganan Saya</span>
      </a>
      <a href="{{ route('komunitas') }}" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">forum</span>
        <span>Komunitas</span>
      </a>
      <a href="{{ route('berita') }}" class="flex items-center gap-3 px-3 py-2.5 rounded text-cream hover:bg-deep-navy/70 font-label text-label-lg transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">article</span>
        <span>Berita</span>
      </a>
      <a href="{{ route('member.messages') }}" @if(request()->routeIs('member.messages', 'pesan.member')) aria-current="page" @endif class="flex items-center justify-between px-3 py-2.5 rounded {{ request()->routeIs('member.messages', 'pesan.member') ? 'bg-deep-navy text-warm-gold border-l-2 border-gold' : 'text-cream hover:bg-deep-navy/70' }} font-label text-label-lg transition-colors">
        <span class="flex items-center gap-3">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">mail</span>
          <span>Pesan kepada Admin</span>
        </span>
        @if($unreadMessages > 0)
          <span class="px-2 py-0.5 rounded-full bg-gold text-dark-navy font-label text-label-sm tabular-nums">{{ $unreadMessages }}</span>
        @endif
      </a>
      <a href="{{ route('member.notifications') }}" @if(request()->routeIs('member.notifications')) aria-current="page" @endif class="flex items-center justify-between px-3 py-2.5 rounded {{ request()->routeIs('member.notifications') ? 'bg-deep-navy text-warm-gold border-l-2 border-gold' : 'text-cream hover:bg-deep-navy/70' }} font-label text-label-lg transition-colors">
        <span class="flex items-center gap-3">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">notifications</span>
          <span>Notifikasi</span>
        </span>
        @if($unreadNotifications > 0)
          <span class="px-2 py-0.5 rounded-full bg-gold text-dark-navy font-label text-label-sm tabular-nums">{{ $unreadNotifications }}</span>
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
