@extends('layouts.app')

@section('title', $event->name . ' - Detail Acara')

@section('content')
  @php
    $statusValue = $event->status instanceof \BackedEnum ? $event->status->value : (string) $event->status;
    $isCompleted = in_array($statusValue, ['completed', 'cancelled'], true);
    $activeTab = request('tab', session('active_tab', 'jadwal'));
    $courtExpense = $event->relationLoaded('expenses')
        ? $event->expenses->firstWhere('name', 'Biaya Lapangan')
        : null;
    $globalExpenses = $event->relationLoaded('expenses')
        ? $event->expenses->filter(fn ($e) => $e->name !== 'Biaya Lapangan')
        : collect();
    $matchesList = \Illuminate\Support\Facades\Schema::hasTable('matches')
        ? \Illuminate\Support\Facades\DB::table('matches')->where('event_id', $event->id)->latest()->get()
        : collect();
  @endphp

  <!-- Header Halaman -->
  <header class="px-5 pt-7 pb-6 sm:px-8 sm:pt-9 sm:pb-7 md:px-12 flex items-center justify-between gap-4">
    <div class="flex items-center gap-4 min-w-0">
      <a href="{{ route('home') }}" aria-label="Kembali ke Beranda"
        class="p-1.5 -ml-1.5 text-[#162536] hover:bg-black/5 rounded-full transition cursor-pointer shrink-0">
        <svg class="w-7 h-7 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
          stroke-linecap="round" stroke-linejoin="round">
          <polyline points="15 18 9 12 15 6" />
        </svg>
      </a>

      <div class="min-w-0">
        <h1 class="text-[24px] sm:text-3xl font-bold text-[#374B61] leading-tight tracking-tight truncate">
          {{ $event->name }}
        </h1>
        @if ($isCompleted)
          <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full bg-slate-200 text-slate-700 text-xs font-bold uppercase">
            Acara Berakhir
          </span>
        @endif
      </div>
    </div>

    @if ($isHost && ! $isCompleted)
      <button type="button" id="open-complete-modal-btn"
        class="px-3.5 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-bold shrink-0 shadow-sm transition cursor-pointer">
        Akhiri Acara
      </button>
    @endif
  </header>

  <!-- Konten Utama (Card Biru Gelap) -->
  <main
    class="flex-1 bg-[#22364A] rounded-t-[28px] sm:rounded-t-[36px] px-5 pt-6 pb-9 sm:px-8 sm:pt-8 sm:pb-11 md:px-12 flex flex-col justify-between">

    <div>
      @if (session('success'))
        <div class="mb-5 p-3.5 rounded-xl bg-[#C4F135]/15 border border-[#C4F135]/50 text-[#C4F135] text-xs sm:text-sm font-semibold">
          {{ session('success') }}
        </div>
      @endif

      <!-- Navigasi 5 Tab Atas: Jadwal, Anggota, Pertandingan, Absensi, Biaya -->
      <nav class="grid grid-cols-5 gap-1.5 pb-7 border-b border-white/10">

        <!-- Tab 1: Jadwal -->
        <button type="button" data-tab="jadwal"
          class="main-tab-btn flex flex-col items-center gap-1.5 text-[#C4F135] transition cursor-pointer">
          <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
            <line x1="16" y1="2" x2="16" y2="6" />
            <line x1="8" y1="2" x2="8" y2="6" />
            <line x1="3" y1="10" x2="21" y2="10" />
          </svg>
          <span class="text-[11px] sm:text-sm font-bold">Jadwal</span>
        </button>

        <!-- Tab 2: Anggota -->
        <button type="button" data-tab="anggota"
          class="main-tab-btn flex flex-col items-center gap-1.5 text-white hover:text-[#C4F135] transition cursor-pointer">
          <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
          </svg>
          <span class="text-[11px] sm:text-sm font-bold">Anggota</span>
        </button>

        <!-- Tab 3: Pertandingan -->
        <button type="button" data-tab="pertandingan"
          class="main-tab-btn flex flex-col items-center gap-1.5 text-white hover:text-[#C4F135] transition cursor-pointer">
          <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6" />
            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18" />
            <path d="M4 22h16" />
            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22" />
            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22" />
            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z" />
          </svg>
          <span class="text-[11px] sm:text-sm font-bold">Pertandingan</span>
        </button>

        <!-- Tab 4: Absensi -->
        <button type="button" data-tab="absensi"
          class="main-tab-btn flex flex-col items-center gap-1.5 text-white hover:text-[#C4F135] transition cursor-pointer">
          <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="6" x2="15" y2="6" />
            <line x1="3" y1="12" x2="12" y2="12" />
            <line x1="3" y1="18" x2="9" y2="18" />
            <path d="M14 19l5.5-5.5 2 2L16 21h-2v-2z" />
          </svg>
          <span class="text-[11px] sm:text-sm font-bold">Absensi</span>
        </button>

        <!-- Tab 5: Biaya -->
        <button type="button" data-tab="biaya"
          class="main-tab-btn flex flex-col items-center gap-1.5 text-white hover:text-[#C4F135] transition cursor-pointer">
          <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="6" width="16" height="10" rx="1.5" />
            <circle cx="10" cy="11" r="2" />
            <path d="M6 19h14a2 2 0 0 0 2-2V9" />
          </svg>
          <span class="text-[11px] sm:text-sm font-bold">Biaya</span>
        </button>

      </nav>

      <!-- ==================== PANEL 1: JADWAL ==================== -->
      <section id="panel-jadwal" class="tab-panel pt-6 space-y-6 text-white text-[15px] sm:text-base font-bold">
        <div class="flex items-center gap-4">
          <svg class="w-6 h-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="4" width="18" height="18" rx="2" />
            <line x1="3" y1="10" x2="21" y2="10" />
          </svg>
          <span>{{ $event->start_time->translatedFormat('l, d F Y') }}</span>
        </div>

        <div class="flex items-center gap-4">
          <svg class="w-6 h-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="13" r="8" />
            <path d="M12 9v4l2.5 1.5" />
          </svg>
          <span>{{ $event->start_time->format('H:i') }} - {{ $event->end_time->format('H:i') }} WIB</span>
        </div>

        <div class="flex items-start gap-4">
          <svg class="w-6 h-6 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z" />
          </svg>
          <span class="leading-snug">{{ $event->location }}</span>
        </div>

        @if ($event->description)
          <div class="p-4 rounded-2xl bg-[#192838] text-white/90 text-sm font-normal leading-relaxed">
            {{ $event->description }}
          </div>
        @endif

        @if (! $isHost && ! $isParticipant && ! $isCompleted)
          <form method="POST" action="{{ route('events.join', $event->slug) }}" class="pt-4">
            @csrf
            <button type="submit"
              class="w-full py-3.5 px-6 rounded-xl bg-[#C4F135] hover:brightness-95 text-[#162536] font-bold text-base shadow-md transition cursor-pointer">
              Gabung Acara Ini
            </button>
          </form>
        @endif
      </section>

      <!-- ==================== PANEL 2: ANGGOTA ==================== -->
      <section id="panel-anggota" class="tab-panel hidden pt-6">
        <div>
          <h2 class="text-white text-base sm:text-lg font-bold">Host</h2>
          <div class="mt-3 flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-[#C4F135] text-[#162536] font-bold flex items-center justify-center">
              {{ strtoupper(substr($event->host?->name ?? 'H', 0, 2)) }}
            </div>
            <span class="text-white font-semibold">{{ $event->host?->name ?? 'Host Acara' }}</span>
          </div>
        </div>

        <div class="mt-7">
          <h2 class="text-white text-base sm:text-lg font-bold">
            Peserta Terdaftar ({{ $event->participants->where('user_id', '!=', $event->host_id)->count() }})
          </h2>
          <div class="mt-4 grid grid-cols-3 sm:grid-cols-5 gap-3.5">
            @forelse ($event->participants->where('user_id', '!=', $event->host_id) as $p)
              <div class="flex flex-col items-center text-center">
                <div class="w-12 h-12 rounded-full bg-white/15 text-white font-bold flex items-center justify-center text-sm">
                  {{ strtoupper(substr($p->user?->name ?? 'P', 0, 2)) }}
                </div>
                <span class="mt-1.5 text-xs text-white/90 truncate w-full">{{ $p->user?->name ?? 'Peserta' }}</span>
              </div>
            @empty
              <p class="col-span-full text-sm text-white/60">Belum ada peserta lain yang bergabung.</p>
            @endforelse
          </div>
        </div>
      </section>

      <!-- ==================== PANEL 3: PERTANDINGAN ==================== -->
      <section id="panel-pertandingan" class="tab-panel hidden pt-6 space-y-6">
        <div class="flex items-center justify-between">
          <h2 class="text-white text-base sm:text-lg font-bold">Daftar Pertandingan</h2>
          <span class="text-xs text-[#C4F135] font-semibold">{{ $matchesList->count() }} Match</span>
        </div>

        <!-- Daftar Pertandingan -->
        <div class="space-y-3">
          @forelse ($matchesList as $match)
            <div class="p-4 rounded-2xl bg-[#192838] border border-white/10 flex items-center justify-between gap-3 text-white">
              <span class="font-bold text-sm sm:text-base flex-1 text-right truncate">{{ $match->team_a }}</span>
              <div class="px-3.5 py-1.5 rounded-xl bg-[#C4F135] text-[#162536] font-extrabold text-sm sm:text-base shrink-0">
                {{ $match->score_a }} - {{ $match->score_b }}
              </div>
              <span class="font-bold text-sm sm:text-base flex-1 text-left truncate">{{ $match->team_b }}</span>
            </div>
          @empty
            <p class="text-sm text-white/65 text-center py-6 bg-[#192838]/60 rounded-2xl">
              Belum ada data pertandingan pada acara ini.
            </p>
          @endforelse
        </div>

        <!-- Form Tambah Pertandingan (Khusus Host & Acara Aktif) -->
        @if ($isHost && ! $isCompleted)
          <form method="POST" action="{{ route('events.matches.store', $event->slug) }}"
            class="p-4 rounded-2xl bg-[#162536] border border-white/15 space-y-4">
            @csrf
            <h3 class="text-sm sm:text-base font-bold text-[#C4F135]">+ Catat Hasil Pertandingan</h3>

            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs text-white/80 mb-1">Tim / Pemain A</label>
                <input type="text" name="team_a" placeholder="Contoh: Tim A" required
                  class="w-full h-10 px-3 rounded-lg bg-[#D6D6D3] text-[#162536] text-sm font-medium focus:outline-none" />
              </div>
              <div>
                <label class="block text-xs text-white/80 mb-1">Tim / Pemain B</label>
                <input type="text" name="team_b" placeholder="Contoh: Tim B" required
                  class="w-full h-10 px-3 rounded-lg bg-[#D6D6D3] text-[#162536] text-sm font-medium focus:outline-none" />
              </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs text-white/80 mb-1">Skor A</label>
                <input type="number" name="score_a" value="0" min="0" required
                  class="w-full h-10 px-3 rounded-lg bg-[#D6D6D3] text-[#162536] text-sm font-bold focus:outline-none" />
              </div>
              <div>
                <label class="block text-xs text-white/80 mb-1">Skor B</label>
                <input type="number" name="score_b" value="0" min="0" required
                  class="w-full h-10 px-3 rounded-lg bg-[#D6D6D3] text-[#162536] text-sm font-bold focus:outline-none" />
              </div>
            </div>

            <button type="submit"
              class="w-full py-2.5 px-4 rounded-xl bg-[#C4F135] hover:brightness-95 text-[#162536] font-bold text-sm transition cursor-pointer">
              Simpan Pertandingan
            </button>
          </form>
        @endif
      </section>

      <!-- ==================== PANEL 4: ABSENSI ==================== -->
      <section id="panel-absensi" class="tab-panel hidden pt-6 text-center">
        <div class="w-56 h-56 mx-auto bg-[#192838] border-2 border-dashed border-[#C4F135] rounded-2xl p-4 flex items-center justify-center">
          <img src="{{ asset('assets/img/qr.png') }}" alt="QR Absensi" class="w-full h-full object-contain"
            onerror="this.style.display='none'" />
        </div>
        <p class="mt-4 text-white text-sm font-medium">
          Scan QR di atas untuk konfirmasi kehadiran peserta.
        </p>
      </section>

      <!-- ==================== PANEL 5: BIAYA (TERINTEGRASI API /api/items & /api/item-expenses) ==================== -->
