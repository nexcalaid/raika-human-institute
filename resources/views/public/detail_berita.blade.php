@extends('layouts.app')

@section('title', $article->title . ' — RAIKA Human Institute')

@section('content')
<article class="py-12">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
    <a href="{{ route('berita') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-on-surface-variant hover:text-primary w-fit">
      <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_back</span>
      <span>Kembali ke Berita</span>
    </a>

    <header class="flex flex-col gap-3 border-b border-outline-variant pb-6">
      <span class="w-fit px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">{{ $article->category }}</span>
      <h1 class="font-display text-display-md-mobile lg:text-display-md text-on-surface">{{ $article->title }}</h1>
      <div class="flex items-center gap-4 font-body text-body-sm text-on-surface-variant">
        <span>Oleh <strong class="text-on-surface">{{ $article->author->name ?? 'Tim RAIKA' }}</strong></span>
        <span>•</span>
        <span>{{ $article->published_at?->format('d M Y') }}</span>
      </div>
    </header>

    @if($article->thumbnail)
      <img src="{{ str_starts_with($article->thumbnail, 'http') ? $article->thumbnail : asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full max-h-96 object-cover rounded-md border border-outline-variant">
    @endif

    <div class="font-body text-body-lg text-on-surface leading-relaxed space-y-4 prose max-w-none [&_p]:mb-4 [&_strong]:font-semibold [&_ul]:list-disc [&_ul]:pl-6 [&_ol]:list-decimal [&_ol]:pl-6 [&_h2]:font-headline [&_h2]:text-headline-sm [&_h2]:mt-6 [&_h2]:mb-2 [&_h3]:font-title [&_h3]:text-title-lg [&_h3]:mt-4 [&_h3]:mb-2 [&_a]:text-secondary [&_a]:underline [&_blockquote]:border-l-4 [&_blockquote]:border-gold [&_blockquote]:pl-4 [&_blockquote]:italic">
      {!! $article->body !!}
    </div>

    <!-- Komentar Artikel -->
    <section class="border-t border-outline-variant pt-8 flex flex-col gap-6">
      <h2 class="font-headline text-headline-sm text-on-surface">Komentar ({{ $article->comments->count() }})</h2>

      @auth
        <form method="POST" action="{{ route('berita.comment', $article) }}" class="bg-surface-container-lowest border border-outline-variant rounded-md p-4 flex flex-col gap-3">
          @csrf
          <textarea name="body" rows="3" required placeholder="Tulis refleksi atau komentar Anda..." class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-gold focus:outline-none"></textarea>
          <div class="flex justify-end">
            <button type="submit" class="px-5 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Kirim Komentar</button>
          </div>
        </form>
      @else
        <div class="bg-surface-container-low border border-outline-variant rounded-md p-4 flex items-center justify-between gap-4">
          <p class="font-body text-body-sm text-on-surface-variant">Masuk terlebih dahulu untuk menulis komentar.</p>
          <a href="{{ route('login') }}" class="px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-md">Masuk</a>
        </div>
      @endauth

      <div class="flex flex-col gap-4">
        @forelse($article->comments as $comment)
          <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-4 flex flex-col gap-2">
            <div class="flex items-center justify-between">
              <span class="font-title text-title-md text-on-surface">{{ $comment->user->name }}</span>
              <span class="font-body text-body-sm text-on-surface-variant">{{ $comment->created_at->diffForHumans() }}</span>
            </div>
            <p class="font-body text-body-md text-on-surface-variant">{{ $comment->body }}</p>

            @foreach($comment->replies as $reply)
              <div class="mt-2 ml-6 pl-4 border-l-2 border-gold/40 flex flex-col gap-1">
                <div class="flex items-center justify-between">
                  <span class="font-label text-label-md text-on-surface">{{ $reply->user->name }}</span>
                  <span class="font-body text-body-sm text-on-surface-variant">{{ $reply->created_at->diffForHumans() }}</span>
                </div>
                <p class="font-body text-body-sm text-on-surface-variant">{{ $reply->body }}</p>
              </div>
            @endforeach
          </div>
        @empty
          <p class="font-body text-body-sm text-on-surface-variant">Belum ada komentar pada artikel ini.</p>
        @endforelse
      </div>
    </section>
  </div>
</article>
@endsection
