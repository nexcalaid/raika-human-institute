<footer class="bg-dark-navy text-on-primary border-t border-gold/25">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
    <div class="flex flex-col gap-3">
      <div class="flex items-center gap-3">
        <svg class="w-8 h-8 text-gold" viewBox="0 0 40 40" fill="none" aria-hidden="true">
          <path d="M20 4C17.5 11 16 17 20 26C24 17 22.5 11 20 4Z" fill="currentColor"></path>
          <path d="M20 26C13.5 21 9 14.5 9.5 8.5C14 11.5 17.5 17 20 26Z" fill="currentColor" opacity="0.8"></path>
          <path d="M20 26C26.5 21 31 14.5 30.5 8.5C26 11.5 22.5 17 20 26Z" fill="currentColor" opacity="0.8"></path>
        </svg>
        <span class="font-headline text-title-lg text-off-white">RAIKA Human Institute</span>
      </div>
      <p class="font-body text-body-sm text-cream text-pretty">
        Platform pembelajaran kehidupan dan kelas afirmasi untuk memahami manusia dan memetakan kehidupan secara sadar.
      </p>
    </div>

    <div class="flex flex-col gap-2.5">
      <h3 class="font-title text-title-md text-warm-gold">Navigasi</h3>
      <ul class="flex flex-col gap-2 font-body text-body-sm text-cream">
        <li><a href="{{ route('beranda') }}" class="hover:text-warm-gold transition-colors">Beranda</a></li>
        <li><a href="{{ route('akademi') }}" class="hover:text-warm-gold transition-colors">Akademi</a></li>
        <li><a href="{{ route('komunitas') }}" class="hover:text-warm-gold transition-colors">Komunitas</a></li>
        <li><a href="{{ route('berita') }}" class="hover:text-warm-gold transition-colors">Berita</a></li>
        <li><a href="{{ route('tentang.kami') }}" class="hover:text-warm-gold transition-colors">Tentang Kami</a></li>
      </ul>
    </div>

    <div class="flex flex-col gap-2.5">
      <h3 class="font-title text-title-md text-warm-gold">Kontak</h3>
      <ul class="flex flex-col gap-2 font-body text-body-sm text-cream">
        <li>salam@raikainstitute.id</li>
        <li class="tabular-nums">+62 21 5550 1842</li>
        <li>Jakarta Selatan, Indonesia</li>
      </ul>
    </div>

    <div class="flex flex-col gap-2.5">
      <h3 class="font-title text-title-md text-warm-gold">Media Sosial</h3>
      <div class="flex items-center gap-3 pt-1">
        <a href="#" aria-label="Instagram RAIKA" class="w-9 h-9 rounded-full bg-deep-navy border border-gold/30 flex items-center justify-center text-cream hover:text-warm-gold">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">photo_camera</span>
        </a>
        <a href="#" aria-label="YouTube RAIKA" class="w-9 h-9 rounded-full bg-deep-navy border border-gold/30 flex items-center justify-center text-cream hover:text-warm-gold">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">play_circle</span>
        </a>
        <a href="#" aria-label="LinkedIn RAIKA" class="w-9 h-9 rounded-full bg-deep-navy border border-gold/30 flex items-center justify-center text-cream hover:text-warm-gold">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">share</span>
        </a>
      </div>
    </div>
  </div>
  <div class="border-t border-gold/20 py-4 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 font-body text-body-sm text-cream">
      <span class="tabular-nums">© 2026 RAIKA HUMAN INSTITUTE. Seluruh hak cipta dilindungi.</span>
      <span>Memahami Manusia, Memetakan Kehidupan.</span>
    </div>
  </div>
</footer>
