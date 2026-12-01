@extends('layouts.app')

@section('title', 'Beranda - Manajemen Komunitas Olahraga')

@section('content')
  <!-- Header Sapaan -->
  <header class="px-5 pt-8 pb-6 sm:px-8 sm:pt-10 sm:pb-8 md:px-12 flex items-start justify-between gap-4">
    <div>
      <h1 class="text-[30px] sm:text-4xl font-bold text-[#162536] leading-tight tracking-tight">
        Hai, {{ auth()->user()?->name ?? 'Sobat Olahraga' }}
      </h1>
      <p class="text-[15px] sm:text-lg font-semibold text-[#2B4159] mt-1.5">
        Temukan acara yang akan berlangsung!
      </p>
    </div>

    @guest
      <a href="{{ route('login') }}"
        class="px-4 py-2 rounded-xl bg-[#22364A] text-[#C4F135] text-xs sm:text-sm font-bold shrink-0 hover:brightness-110 transition">
        Masuk
      </a>
    @endguest
  </header>

  <!-- Konten Utama (Card Biru Gelap) -->
  <main class="flex-1 bg-[#22364A] rounded-t-[28px] px-5 pt-6 pb-24 sm:px-8 md:px-12 flex flex-col">

    @if (session('success'))
      <div class="mb-5 p-3.5 rounded-xl bg-[#C4F135]/15 border border-[#C4F135]/50 text-[#C4F135] text-xs sm:text-sm font-semibold">
        {{ session('success') }}
      </div>
    @endif

    <!-- 2 TOMBOL TAB DI ATAS -->
    <div role="tablist" aria-label="Kategori Acara"
      class="grid grid-cols-2 gap-1.5 bg-[#192838] p-1.5 rounded-2xl border border-white/10 mb-6">
      <button
        type="button"
        id="tabBtnMendatang"
        role="tab"
        aria-selected="true"
        onclick="switchTab('mendatang')"
        class="py-2.5 px-3 rounded-xl text-xs sm:text-sm font-bold bg-[#C4F135] text-[#22364A] shadow-xs transition cursor-pointer">
        Acara Mendatang
      </button>
      <button
        type="button"
        id="tabBtnPublik"
        role="tab"
        aria-selected="false"
        onclick="switchTab('publik')"
        class="py-2.5 px-3 rounded-xl text-xs sm:text-sm font-semibold text-slate-300 hover:text-white transition cursor-pointer">
        Acara Publik
      </button>
    </div>

    <!-- TAB 1: ACARA MENDATANG -->
    <section id="panelMendatang" role="tabpanel" aria-labelledby="tabBtnMendatang">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-white text-base sm:text-lg font-bold tracking-tight">
          Jadwal Acara Kamu
        </h2>
        <span class="text-xs font-medium text-[#C4F135] bg-[#C4F135]/10 px-2.5 py-1 rounded-full">
          {{ $upcomingEvents->count() }} Terjadwal
        </span>
      </div>

      <!-- Daftar Card Acara Mendatang -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @forelse ($upcomingEvents as $event)
          <a href="{{ route('events.show', $event->slug) }}"
            class="block group relative h-[175px] sm:h-[195px] rounded-[20px] overflow-hidden bg-[#162536] shadow-md cursor-pointer">
            <img
              src="{{ $event->location_image ?: 'https://picsum.photos/seed/' . $event->slug . '/800/450' }}"
              alt="{{ $event->name }}"
              onerror="this.onerror=null; this.src='{{ asset('assets/img/futsal.jpg') }}';"
              class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:scale-105 transition-transform duration-300" />

            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-black/15"></div>

            <div class="relative z-10 h-full p-4 sm:p-5 flex flex-col justify-between">
              <div class="flex justify-end">
                <span class="px-2.5 py-0.5 rounded-full bg-black/55 text-[#C4F135] text-[10px] font-bold uppercase">
                  {{ (int) $event->host_id === (int) auth()->id() ? 'Host' : 'Peserta' }}
                </span>
              </div>

              <div>
                <h2 class="text-white text-lg sm:text-xl font-bold tracking-wide uppercase truncate">
                  {{ $event->name }}
                </h2>

                <div class="mt-2.5 flex items-center justify-between gap-2">
                  <!-- Info Tanggal & Lokasi -->
                  <div class="flex items-center gap-4 sm:gap-5 text-white text-xs sm:text-sm font-medium min-w-0">
                    <div class="flex items-center gap-1.5 shrink-0">
                      <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#FACC15] shrink-0" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                      </svg>
                      <span>{{ $event->start_time->translatedFormat('d M Y') }}</span>
                    </div>

                    <div class="flex items-center gap-1.5 min-w-0">
                      <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#FACC15] shrink-0" viewBox="0 0 24 24" fill="currentColor">
                        <path
                          d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z" />
                      </svg>
                      <span class="truncate">{{ $event->location }}</span>
                    </div>
                  </div>

                  <!-- Ikon Panah Kanan (>) -->
                  <span aria-hidden="true"
                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-black/50 border border-white/25 text-white flex items-center justify-center group-hover:bg-[#C4F135] group-hover:text-[#162536] group-hover:border-[#C4F135] transition shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <polyline points="9 18 15 12 9 6" />
                    </svg>
                  </span>
                </div>
              </div>
            </div>
          </a>
        @empty
          <div class="col-span-full text-center py-10 bg-[#192838]/60 rounded-2xl border border-white/10 px-4">
            <p class="text-white text-sm sm:text-base font-semibold">Belum ada jadwal acara mendatang.</p>
            <p class="text-slate-300 text-xs sm:text-sm mt-1">Lihat tab <strong>Acara Publik</strong> untuk bergabung atau buat jadwal baru.</p>
            @auth
              <a href="{{ route('events.create') }}"
                class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-[#C4F135] text-[#162536] text-xs sm:text-sm font-bold hover:brightness-95 transition">
                + Buat Jadwal Acara
              </a>
            @endauth
          </div>
        @endforelse
      </div>
    </section>

    <!-- TAB 2: ACARA PUBLIK (DENGAN SEARCH BAR) -->
    <section id="panelPublik" role="tabpanel" aria-labelledby="tabBtnPublik" class="hidden">
      <!-- Search Bar -->
      <div class="relative mb-5">
        <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400 pointer-events-none">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8" />
            <path d="m21 21-4.3-4.3" />
          </svg>
        </span>
        <input
          type="text"
          id="searchAcaraInput"
          placeholder="Cari acara publik, cabang olahraga, atau lokasi..."
          class="w-full bg-[#192838] text-white placeholder-slate-400 text-sm sm:text-[15px] pl-11 pr-4 py-3.5 rounded-xl border border-white/15 focus:outline-none focus:border-[#C4F135] transition"
        />
      </div>

      <!-- Daftar Acara Publik (Membuka Modal Konfirmasi Gabung) -->
      <div id="daftarAcaraPublik" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @foreach ($publicEvents as $event)
          <div
            role="button"
            tabindex="0"
            data-title="{{ strtoupper($event->name . ' ' . $event->location . ' ' . ($event->community?->name ?? '')) }}"
            onclick="bukaModalGabung(
              @js($event->name),
              @js($event->community?->name ?? 'Acara Publik Mandiri'),
              @js($event->start_time->translatedFormat('d M Y • H:i') . ' WIB'),
              @js($event->location),
              @js(route('events.join', $event->slug)),
              @js(route('events.show', $event->slug))
            )"
            class="acara-item block group relative h-[175px] sm:h-[195px] rounded-[20px] overflow-hidden bg-[#162536] shadow-md cursor-pointer">
            <img
              src="{{ $event->location_image ?: 'https://picsum.photos/seed/' . $event->slug . '/800/450' }}"
              alt="{{ $event->name }}"
              onerror="this.onerror=null; this.src='{{ asset('assets/img/running.jpg') }}';"
              class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:scale-105 transition-transform duration-300" />

            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-black/15"></div>

            <div class="relative z-10 h-full p-4 sm:p-5 flex flex-col justify-end">
              <h2 class="text-white text-lg sm:text-xl font-bold tracking-wide uppercase truncate">
                {{ $event->name }}
              </h2>

              <div class="mt-2.5 flex items-center justify-between gap-2">
                <!-- Info Tanggal & Lokasi -->
                <div class="flex items-center gap-4 sm:gap-5 text-white text-xs sm:text-sm font-medium min-w-0">
                  <div class="flex items-center gap-1.5 shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#FACC15] shrink-0" viewBox="0 0 24 24" fill="none"
                      stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                      <line x1="16" y1="2" x2="16" y2="6" />
                      <line x1="8" y1="2" x2="8" y2="6" />
                      <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                    <span>{{ $event->start_time->translatedFormat('d M Y') }}</span>
                  </div>

                  <div class="flex items-center gap-1.5 min-w-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#FACC15] shrink-0" viewBox="0 0 24 24" fill="currentColor">
                      <path
                        d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z" />
                    </svg>
                    <span class="truncate">{{ $event->location }}</span>
                  </div>
                </div>

                <!-- Ikon Panah Kanan (>) -->
                <span aria-hidden="true"
                  class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-black/50 border border-white/25 text-white flex items-center justify-center group-hover:bg-[#C4F135] group-hover:text-[#162536] group-hover:border-[#C4F135] transition shrink-0">
                  <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6" />
                  </svg>
                </span>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Pesan Jika Pencarian Tidak Ditemukan -->
      <p id="emptySearchMsg" class="{{ $publicEvents->isEmpty() ? '' : 'hidden' }} text-center text-slate-300 text-sm py-8">
        Tidak ada acara publik yang cocok dengan pencarianmu.
      </p>
    </section>

  </main>

  <!-- Bottom Navigation Bar -->
  <nav class="sticky bottom-0 z-20 bg-[#E5E9EC] h-[74px] sm:h-[82px] px-2 border-t border-black/5">
    <div class="max-w-xl mx-auto h-full flex items-center justify-around">

      <!-- Menu: Beranda (Aktif) -->
      <a href="{{ route('home') }}"
        class="flex flex-col items-center justify-center gap-1 text-[#1E293B] w-16 sm:w-20 cursor-pointer">
        <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"
          stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1v-9.5z" />
        </svg>
        <span class="text-[11px] sm:text-xs font-semibold">Beranda</span>
      </a>

      <!-- Menu: Komunitas -->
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

      <!-- Ruang Kosong untuk Tombol Tengah -->
      <div class="w-16 sm:w-20"></div>

      <!-- Floating Action Button (+) di Tengah -->
      <a href="{{ route('communities.create') }}" aria-label="Buat Komunitas Baru"
        class="absolute left-1/2 -translate-x-1/2 -top-7 sm:-top-8 w-[68px] h-[68px] sm:w-[76px] sm:h-[76px] rounded-full bg-[#C4F135] text-[#22364A] flex items-center justify-center shadow-md hover:brightness-95 active:scale-95 transition cursor-pointer">
        <svg class="w-8 h-8 sm:w-9 sm:h-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
          stroke-linecap="round">
          <path d="M12 5v14M5 12h14" />
        </svg>
      </a>

      <!-- Menu: Iuran -->
      <a href="{{ route('dues.index') }}"
        class="flex flex-col items-center justify-center gap-1 text-[#8E969E] hover:text-[#374B61] w-16 sm:w-20 cursor-pointer">
        <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
          stroke-linecap="round" stroke-linejoin="round">
          <rect x="2" y="6" width="16" height="10" rx="1.5" />
          <circle cx="10" cy="11" r="2" />
          <path d="M6 19h14a2 2 0 0 0 2-2V9" />
        </svg>
        <span class="text-[11px] sm:text-xs font-medium">Iuran</span>
      </a>

      <!-- Menu: Profil -->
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

  <!-- MODAL MINTA GABUNG ACARA -->
  <div id="modalGabung"
    class="fixed inset-0 z-40 hidden items-center justify-center bg-black/60 backdrop-blur-xs px-4">
    <div class="bg-[#22364A] border border-white/15 rounded-2xl w-full max-w-md p-6 text-white shadow-2xl">
      <div class="flex items-start justify-between gap-3">
        <div>
          <span class="text-xs font-semibold text-[#C4F135] uppercase tracking-wider">Konfirmasi Bergabung</span>
          <h3 id="modalJudulAcara" class="text-xl font-bold mt-1">Nama Acara</h3>
          <p id="modalKomunitas" class="text-xs text-slate-300 mt-0.5">Nama Komunitas</p>
        </div>
        <button type="button" onclick="tutupModalGabung()"
          class="text-slate-400 hover:text-white p-1 rounded-lg cursor-pointer" aria-label="Tutup modal">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 6L6 18M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Info Singkat Acara -->
      <div class="bg-[#192838] rounded-xl p-3.5 mt-4 space-y-1.5 text-xs sm:text-sm text-slate-200">
        <p><span class="text-slate-400">Waktu:</span> <span id="modalWaktu">-</span></p>
        <p><span class="text-slate-400">Lokasi:</span> <span id="modalLokasi">-</span></p>
        <a id="modalDetailLink" href="#" class="inline-block pt-1 text-xs font-bold text-[#C4F135] hover:underline">
          Lihat Detail Lengkap Acara →
        </a>
      </div>

      <!-- Form Gabung ke Backend Laravel -->
      <form id="formMintaGabung" method="POST" action="" class="mt-4">
        @csrf
        <label for="catatanGabung" class="block text-xs font-medium text-slate-300 mb-1.5">
          Catatan untuk penyelenggara (opsional)
        </label>
        <textarea id="catatanGabung" name="note" rows="2"
          placeholder="Contoh: Halo min, izin ikut gabung ya..."
          class="w-full bg-[#192838] text-white placeholder-slate-400 text-sm p-3 rounded-xl border border-white/15 focus:outline-none focus:border-[#C4F135]"></textarea>

        <div class="mt-5 flex items-center gap-2.5">
          <button type="button" onclick="tutupModalGabung()"
            class="flex-1 py-2.5 px-4 rounded-xl border border-white/20 text-slate-200 font-semibold text-sm hover:bg-white/5 transition cursor-pointer">
            Batal
          </button>
          <button type="submit"
            class="flex-1 py-2.5 px-4 rounded-xl bg-[#C4F135] text-[#22364A] font-bold text-sm hover:brightness-95 transition cursor-pointer">
            Gabung Acara
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    // Kontrol Perpindahan 2 Tab
    const tabBtnMendatang = document.getElementById('tabBtnMendatang');
    const tabBtnPublik = document.getElementById('tabBtnPublik');
    const panelMendatang = document.getElementById('panelMendatang');
    const panelPublik = document.getElementById('panelPublik');

    const activeTabClasses = ['bg-[#C4F135]', 'text-[#22364A]', 'font-bold', 'shadow-xs'];
    const inactiveTabClasses = ['text-slate-300', 'hover:text-white', 'font-semibold'];

    function switchTab(tabName) {
      const isMendatang = tabName === 'mendatang';

      panelMendatang.classList.toggle('hidden', !isMendatang);
      panelPublik.classList.toggle('hidden', isMendatang);

      tabBtnMendatang.setAttribute('aria-selected', isMendatang);
      tabBtnPublik.setAttribute('aria-selected', !isMendatang);

      if (isMendatang) {
        tabBtnMendatang.classList.add(...activeTabClasses);
        tabBtnMendatang.classList.remove(...inactiveTabClasses);
        tabBtnPublik.classList.remove(...activeTabClasses);
        tabBtnPublik.classList.add(...inactiveTabClasses);
      } else {
        tabBtnPublik.classList.add(...activeTabClasses);
        tabBtnPublik.classList.remove(...inactiveTabClasses);
        tabBtnMendatang.classList.remove(...activeTabClasses);
        tabBtnMendatang.classList.add(...inactiveTabClasses);
      }
    }

    // Filter pencarian acara publik secara real-time
    const searchInput = document.getElementById('searchAcaraInput');
    const acaraItems = document.querySelectorAll('.acara-item');
    const emptyMsg = document.getElementById('emptySearchMsg');

    searchInput?.addEventListener('input', function () {
      const keyword = this.value.toLowerCase().trim();
      let visibleCount = 0;

      acaraItems.forEach((item) => {
        const text = (item.dataset.title + ' ' + item.textContent).toLowerCase();
        if (text.includes(keyword)) {
          item.classList.remove('hidden');
          visibleCount++;
        } else {
          item.classList.add('hidden');
        }
      });

      emptyMsg.classList.toggle('hidden', visibleCount > 0);
    });

    // Kontrol Modal Gabung Acara
    const modalGabung = document.getElementById('modalGabung');

    function bukaModalGabung(judul, komunitas, waktu, lokasi, joinUrl, detailUrl) {
      document.getElementById('modalJudulAcara').textContent = judul;
      document.getElementById('modalKomunitas').textContent = komunitas;
      document.getElementById('modalWaktu').textContent = waktu;
      document.getElementById('modalLokasi').textContent = lokasi;
      document.getElementById('formMintaGabung').action = joinUrl;
      document.getElementById('modalDetailLink').href = detailUrl;
      document.getElementById('catatanGabung').value = '';

      modalGabung.classList.remove('hidden');
      modalGabung.classList.add('flex');
    }

    function tutupModalGabung() {
      modalGabung.classList.add('hidden');
      modalGabung.classList.remove('flex');
    }

    modalGabung?.addEventListener('click', function (e) {
      if (e.target === modalGabung) {
        tutupModalGabung();
      }
    });
  </script>
@endpush