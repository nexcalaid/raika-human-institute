@extends('layouts.member')

@section('title', 'Detail Pembelajaran — Fondasi Kesadaran Diri — RAIKA')

@section('content')
<main class="lg:col-span-8 p-6 lg:p-8 flex flex-col gap-6">
        <div class="relative rounded-md overflow-hidden bg-dark-navy border border-outline-variant">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrAnqNKPhYcBB-lOu3tD2wBmxpbnmegDnWmtSFU8uIwWdh8Tzo64CTNRwH3AUaxzfXXyq-4w1m2XaW9dYNA3_liwZV9eeCnLaAt5vHk02ZVc0z7-CdDHLKaRyWima_46NMncQdkyB0QtTrfWtUspT-J1QeySgwp8FP8YU_4j4q5UiQkD834qpJleFNKBdbJC_eB3t-rZZva9yh-GWLHDpIm_21jCxdQCM-LSeo4i70OnJGb483HyK4FjIQ" alt="Visual materi modul kesadaran diri" class="w-full h-72 sm:h-96 object-cover opacity-70">
          <div class="absolute inset-0 bg-dark-navy/40 flex flex-col items-center justify-center gap-3 text-center p-6">
            <button type="button" aria-label="Putar materi" class="w-16 h-16 rounded-full bg-gold text-dark-navy flex items-center justify-center shadow-lg hover:bg-warm-gold">
              <span class="material-symbols-outlined text-display-md" aria-hidden="true">play_arrow</span>
            </button>
            <span class="font-label text-label-lg text-off-white">Modul 7: Mengamati Pikiran Tanpa Menghakimi (28 Menit)</span>
          </div>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
              <span class="font-label text-label-sm text-secondary uppercase">Modul 7 dari 8</span>
              <h2 class="font-headline text-headline-md text-on-surface mt-0.5">Mengamati Pikiran Tanpa Menghakimi</h2>
            </div>
            <button id="mark-done-btn" type="button" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-container">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
              <span>Tandai Selesai</span>
            </button>
          </div>
          <p class="font-body text-body-md text-on-surface-variant text-pretty">
            Pada sesi ini, Anda diajak berlatih mengambil jarak yang sehat dari dialog batin yang kritis. Dengarkan audio afirmasi dengan posisi duduk nyaman dan catat refleksi Anda di jurnal pribadi.
          </p>
        </div>

        <!-- Navigasi Sebelumnya & Selanjutnya -->
        <div class="flex items-center justify-between pt-2">
          <button type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface font-label text-label-md hover:bg-surface-container-low">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
            <span>Materi Sebelumnya</span>
          </button>
          <button type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-gold text-dark-navy font-label text-label-md hover:bg-warm-gold">
            <span>Materi Selanjutnya</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
          </button>
        </div>
      </main>
@endsection
