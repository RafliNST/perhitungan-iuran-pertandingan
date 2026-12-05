@extends('layouts.app')

@section('title', $event->name . ' - Detail Acara')

@section('content')
@php
$statusValue = $event->status instanceof \BackedEnum ? $event->status->value : (string) $event->status;
$isCompleted = in_array($statusValue, ['completed', 'cancelled'], true);
$activeTab = request('tab', session('active_tab', 'jadwal'));

$matchesList = \Illuminate\Support\Facades\Schema::hasTable('matches')
? \Illuminate\Support\Facades\DB::table('matches')->where('event_id', $event->id)->latest()->get()
: collect();

// Helper pengecekan status kehadiran peserta (menyesuaikan kolom status / is_present / attended_at)
$checkIsPresent = function ($participant): bool {
if (! $participant) {
return false;
}
$pStatus = $participant->status ?? null;
if ($pStatus instanceof \BackedEnum) {
$pStatus = $pStatus->value;
}

return (bool) ($participant->is_present ?? false)
|| ! empty($participant->attended_at)
|| in_array(strtolower((string) $pStatus), ['present', 'attended', 'hadir', 'checked_in'], true);
};

// Kumpulkan daftar seluruh orang yang telah HADIR (Host otomatis dianggap hadir)
$presentPlayers = collect();
if ($event->host) {
$presentPlayers->push([
'id' => (int) $event->host->id,
'name' => $event->host->name . ' (Host)',
'short_name' => $event->host->name,
]);
}

foreach ($event->participants->where('user_id', '!=', $event->host_id) as $p) {
if ($p->user && $checkIsPresent($p)) {
$presentPlayers->push([
'id' => (int) $p->user->id,
'name' => $p->user->name,
'short_name' => $p->user->name,
]);
}
}
$presentPlayers = $presentPlayers->unique('id')->values();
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
      <span
        class="inline-block mt-1 px-2.5 py-0.5 rounded-full bg-slate-200 text-slate-700 text-xs font-bold uppercase">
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
  @elseif ($isCompleted)
    <a href="{{ route('events.recap', $event->slug) }}"
      class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#C4F135] hover:brightness-95 text-[#162536] text-xs sm:text-sm font-bold shrink-0 shadow-sm transition">
      <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
        <polyline points="14 2 14 8 20 8" />
        <line x1="16" y1="13" x2="8" y2="13" />
        <line x1="16" y1="17" x2="8" y2="17" />
      </svg>
      <span>Rekap Acara</span>
    </a>
  @endif
</header>

