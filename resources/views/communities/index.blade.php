@extends('layouts.app')

@section('title', 'Komunitas Saya - Manajemen Komunitas Olahraga')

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

    <h1 class="text-[28px] sm:text-4xl font-bold text-[#374B61] leading-tight tracking-tight">
      Komunitas saya
    </h1>
  </header>

  @if ($myCommunities->isEmpty())
    <!-- KONTEN UTAMA: KOSONG (Dari komunitas.html) -->
    <main
      class="flex-1 bg-[#22364A] rounded-t-[28px] sm:rounded-t-[36px] px-6 sm:px-12 flex flex-col items-center justify-center text-center pb-20">
      <p class="text-white text-[15px] sm:text-lg font-semibold leading-relaxed max-w-[280px] sm:max-w-md">
        Kamu belum tergabung di komunitas nih.<br />
        Buat atau temukan komunitas olahragamu!
      </p>

      <div class="mt-6 sm:mt-8 flex flex-col sm:flex-row items-center gap-3 w-full max-w-xs sm:max-w-md justify-center">
        <button type="button" id="open-discover-btn"
          class="w-full py-3 sm:py-3.5 px-6 rounded-xl border-2 border-[#C4F135] text-[#C4F135] font-medium text-[15px] sm:text-base hover:bg-[#C4F135]/10 active:scale-[0.98] transition cursor-pointer">
          + Temukan Komunitas
        </button>

        <a href="{{ route('communities.create') }}"
          class="w-full py-3 sm:py-3.5 px-6 rounded-xl bg-[#C4F135] text-[#162536] font-bold text-[15px] sm:text-base hover:brightness-95 transition">
          Buat Baru
        </a>
      </div>
    </main>
  @else
    <!-- KONTEN UTAMA: BERISI (Dari komunitas_berisi.html) -->
    <main class="flex-1 bg-[#22364A] rounded-t-[28px] sm:rounded-t-[36px] px-4 pt-5 pb-24 sm:px-8 sm:pt-7 md:px-12">

      <!-- Baris Tombol Aksi Atas -->
      <div class="mb-5 flex items-center justify-between gap-3">
        <button type="button" id="open-discover-btn"
          class="inline-flex items-center gap-2.5 text-[#F46A25] hover:opacity-85 active:scale-[0.98] transition cursor-pointer">
          <span
            class="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-[#F46A25] text-white flex items-center justify-center shadow-sm">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8"
              stroke-linecap="round">
              <path d="M12 5v14M5 12h14" />
            </svg>
          </span>
          <span class="text-[15px] sm:text-base font-bold tracking-wide">Cari Komunitas</span>
        </button>

        <a href="{{ route('events.create') }}"
          class="px-3.5 py-2 rounded-xl bg-[#C4F135] text-[#162536] text-xs sm:text-sm font-bold hover:brightness-95 transition">
          + Buat Jadwal Acara
        </a>
      </div>

      <!-- Grid Daftar Komunitas Saya -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
        @foreach ($myCommunities as $community)
          <article
            onclick="bukaDetailKomunitas({{ $community->id }}, 'my')"
            class="group relative h-[175px] sm:h-[195px] rounded-[20px] overflow-hidden bg-[#162536] shadow-md cursor-pointer">
            <img src="{{ $community->banner_url ?? asset('assets/img/futsal.jpg') }}" alt="{{ $community->name }}"
              class="absolute inset-0 w-full h-full object-cover opacity-65 group-hover:scale-105 transition-transform duration-300" />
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
                  <span>{{ $community->members_count + 1 }}</span>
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
    </main>
  @endif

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

      <!-- Floating Action Button (+) -->
      <a href="{{ route('communities.create') }}" aria-label="Buat Komunitas Baru"
        class="absolute left-1/2 -translate-x-1/2 -top-7 sm:-top-8 w-[68px] h-[68px] sm:w-[76px] sm:h-[76px] rounded-full bg-[#C4F135] text-[#22364A] flex items-center justify-center shadow-md hover:brightness-95 active:scale-95 transition cursor-pointer">
        <svg class="w-8 h-8 sm:w-9 sm:h-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
          stroke-linecap="round">
          <path d="M12 5v14M5 12h14" />
        </svg>
      </a>

      <a href="#"
        class="flex flex-col items-center justify-center gap-1 text-[#8E969E] hover:text-[#374B61] w-16 sm:w-20 cursor-pointer">
        <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
          stroke-linecap="round" stroke-linejoin="round">
          <rect x="2" y="6" width="16" height="10" rx="1.5" />
          <circle cx="10" cy="11" r="2" />
          <path d="M6 19h14a2 2 0 0 0 2-2V9" />
        </svg>
        <span class="text-[11px] sm:text-xs font-medium">Iuran</span>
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

  <!-- MODAL 1: TEMUKAN KOMUNITAS BARU -->
  <div id="discover-modal" class="fixed inset-0 z-40 hidden items-end md:items-center justify-center">
    <div id="discover-backdrop" class="fixed inset-0 bg-black/55 transition-opacity"></div>

    <div
      class="relative z-10 w-full md:max-w-lg bg-[#F8F9F4] rounded-t-[28px] md:rounded-[28px] px-6 pt-6 pb-7 sm:px-8 sm:pt-7 sm:pb-8 shadow-2xl h-[82dvh] md:h-[75dvh] max-h-[680px] flex flex-col justify-between">

      <div class="flex-1 overflow-y-auto pr-1">
        <div class="relative flex items-center justify-center pb-7">
          <button type="button" id="close-discover-btn" aria-label="Tutup"
            class="absolute left-0 p-1.5 -ml-1.5 text-black hover:bg-black/5 rounded-full transition cursor-pointer">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
              stroke-linecap="round">
              <line x1="18" y1="6" x2="6" y2="18" />
              <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
          </button>

          <h2 class="text-[18px] sm:text-xl font-bold text-black tracking-tight">
            Temukan Komunitas Baru
          </h2>
        </div>

        <div id="new-community-list" class="space-y-5">
          @forelse ($discoverCommunities as $community)
            <div data-name="{{ strtolower($community->name . ' ' . $community->description) }}"
              onclick="bukaDetailKomunitas({{ $community->id }}, 'discover')"
              class="discover-item flex items-center justify-between gap-3 p-3 rounded-2xl bg-white border border-slate-200/80 hover:border-[#22364A] transition cursor-pointer">
              <div class="flex items-center gap-3.5 min-w-0">
                <img src="{{ $community->banner_url ?? asset('assets/img/futsal.jpg') }}" alt="{{ $community->name }}"
                  class="w-12 h-12 rounded-full object-cover bg-slate-200 shrink-0" />
                <div class="min-w-0">
                  <h3 class="text-base font-bold text-[#162536] truncate">{{ $community->name }}</h3>
                  <p class="text-xs text-slate-500 truncate">{{ $community->members_count + 1 }} Anggota • {{ $community->description }}</p>
                </div>
              </div>

              <span class="px-3 py-1.5 rounded-xl bg-[#22364A] text-[#C4F135] text-xs font-bold shrink-0">
                Lihat
              </span>
            </div>
          @empty
            <p class="text-center text-slate-500 text-sm py-8">Belum ada komunitas publik baru yang tersedia.</p>
          @endforelse
        </div>
      </div>

      <div class="pt-4 mt-2 bg-[#F8F9F4]">
        <div class="relative flex items-center">
          <svg class="w-5 h-5 text-[#8E969E] absolute left-3.5 pointer-events-none" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
          </svg>

          <input id="discover-search-input" type="text" placeholder="Cari komunitas" autocomplete="off"
            class="w-full h-[42px] sm:h-[46px] pl-11 pr-4 rounded-xl bg-transparent border border-[#8E969E]/70 text-[#162536] placeholder-[#8E969E] text-[15px] focus:outline-none focus:border-[#22364A] focus:ring-2 focus:ring-[#22364A]/15 transition" />
        </div>
      </div>

    </div>
  </div>

  <!-- MODAL 2: DETAIL KOMUNITAS (TAB ANGGOTA & TAB AKTIVITAS) -->
  <div id="community-detail-modal" class="fixed inset-0 z-50 hidden items-end md:items-center justify-center">
    <div id="detail-backdrop" class="fixed inset-0 bg-black/55 transition-opacity"></div>

    <div
      class="relative z-10 w-full md:max-w-lg bg-[#F8F9F4] rounded-t-[28px] md:rounded-[28px] px-6 pt-5 pb-8 sm:px-8 sm:pt-6 sm:pb-9 shadow-2xl h-[84dvh] md:h-[78dvh] max-h-[700px] flex flex-col justify-between">

      <div class="flex-1 overflow-y-auto pr-1">
        <div class="flex items-center gap-3.5 pb-6">
          <button type="button" id="close-detail-btn" aria-label="Tutup detail komunitas"
            class="p-1.5 -ml-1.5 text-black hover:bg-black/5 rounded-full transition cursor-pointer shrink-0">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
              stroke-linecap="round">
              <line x1="18" y1="6" x2="6" y2="18" />
              <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
          </button>

          <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full overflow-hidden bg-[#D6D9DE] shrink-0 shadow-sm">
            <img id="detail-community-img" src="" alt="" class="w-full h-full object-cover" />
          </div>

          <h2 id="detail-community-name" class="text-xl sm:text-2xl font-semibold text-black leading-snug truncate">
            Nama Komunitas
          </h2>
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

      <!-- Tombol Minta Bergabung (Untuk Discover) / Buat Jadwal (Untuk Komunitas Saya) -->
      <div class="pt-5">
        <form id="join-community-form" method="POST" action="" class="hidden">
          @csrf
          <button type="submit"
            class="w-full py-3.5 sm:py-4 px-6 rounded-[14px] bg-[#F46A25] hover:bg-[#e25d1b] text-white font-bold text-base sm:text-lg shadow-lg shadow-[#F46A25]/30 active:scale-[0.99] transition cursor-pointer">
            Gabung Komunitas
          </button>
        </form>

        <a id="create-event-from-community-btn" href="#"
          class="hidden block text-center w-full py-3.5 sm:py-4 px-6 rounded-[14px] bg-[#22364A] text-[#C4F135] font-bold text-base sm:text-lg transition">
          + Buat Jadwal Acara di Komunitas Ini
        </a>
      </div>
    </div>
  </div>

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
    $formatCommunity = fn ($c) => [
        'id'               => $c->id,
        'name'             => $c->name,
        'slug'             => $c->slug,
        'description'      => $c->description,
        'banner'           => $c->banner_url ?? asset('assets/img/futsal.jpg'),
        'join_url'         => route('communities.join', $c->slug),
        'create_event_url' => route('events.create', ['community_id' => $c->id]),
        'owner'            => $c->owner?->name ?? 'Host',
        'members'          => $c->members->pluck('name')->values(),
        'events'           => $c->relationLoaded('events')
            ? $c->events->map(fn ($e) => [
                'name'     => $e->name,
                'location' => $e->location,
                'time'     => $e->start_time->translatedFormat('d M Y • H:i') . ' WIB',
            ])->values()
            : [],
    ];

    // Tambahkan ->toBase() agar tidak memakai Eloquent\Collection::merge()
    $allCommunitiesJson = $myCommunities->toBase()->map($formatCommunity)
        ->merge($discoverCommunities->toBase()->map($formatCommunity))
        ->keyBy('id');
  @endphp

  <script>
    const communitiesData = @json($allCommunitiesJson);

    // Modal Discover
    const discoverModal = document.getElementById('discover-modal');
    document.getElementById('open-discover-btn')?.addEventListener('click', () => {
      discoverModal.classList.remove('hidden');
      discoverModal.classList.add('flex');
    });
    document.getElementById('close-discover-btn')?.addEventListener('click', () => {
      discoverModal.classList.add('hidden');
      discoverModal.classList.remove('flex');
    });
    document.getElementById('discover-backdrop')?.addEventListener('click', () => {
      discoverModal.classList.add('hidden');
      discoverModal.classList.remove('flex');
    });

    // Pencarian Discover
    document.getElementById('discover-search-input')?.addEventListener('input', function () {
      const q = this.value.toLowerCase().trim();
      document.querySelectorAll('.discover-item').forEach((el) => {
        el.classList.toggle('hidden', !el.dataset.name.includes(q));
      });
    });

    // Modal Detail Komunitas
    const detailModal = document.getElementById('community-detail-modal');
    function bukaDetailKomunitas(id, source) {
      const data = communitiesData[id];
      if (!data) return;

      document.getElementById('detail-community-img').src = data.banner;
      document.getElementById('detail-community-name').textContent = data.name;
      document.getElementById('detail-desc').textContent = data.description || 'Tidak ada deskripsi.';

      // Render Owner
      document.getElementById('detail-hosts').innerHTML = `
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-full bg-[#22364A] text-[#C4F135] font-bold flex items-center justify-center text-sm">
            ${data.owner.substring(0, 2).toUpperCase()}
          </div>
          <span class="font-bold text-sm text-[#162536]">${data.owner}</span>
        </div>
      `;

      // Render Members
      const membersEl = document.getElementById('detail-members');
      membersEl.innerHTML = data.members.length
        ? data.members.map((m) => `
            <div class="flex flex-col items-center text-center">
              <div class="w-11 h-11 rounded-full bg-slate-200 text-[#162536] font-bold flex items-center justify-center text-xs">
                ${m.substring(0, 2).toUpperCase()}
              </div>
              <span class="mt-1 text-xs font-medium text-slate-700 truncate w-full">${m}</span>
            </div>
          `).join('')
        : '<p class="col-span-4 text-xs text-slate-500">Belum ada anggota tambahan.</p>';

      // Render Aktivitas / Events
      const eventsEl = document.getElementById('detail-events-list');
      eventsEl.innerHTML = data.events.length
        ? data.events.map((ev) => `
            <div class="p-3.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm">
              <p class="font-bold text-[#162536]">${ev.name}</p>
              <p class="text-slate-500 mt-0.5">${ev.time} • ${ev.location}</p>
            </div>
          `).join('')
        : '<p class="text-xs text-slate-500">Belum ada jadwal kegiatan terbaru.</p>';

      // Toggle Tombol Bawah
      const joinForm = document.getElementById('join-community-form');
      const createEventBtn = document.getElementById('create-event-from-community-btn');

      if (source === 'discover') {
        joinForm.action = data.join_url;
        joinForm.classList.remove('hidden');
        createEventBtn.classList.add('hidden');
      } else {
        // Baik owner maupun anggota komunitas yang sudah bergabung dapat membuat acara
        createEventBtn.href = data.create_event_url;
        createEventBtn.classList.remove('hidden');
        joinForm.classList.add('hidden');
      }
    }

    function tutupDetailKomunitas() {
      detailModal.classList.add('hidden');
      detailModal.classList.remove('flex');
    }
    document.getElementById('close-detail-btn')?.addEventListener('click', tutupDetailKomunitas);
    document.getElementById('detail-backdrop')?.addEventListener('click', tutupDetailKomunitas);

    // Tab Anggota vs Aktivitas di Modal Detail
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