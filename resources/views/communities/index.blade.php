@extends('layouts.app')

@section('title', 'Komunitas - Manajemen Komunitas Olahraga')

@section('content')
  @php
    $loginUrl = Route::has('login') ? route('login') : url('/login');
    $registerUrl = Route::has('register') ? route('register') : url('/register');
  @endphp

  <!-- Header Halaman -->
  <header class="px-5 pt-7 pb-6 sm:px-8 sm:pt-9 sm:pb-7 md:px-12 flex items-start justify-between gap-4">
    <div class="flex items-center gap-3 sm:gap-4">
      <a href="{{ route('home') }}" aria-label="Kembali ke Beranda"
        class="p-1.5 -ml-1.5 text-[#162536] hover:bg-black/5 rounded-full transition cursor-pointer shrink-0">
        <svg class="w-7 h-7 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
          stroke-linecap="round" stroke-linejoin="round">
          <polyline points="15 18 9 12 15 6" />
        </svg>
      </a>

      <div>
        <h1 class="text-[28px] sm:text-4xl font-bold text-[#374B61] leading-tight tracking-tight">
          Komunitas
        </h1>
        <p class="text-xs sm:text-sm font-semibold text-[#2B4159] mt-0.5">
          {{ auth()->check() ? 'Kelola dan temukan komunitas olahragamu' : 'Jelajahi komunitas olahraga publik' }}
        </p>
      </div>
    </div>

    @guest
      <div class="flex items-center gap-2 shrink-0 pt-1">
        <a href="{{ $loginUrl }}"
          class="px-3.5 py-2 rounded-xl bg-[#22364A] text-[#C4F135] text-xs sm:text-sm font-bold hover:brightness-110 transition">
          Masuk
        </a>
        <a href="{{ $registerUrl }}"
          class="hidden sm:inline-block px-3.5 py-2 rounded-xl border border-[#22364A]/25 text-[#162536] text-xs sm:text-sm font-bold hover:bg-black/5 transition">
          Daftar
        </a>
      </div>
    @endguest
  </header>

  <!-- Konten Utama (Card Biru Gelap) -->
  <main class="flex-1 bg-[#22364A] rounded-t-[28px] sm:rounded-t-[36px] px-5 pt-6 pb-24 sm:px-8 md:px-12 flex flex-col">

    <!-- 2 TOMBOL TAB DI ATAS -->
    <div role="tablist" aria-label="Kategori Komunitas"
      class="grid grid-cols-2 gap-1.5 bg-[#192838] p-1.5 rounded-2xl border border-white/10 mb-6">
      <button type="button" id="tabBtnMyCommunities" role="tab" aria-selected="{{ auth()->check() ? 'true' : 'false' }}"
        onclick="switchCommunityTab('my')"
        class="py-2.5 px-3 rounded-xl text-xs sm:text-sm transition cursor-pointer {{ auth()->check() ? 'bg-[#C4F135] text-[#22364A] font-bold shadow-xs' : 'text-slate-300 hover:text-white font-semibold' }}">
        Komunitas Saya
      </button>
      <button type="button" id="tabBtnPublicCommunities" role="tab" aria-selected="{{ auth()->guest() ? 'true' : 'false' }}"
        onclick="switchCommunityTab('public')"
        class="py-2.5 px-3 rounded-xl text-xs sm:text-sm transition cursor-pointer {{ auth()->guest() ? 'bg-[#C4F135] text-[#22364A] font-bold shadow-xs' : 'text-slate-300 hover:text-white font-semibold' }}">
        Komunitas Publik
      </button>
    </div>

    <!-- TAB 1: KOMUNITAS SAYA -->
    <section id="panelMyCommunities" role="tabpanel" aria-labelledby="tabBtnMyCommunities"
      class="{{ auth()->guest() ? 'hidden' : '' }}">
      @guest
        <div class="bg-[#192838] border border-white/10 rounded-2xl p-6 sm:p-8 text-center">
          <p class="text-white text-base sm:text-lg font-bold">
            Kamu sedang mengakses sebagai Tamu (Guest)
          </p>
          <p class="text-slate-300 text-xs sm:text-sm mt-2 max-w-md mx-auto leading-relaxed">
            Masuk ke akunmu untuk melihat daftar komunitas yang kamu ikuti atau membuat komunitas olahraga baru.
          </p>
          <div class="mt-5 flex items-center justify-center gap-3">
            <a href="{{ $loginUrl }}"
              class="px-5 py-2.5 rounded-xl bg-[#C4F135] text-[#22364A] text-xs sm:text-sm font-bold hover:brightness-95 transition">
              Masuk Sekarang
            </a>
            <a href="{{ $registerUrl }}"
              class="px-5 py-2.5 rounded-xl border border-white/20 text-white text-xs sm:text-sm font-semibold hover:bg-white/5 transition">
              Buat Akun
            </a>
          </div>
        </div>
      @else
        <div class="mb-5 flex items-center justify-between gap-3">
          <h2 class="text-white text-base sm:text-lg font-bold tracking-tight">
            Komunitas Tergabung ({{ $myCommunities->count() }})
          </h2>

          <a href="{{ route('communities.create') }}"
            class="px-3.5 py-2 rounded-xl bg-[#C4F135] text-[#162536] text-xs sm:text-sm font-bold hover:brightness-95 transition">
            + Buat Komunitas
          </a>
        </div>

        @if ($myCommunities->isEmpty())
          <div class="bg-[#192838] border border-white/10 rounded-2xl p-6 sm:p-8 text-center">
            <p class="text-white text-[15px] sm:text-base font-semibold leading-relaxed">
              Kamu belum tergabung di komunitas nih.<br />
              Buat baru atau cek tab <strong class="text-[#C4F135]">Komunitas Publik</strong>!
            </p>
            <div class="mt-5 flex flex-col sm:flex-row items-center gap-3 max-w-sm mx-auto">
              <button type="button" onclick="switchCommunityTab('public')"
                class="w-full py-2.5 px-5 rounded-xl border-2 border-[#C4F135] text-[#C4F135] font-bold text-xs sm:text-sm hover:bg-[#C4F135]/10 transition cursor-pointer">
                Temukan Komunitas
              </button>
              <a href="{{ route('communities.create') }}"
                class="w-full py-2.5 px-5 rounded-xl bg-[#C4F135] text-[#162536] font-bold text-xs sm:text-sm hover:brightness-95 transition">
                Buat Komunitas
              </a>
            </div>
          </div>
        @else
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
            @foreach ($myCommunities as $community)
              <article onclick="bukaDetailKomunitas({{ $community->id }}, 'my')"
                class="group relative h-[175px] sm:h-[195px] rounded-[20px] overflow-hidden bg-[#162536] shadow-md cursor-pointer">
                <img
                  src="{{ $community->banner_url ?? 'https://placehold.co/800x450/22364A/C4F135?text=' . urlencode($community->name) }}"
                  alt="{{ $community->name }}"
                  class="absolute inset-0 w-full h-full object-cover opacity-65 group-hover:scale-105 transition-transform duration-300"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-black/15"></div>

                <div class="relative z-10 h-full p-4 sm:p-5 flex flex-col justify-between">
                  <div class="flex justify-between items-start">
                    <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-black/50 text-[#C4F135] border border-[#C4F135]/30">
                      {{ (int) $community->owner_id === (int) auth()->id() ? 'Owner' : 'Anggota' }}
                    </span>
                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-black/50 text-white/90">
                      {{ $community->is_public ? 'Publik' : 'Privat' }}
                    </span>
                  </div>

                  <div>
                    <h2 class="text-white text-xl sm:text-2xl font-bold leading-snug truncate">
                      {{ $community->name }}
                    </h2>

                    <div class="mt-1.5 flex items-center gap-2 text-white text-xs sm:text-sm font-semibold">
                      <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white shrink-0" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                      </svg>
                      <span>{{ ($community->members_count ?? $community->members->count()) + 1 }} Anggota</span>
                    </div>

                    <div class="mt-1.5 flex items-center justify-between gap-2">
                      <p class="text-white/95 text-xs sm:text-sm font-medium truncate">
                        {{ $community->description ?? 'Komunitas olahraga aktif' }}
                      </p>

                      <span
                        class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-black/55 border border-white/25 text-white flex items-center justify-center group-hover:bg-[#C4F135] group-hover:text-[#162536] group-hover:border-[#C4F135] transition shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                          stroke-linecap="round" stroke-linejoin="round">
                          <polyline points="9 18 15 12 9 6" />
                        </svg>
                      </span>
                    </div>
                  </div>
                </div>
              </article>
            @endforeach
          </div>
        @endif
      @endguest
    </section>

    <!-- TAB 2: KOMUNITAS PUBLIK (DAPAT DIAKSES GUEST) -->
    <section id="panelPublicCommunities" role="tabpanel" aria-labelledby="tabBtnPublicCommunities"
      class="{{ auth()->check() ? 'hidden' : '' }}">
      <div class="relative mb-5">
        <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400 pointer-events-none">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8" />
            <path d="m21 21-4.3-4.3" />
          </svg>
        </span>
        <input type="text" id="searchKomunitasPublikInput"
          placeholder="Cari komunitas publik atau cabang olahraga..."
          class="w-full bg-[#192838] text-white placeholder-slate-400 text-sm sm:text-[15px] pl-11 pr-4 py-3.5 rounded-xl border border-white/15 focus:outline-none focus:border-[#C4F135] transition" />
      </div>

      <div id="daftarKomunitasPublik" class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
        @foreach ($discoverCommunities as $community)
          <article
            data-title="{{ strtolower($community->name . ' ' . ($community->description ?? '')) }}"
            onclick="bukaDetailKomunitas({{ $community->id }}, 'discover')"
            class="komunitas-publik-item group relative h-[175px] sm:h-[195px] rounded-[20px] overflow-hidden bg-[#162536] shadow-md cursor-pointer">
            <img src="{{ $community->banner_url ?? 'https://placehold.co/800x450/22364A/C4F135?text=' . urlencode($community->name) }}" alt="{{ $community->name }}"
              class="absolute inset-0 w-full h-full object-cover opacity-65 group-hover:scale-105 transition-transform duration-300" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-black/15"></div>

            <div class="relative z-10 h-full p-4 sm:p-5 flex flex-col justify-between">
              <div class="flex justify-between items-start">
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-black/50 text-[#C4F135] border border-[#C4F135]/30">
                  Publik
                </span>
                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-black/50 text-white/90">
                  {{ ($community->members_count ?? $community->members->count()) + 1 }} Anggota
                </span>
              </div>

              <div>
                <h2 class="text-white text-xl sm:text-2xl font-bold leading-snug truncate">
                  {{ $community->name }}
                </h2>

                <div class="mt-2 flex items-center justify-between gap-2">
                  <p class="text-white/95 text-xs sm:text-sm font-medium truncate">
                    {{ $community->description ?? 'Komunitas olahraga terbuka untuk umum' }}
                  </p>

                  <span
                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-black/55 border border-white/25 text-white flex items-center justify-center group-hover:bg-[#C4F135] group-hover:text-[#162536] group-hover:border-[#C4F135] transition shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <polyline points="9 18 15 12 9 6" />
                    </svg>
                  </span>
                </div>
              </div>
            </div>
          </article>
        @endforeach
      </div>

      <p id="emptyCommunitySearchMsg"
        class="{{ $discoverCommunities->isEmpty() ? '' : 'hidden' }} text-center text-slate-300 text-sm py-8">
        Tidak ada komunitas publik yang tersedia saat ini.
      </p>
    </section>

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
        class="flex flex-col items-center justify-center gap-1 text-[#1E293B] w-16 sm:w-20 cursor-pointer">
        <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"
          stroke-linecap="round" stroke-linejoin="round">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
          <circle cx="9" cy="7" r="4" />
          <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
          <path d="M16 3.13a4 4 0 0 1 0 7.75" />
        </svg>
        <span class="text-[11px] sm:text-xs font-semibold">Komunitas</span>
      </a>

      <div class="w-16 sm:w-20"></div>

      <!-- Floating Action Button (+) diarahkan ke Create Event -->
      <a href="{{ route('events.create') }}"
        aria-label="{{ auth()->check() ? 'Buat Acara Baru' : 'Masuk untuk Membuat Acara' }}"
        class="absolute left-1/2 -translate-x-1/2 -top-7 sm:-top-8 w-[68px] h-[68px] sm:w-[76px] sm:h-[76px] rounded-full bg-[#C4F135] text-[#22364A] flex items-center justify-center shadow-md hover:brightness-95 active:scale-95 transition cursor-pointer">
        <svg class="w-8 h-8 sm:w-9 sm:h-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
          stroke-linecap="round">
          <path d="M12 5v14M5 12h14" />
        </svg>
      </a>

      <a href="{{ route('dues.index') }}"
        class="flex flex-col items-center justify-center gap-1 text-[#8E969E] hover:text-[#374B61] w-16 sm:w-20 cursor-pointer">
        <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"
          stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="9" />
          <polyline points="12 7 12 12 15 15" />
        </svg>
        <span class="text-[11px] sm:text-xs font-semibold">Riwayat</span>
      </a>

      <a href="{{ auth()->check() ? route('profile.show') : $loginUrl }}"
        class="flex flex-col items-center justify-center gap-1 text-[#8E969E] hover:text-[#374B61] w-16 sm:w-20 cursor-pointer">
        <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
          stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="8" r="4" />
          <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
        </svg>
        <span class="text-[11px] sm:text-xs font-medium">{{ auth()->check() ? 'Profil' : 'Masuk' }}</span>
      </a>

    </div>
  </nav>

  <!-- MODAL DETAIL KOMUNITAS (TAB ANGGOTA & TAB AKTIVITAS) -->
  <div id="community-detail-modal" class="fixed inset-0 z-50 hidden items-end md:items-center justify-center">
    <div id="detail-backdrop" class="fixed inset-0 bg-black/55 transition-opacity"></div>

    <div
      class="relative z-10 w-full md:max-w-lg bg-[#F8F9F4] rounded-t-[28px] md:rounded-[28px] px-6 pt-5 pb-8 sm:px-8 sm:pt-6 sm:pb-9 shadow-2xl h-[86dvh] md:h-[80dvh] max-h-[720px] flex flex-col justify-between">

      <div class="flex-1 overflow-y-auto pr-1">
        <!-- Bar Judul Atas Modal -->
        <div class="flex items-center gap-3 pb-4">
          <button type="button" id="close-detail-btn" aria-label="Tutup detail komunitas"
            class="p-1.5 -ml-1.5 text-black hover:bg-black/5 rounded-full transition cursor-pointer shrink-0">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
              stroke-linecap="round">
              <line x1="18" y1="6" x2="6" y2="18" />
              <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
          </button>

          <h2 id="detail-community-name" class="text-xl sm:text-2xl font-bold text-black leading-snug truncate">
            Nama Komunitas
          </h2>
        </div>

        <!-- Card Banner Komunitas Besar (Anti-Pecah) -->
        <div class="w-full h-36 sm:h-44 rounded-2xl overflow-hidden bg-[#162536] shadow-sm border border-black/10 mb-5">
          <img id="detail-community-img" src="" alt="" class="w-full h-full object-cover object-center" />
        </div>

        <!-- Navigasi 2 Tab: Anggota & Aktivitas -->
        <div class="flex items-center justify-around border-b border-black/5 pb-5">
          <button type="button" id="tab-anggota-btn"
            class="flex flex-col items-center gap-1.5 text-[#F46A25] transition cursor-pointer px-4">
            <svg class="w-7 h-7 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
              <circle cx="9" cy="7" r="4" />
              <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
              <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
            <span class="text-sm sm:text-base font-bold">Anggota</span>
          </button>

          <button type="button" id="tab-aktivitas-btn"
            class="flex flex-col items-center gap-1.5 text-[#22364A] hover:text-[#F46A25] transition cursor-pointer px-4">
            <svg class="w-7 h-7 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
              <line x1="16" y1="2" x2="16" y2="6" />
              <line x1="8" y1="2" x2="8" y2="6" />
              <line x1="3" y1="10" x2="21" y2="10" />
              <path d="M14.5 14.5l3 3M17.5 14.5l-3 3" />
            </svg>
            <span class="text-sm sm:text-base font-bold">Aktivitas</span>
          </button>
        </div>

        <!-- KONTEN TAB 1: ANGGOTA -->
        <div id="tab-anggota-panel" class="pt-5">
          <section>
            <h3 class="text-base sm:text-lg font-bold text-black">Host / Pembuat</h3>
            <div id="detail-hosts" class="mt-3 flex items-center gap-3"></div>
          </section>

          <section class="mt-6">
            <h3 class="text-base sm:text-lg font-bold text-black">Anggota</h3>
            <div id="detail-members" class="mt-3.5 grid grid-cols-4 gap-3 sm:gap-4"></div>
          </section>
        </div>

        <!-- KONTEN TAB 2: AKTIVITAS -->
        <div id="tab-aktivitas-panel" class="hidden pt-6 space-y-4">
          <p id="detail-desc" class="text-sm text-slate-600 leading-relaxed"></p>
          <div id="detail-events-list" class="space-y-3"></div>
        </div>
      </div>

      <!-- Tombol Bawah Modal -->
      <div class="pt-5">
        @auth
          <div id="join-community-trigger-wrapper" class="hidden">
            <button type="button" onclick="openJoinConfirmModal()"
              class="w-full py-3.5 sm:py-4 px-6 rounded-[14px] bg-[#F46A25] hover:bg-[#e25d1b] text-white font-bold text-base sm:text-lg shadow-lg shadow-[#F46A25]/30 active:scale-[0.99] transition cursor-pointer">
              Gabung Komunitas
            </button>
          </div>

          <a id="create-event-from-community-btn" href="#"
            class="hidden block text-center w-full py-3.5 sm:py-4 px-6 rounded-[14px] bg-[#22364A] text-[#C4F135] font-bold text-base sm:text-lg transition">
            + Buat Jadwal Acara di Komunitas Ini
          </a>
        @else
          <a id="guest-login-join-btn" href="{{ $loginUrl }}"
            class="block text-center w-full py-3.5 sm:py-4 px-6 rounded-[14px] bg-[#22364A] text-[#C4F135] font-bold text-base sm:text-lg hover:brightness-110 transition">
            Masuk untuk Bergabung
          </a>
        @endauth
      </div>
    </div>
  </div>

  <!-- MODAL KONFIRMASI GABUNG KOMUNITAS -->
  @auth
    <div id="join-confirm-modal" class="fixed inset-0 z-[60] hidden items-center justify-center px-5">
      <div onclick="closeJoinConfirmModal()" class="fixed inset-0 bg-black/65 backdrop-blur-[1px]"></div>

      <div class="relative z-10 w-full max-w-sm bg-[#22364A] border border-white/15 rounded-[24px] p-5 sm:p-6 text-white shadow-2xl text-center">
        <!-- Card Banner Lebar agar tidak pecah -->
        <div class="w-full h-32 sm:h-36 rounded-2xl overflow-hidden border border-white/15 bg-[#162536] shadow-md">
          <img id="confirm-join-img" src="" alt="" class="w-full h-full object-cover object-center" />
        </div>

        <h3 class="mt-4 text-lg sm:text-xl font-bold text-white">
          Gabung ke Komunitas?
        </h3>
        <p class="mt-1.5 text-xs sm:text-sm text-white/80 leading-relaxed">
          Kamu akan bergabung ke <strong id="confirm-join-name" class="text-[#C4F135]">Nama Komunitas</strong> dan dapat mengikuti jadwal olahraga bersama anggota lainnya.
        </p>

        <form id="join-community-form" method="POST" action="" class="mt-6 grid grid-cols-2 gap-2.5">
          @csrf
          <button type="button" onclick="closeJoinConfirmModal()"
            class="py-3 px-4 rounded-xl bg-white/10 hover:bg-white/15 text-white font-bold text-xs sm:text-sm transition cursor-pointer">
            Batal
          </button>
          <button type="submit"
            class="py-3 px-4 rounded-xl bg-[#C4F135] hover:brightness-95 text-[#162536] font-bold text-xs sm:text-sm shadow-md transition cursor-pointer">
            Ya, Gabung
          </button>
        </form>
      </div>
    </div>
  @endauth

  <!-- POP-UP SUKSES BERGABUNG / KOMUNITAS DIBUAT -->
  @if (session('join_success') || session('community_created'))
    <div id="success-popup" class="fixed inset-0 z-[60] flex items-center justify-center px-5">
      <div class="fixed inset-0 bg-black/60 backdrop-blur-[1px]"></div>

      <div class="relative z-10 w-full max-w-xs sm:max-w-sm bg-white rounded-[24px] p-6 sm:p-7 text-center shadow-2xl">
        <div class="w-16 h-16 mx-auto rounded-full bg-[#C4F135] text-[#162536] flex items-center justify-center shadow-sm">
          <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
            stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12" />
          </svg>
        </div>

        <h3 class="mt-4 text-lg sm:text-xl font-bold text-[#162536]">
          {{ session('community_created') ? 'Komunitas Berhasil Dibuat!' : 'Berhasil Bergabung!' }}
        </h3>
        <p class="mt-1.5 text-sm sm:text-base text-[#475569] leading-relaxed">
          {{ session('join_success') ?? 'Komunitas ' . session('community_created') . ' siap digunakan.' }}
        </p>

        @if (session('community_created'))
          <a href="{{ route('events.create') }}"
            class="mt-5 block w-full py-3 px-5 rounded-xl bg-[#F46A25] text-white font-bold text-sm sm:text-base transition">
            Buat Acara Baru
          </a>
        @endif

        <button type="button" onclick="document.getElementById('success-popup').remove()"
          class="mt-3 w-full py-3 px-5 rounded-xl bg-[#22364A] hover:bg-[#162536] text-white font-semibold text-sm sm:text-base transition cursor-pointer">
          Tutup
        </button>
      </div>
    </div>
  @endif
@endsection

@push('scripts')
  @php
    $resolveAvatar = fn ($u) => $u?->profile_url
        ? (str_starts_with($u->profile_url, 'http') ? $u->profile_url : asset('storage/' . ltrim($u->profile_url, '/')))
        : null;

    $getInitials = fn (?string $name) => collect(explode(' ', trim((string) $name)))
        ->filter()
        ->take(2)
        ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
        ->join('') ?: 'U';

    $formatCommunity = fn ($c) => [
        'id'               => $c->id,
        'name'             => $c->name,
        'slug'             => $c->slug,
        'description'      => $c->description,
        'banner'           => $c->banner_url ?? 'https://placehold.co/800x450/22364A/C4F135?text=' . urlencode($c->name),
        'join_url'         => route('communities.join', $c->slug),
        'create_event_url' => route('events.create', ['community_id' => $c->id]),
        'owner'            => [
            'name'     => $c->owner?->name ?? 'Host',
            'initials' => $getInitials($c->owner?->name ?? 'Host'),
            'avatar'   => $resolveAvatar($c->owner),
        ],
        'members'          => $c->relationLoaded('members')
            ? $c->members->map(fn ($m) => [
                'name'     => $m->name,
                'initials' => $getInitials($m->name),
                'avatar'   => $resolveAvatar($m),
            ])->values()
            : [],
        'events'           => $c->relationLoaded('events')
            ? $c->events->map(fn ($e) => [
                'name'     => $e->name,
                'location' => $e->location,
                'time'     => $e->start_time->translatedFormat('d M Y • H:i') . ' WIB',
            ])->values()
            : [],
    ];

    $allCommunitiesJson = $myCommunities->toBase()->map($formatCommunity)
        ->merge($discoverCommunities->toBase()->map($formatCommunity))
        ->keyBy('id');
  @endphp

  <script>
    const communitiesData = @json($allCommunitiesJson);
    let selectedCommunityForJoin = null;

    // Switch Tab Komunitas Saya vs Komunitas Publik
    const tabBtnMy = document.getElementById('tabBtnMyCommunities');
    const tabBtnPublic = document.getElementById('tabBtnPublicCommunities');
    const panelMy = document.getElementById('panelMyCommunities');
    const panelPublic = document.getElementById('panelPublicCommunities');

    const activeCommTabClasses = ['bg-[#C4F135]', 'text-[#22364A]', 'font-bold', 'shadow-xs'];
    const inactiveCommTabClasses = ['text-slate-300', 'hover:text-white', 'font-semibold'];

    function switchCommunityTab(tabName) {
      const isMy = tabName === 'my';
      panelMy.classList.toggle('hidden', !isMy);
      panelPublic.classList.toggle('hidden', isMy);
      tabBtnMy.setAttribute('aria-selected', isMy);
      tabBtnPublic.setAttribute('aria-selected', !isMy);

      if (isMy) {
        tabBtnMy.classList.add(...activeCommTabClasses);
        tabBtnMy.classList.remove(...inactiveCommTabClasses);
        tabBtnPublic.classList.remove(...activeCommTabClasses);
        tabBtnPublic.classList.add(...inactiveCommTabClasses);
      } else {
        tabBtnPublic.classList.add(...activeCommTabClasses);
        tabBtnPublic.classList.remove(...inactiveCommTabClasses);
        tabBtnMy.classList.remove(...activeCommTabClasses);
        tabBtnMy.classList.add(...inactiveCommTabClasses);
      }
    }

    // Pencarian Komunitas Publik
    const searchCommunityInput = document.getElementById('searchKomunitasPublikInput');
    const publicCommunityItems = document.querySelectorAll('.komunitas-publik-item');
    const emptyCommunityMsg = document.getElementById('emptyCommunitySearchMsg');

    searchCommunityInput?.addEventListener('input', function () {
      const keyword = this.value.toLowerCase().trim();
      let visibleCount = 0;

      publicCommunityItems.forEach((item) => {
        const text = (item.dataset.title + ' ' + item.textContent).toLowerCase();
        const match = text.includes(keyword);
        item.classList.toggle('hidden', !match);
        if (match) visibleCount++;
      });

      if (emptyCommunityMsg) {
        emptyCommunityMsg.classList.toggle('hidden', visibleCount > 0);
      }
    });

    // Modal Detail Komunitas
    const detailModal = document.getElementById('community-detail-modal');
    function bukaDetailKomunitas(id, source) {
      const data = communitiesData[id];
      if (!data) return;

      selectedCommunityForJoin = data;

      document.getElementById('detail-community-img').src = data.banner;
      document.getElementById('detail-community-name').textContent = data.name;
      document.getElementById('detail-desc').textContent = data.description || 'Tidak ada deskripsi.';

      // Avatar Host Bulat (Bentuk Awal + Foto Profil jika ada)
      const ownerAvatarHtml = data.owner.avatar
        ? `<img src="${data.owner.avatar}" alt="${data.owner.name}" class="w-full h-full object-cover object-center" />`
        : `${data.owner.initials}`;

      document.getElementById('detail-hosts').innerHTML = `
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-full bg-[#22364A] text-[#C4F135] font-bold flex items-center justify-center text-sm overflow-hidden shrink-0">
            ${ownerAvatarHtml}
          </div>
          <span class="font-bold text-sm text-[#162536]">${data.owner.name}</span>
        </div>
      `;

      // Avatar Anggota Bulat (Bentuk Awal + Foto Profil jika ada)
      const membersEl = document.getElementById('detail-members');
      membersEl.innerHTML = data.members.length
        ? data.members.map((m) => {
            const memberAvatarHtml = m.avatar
              ? `<img src="${m.avatar}" alt="${m.name}" class="w-full h-full object-cover object-center" />`
              : `${m.initials}`;

            return `
              <div class="flex flex-col items-center text-center">
                <div class="w-11 h-11 rounded-full bg-slate-200 text-[#162536] font-bold flex items-center justify-center text-xs overflow-hidden">
                  ${memberAvatarHtml}
                </div>
                <span class="mt-1 text-xs font-medium text-slate-700 truncate w-full">${m.name}</span>
              </div>
            `;
          }).join('')
        : '<p class="col-span-4 text-xs text-slate-500">Belum ada anggota tambahan.</p>';

      const eventsEl = document.getElementById('detail-events-list');
      eventsEl.innerHTML = data.events.length
        ? data.events.map((ev) => `
            <div class="p-3.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm">
              <p class="font-bold text-[#162536]">${ev.name}</p>
              <p class="text-slate-500 mt-0.5">${ev.time} • ${ev.location}</p>
            </div>
          `).join('')
        : '<p class="text-xs text-slate-500">Belum ada jadwal kegiatan terbaru.</p>';

      const joinTriggerWrapper = document.getElementById('join-community-trigger-wrapper');
      const createEventBtn = document.getElementById('create-event-from-community-btn');

      if (joinTriggerWrapper && createEventBtn) {
        if (source === 'discover') {
          joinTriggerWrapper.classList.remove('hidden');
          createEventBtn.classList.add('hidden');
        } else {
          createEventBtn.href = data.create_event_url;
          createEventBtn.classList.remove('hidden');
          joinTriggerWrapper.classList.add('hidden');
        }
      }

      detailModal.classList.remove('hidden');
      detailModal.classList.add('flex');
    }

    function tutupDetailKomunitas() {
      detailModal.classList.add('hidden');
      detailModal.classList.remove('flex');
    }
    document.getElementById('close-detail-btn')?.addEventListener('click', tutupDetailKomunitas);
    document.getElementById('detail-backdrop')?.addEventListener('click', tutupDetailKomunitas);

    // Modal Konfirmasi Gabung Komunitas
    const joinConfirmModal = document.getElementById('join-confirm-modal');
    function openJoinConfirmModal() {
      if (!selectedCommunityForJoin || !joinConfirmModal) return;

      document.getElementById('confirm-join-img').src = selectedCommunityForJoin.banner;
      document.getElementById('confirm-join-name').textContent = selectedCommunityForJoin.name;
      document.getElementById('join-community-form').action = selectedCommunityForJoin.join_url;

      joinConfirmModal.classList.remove('hidden');
      joinConfirmModal.classList.add('flex');
    }

    function closeJoinConfirmModal() {
      if (!joinConfirmModal) return;
      joinConfirmModal.classList.add('hidden');
      joinConfirmModal.classList.remove('flex');
    }

    // Tab Anggota vs Aktivitas
    const tabAnggotaBtn = document.getElementById('tab-anggota-btn');
    const tabAktivitasBtn = document.getElementById('tab-aktivitas-btn');
    const panelAnggota = document.getElementById('tab-anggota-panel');
    const panelAktivitas = document.getElementById('tab-aktivitas-panel');

    tabAnggotaBtn?.addEventListener('click', () => {
      tabAnggotaBtn.classList.replace('text-[#22364A]', 'text-[#F46A25]');
      tabAktivitasBtn.classList.replace('text-[#F46A25]', 'text-[#22364A]');
      panelAnggota.classList.remove('hidden');
      panelAktivitas.classList.add('hidden');
    });

    tabAktivitasBtn?.addEventListener('click', () => {
      tabAktivitasBtn.classList.replace('text-[#22364A]', 'text-[#F46A25]');
      tabAnggotaBtn.classList.replace('text-[#F46A25]', 'text-[#22364A]');
      panelAktivitas.classList.remove('hidden');
      panelAnggota.classList.add('hidden');
    });
  </script>
@endpush