<!-- Konten Utama (Card Biru Gelap) -->
<main
  class="flex-1 bg-[#22364A] rounded-t-[28px] sm:rounded-t-[36px] px-5 pt-6 pb-9 sm:px-8 sm:pt-8 sm:pb-11 md:px-12 flex flex-col justify-between">

  <div>
    @if (session('success'))
    <div
      class="mb-5 p-3.5 rounded-xl bg-[#C4F135]/15 border border-[#C4F135]/50 text-[#C4F135] text-xs sm:text-sm font-semibold">
      {{ session('success') }}
    </div>
    @endif

    <!-- Navigasi 5 Tab Atas: Jadwal, Anggota, Pertandingan, Absensi, Biaya -->
    <nav class="grid grid-cols-5 gap-1.5 pb-7 border-b border-white/10">

      <!-- Tab 1: Jadwal -->
      <button type="button" data-tab="jadwal"
        class="main-tab-btn flex flex-col items-center gap-1.5 {{ $activeTab === 'jadwal' ? 'text-[#C4F135]' : 'text-white hover:text-[#C4F135]' }} transition cursor-pointer">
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
        class="main-tab-btn flex flex-col items-center gap-1.5 {{ $activeTab === 'anggota' ? 'text-[#C4F135]' : 'text-white hover:text-[#C4F135]' }} transition cursor-pointer">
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
        class="main-tab-btn flex flex-col items-center gap-1.5 {{ $activeTab === 'pertandingan' ? 'text-[#C4F135]' : 'text-white hover:text-[#C4F135]' }} transition cursor-pointer">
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
        class="main-tab-btn flex flex-col items-center gap-1.5 {{ $activeTab === 'absensi' ? 'text-[#C4F135]' : 'text-white hover:text-[#C4F135]' }} transition cursor-pointer">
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
        class="main-tab-btn flex flex-col items-center gap-1.5 {{ $activeTab === 'biaya' ? 'text-[#C4F135]' : 'text-white hover:text-[#C4F135]' }} transition cursor-pointer">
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
    <section id="panel-jadwal"
      class="tab-panel {{ $activeTab === 'jadwal' ? '' : 'hidden' }} pt-6 space-y-6 text-white text-[15px] sm:text-base font-bold">
      <div class="flex items-center gap-4">
        <svg class="w-6 h-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="3" y="4" width="18" height="18" rx="2" />
          <line x1="3" y1="10" x2="21" y2="10" />
        </svg>
        <span>{{ $event->start_time?->translatedFormat('l, d F Y') ?? 'Tanggal belum ditentukan' }}</span>
      </div>

      <div class="flex items-center gap-4">
        <svg class="w-6 h-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="13" r="8" />
          <path d="M12 9v4l2.5 1.5" />
        </svg>
        <span>
          {{ $event->start_time?->format('H:i') ?? '--:--' }} - {{ $event->end_time?->format('H:i') ?? 'Selesai' }} WIB
        </span>
      </div>

      <div class="flex items-start gap-4">
        <svg class="w-6 h-6 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="currentColor">
          <path
            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z" />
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

    <!-- ==================== PANEL 2: ANGGOTA (DENGAN BORDER STATUS KEHADIRAN) ==================== -->
    <section id="panel-anggota" class="tab-panel {{ $activeTab === 'anggota' ? '' : 'hidden' }} pt-6">
      <!-- Legenda Status Kehadiran -->
      <div class="flex flex-wrap items-center justify-between gap-2 pb-4 mb-5 border-b border-white/10 text-xs">
        <span class="text-white/75 font-semibold">Status Kehadiran:</span>
        <div class="flex items-center gap-4">
          <span class="inline-flex items-center gap-1.5 text-[#C4F135] font-semibold">
            <span class="w-3 h-3 rounded-full border-2 border-[#C4F135] inline-block"></span>
            Hadir
          </span>
          <span class="inline-flex items-center gap-1.5 text-white/65 font-semibold">
            <span class="w-3 h-3 rounded-full border-2 border-dashed border-white/40 inline-block"></span>
            Belum Hadir
          </span>
        </div>
      </div>

      <div>
        <h2 class="text-white text-base sm:text-lg font-bold">Host</h2>
        <div class="mt-3 inline-flex items-center gap-3 p-3 rounded-2xl bg-[#192838] border-2 border-[#C4F135]">
          <x-user-avatar
            :user="$event->host"
            size="w-12 h-12 text-sm"
            ring="ring-2 ring-[#C4F135]/40"
            bg="bg-[#C4F135] text-[#162536]"
          />
          <div>
            <p class="text-white font-semibold">{{ $event->host?->name ?? 'Host Acara' }}</p>
            <span class="inline-block mt-0.5 text-[11px] font-bold text-[#C4F135]">Hadir</span>
          </div>
        </div>
      </div>

      <div class="mt-7">
        <div class="flex items-center justify-between">
          <h2 class="text-white text-base sm:text-lg font-bold">
            Peserta Terdaftar ({{ $event->participants->where('user_id', '!=', $event->host_id)->count() }})
          </h2>
          <span class="text-xs font-semibold text-[#C4F135]">
            {{ $presentPlayers->count() }} Orang Hadir
          </span>
        </div>

        <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-3.5">
          @forelse ($event->participants->where('user_id', '!=', $event->host_id) as $p)
          @php
          $isPresent = $checkIsPresent($p);
          @endphp
          <div
            class="p-3 rounded-2xl bg-[#192838] flex flex-col items-center text-center transition {{ $isPresent ? 'border-2 border-[#C4F135] shadow-[0_0_12px_rgba(196,241,53,0.15)]' : 'border-2 border-dashed border-white/30 opacity-80' }}">
            <x-user-avatar
              :user="$p->user"
              size="w-12 h-12 text-sm"
              :ring="$isPresent ? 'border-2 border-[#C4F135]' : 'border-2 border-white/30'"
              :bg="$isPresent ? 'bg-[#C4F135]/20 text-[#C4F135]' : 'bg-white/10 text-white/75'"
            />
            <span class="mt-2 text-xs sm:text-sm font-semibold text-white truncate w-full">
              {{ $p->user?->name ?? 'Peserta' }}
            </span>
            <span
              class="mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $isPresent ? 'bg-[#C4F135]/20 text-[#C4F135]' : 'bg-white/10 text-white/60' }}">
              {{ $isPresent ? 'Hadir' : 'Belum Hadir' }}
            </span>
          </div>
          @empty
          <p class="col-span-full text-sm text-white/60">Belum ada peserta lain yang bergabung.</p>
          @endforelse
        </div>
      </div>
    </section>

    <!-- ==================== PANEL 3: PERTANDINGAN (TAB PANE TIM A & TIM B) ==================== -->
    <section id="panel-pertandingan"
      class="tab-panel {{ $activeTab === 'pertandingan' ? '' : 'hidden' }} pt-6 space-y-6">
      <div class="flex items-center justify-between">
        <h2 class="text-white text-base sm:text-lg font-bold">Daftar Pertandingan</h2>
        <span class="text-xs text-[#C4F135] font-semibold">{{ $matches->count() }} Match</span>
      </div>

      <!-- Daftar Pertandingan Tersimpan -->
      <div id="matches-list" class="space-y-3 mt-4">
        @forelse ($matches as $match)
        <div
          class="p-3.5 rounded-xl bg-[#22364A] border border-white/10 flex items-center justify-between gap-3 text-xs sm:text-sm">
          <div class="flex-1 min-w-0">
            <p class="font-bold text-white truncate">{{ $match->team_a }}</p>
            <p class="text-[11px] text-white/60 truncate">Team #{{ $match->team_a_id }}</p>
          </div>
          <div class="px-3 py-1 rounded-lg bg-[#162536] font-extrabold text-[#C4F135] shrink-0">
            {{ $match->score_a }} - {{ $match->score_b }}
          </div>
          <div class="flex-1 min-w-0 text-right">
            <p class="font-bold text-white truncate">{{ $match->team_b }}</p>
            <p class="text-[11px] text-white/60 truncate">Team #{{ $match->team_b_id }}</p>
          </div>
        </div>
        @empty
        <p data-empty-matches class="text-xs text-white/50 text-center py-4">
          Belum ada pertandingan yang dicatat.
        </p>
        @endforelse
      </div>

      <!-- Form Tambah Pertandingan (Khusus Host & Acara Aktif) -->
      @if ($isHost && ! $isCompleted)
      <form id="create-match-form" onsubmit="submitMatchViaApi(event)"
        class="p-4 sm:p-5 rounded-2xl bg-[#162536] border border-white/15 space-y-4">
        @csrf

        <div class="flex items-center justify-between gap-2">
          <h3 class="text-sm sm:text-base font-bold text-[#C4F135]">+ Catat Hasil Pertandingan</h3>
          <span id="available-players-badge"
            class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-[#C4F135]/15 text-[#C4F135]">
            Tersedia: {{ $presentPlayers->count() }} Hadir
          </span>
        </div>

        <!-- Hidden Inputs untuk dikirim ke Backend -->
        <input type="hidden" name="team_a" id="match-team-a-name" />
        <input type="hidden" name="team_b" id="match-team-b-name" />
        <div id="match-hidden-players"></div>

        <!-- Tab Header: Tim A vs Tim B -->
        <div role="tablist" class="grid grid-cols-2 gap-1.5 bg-[#192838] p-1.5 rounded-xl border border-white/10">
          <button type="button" id="match-tab-btn-a" onclick="switchMatchTeamTab('a')"
            class="py-2 px-3 rounded-lg text-xs sm:text-sm font-bold bg-[#C4F135] text-[#162536] transition cursor-pointer">
            Tim A (<span id="count-team-a">0</span>)
          </button>
          <button type="button" id="match-tab-btn-b" onclick="switchMatchTeamTab('b')"
            class="py-2 px-3 rounded-lg text-xs sm:text-sm font-semibold text-white/75 hover:text-white transition cursor-pointer">
            Tim B (<span id="count-team-b">0</span>)
          </button>
        </div>

        <!-- TAB PANE TIM A -->
        <div id="match-pane-a" class="space-y-4">
          <div class="flex items-end gap-2.5">
            <div class="flex-1 min-w-0">
              <label class="block text-xs text-white/80 mb-1.5 truncate">Tambah Anggota Tim A (Peserta Hadir)</label>
              <div class="flex items-center gap-2">
                <select id="select-player-a"
                  class="flex-1 min-w-0 h-10 px-3 rounded-lg bg-[#D6D6D3] text-[#162536] text-xs sm:text-sm font-semibold focus:outline-none">
                </select>
                <button type="button" id="btn-add-player-a" onclick="addPlayerToTeam('a')"
                  class="h-10 px-3.5 rounded-lg bg-[#C4F135] hover:brightness-95 disabled:opacity-40 disabled:cursor-not-allowed text-[#162536] text-xs sm:text-sm font-bold shrink-0 transition cursor-pointer">
                  + Tambah
                </button>
              </div>
            </div>

            <div class="w-20 sm:w-24 shrink-0">
              <label class="block text-xs text-white/80 mb-1.5 text-center">Skor Tim A</label>
              <input type="number" name="score_a" id="score-team-a" value="0" min="0" required
                class="w-full h-10 px-2 rounded-lg bg-[#D6D6D3] text-[#162536] text-sm font-bold text-center focus:outline-none" />
            </div>
          </div>

          <!-- Daftar Anggota Terpilih di Tim A -->
          <div class="space-y-2">
            <p class="text-[11px] font-semibold text-white/70">Anggota Tim A:</p>
            <div id="list-team-a"
              class="flex flex-wrap gap-2 min-h-[38px] p-2.5 rounded-xl bg-[#192838] border border-white/10">
              <span class="text-xs text-white/45 italic">Belum ada anggota di Tim A.</span>
            </div>
          </div>
        </div>

        <!-- TAB PANE TIM B -->
        <div id="match-pane-b" class="hidden space-y-4">
          <div class="flex items-end gap-2.5">
            <div class="flex-1 min-w-0">
              <label class="block text-xs text-white/80 mb-1.5 truncate">Tambah Anggota Tim B (Peserta Hadir)</label>
              <div class="flex items-center gap-2">
                <select id="select-player-b"
                  class="flex-1 min-w-0 h-10 px-3 rounded-lg bg-[#D6D6D3] text-[#162536] text-xs sm:text-sm font-semibold focus:outline-none">
                </select>
                <button type="button" id="btn-add-player-b" onclick="addPlayerToTeam('b')"
                  class="h-10 px-3.5 rounded-lg bg-[#C4F135] hover:brightness-95 disabled:opacity-40 disabled:cursor-not-allowed text-[#162536] text-xs sm:text-sm font-bold shrink-0 transition cursor-pointer">
                  + Tambah
                </button>
              </div>
            </div>

            <div class="w-20 sm:w-24 shrink-0">
              <label class="block text-xs text-white/80 mb-1.5 text-center">Skor Tim B</label>
              <input type="number" name="score_b" id="score-team-b" value="0" min="0" required
                class="w-full h-10 px-2 rounded-lg bg-[#D6D6D3] text-[#162536] text-sm font-bold text-center focus:outline-none" />
            </div>
          </div>

          <!-- Daftar Anggota Terpilih di Tim B -->
          <div class="space-y-2">
            <p class="text-[11px] font-semibold text-white/70">Anggota Tim B:</p>
            <div id="list-team-b"
              class="flex flex-wrap gap-2 min-h-[38px] p-2.5 rounded-xl bg-[#192838] border border-white/10">
              <span class="text-xs text-white/45 italic">Belum ada anggota di Tim B.</span>
            </div>
          </div>
        </div>

        <button type="submit" id="btn-submit-match"
          class="w-full py-2.5 px-4 rounded-xl bg-[#C4F135] hover:brightness-95 text-[#162536] font-bold text-sm transition cursor-pointer">
          Simpan Pertandingan
        </button>
      </form>
      @endif
    </section>

    <!-- Wadah Daftar Pertandingan (untuk append langsung tanpa reload) -->
    <div id="matches-list" class="space-y-3 mt-4">
      {{-- Daftar pertandingan yang sudah ada --}}
    </div>

    <!-- ==================== PANEL 4: ABSENSI ==================== -->
    <section id="panel-absensi"
      class="tab-panel {{ $activeTab === 'absensi' ? '' : 'hidden' }} pt-6 text-center space-y-5">
      @php
      $myParticipant = $event->participants->firstWhere('user_id', auth()->id());
      $isAlreadyPresent = $isHost || $checkIsPresent($myParticipant);
      @endphp

      <!-- Kotak QR Code Dinamis -->
      <div
        class="w-56 h-56 mx-auto bg-white rounded-2xl p-3.5 border-4 border-[#C4F135] shadow-lg flex items-center justify-center">
        <div id="event-qrcode" class="w-full h-full flex items-center justify-center"></div>
      </div>

      <div class="space-y-1">
        <p class="text-white text-sm font-bold">
          Scan QR di atas untuk konfirmasi kehadiran
        </p>
        <p class="text-xs text-white/65">
          Peserta yang belum terdaftar akan otomatis ditambahkan ke acara dan ditandai hadir.
        </p>
      </div>

      <!-- Banner Hasil Scan / Status Kehadiran User Saat Ini -->
      <div id="attendance-feedback"
        class="max-w-sm mx-auto p-3.5 rounded-xl text-xs sm:text-sm font-semibold {{ $isAlreadyPresent ? 'bg-[#C4F135]/15 border border-[#C4F135]/50 text-[#C4F135]' : 'hidden' }}">
        @if ($isHost)
        Anda adalah Host acara ini (Otomatis Hadir).
        @elseif ($isAlreadyPresent)
        Anda sudah tercatat hadir pada {{ $myParticipant?->attended_at?->format('H:i') ?? 'acara ini' }} WIB.
        @endif
      </div>

      <!-- Tombol Buka Kamera Scanner di Dalam Web (Untuk Peserta) -->
      @if (! $isHost && ! $isCompleted)
      <div class="max-w-sm mx-auto space-y-3 pt-2">
        <button type="button" id="toggle-qr-scanner-btn" onclick="toggleQrScanner()"
          class="w-full py-3 px-5 rounded-xl bg-[#C4F135] hover:brightness-95 text-[#162536] font-bold text-sm shadow-md transition cursor-pointer">
          Buka Kamera Scan QR
        </button>

        <!-- Wadah Kamera Scanner -->
        <div id="qr-reader-wrapper" class="hidden p-3 rounded-2xl bg-[#162536] border border-white/15 space-y-2">
          <div id="qr-reader" class="w-full overflow-hidden rounded-xl"></div>
          <p class="text-[11px] text-white/65">Arahkan kamera ke QR Code yang ditampilkan Host.</p>
        </div>
      </div>
      @endif
    </section>

    <!-- ==================== PANEL 5: BIAYA (DRAFT CONTAINER + SIMPAN KE POST /api/items) ==================== -->
    <section id="panel-biaya" class="tab-panel {{ $activeTab === 'biaya' ? '' : 'hidden' }} pt-6 space-y-6">

      @if ($isHost && ! $isCompleted)
      <!-- Form Tambah Item ke Draft Container (Belum Mengirim Request) -->
      <div class="p-4 sm:p-5 rounded-2xl bg-[#162536] border border-white/15 space-y-4">
        <h2 class="text-base font-bold text-[#C4F135]">+ Tambah Item Biaya</h2>

        <form id="draft-item-form" class="space-y-4">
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
                  {{ $distType === \App\Enum\ItemDistributionType::GLOBAL ? 'Global (Bagi Rata Semua Peserta)' :
                  'Non-Global / Per Pemakaian (' . $distType->value . ')' }}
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
            class="w-full py-2.5 px-4 rounded-xl bg-white/15 hover:bg-white/25 border border-[#C4F135]/60 text-[#C4F135] font-bold text-sm transition cursor-pointer">
            + Tambahkan ke Daftar Draft
          </button>
        </form>

        <!-- Container Item Sementara (Belum Dikirim ke Server) -->
        <div id="pending-items-wrapper" class="hidden pt-4 border-t border-white/15 space-y-3">
          <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-amber-300 uppercase tracking-wide">
              Item Draft Belum Disimpan (<span id="pending-items-count">0</span>)
            </span>
          </div>

          <div id="pending-items-container" class="space-y-2.5"></div>

          <button type="button" id="save-pending-items-btn"
            class="w-full py-3 px-4 rounded-xl bg-[#C4F135] hover:brightness-95 text-[#162536] font-bold text-sm shadow-md transition cursor-pointer">
            Simpan Semua Item
          </button>
        </div>
      </div>
      @endif

      <!-- Daftar Item Tersimpan & Rincian Pemakaian (ItemExpense) -->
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
                <span
                  class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $isGlobalItem ? 'bg-[#C4F135]/20 text-[#C4F135]' : 'bg-[#F46A25]/25 text-[#F46A25]' }}">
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

          @if (! $isGlobalItem)
          <div class="pt-2.5 border-t border-white/10 space-y-2">
            <p class="text-[11px] text-white/65 font-semibold">Pemakaian Peserta (`item_expenses`):</p>

            @forelse ($item->expenses as $exp)
            <div class="flex items-center justify-between gap-2 bg-[#22364A] px-3 py-2 rounded-xl text-xs">
              <span>{{ $exp->user?->name ?? 'Peserta' }} — <strong>{{ $exp->qty }}x</strong> (Rp{{
                number_format($unitPrice * $exp->qty, 0, ',', '.') }})</span>

              @if ($isHost && ! $isCompleted)
              <div class="flex items-center gap-2">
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
          <div class="p-3 rounded-xl bg-[#22364A] flex items-center justify-between gap-3 text-xs sm:text-sm"
            data-player-row>
            <div class="min-w-0">
              <div class="flex items-center gap-2">
                <p class="font-bold truncate">{{ $row['user']->name }} {{ $row['is_host'] ? '(Host)' : '' }}</p>

                @if ($row['total'] > 0 && ! $row['is_host'])
                <span data-payment-badge
                  class="px-2 py-0.5 rounded text-[10px] font-bold uppercase shrink-0 {{ $row['is_paid'] ? 'bg-[#C4F135]/20 text-[#C4F135]' : 'bg-amber-400/20 text-amber-300' }}">
                  {{ $row['is_paid'] ? 'Lunas' : 'Belum Bayar' }}
                </span>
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

              @if ($isHost && $row['total'] > 0 && ! $row['is_host'])
              <button type="button"
                onclick="toggleWebPaymentStatus(this, '{{ route('events.users.pay', [$event->slug, $row['user']->id]) }}', {{ (int) $row['total'] }})"
                class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition cursor-pointer {{ $row['is_paid'] ? 'bg-white/10 text-white/75 hover:bg-white/20' : 'bg-[#C4F135] text-[#162536] hover:brightness-95' }}">
                {{ $row['is_paid'] ? 'Batal Lunas' : 'Tandai Lunas' }}
              </button>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
  const API_TOKEN = @json(session('api_token') ?? auth()->user()?->createToken('web-session')->plainTextToken);
    const EVENT_ID = {{ (int) $event->id }};
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    async function apiRequest(url, method = 'GET', body = null) {
      const options = {
        method,
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${API_TOKEN}`,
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

    // ==================== 1. LOGIKA DRAFT ITEM BIAYA ====================
    let pendingItems = [];
    const pendingWrapper = document.getElementById('pending-items-wrapper');
    const pendingContainer = document.getElementById('pending-items-container');
    const pendingCountEl = document.getElementById('pending-items-count');

    function escapeHtml(text) {
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    }

    function renderPendingItems() {
      if (!pendingWrapper || !pendingContainer) return;

      pendingCountEl.textContent = pendingItems.length;
      pendingWrapper.classList.toggle('hidden', pendingItems.length === 0);
      pendingContainer.innerHTML = '';

      pendingItems.forEach((item, index) => {
        const isGlobal = item.distribution_type === 'global';
        const formattedPrice = new Intl.NumberFormat('id-ID').format(item.price);
        const totalLine = isGlobal
          ? `Rp${formattedPrice} × ${item.qty} = Rp${new Intl.NumberFormat('id-ID').format(item.price * item.qty)}`
          : `Rp${formattedPrice} / pemakaian`;

        const card = document.createElement('div');
        card.className = 'p-3 rounded-xl bg-[#192838] border border-amber-400/40 flex items-center justify-between gap-3 text-white';
        card.innerHTML = `
          <div class="min-w-0">
            <div class="flex items-center gap-2">
              <p class="font-bold text-xs sm:text-sm truncate">${escapeHtml(item.name)}</p>
              <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase ${isGlobal ? 'bg-[#C4F135]/20 text-[#C4F135]' : 'bg-[#F46A25]/25 text-[#F46A25]'}">
                ${isGlobal ? 'Global' : 'Per Pemakaian'}
              </span>
            </div>
            <p class="text-[11px] text-white/75 mt-0.5">${totalLine}</p>
          </div>
          <button type="button" onclick="removePendingItem(${index})"
            class="text-xs text-red-400 hover:text-red-300 font-bold px-2 py-1 shrink-0 cursor-pointer">
            Hapus
          </button>
        `;
        pendingContainer.appendChild(card);
      });
    }

    function removePendingItem(index) {
      pendingItems.splice(index, 1);
      renderPendingItems();
    }

    // Tambahkan elemen ke container terlebih dahulu (tanpa fetch)
    document.getElementById('draft-item-form')?.addEventListener('submit', (e) => {
      e.preventDefault();
      const nameInput = document.getElementById('item-name-input');
      const priceInput = document.getElementById('item-price-input');
      const distInput = document.getElementById('item-distribution-input');
      const qtyInput = document.getElementById('item-qty-input');

      const priceVal = parseInt(priceInput.value, 10);
      const qtyVal = parseInt(qtyInput.value, 10) || 1;

      pendingItems.push({
        event_id: EVENT_ID,
        name: nameInput.value.trim(),
        price: priceVal,
        amount: priceVal,
        distribution_type: distInput.value,
        qty: qtyVal,
      });

      nameInput.value = '';
      priceInput.value = '';
      qtyInput.value = '1';
      renderPendingItems();
    });

    // Kirim request ke POST /api/items saat tombol Simpan ditekan
    document.getElementById('save-pending-items-btn')?.addEventListener('click', async function () {
      if (pendingItems.length === 0) return;

      this.disabled = true;
      this.textContent = 'Menyimpan Item...';

      try {
        for (const payload of pendingItems) {
          await apiRequest('/api/items', 'POST', payload);
        }
        pendingItems = [];
        window.location.href = "{{ route('events.show', [$event->slug, 'tab' => 'biaya']) }}";
      } catch (err) {
        this.disabled = false;
        this.textContent = 'Simpan Semua Item';
      }
    });

    // ==================== 2. LOGIKA PERTANDINGAN (TIM A & TIM B TAB PANE) ====================
    const PRESENT_PLAYERS = @json($presentPlayers);
    const selectedTeamA = [];
    const selectedTeamB = [];

    function switchMatchTeamTab(team) {
      const isA = team === 'a';
      document.getElementById('match-pane-a')?.classList.toggle('hidden', !isA);
      document.getElementById('match-pane-b')?.classList.toggle('hidden', isA);

      const btnA = document.getElementById('match-tab-btn-a');
      const btnB = document.getElementById('match-tab-btn-b');
      if (!btnA || !btnB) return;

      if (isA) {
        btnA.classList.add('bg-[#C4F135]', 'text-[#162536]', 'font-bold');
        btnA.classList.remove('text-white/75', 'font-semibold');
        btnB.classList.remove('bg-[#C4F135]', 'text-[#162536]', 'font-bold');
        btnB.classList.add('text-white/75', 'font-semibold');
      } else {
        btnB.classList.add('bg-[#C4F135]', 'text-[#162536]', 'font-bold');
        btnB.classList.remove('text-white/75', 'font-semibold');
        btnA.classList.remove('bg-[#C4F135]', 'text-[#162536]', 'font-bold');
        btnA.classList.add('text-white/75', 'font-semibold');
      }
    }

    function getAvailablePresentPlayers() {
      const usedIds = new Set([...selectedTeamA, ...selectedTeamB]);
      return PRESENT_PLAYERS.filter((p) => !usedIds.has(p.id));
    }

    function renderMatchTeamsUI() {
      const selectA = document.getElementById('select-player-a');
      const selectB = document.getElementById('select-player-b');
      const btnAddA = document.getElementById('btn-add-player-a');
      const btnAddB = document.getElementById('btn-add-player-b');
      if (!selectA || !selectB) return;

      const available = getAvailablePresentPlayers();

      // Update badge sisa pemain hadir yang tersedia
      const availBadge = document.getElementById('available-players-badge');
      if (availBadge) {
        availBadge.textContent = `Tersedia: ${available.length} / ${PRESENT_PLAYERS.length} Hadir`;
      }

      // Isi opsi dropdown pemain hadir yang masih tersedia
      [selectA, selectB].forEach((sel) => {
        sel.innerHTML = '';
        if (available.length === 0) {
          const opt = document.createElement('option');
          opt.value = '';
          opt.textContent = 'Semua peserta hadir sudah terpilih';
          sel.appendChild(opt);
          sel.disabled = true;
        } else {
          sel.disabled = false;
          available.forEach((player) => {
            const opt = document.createElement('option');
            opt.value = player.id;
            opt.textContent = player.name;
            sel.appendChild(opt);
          });
        }
      });

      btnAddA.disabled = available.length === 0;
      btnAddB.disabled = available.length === 0;

      // Render daftar chip anggota Tim A dan Tim B
      document.getElementById('count-team-a').textContent = selectedTeamA.length;
      document.getElementById('count-team-b').textContent = selectedTeamB.length;

      renderTeamChips('a', selectedTeamA, document.getElementById('list-team-a'));
      renderTeamChips('b', selectedTeamB, document.getElementById('list-team-b'));
    }

    function renderTeamChips(teamKey, ids, container) {
      container.innerHTML = '';
      if (ids.length === 0) {
        container.innerHTML = `<span class="text-xs text-white/45 italic">Belum ada anggota di Tim ${teamKey.toUpperCase()}.</span>`;
        return;
      }

      ids.forEach((id) => {
        const player = PRESENT_PLAYERS.find((p) => p.id === id);
        if (!player) return;

        const chip = document.createElement('span');
        chip.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#22364A] border border-[#C4F135]/60 text-white text-xs font-semibold';
        chip.innerHTML = `
          <span>${escapeHtml(player.short_name)}</span>
          <button type="button" onclick="removePlayerFromTeam('${teamKey}', ${id})"
            class="text-red-400 hover:text-red-300 font-bold ml-1 cursor-pointer" title="Keluarkan">&times;</button>
        `;
        container.appendChild(chip);
      });
    }

    function addPlayerToTeam(teamKey) {
      const selectEl = document.getElementById(`select-player-${teamKey}`);
      const playerId = parseInt(selectEl.value, 10);
      if (!playerId) return;

      if (teamKey === 'a' && !selectedTeamA.includes(playerId) && !selectedTeamB.includes(playerId)) {
        selectedTeamA.push(playerId);
      } else if (teamKey === 'b' && !selectedTeamB.includes(playerId) && !selectedTeamA.includes(playerId)) {
        selectedTeamB.push(playerId);
      }
      renderMatchTeamsUI();
    }

    const COMMUNITY_ID = @json($event->community_id);
let nextTeamId = {{ (int) (\App\Models\Game::where('event_id', $event->id)->max('team_id') ?? 0) + 1 }};

async function submitMatchViaApi(e) {
  e.preventDefault();

  if (selectedTeamA.length === 0 || selectedTeamB.length === 0) {
    alert('Pilih minimal 1 anggota yang hadir untuk Tim A dan Tim B.');
    return;
  }

  const submitBtn = document.getElementById('btn-submit-match');
  const originalText = submitBtn.textContent.trim();
  submitBtn.disabled = true;
  submitBtn.textContent = 'Menyimpan...';

  const teamAId = nextTeamId;
  const teamBId = nextTeamId + 1;

  const labelA = selectedTeamA
    .map((id) => PRESENT_PLAYERS.find((p) => p.id === id)?.short_name)
    .filter(Boolean)
    .join(' / ');
  const labelB = selectedTeamB
    .map((id) => PRESENT_PLAYERS.find((p) => p.id === id)?.short_name)
    .filter(Boolean)
    .join(' / ');

  const scoreA = parseInt(document.getElementById('score-team-a')?.value, 10) || 0;
  const scoreB = parseInt(document.getElementById('score-team-b')?.value, 10) || 0;

  try {
    for (const playerId of selectedTeamA) {
      await apiRequest('/api/games', 'POST', {
        event_id: EVENT_ID,
        community_id: COMMUNITY_ID,
        team_id: teamAId,
        user_id: playerId,
        score: scoreA,
      });
    }

    for (const playerId of selectedTeamB) {
      await apiRequest('/api/games', 'POST', {
        event_id: EVENT_ID,
        community_id: COMMUNITY_ID,
        team_id: teamBId,
        user_id: playerId,
        score: scoreB,
      });
    }

    nextTeamId += 2;

    appendMatchCardToDom({
      teamAId,
      teamBId,
      labelA,
      labelB,
      scoreA,
      scoreB,
    });

    selectedTeamA.length = 0;
    selectedTeamB.length = 0;
    document.getElementById('score-team-a').value = 0;
    document.getElementById('score-team-b').value = 0;

    renderMatchTeamsUI();
    switchMatchTeamTab('a');
  } catch (err) {
    console.error('Gagal menyimpan pertandingan:', err);
  } finally {
    submitBtn.disabled = false;
    submitBtn.textContent = originalText;
  }
}

function appendMatchCardToDom(match) {
  const container = document.getElementById('matches-list');
  if (!container) return;

  const emptyPlaceholder = container.querySelector('[data-empty-matches]');
  if (emptyPlaceholder) emptyPlaceholder.remove();

  const card = document.createElement('div');
  card.className = 'p-3.5 rounded-xl bg-[#22364A] border border-white/10 flex items-center justify-between gap-3 text-xs sm:text-sm';
  card.innerHTML = `
    <div class="flex-1 min-w-0">
      <p class="font-bold text-white truncate">${escapeHtml(match.labelA)}</p>
      <p class="text-[11px] text-white/60 truncate">Team #${match.teamAId}</p>
    </div>
    <div class="px-3 py-1 rounded-lg bg-[#162536] font-extrabold text-[#C4F135] shrink-0">
      ${match.scoreA} - ${match.scoreB}
    </div>
    <div class="flex-1 min-w-0 text-right">
      <p class="font-bold text-white truncate">${escapeHtml(match.labelB)}</p>
      <p class="text-[11px] text-white/60 truncate">Team #${match.teamBId}</p>
    </div>
  `;

  container.prepend(card);
}

    function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

    function removePlayerFromTeam(teamKey, playerId) {
      const arr = teamKey === 'a' ? selectedTeamA : selectedTeamB;
      const idx = arr.indexOf(playerId);
      if (idx !== -1) arr.splice(idx, 1);
      renderMatchTeamsUI();
    }

    document.getElementById('create-match-form')?.addEventListener('submit', (e) => {
      if (selectedTeamA.length === 0 || selectedTeamB.length === 0) {
        e.preventDefault();
        alert('Pilih minimal 1 anggota yang hadir untuk Tim A dan Tim B.');
        return;
      }

      const namesA = selectedTeamA
        .map((id) => PRESENT_PLAYERS.find((p) => p.id === id)?.short_name)
        .filter(Boolean)
        .join(' & ');
      const namesB = selectedTeamB
        .map((id) => PRESENT_PLAYERS.find((p) => p.id === id)?.short_name)
        .filter(Boolean)
        .join(' & ');

      // Sertakan array ID pemain untuk backend
      const hiddenContainer = document.getElementById('match-hidden-players');
      hiddenContainer.innerHTML = '';
      selectedTeamA.forEach((id) => {
        hiddenContainer.insertAdjacentHTML('beforeend', `<input type="hidden" name="team_a_players[]" value="${id}" />`);
      });
      selectedTeamB.forEach((id) => {
        hiddenContainer.insertAdjacentHTML('beforeend', `<input type="hidden" name="team_b_players[]" value="${id}" />`);
      });
    });

    renderMatchTeamsUI();

    // ==================== 3. ENDPOINT API ITEM & EXPENSE EKSISTING ====================
    async function deleteApiItem(itemId) {
      if (!confirm('Hapus item ini?')) return;
      await apiRequest(`/api/items/${itemId}`, 'DELETE');
      window.location.href = "{{ route('events.show', [$event->slug, 'tab' => 'biaya']) }}";
    }

    async function storeApiExpense(itemId) {
      const userId = parseInt(document.getElementById(`expense-user-${itemId}`).value, 10);
      const qty = parseInt(document.getElementById(`expense-qty-${itemId}`).value, 10) || 1;
      await fetch(`/api/item-expenses`, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${API_TOKEN}`,
          'X-CSRF-TOKEN': CSRF_TOKEN,
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({
          event_id: EVENT_ID,
          item_id: itemId,
          user_id: userId,
          qty: qty,
        }),
      }).then((res) => {
        if (!res.ok) {
          return res.json().then((err) => {
            alert(err.message || 'Terjadi kesalahan saat menyimpan pemakaian item.');
            throw new Error(err.message || 'API Error');
          });
        }
      });
      window.location.href = "{{ route('events.show', [$event->slug, 'tab' => 'biaya']) }}";
    }

    async function updateApiExpense(expenseId, newQty) {
      await apiRequest(`/api/item-expenses/${expenseId}`, 'PATCH', { qty: newQty });
      window.location.href = "{{ route('events.show', [$event->slug, 'tab' => 'biaya']) }}";
    }

    async function deleteApiExpense(expenseId) {
      await apiRequest(`/api/item-expenses/${expenseId}`, 'DELETE');
      window.location.href = "{{ route('events.show', [$event->slug, 'tab' => 'biaya']) }}";
    }

    // == Untuk Ubah Status Bayar
    async function toggleWebPaymentStatus(btnElement, url, amount) {
      const originalText = btnElement.textContent.trim();
      btnElement.disabled = true;
      btnElement.textContent = 'Menyimpan...';

      try {
        const res = await fetch(url, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN,
            'X-Requested-With': 'XMLHttpRequest',
          },
          credentials: 'same-origin',
          body: JSON.stringify({ amount }),
        });

        const contentType = res.headers.get('content-type') || '';
        if (!contentType.includes('application/json')) {
          throw new Error(`Server mengembalikan HTML (Status ${res.status}), bukan JSON. Pastikan markUserPaid mengembalikan response()->json().`);
        }

        const data = await res.json();
        if (!res.ok) {
          throw new Error(data.message || 'Gagal memperbarui status pembayaran.');
        }

        const isPaid = Boolean(data.is_paid);
        const rowCard = btnElement.closest('[data-player-row]');
        const badge = rowCard?.querySelector('[data-payment-badge]');

        if (badge) {
          badge.textContent = isPaid ? 'Lunas' : 'Belum Bayar';
          badge.className = isPaid
            ? 'px-2 py-0.5 rounded text-[10px] font-bold uppercase shrink-0 bg-[#C4F135]/20 text-[#C4F135]'
            : 'px-2 py-0.5 rounded text-[10px] font-bold uppercase shrink-0 bg-amber-400/20 text-amber-300';
        }

        btnElement.textContent = isPaid ? 'Batal Lunas' : 'Tandai Lunas';
        btnElement.className = isPaid
          ? 'px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition cursor-pointer bg-white/10 text-white/75 hover:bg-white/20'
          : 'px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition cursor-pointer bg-[#C4F135] text-[#162536] hover:brightness-95';
      } catch (err) {
        alert(err.message);
        btnElement.textContent = originalText;
      } finally {
        btnElement.disabled = false;
      }
    }
    // ==================== 4. NAVIGASI TAB UTAMA & MODAL ====================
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


    // ==================== 5. SISTEM ABSENSI QR ====================
  const CHECKIN_QR_URL = {{ Js::from(route('events.show', [$event->slug, 'tab' => 'absensi', 'checkin' => 1])) }};
  let html5QrScanner = null;
  let isScannerRunning = false;

  // 1. Render QR Code acara ke kotak #event-qrcode
  document.addEventListener('DOMContentLoaded', () => {
    const qrContainer = document.getElementById('event-qrcode');
    if (qrContainer && typeof QRCode !== 'undefined') {
      qrContainer.innerHTML = '';
      new QRCode(qrContainer, {
        text: CHECKIN_QR_URL,
        width: 196,
        height: 196,
        colorDark: '#162536',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.M,
      });
    }

    // 2. Jika halaman dibuka hasil scan kamera HP (?checkin=1), otomatis kirim absensi
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('checkin') === '1') {
      submitAttendanceViaApi(EVENT_ID);
      // Bersihkan parameter checkin dari URL agar tidak ter-trigger ulang saat refresh manual
      urlParams.delete('checkin');
      const cleanUrl = `${window.location.pathname}?${urlParams.toString()}`;
      window.history.replaceState({}, '', cleanUrl);
    }
  });

  // 3. Fungsi kirim request POST /api/participants/attend
  async function submitAttendanceViaApi(targetEventId) {
    const feedbackEl = document.getElementById('attendance-feedback');
    if (feedbackEl) {
      feedbackEl.className = 'max-w-sm mx-auto p-3.5 rounded-xl text-xs sm:text-sm font-semibold bg-white/10 text-white';
      feedbackEl.textContent = 'Memproses kehadiran...';
      feedbackEl.classList.remove('hidden');
    }

    try {
      const res = await apiRequest('/api/participants/attend', 'POST', {
        event_id: Number(targetEventId),
      });

      if (feedbackEl) {
        feedbackEl.className = 'max-w-sm mx-auto p-3.5 rounded-xl text-xs sm:text-sm font-semibold bg-[#C4F135]/15 border border-[#C4F135]/50 text-[#C4F135]';
        feedbackEl.textContent = res?.message || 'Kehadiran berhasil dikonfirmasi!';
      }

      // Reload ke tab absensi setelah 1 detik agar daftar hadir di Tab Anggota & Pertandingan ikut terbarui
      setTimeout(() => {
        window.location.href = "{{ route('events.show', [$event->slug, 'tab' => 'absensi']) }}";
      }, 1000);
    } catch (err) {
      if (feedbackEl) {
        feedbackEl.className = 'max-w-sm mx-auto p-3.5 rounded-xl text-xs sm:text-sm font-semibold bg-red-500/20 border border-red-400/50 text-red-300';
        feedbackEl.textContent = err.message || 'Gagal mencatat kehadiran.';
      }
    }
  }

  // 4. Buka / Tutup Kamera Scanner di dalam browser
  async function toggleQrScanner() {
    const wrapper = document.getElementById('qr-reader-wrapper');
    const btn = document.getElementById('toggle-qr-scanner-btn');
    if (!wrapper || !btn) return;

    if (isScannerRunning && html5QrScanner) {
      await html5QrScanner.stop().catch(() => {});
      isScannerRunning = false;
      wrapper.classList.add('hidden');
      btn.textContent = 'Buka Kamera Scan QR';
      return;
    }

    wrapper.classList.remove('hidden');
    btn.textContent = 'Tutup Kamera';

    html5QrScanner = new Html5Qrcode('qr-reader');
    try {
      await html5QrScanner.start(
        { facingMode: 'environment' },
        { fps: 10, qrbox: { width: 200, height: 200 } },
        async (decodedText) => {
          // Hentikan kamera segera setelah QR terbaca
          await html5QrScanner.stop().catch(() => {});
          isScannerRunning = false;
          wrapper.classList.add('hidden');
          btn.textContent = 'Buka Kamera Scan QR';

          // Pastikan QR berasal dari acara ini (cocokkan URL/slug acara) atau angka ID
          const currentSlug = @json($event->slug);
          if (decodedText.includes(currentSlug) || Number(decodedText) === EVENT_ID) {
            await submitAttendanceViaApi(EVENT_ID);
          } else if (decodedText.startsWith('http')) {
            // Jika scan QR milik acara lain di sistem yang sama, arahkan ke link tersebut
            window.location.href = decodedText;
          } else {
            alert('QR Code tidak valid untuk acara ini.');
          }
        }
      );
      isScannerRunning = true;
    } catch (camErr) {
      wrapper.classList.add('hidden');
      btn.textContent = 'Buka Kamera Scan QR';
      alert('Tidak dapat mengakses kamera. Pastikan izin kamera aktif atau gunakan kamera bawaan HP Anda.');
    }
  }
</script>
@endpush