<section id="panel-biaya" class="tab-panel {{ $activeTab === 'biaya' ? '' : 'hidden' }} pt-6 space-y-6">

  @if ($isHost && ! $isCompleted)
    <!-- Form Tambah Item via POST /api/items -->
    <form id="api-create-item-form" class="p-4 sm:p-5 rounded-2xl bg-[#162536] border border-white/15 space-y-4">
      <h2 class="text-base font-bold text-[#C4F135]">+ Tambah Item Biaya</h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-xs text-white/80 mb-1">Nama Item</label>
          <input type="text" id="item-name-input" placeholder="Contoh: Sewa Lapangan / Shuttlecock" required
            class="w-full h-11 px-3.5 rounded-lg bg-[#D6D6D3] text-[#162536] text-sm font-medium focus:outline-none" />
        </div>

        <div>
          <label class="block text-xs text-white/80 mb-1">Harga Satuan (Rp)</label>
          <input type="number" id="item-price-input" min="1" placeholder="50000" required
            class="w-full h-11 px-3.5 rounded-lg bg-[#D6D6D3] text-[#162536] text-sm font-bold focus:outline-none" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-xs text-white/80 mb-1">Tipe Pembagian (`distribution_type`)</label>
          <select id="item-distribution-input"
            class="w-full h-11 px-3 rounded-lg bg-[#D6D6D3] text-[#162536] text-sm font-bold focus:outline-none">
            @foreach (\App\Enum\ItemDistributionType::cases() as $distType)
              <option value="{{ $distType->value }}">
                {{ $distType === \App\Enum\ItemDistributionType::GLOBAL ? 'Global (Bagi Rata Semua Peserta)' : 'Non-Global / Per Pemakaian (' . $distType->value . ')' }}
              </option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="block text-xs text-white/80 mb-1">Qty Awal (Untuk Global)</label>
          <input type="number" id="item-qty-input" value="1" min="1"
            class="w-full h-11 px-3.5 rounded-lg bg-[#D6D6D3] text-[#162536] text-sm font-bold focus:outline-none" />
        </div>
      </div>

      <button type="submit"
        class="w-full py-2.5 px-4 rounded-xl bg-[#C4F135] hover:brightness-95 text-[#162536] font-bold text-sm transition cursor-pointer">
        Simpan Item ke API
      </button>
    </form>
  @endif

  <!-- Daftar Item & Rincian Pemakaian (ItemExpense) -->
  <div class="space-y-3">
    <h3 class="text-white text-sm sm:text-base font-bold">Daftar Item & Pemakaian Peserta</h3>

    @forelse ($items as $item)
      @php
        $isGlobalItem = $item->distribution_type === \App\Enum\ItemDistributionType::GLOBAL;
        $unitPrice = (int) ($item->price ?? $item->amount ?? 0);
      @endphp

      <div class="p-4 rounded-2xl bg-[#192838] border border-white/10 space-y-3 text-white">
        <div class="flex items-start justify-between gap-3">
          <div>
            <div class="flex items-center gap-2">
              <p class="font-bold text-sm sm:text-base">{{ $item->name }}</p>
              <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $isGlobalItem ? 'bg-[#C4F135]/20 text-[#C4F135]' : 'bg-[#F46A25]/25 text-[#F46A25]' }}">
                {{ $isGlobalItem ? 'Global' : 'Per Pemakaian' }}
              </span>
            </div>
            <p class="text-xs text-white/75 mt-0.5">
              Harga: Rp{{ number_format($unitPrice, 0, ',', '.') }}
              @if ($isGlobalItem && isset($item->qty))
                × {{ $item->qty }} = <strong>Rp{{ number_format($unitPrice * $item->qty, 0, ',', '.') }}</strong>
              @endif
            </p>
          </div>

          @if ($isHost && ! $isCompleted)
            <button type="button" onclick="deleteApiItem({{ $item->id }})"
              class="text-xs text-red-400 hover:text-red-300 font-bold px-2 py-1 cursor-pointer">
              Hapus Item
            </button>
          @endif
        </div>

        <!-- Jika Non-Global: Tampilkan daftar pemakaian peserta & form tambah via POST /api/item-expenses -->
        @if (! $isGlobalItem)
          <div class="pt-2.5 border-t border-white/10 space-y-2">
            <p class="text-[11px] text-white/65 font-semibold">Pemakaian Peserta (`item_expenses`):</p>

            @forelse ($item->expenses as $exp)
              <div class="flex items-center justify-between gap-2 bg-[#22364A] px-3 py-2 rounded-xl text-xs">
                <span>{{ $exp->user?->name ?? 'Peserta' }} — <strong>{{ $exp->qty }}x</strong> (Rp{{ number_format($unitPrice * $exp->qty, 0, ',', '.') }})</span>

                @if ($isHost && ! $isCompleted)
                  <div class="flex items-center gap-2">
                    <button type="button" onclick="updateApiExpense({{ $exp->id }}, {{ $exp->qty + 1 }})"
                      class="px-2 py-0.5 rounded bg-[#C4F135] text-[#162536] font-bold cursor-pointer">+1</button>
                    <button type="button" onclick="deleteApiExpense({{ $exp->id }})"
                      class="text-red-400 hover:text-red-300 font-bold cursor-pointer">Hapus</button>
                  </div>
                @endif
              </div>
            @empty
              <p class="text-xs text-white/50 italic">Belum ada peserta yang memakai item ini.</p>
            @endforelse

            @if ($isHost && ! $isCompleted)
              <div class="pt-1 flex items-center gap-2">
                <select id="expense-user-{{ $item->id }}"
                  class="flex-1 h-9 px-2.5 rounded-lg bg-[#D6D6D3] text-[#162536] text-xs font-semibold focus:outline-none">
                  @foreach ($allPlayers as $player)
                    <option value="{{ $player->id }}">{{ $player->name }}</option>
                  @endforeach
                </select>
                <input type="number" id="expense-qty-{{ $item->id }}" value="1" min="1"
                  class="w-16 h-9 px-2 rounded-lg bg-[#D6D6D3] text-[#162536] text-center text-xs font-bold focus:outline-none" />
                <button type="button" onclick="storeApiExpense({{ $item->id }})"
                  class="h-9 px-3 rounded-lg bg-[#F46A25] text-white text-xs font-bold cursor-pointer shrink-0">
                  + Catat
                </button>
              </div>
            @endif
          </div>
        @endif
      </div>
    @empty
      <p class="text-xs sm:text-sm text-white/60 py-4 text-center bg-[#192838]/60 rounded-xl">
        Belum ada item biaya yang ditambahkan.
      </p>
    @endforelse
  </div>

  <!-- Ringkasan Pembagian Akhir -->
  <div class="p-4 sm:p-5 rounded-2xl bg-[#162536] border border-[#C4F135]/40 space-y-4 text-white">
    <div class="space-y-1.5 text-xs sm:text-sm">
      <div class="flex justify-between">
        <span class="text-white/75">Total Item Global:</span>
        <span class="font-bold">Rp{{ number_format($breakdown['total_global'], 0, ',', '.') }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-white/75">Total Item Pemakaian Peserta:</span>
        <span class="font-bold">Rp{{ number_format($breakdown['total_personal'], 0, ',', '.') }}</span>
      </div>
      <div class="flex justify-between pt-2 border-t border-white/15 text-base font-bold text-[#C4F135]">
        <span>Total Keseluruhan:</span>
        <span>Rp{{ number_format($breakdown['grand_total'], 0, ',', '.') }}</span>
      </div>
    </div>

    <div class="pt-2 border-t border-white/15 space-y-2.5">
  <p class="text-xs font-bold text-white/90 uppercase tracking-wide">Rincian Tagihan Per Orang:</p>

  @foreach ($breakdown['per_player'] as $row)
    <div class="p-3 rounded-xl bg-[#22364A] flex items-center justify-between gap-3 text-xs sm:text-sm">
      <div class="min-w-0">
        <div class="flex items-center gap-2">
          <p class="font-bold truncate">{{ $row['user']->name }} {{ $row['is_host'] ? '(Host)' : '' }}</p>

          @if ($row['total'] > 0)
            @if ($row['is_paid'])
              <span class="px-2 py-0.5 rounded bg-[#C4F135]/20 text-[#C4F135] text-[10px] font-bold uppercase shrink-0">
                Lunas
              </span>
            @else
              <span class="px-2 py-0.5 rounded bg-amber-400/20 text-amber-300 text-[10px] font-bold uppercase shrink-0">
                Belum Bayar
              </span>
            @endif
          @endif
        </div>

        <p class="text-[11px] text-white/65 mt-0.5">
          Global: Rp{{ number_format($row['global_share'], 0, ',', '.') }} •
          Item Pribadi: Rp{{ number_format($row['item_share'], 0, ',', '.') }}
        </p>
      </div>

      <div class="flex items-center gap-2.5 shrink-0">
        <span class="font-extrabold text-[#C4F135]">
          Rp{{ number_format($row['total'], 0, ',', '.') }}
        </span>

        @if ($isHost && $row['total'] > 0)
          <form method="POST" action="{{ route('events.users.pay', [$event->slug, $row['user']->id]) }}">
            @csrf
            <input type="hidden" name="amount" value="{{ $row['total'] }}" />
            <button type="submit"
              class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition cursor-pointer {{ $row['is_paid'] ? 'bg-white/10 text-white/75 hover:bg-white/20' : 'bg-[#C4F135] text-[#162536] hover:brightness-95' }}">
              {{ $row['is_paid'] ? 'Batal Lunas' : 'Tandai Lunas' }}
            </button>
          </form>
        @endif
      </div>
    </div>
  @endforeach
</div>

    @if ($isHost && ! $isCompleted)
      <form method="POST" action="{{ route('events.calculate', $event->slug) }}" class="pt-2 space-y-3">
        @csrf
        <label class="inline-flex items-center gap-2 text-xs sm:text-sm cursor-pointer select-none">
          <input type="checkbox" name="include_host" value="1" checked class="w-4 h-4 rounded accent-[#C4F135]" />
          <span>Sertakan Host dalam pembagian biaya Global</span>
        </label>

        <button type="submit"
          class="w-full py-3.5 px-5 rounded-xl bg-[#C4F135] hover:brightness-95 text-[#162536] font-bold text-sm sm:text-base shadow-md transition cursor-pointer">
          Terapkan Tagihan ke Daftar Iuran
        </button>
      </form>
    @endif
  </div>
</section>

    </div>
  </main>

  <!-- POP-UP KONFIRMASI AKHIRI ACARA -->
  @if ($isHost && ! $isCompleted)
    <div id="complete-event-modal" class="fixed inset-0 z-50 hidden items-center justify-center px-5">
      <div id="complete-backdrop" class="fixed inset-0 bg-black/60 backdrop-blur-[1px]"></div>

      <div class="relative z-10 w-full max-w-xs sm:max-w-sm bg-white rounded-[24px] p-6 sm:p-7 text-center shadow-2xl">
        <h3 class="text-lg sm:text-xl font-bold text-[#162536]">
          Akhiri Acara Sekarang?
        </h3>
        <p class="mt-2 text-sm text-[#475569] leading-relaxed">
          Setelah acara diakhiri, pendaftaran peserta ditutup dan tagihan iuran akhir akan dikunci.
        </p>

        <form method="POST" action="{{ route('events.complete', $event->slug) }}" class="mt-6 grid grid-cols-2 gap-3">
          @csrf
          <button type="button" id="cancel-complete-btn"
            class="w-full py-3 px-4 rounded-xl bg-slate-200 hover:bg-slate-300 text-[#162536] font-bold text-sm transition cursor-pointer">
            Batal
          </button>

          <button type="submit"
            class="w-full py-3 px-4 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm transition cursor-pointer">
            Ya, Akhiri
          </button>
        </form>
      </div>
    </div>
  @endif
@endsection

@push('scripts')
  <script>
    const EVENT_ID = {{ (int) $event->id }};
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    async function apiRequest(url, method = 'GET', body = null) {
      const options = {
        method,
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': CSRF_TOKEN,
          'X-Requested-With': 'XMLHttpRequest',
        },
        credentials: 'same-origin',
      };
      if (body) options.body = JSON.stringify(body);

      const res = await fetch(url, options);
      if (!res.ok) {
        const err = await res.json().catch(() => ({}));
        alert(err.message || 'Terjadi kesalahan saat memproses data ke API.');
        throw new Error(err.message || 'API Error');
      }
      return res.status === 204 ? null : res.json();
    }

    // 1. POST /api/items
    document.getElementById('api-create-item-form')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const payload = {
        event_id: EVENT_ID,
        name: document.getElementById('item-name-input').value,
        price: parseInt(document.getElementById('item-price-input').value, 10),
        amount: parseInt(document.getElementById('item-price-input').value, 10),
        distribution_type: document.getElementById('item-distribution-input').value,
        qty: parseInt(document.getElementById('item-qty-input').value, 10) || 1,
      };
      await apiRequest('/api/items', 'POST', payload);
      window.location.reload();
    });

    // 2. DELETE /api/items/{item}
    async function deleteApiItem(itemId) {
      if (!confirm('Hapus item ini?')) return;
      await apiRequest(`/api/items/${itemId}`, 'DELETE');
      window.location.reload();
    }

    // 3. POST /api/item-expenses
    async function storeApiExpense(itemId) {
      const userId = parseInt(document.getElementById(`expense-user-${itemId}`).value, 10);
      const qty = parseInt(document.getElementById(`expense-qty-${itemId}`).value, 10) || 1;
      await apiRequest('/api/item-expenses', 'POST', {
        event_id: EVENT_ID,
        item_id: itemId,
        user_id: userId,
        qty: qty,
      });
      window.location.reload();
    }

    // 4. PATCH /api/item-expenses/{itemExpense}
    async function updateApiExpense(expenseId, newQty) {
      await apiRequest(`/api/item-expenses/${expenseId}`, 'PATCH', { qty: newQty });
      window.location.reload();
    }

    // 5. DELETE /api/item-expenses/{itemExpense}
    async function deleteApiExpense(expenseId) {
      await apiRequest(`/api/item-expenses/${expenseId}`, 'DELETE');
      window.location.reload();
    }

    // Navigasi Tab Utama
    const tabBtns = document.querySelectorAll('.main-tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');
    tabBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = btn.dataset.tab;
        tabBtns.forEach((b) => {
          b.classList.toggle('text-[#C4F135]', b.dataset.tab === target);
          b.classList.toggle('text-white', b.dataset.tab !== target);
        });
        tabPanels.forEach((panel) => {
          panel.classList.toggle('hidden', panel.id !== `panel-${target}`);
        });
      });
    });

    // Modal Akhiri Acara
    const completeModal = document.getElementById('complete-event-modal');
    document.getElementById('open-complete-modal-btn')?.addEventListener('click', () => {
      completeModal.classList.remove('hidden');
      completeModal.classList.add('flex');
    });
    document.getElementById('cancel-complete-btn')?.addEventListener('click', () => {
      completeModal.classList.add('hidden');
      completeModal.classList.remove('flex');
    });
    document.getElementById('complete-backdrop')?.addEventListener('click', () => {
      completeModal.classList.add('hidden');
      completeModal.classList.remove('flex');
    });
  </script>
@endpush