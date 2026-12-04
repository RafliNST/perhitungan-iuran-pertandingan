@extends('layouts.app')

@section('title', 'Buat Jadwal Acara - Manajemen Komunitas Olahraga')

@section('content')
  <div class="flex-1 bg-[#F8F9F4] pt-4 sm:pt-6 flex flex-col justify-between">
    <div class="flex-1 bg-[#22364A] rounded-t-[28px] sm:rounded-t-[36px] flex flex-col justify-between overflow-hidden">

      <div>
        <!-- Header -->
        <header class="relative flex items-center justify-center px-5 py-5 sm:px-8 sm:py-6 border-b border-white/25">
          <a href="{{ url()->previous() }}" aria-label="Kembali"
            class="absolute left-4 sm:left-7 p-1.5 text-white hover:bg-white/10 rounded-full transition cursor-pointer">
            <svg class="w-7 h-7 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
              stroke-linecap="round" stroke-linejoin="round">
              <polyline points="15 18 9 12 15 6" />
            </svg>
          </a>

          <h1 class="text-white text-lg sm:text-xl font-bold tracking-wide uppercase">
            BUAT JADWAL
          </h1>
        </header>

        @if ($errors->any())
          <div class="mx-5 sm:mx-8 md:mx-12 mt-5 p-3.5 rounded-xl bg-red-500/20 border border-red-400/40 text-red-200 text-xs sm:text-sm space-y-1">
            @foreach ($errors->all() as $error)
              <p>{{ $error }}</p>
            @endforeach
          </div>
        @endif

        <!-- Form Utama (Wajib enctype="multipart/form-data") -->
        <form id="create-event-form" method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data"
          class="px-5 pt-6 pb-8 sm:px-8 sm:pt-8 md:px-12 space-y-6">
          @csrf

          <!-- Upload Foto Cover Acara -->
          <div>
            <label for="event-cover" class="block text-white text-base sm:text-lg font-bold mb-2.5">
              Foto Cover Acara (Opsional)
            </label>

            <label for="event-cover"
              class="relative block w-full h-40 sm:h-48 rounded-2xl border-2 border-dashed border-white/40 hover:border-[#C4F135] bg-[#192838] overflow-hidden cursor-pointer transition group">
              <img id="event-cover-preview" src="" alt="Preview Cover"
                class="hidden absolute inset-0 w-full h-full object-cover" />

              <div id="event-cover-placeholder"
                class="h-full flex flex-col items-center justify-center text-center px-4 text-white/75 group-hover:text-[#C4F135] transition">
                <svg class="w-9 h-9 mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                  <circle cx="8.5" cy="8.5" r="1.5" />
                  <polyline points="21 15 16 10 5 21" />
                </svg>
                <span class="text-xs sm:text-sm font-semibold">Klik untuk unggah foto cover</span>
                <span class="text-[11px] text-white/50 mt-0.5">JPG, PNG, atau WEBP (Maks. 2MB)</span>
              </div>
            </label>

            <input id="event-cover" name="cover" type="file" accept="image/png,image/jpeg,image/webp" class="sr-only" />
          </div>

          <!-- Bagian 1: Pilih Hari & Tanggal -->
          <div>
            <div class="flex items-center justify-between gap-2">
              <label class="block text-white text-base sm:text-lg font-bold">
                Pilih Hari & Tanggal
              </label>
              <input type="date" id="event-date" name="event_date" min="{{ now()->format('Y-m-d') }}"
                value="{{ old('event_date', now()->addDay()->format('Y-m-d')) }}" required
                class="bg-[#192838] text-[#C4F135] text-xs sm:text-sm font-bold px-3 py-1.5 rounded-lg border border-white/15 [color-scheme:dark] focus:outline-none focus:border-[#C4F135]" />
            </div>

            <div id="day-selector" class="mt-4 flex items-center gap-3 sm:gap-4 overflow-x-auto pb-1">
              @foreach (['Sen' => 1, 'Sel' => 2, 'Rab' => 3, 'Kam' => 4, 'Jum' => 5, 'Sab' => 6, 'Min' => 0] as $dayLabel => $dayIndex)
                <button type="button" data-day-index="{{ $dayIndex }}"
                  class="day-circle w-14 h-14 sm:w-16 sm:h-16 rounded-full border-2 border-dashed border-white text-white font-bold text-sm sm:text-base flex items-center justify-center shrink-0 transition cursor-pointer">
                  {{ $dayLabel }}
                </button>
              @endforeach
            </div>
          </div>

          <!-- Bagian 2: Waktu, Durasi, Lokasi, dan Komunitas -->
          <div class="pt-1 space-y-5 text-white">
            <!-- 1. Waktu -->
            <div class="flex items-center gap-4">
              <svg class="w-6 h-6 shrink-0 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="13" r="8" />
                <path d="M12 9v4l2.5 1.5" />
                <path d="M9 2h6" />
              </svg>
              <div class="flex-1 max-w-xs flex items-center gap-2 border-b border-white/25 pb-1.5 focus-within:border-[#C4F135] transition">
                <input id="event-time" name="event_time" type="time" value="{{ old('event_time', '13:00') }}" required
                  class="bg-transparent text-white text-[15px] sm:text-base font-semibold focus:outline-none [color-scheme:dark] cursor-pointer" />
                <span class="text-sm text-white/80 font-semibold">WIB</span>
              </div>
            </div>

            <!-- 2. Durasi -->
            <div class="flex items-center gap-4">
              <svg class="w-6 h-6 shrink-0 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 22h14" />
                <path d="M5 2h14" />
                <path d="M17 22v-4.172a2 2 0 0 0-.586-1.414L12 12l-4.414 4.414A2 2 0 0 0 7 17.828V22" />
                <path d="M7 2v4.172a2 2 0 0 0 .586 1.414L12 12l4.414-4.414A2 2 0 0 0 17 6.172V2" />
              </svg>
              <div class="flex-1 max-w-xs border-b border-white/25 pb-1.5 focus-within:border-[#C4F135] transition">
                <select id="event-duration" name="duration"
                  class="w-full bg-[#22364A] text-white text-[15px] sm:text-base font-semibold focus:outline-none cursor-pointer">
                  <option value="1">1 Jam</option>
                  <option value="2" selected>2 Jam</option>
                  <option value="3">3 Jam</option>
                  <option value="4">4 Jam</option>
                </select>
              </div>
            </div>

            <!-- 3. Lokasi -->
            <div class="flex items-center gap-4">
              <svg class="w-6 h-6 shrink-0 text-white" viewBox="0 0 24 24" fill="currentColor">
                <path
                  d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z" />
              </svg>
              <div class="flex-1 max-w-md border-b border-white/25 pb-1.5 focus-within:border-[#C4F135] transition">
                <input id="event-location" name="location" type="text" value="{{ old('location') }}"
                  placeholder="Masukkan lokasi / nama lapangan..." autocomplete="off" required
                  class="w-full bg-transparent text-white placeholder-white/50 text-[15px] sm:text-base font-semibold focus:outline-none" />
              </div>
            </div>

            <!-- 4. Komunitas / Visibilitas -->
            <div class="flex items-center gap-4">
              <svg class="w-6 h-6 shrink-0 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
              </svg>
              <div class="flex-1 max-w-md border-b border-white/25 pb-1.5 focus-within:border-[#C4F135] transition">
                <select id="event-community" name="community_id"
                  class="w-full bg-[#22364A] text-white text-[15px] sm:text-base font-semibold focus:outline-none cursor-pointer">
                  <option value="">Acara Publik Mandiri (Tanpa Komunitas)</option>
                  @foreach ($communities as $community)
                    <option value="{{ $community->id }}"
                      {{ (string) old('community_id', $selectedCommunityId) === (string) $community->id ? 'selected' : '' }}>
                      Komunitas: {{ $community->name }} ({{ $community->is_public ? 'Publik' : 'Privat' }})
                    </option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>

          <!-- Bagian 3: Nama & Deskripsi Acara -->
          <div class="pt-3 space-y-5">
            <div>
              <label for="event-name" class="block text-white text-base sm:text-lg font-bold">
                Buat nama acara
              </label>
              <input id="event-name" name="name" type="text" value="{{ old('name') }}"
                placeholder="Contoh: Funmatch Futsal Malam" autocomplete="off" required
                class="mt-2.5 w-full h-[46px] sm:h-[52px] px-4 rounded-md bg-transparent border border-white/80 text-white placeholder-white/40 text-[15px] sm:text-base focus:outline-none focus:border-[#C4F135] focus:ring-1 focus:ring-[#C4F135] transition" />
            </div>

            <div>
              <label for="event-description" class="block text-white text-base sm:text-lg font-bold">
                Deskripsi acara
              </label>
              <input id="event-description" name="description" type="text" value="{{ old('description') }}"
                placeholder="Tulis catatan atau aturan main..." autocomplete="off"
                class="mt-2.5 w-full h-[46px] sm:h-[52px] px-4 rounded-md bg-transparent border border-white/80 text-white placeholder-white/40 text-[15px] sm:text-base focus:outline-none focus:border-[#C4F135] focus:ring-1 focus:ring-[#C4F135] transition" />
            </div>
          </div>

          <!-- Tombol LANJUTKAN -->
          <div class="pt-4">
            <button type="button" id="open-confirm-btn"
              class="w-full py-3.5 sm:py-4 px-6 rounded-xl bg-[#C4F135] hover:brightness-95 text-[#162536] font-bold text-base sm:text-lg tracking-wide uppercase shadow-[0_0_20px_rgba(196,241,53,0.3)] active:scale-[0.99] transition cursor-pointer">
              LANJUTKAN
            </button>
          </div>
        </form>
      </div>

    </div>
  </div>

  <!-- POP-UP KONFIRMASI "ANDA YAKIN?" -->
  <div id="confirm-event-popup" class="fixed inset-0 z-50 hidden items-center justify-center px-5">
    <div id="confirm-backdrop" class="fixed inset-0 bg-black/60 backdrop-blur-[1px]"></div>

    <div class="relative z-10 w-full max-w-xs sm:max-w-sm bg-white rounded-[24px] p-6 sm:p-7 text-center shadow-2xl">
      <div class="w-16 h-16 mx-auto rounded-full bg-[#F7CD52]/25 text-[#B45309] flex items-center justify-center">
        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
          stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10" />
          <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
          <line x1="12" y1="17" x2="12.01" y2="17" />
        </svg>
      </div>

      <h3 class="mt-4 text-lg sm:text-xl font-bold text-[#162536]">
        Anda yakin?
      </h3>
      <p id="confirm-summary-text" class="mt-1.5 text-sm sm:text-base text-[#475569] leading-relaxed">
        Pastikan jadwal, lokasi, dan detail acara yang diisi sudah sesuai.
      </p>

      <div class="mt-6 grid grid-cols-2 gap-3">
        <button type="button" id="cancel-confirm-btn"
          class="w-full py-3 px-4 rounded-xl bg-slate-200 hover:bg-slate-300 text-[#162536] font-bold text-sm sm:text-base transition cursor-pointer">
          Batal
        </button>

        <button type="button" id="proceed-create-btn"
          class="w-full py-3 px-4 rounded-xl bg-[#C4F135] hover:brightness-95 text-[#162536] font-bold text-sm sm:text-base shadow-sm transition cursor-pointer">
          Buat Acara
        </button>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    // Preview foto cover event
    document.getElementById('event-cover')?.addEventListener('change', function (e) {
      const file = e.target.files[0];
      const preview = document.getElementById('event-cover-preview');
      const placeholder = document.getElementById('event-cover-placeholder');

      if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
      }
    });

    const dateInput = document.getElementById('event-date');
    const dayCircles = document.querySelectorAll('.day-circle');

    function syncDayPillsFromDate() {
      if (!dateInput.value) return;
      const selectedDate = new Date(dateInput.value + 'T00:00:00');
      const dayIdx = selectedDate.getDay();

      dayCircles.forEach((btn) => {
        const active = parseInt(btn.dataset.dayIndex, 10) === dayIdx;
        btn.classList.toggle('bg-[#C4F135]', active);
        btn.classList.toggle('text-[#162536]', active);
        btn.classList.toggle('border-[#162536]', active);
        btn.classList.toggle('text-white', !active);
        btn.classList.toggle('border-white', !active);
      });
    }

    dayCircles.forEach((btn) => {
      btn.addEventListener('click', () => {
        const targetDay = parseInt(btn.dataset.dayIndex, 10);
        const now = new Date();
        const diff = (targetDay - now.getDay() + 7) % 7 || 7;
        now.setDate(now.getDate() + diff);
        dateInput.value = now.toISOString().split('T')[0];
        syncDayPillsFromDate();
      });
    });

    dateInput.addEventListener('change', syncDayPillsFromDate);
    syncDayPillsFromDate();

    const form = document.getElementById('create-event-form');
    const confirmPopup = document.getElementById('confirm-event-popup');

    document.getElementById('open-confirm-btn').addEventListener('click', () => {
      if (!form.reportValidity()) return;
      const name = document.getElementById('event-name').value;
      const loc = document.getElementById('event-location').value;
      document.getElementById('confirm-summary-text').textContent =
        `Buat acara "${name}" di ${loc} pada ${dateInput.value}?`;

      confirmPopup.classList.remove('hidden');
      confirmPopup.classList.add('flex');
    });

    document.getElementById('cancel-confirm-btn').addEventListener('click', () => {
      confirmPopup.classList.add('hidden');
      confirmPopup.classList.remove('flex');
    });

    document.getElementById('proceed-create-btn').addEventListener('click', () => {
      form.submit();
    });
  </script>
@endpush