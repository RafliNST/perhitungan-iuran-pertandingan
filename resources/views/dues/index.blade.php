@extends('layouts.app')

@section('title', 'Riwayat Acara - Manajemen Komunitas Olahraga')

@section('content')
  <!-- Header Halaman -->
  <header class="px-5 pt-7 pb-6 sm:px-8 sm:pt-9 sm:pb-7 md:px-12 flex items-center gap-4">
    <a href="{{ route('home') }}" aria-label="Kembali ke Beranda"
      class="p-1.5 -ml-1.5 text-[#162536] hover:bg-black/5 rounded-full transition cursor-pointer shrink-0">
      <svg class="w-7 h-7 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
        stroke-linecap="round" stroke-linejoin="round">
        <polyline points="15 18 9 12 15 6" />
      </svg>
    </a>

    <div>
      <h1 class="text-[28px] sm:text-4xl font-bold text-[#374B61] leading-tight tracking-tight">
        Riwayat Acara
      </h1>
      <p class="text-xs sm:text-sm font-semibold text-[#2B4159] mt-0.5">
        Daftar acara yang pernah kamu ikuti beserta status iurannya
      </p>
    </div>
  </header>

  <!-- Konten Utama (Card Biru Gelap) -->
  <main class="flex-1 bg-[#22364A] rounded-t-[28px] sm:rounded-t-[36px] px-4 pt-6 pb-24 sm:px-8 sm:pt-8 md:px-12">

    @if (session('success'))
      <div class="mb-5 p-3.5 rounded-xl bg-[#C4F135]/15 border border-[#C4F135]/50 text-[#C4F135] text-xs sm:text-sm font-semibold">
        {{ session('success') }}
      </div>
    @endif

    <!-- Search Bar Riwayat Acara -->
    <div class="relative mb-6">
      <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400 pointer-events-none">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
          stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8" />
          <path d="m21 21-4.3-4.3" />
        </svg>
      </span>
      <input type="text" id="searchHistoryInput"
        placeholder="Cari nama acara, lokasi, tanggal, atau status bayar..."
        autocomplete="off"
        class="w-full bg-[#192838] text-white placeholder-slate-400 text-sm sm:text-[15px] pl-11 pr-4 py-3.5 rounded-xl border border-white/15 focus:outline-none focus:border-[#C4F135] transition" />
    </div>

    <!-- Grid Kartu Riwayat Acara -->
    <div id="historyEventsGrid" class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
      @forelse ($dues as $due)
        @php
          $event = $due->event;
          $eventName = $event?->name ?? 'Acara Olahraga';
          $isPaid = (bool) ($due->is_paid ?? false);
          $amount = (int) ($due->fee_to_pay ?? $due->fee_total ?? 0);
          $statusLabel = $isPaid ? 'Lunas' : 'Belum bayar';

          $coverImage = $event?->banner_url
              ?? $event?->community?->banner_url
              ?? 'https://placehold.co/800x450/192838/C4F135?text=' . urlencode($eventName);

          $statusValue = $event?->status instanceof \BackedEnum
              ? $event->status->value
              : (string) ($event?->status ?? '');
          $isCompleted = in_array($statusValue, ['completed', 'cancelled'], true);
          $targetUrl = $event
              ? ($isCompleted ? route('events.recap', $event->slug) : route('events.show', $event->slug))
              : '#';
        @endphp

        <article
          data-search="{{ strtolower($eventName . ' ' . ($event?->location ?? '') . ' ' . ($event?->start_time?->translatedFormat('d M Y') ?? '') . ' ' . $statusLabel) }}"
          class="history-event-card group bg-[#162536] border border-white/10 hover:border-[#C4F135]/60 rounded-[20px] overflow-hidden shadow-md flex flex-col transition">

          <!-- CARD BODY: Gambar / Cover Acara (Terpisah dari Teks) -->
          <a href="{{ $targetUrl }}" class="block relative h-40 sm:h-44 w-full bg-[#192838] overflow-hidden">
            <img
              src="{{ $coverImage }}"
              alt="{{ $eventName }}"
              class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
            />
          </a>

          <!-- CARD FOOTER: Nama Event, Jumlah Iuran & Status Pembayaran -->
          <div class="p-4 sm:p-5 bg-[#DDDDDB] text-[#162536] flex-1 flex flex-col justify-between gap-3">
            <div class="flex items-start justify-between gap-3">
              <div class="min-w-0">
                <a href="{{ $targetUrl }}"
                  class="text-black text-base sm:text-lg font-bold leading-snug hover:underline line-clamp-1">
                  {{ $eventName }}
                </a>
                @if ($event?->start_time)
                  <p class="text-[11px] sm:text-xs text-slate-600 font-medium mt-0.5 truncate">
                    {{ $event->start_time->translatedFormat('d M Y') }}{{ $event->location ? ' • ' . $event->location : '' }}
                  </p>
                @endif
              </div>

              @if ($isPaid)
                <span class="px-3 py-1 rounded-md bg-[#C4F135] text-[#162536] text-xs font-extrabold shrink-0 border border-[#162536]/15">
                  Lunas
                </span>
              @else
                <span class="px-3 py-1 rounded-md bg-[#F7CD52] text-black text-xs font-bold shrink-0">
                  Belum bayar
                </span>
              @endif
            </div>

            <div class="pt-2.5 border-t border-black/10 flex items-center justify-between gap-3">
              <p class="text-black text-xs sm:text-sm font-medium">
                Iuran: <span class="text-sm sm:text-base font-extrabold">Rp{{ number_format($amount, 0, ',', '.') }}</span>
              </p>

              <div class="flex items-center gap-2 shrink-0">
                @if (! $isPaid && $amount > 0 && $due->id)
                  <form method="POST" action="{{ route('dues.pay', $due->id) }}">
                    @csrf
                    <button type="submit"
                      class="px-3 py-1.5 rounded-lg bg-[#22364A] text-[#C4F135] text-xs font-bold hover:brightness-110 transition cursor-pointer">
                      Tandai Lunas
                    </button>
                  </form>
                @elseif ($event)
                  <a href="{{ $targetUrl }}"
                    class="px-3 py-1.5 rounded-lg bg-black/10 hover:bg-black/15 text-[#162536] text-xs font-bold transition">
                    {{ $isCompleted ? 'Lihat Rekap' : 'Detail' }}
                  </a>
                @endif
              </div>
            </div>
          </div>

        </article>
      @empty
        <div class="col-span-full text-center py-12 text-white/80">
          <p class="text-base sm:text-lg font-semibold">Belum ada riwayat acara yang diikuti.</p>
          <p class="text-xs sm:text-sm text-white/60 mt-1">Acara yang pernah kamu ikuti beserta rincian iurannya akan muncul di sini.</p>
        </div>
      @endforelse
    </div>

    <!-- Pesan Jika Pencarian Tidak Ditemukan -->
    <p id="emptyHistorySearchMsg" class="hidden text-center text-slate-300 text-sm py-10">
      Tidak ada riwayat acara yang cocok dengan pencarianmu.
    </p>
  </main>

  <!-- Bottom Navigation Bar -->
  <nav class="sticky bottom-0 z-20 bg-[#E5E9EC] h-[74px] sm:h-[82px] px-2 border-t border-black/5">
    <div class="max-w-xl mx-auto h-full flex items-center justify-around">

      <a href="{{ route('home') }}"
        class="flex flex-col items-center justify-center gap-1 text-[#8E969E] hover:text-[#374B61] w-16 sm:w-20 cursor-pointer">
        <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
          stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1v-9.5z" />
        </svg>
        <span class="text-[11px] sm:text-xs font-medium">Beranda</span>
      </a>

      <a href="{{ route('communities.index') }}"
        class="flex flex-col items-center justify-center gap-1 text-[#8E969E] hover:text-[#374B61] w-16 sm:w-20 cursor-pointer">
        <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
          stroke-linecap="round" stroke-linejoin="round">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
          <circle cx="9" cy="7" r="4" />
          <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
          <path d="M16 3.13a4 4 0 0 1 0 7.75" />
        </svg>
        <span class="text-[11px] sm:text-xs font-medium">Komunitas</span>
      </a>

      <div class="w-16 sm:w-20"></div>

      <a href="{{ route('events.create') }}" aria-label="Buat Acara Baru"
        class="absolute left-1/2 -translate-x-1/2 -top-7 sm:-top-8 w-[68px] h-[68px] sm:w-[76px] sm:h-[76px] rounded-full bg-[#C4F135] text-[#22364A] flex items-center justify-center shadow-md hover:brightness-95 active:scale-95 transition cursor-pointer">
        <svg class="w-8 h-8 sm:w-9 sm:h-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
          stroke-linecap="round">
          <path d="M12 5v14M5 12h14" />
        </svg>
      </a>

      <a href="{{ route('dues.index') }}"
        class="flex flex-col items-center justify-center gap-1 text-[#1E293B] w-16 sm:w-20 cursor-pointer">
        <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"
          stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="9" />
          <polyline points="12 7 12 12 15 15" />
        </svg>
        <span class="text-[11px] sm:text-xs font-semibold">Riwayat</span>
      </a>

      <a href="{{ route('profile.show') }}"
        class="flex flex-col items-center justify-center gap-1 text-[#8E969E] hover:text-[#374B61] w-16 sm:w-20 cursor-pointer">
        <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
          stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="8" r="4" />
          <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
        </svg>
        <span class="text-[11px] sm:text-xs font-medium">Profil</span>
      </a>

    </div>
  </nav>
@endsection

@push('scripts')
  <script>
    const searchHistoryInput = document.getElementById('searchHistoryInput');
    const historyCards = document.querySelectorAll('.history-event-card');
    const emptyHistorySearchMsg = document.getElementById('emptyHistorySearchMsg');

    searchHistoryInput?.addEventListener('input', function () {
      const keyword = this.value.toLowerCase().trim();
      let visibleCount = 0;

      historyCards.forEach((card) => {
        const searchable = card.dataset.search || '';
        const isMatch = searchable.includes(keyword);
        card.classList.toggle('hidden', !isMatch);
        if (isMatch) visibleCount++;
      });

      if (emptyHistorySearchMsg && historyCards.length > 0) {
        emptyHistorySearchMsg.classList.toggle('hidden', visibleCount > 0);
      }
    });
  </script>
@endpush