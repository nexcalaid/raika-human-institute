@extends('layouts.app')

@section('title', $post->title . ' — Komunitas RAIKA')

@section('content')
<section class="py-12">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
    <a href="{{ route('komunitas') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-on-surface-variant hover:text-primary w-fit">
      <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_back</span>
      <span>Kembali ke Komunitas</span>
    </a>

    <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4 shadow-sm">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">{{ $post->category }}</span>
          @if($post->is_answered)
            <span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Terjawab</span>
          @endif
        </div>
        <span class="font-body text-body-sm text-on-surface-variant">{{ $post->created_at->format('d M Y, H:i') }}</span>
      </div>

      <h1 class="font-display text-headline-lg text-on-surface">{{ $post->title }}</h1>
      <p class="font-body text-body-md text-on-surface-variant">Oleh <strong class="text-on-surface">{{ $post->user->name }}</strong></p>

      <div class="font-body text-body-lg text-on-surface leading-relaxed whitespace-pre-line border-t border-outline-variant pt-4">
        {{ $post->body }}
      </div>

      <div class="flex flex-wrap items-center justify-between gap-3 border-t border-outline-variant pt-4">
        <div class="flex items-center gap-3">
          @auth
            <form method="POST" action="{{ route('komunitas.like', $post) }}">
              @csrf
              <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded border {{ $hasLiked ? 'border-gold bg-secondary-container text-on-secondary-container' : 'border-outline-variant bg-surface text-on-surface' }} font-label text-label-md">
                <span class="material-symbols-outlined text-title-sm" aria-hidden="true">favorite</span>
                <span class="tabular-nums">{{ $post->likes_count }} Suka</span>
              </button>
            </form>
          @else
            <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded border border-outline-variant font-label text-label-md text-on-surface-variant tabular-nums">
              <span class="material-symbols-outlined text-title-sm" aria-hidden="true">favorite</span>
              {{ $post->likes_count }} Suka
            </span>
          @endauth
        </div>

        @auth
          @if(auth()->id() === $post->user_id || auth()->user()->role === 'admin')
            <form method="POST" action="{{ route('komunitas.answered', $post) }}">
              @csrf
              <button type="submit" class="px-4 py-1.5 rounded border border-success/40 bg-success-container text-on-success-container font-label text-label-sm">
                {{ $post->is_answered ? 'Batalkan Status Terjawab' : 'Tandai Terjawab' }}
              </button>
            </form>
          @endif
        @endauth
      </div>
    </article>

    <!-- Komentar Komunitas -->
    <section class="flex flex-col gap-5">
      <h2 class="font-headline text-headline-sm text-on-surface">Balasan &amp; Diskusi ({{ $post->comments->count() }})</h2>

      @auth
        <form method="POST" action="{{ route('komunitas.comment', $post) }}" class="bg-surface-container-lowest border border-outline-variant rounded-md p-4 flex flex-col gap-3">
          @csrf
          <textarea name="body" rows="3" required placeholder="Tulis tanggapan atau jawaban Anda..." class="w-full px-3.5 py-2 rounded border border-outline-variant bg-surface text-body-md focus:border-gold focus:outline-none"></textarea>
          <div class="flex justify-end">
            <button type="submit" class="px-5 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">Kirim Balasan</button>
          </div>
        </form>
      @else
        <div class="bg-surface-container-low border border-outline-variant rounded-md p-4 flex items-center justify-between gap-4">
          <p class="font-body text-body-sm text-on-surface-variant">Masuk untuk ikut berdiskusi.</p>
          <a href="{{ route('login') }}" class="px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-md">Masuk</a>
        </div>
      @endauth

      <div class="flex flex-col gap-4">
        @forelse($post->comments as $comment)
          <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-4 flex flex-col gap-2">
            <div class="flex items-center justify-between">
              <span class="font-title text-title-md text-on-surface">{{ $comment->user->name }}</span>
              <span class="font-body text-body-sm text-on-surface-variant">{{ $comment->created_at->diffForHumans() }}</span>
            </div>
            <p class="font-body text-body-md text-on-surface-variant">{{ $comment->body }}</p>
          </div>
        @empty
          <p class="font-body text-body-sm text-on-surface-variant">Belum ada balasan.</p>
        @endforelse
      </div>
    </section>
  </div>
</section>
@endsection
