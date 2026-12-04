@extends('layouts.app')

@section('title', 'Buat Komunitas - Manajemen Komunitas Olahraga')

@section('content')
  <!-- Header Halaman -->
  <header class="px-5 pt-7 pb-6 sm:px-8 sm:pt-9 sm:pb-7 md:px-12 flex items-center gap-4">
    <a href="{{ route('communities.index') }}" aria-label="Kembali"
      class="p-1.5 -ml-1.5 text-[#162536] hover:bg-black/5 rounded-full transition cursor-pointer shrink-0">
      <svg class="w-7 h-7 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
        stroke-linecap="round" stroke-linejoin="round">
        <polyline points="15 18 9 12 15 6" />
      </svg>
    </a>

    <h1 class="text-[28px] sm:text-4xl font-bold text-[#374B61] leading-tight tracking-tight">
      Buat Komunitas
    </h1>
  </header>

  <!-- Konten Utama (Card Biru Gelap) -->
  <form method="POST" action="{{ route('communities.store') }}" enctype="multipart/form-data"
    class="flex-1 bg-[#22364A] rounded-t-[28px] sm:rounded-t-[36px] px-5 pt-7 pb-9 sm:px-8 sm:pt-9 sm:pb-11 md:px-12 flex flex-col justify-between">
    @csrf

    <div>
      @if ($errors->any())
        <div class="mb-5 p-3.5 rounded-xl bg-red-500/20 border border-red-400/40 text-red-200 text-xs sm:text-sm">
          {{ $errors->first() }}
        </div>
      @endif

      <!-- Upload Cover Komunitas -->
      <div class="mb-6">
        <label for="community-cover-input" class="block text-white/90 text-sm sm:text-base font-bold mb-2">
          Foto Cover Komunitas (Opsional)
        </label>
        <label for="community-cover-input"
          class="relative block w-full h-36 sm:h-44 rounded-2xl border-2 border-dashed border-white/40 hover:border-[#C4F135] bg-[#192838] overflow-hidden cursor-pointer transition group">
          <img id="community-cover-preview" src="" alt="Preview Cover Komunitas"
            class="hidden absolute inset-0 w-full h-full object-cover" />
          <div id="community-cover-placeholder"
            class="h-full flex flex-col items-center justify-center text-center px-4 text-white/75 group-hover:text-[#C4F135] transition">
            <svg class="w-8 h-8 mb-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
              stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
              <circle cx="8.5" cy="8.5" r="1.5" />
              <polyline points="21 15 16 10 5 21" />
            </svg>
            <span class="text-xs sm:text-sm font-semibold">Pilih foto cover komunitas</span>
            <span class="text-[11px] text-white/50 mt-0.5">JPG, PNG, atau WEBP (Maks. 2MB)</span>
          </div>
        </label>
        <input id="community-cover-input" name="cover" type="file" accept="image/png,image/jpeg,image/webp" class="sr-only" />
      </div>

      <label for="community-name-input" class="block text-white text-lg sm:text-xl font-bold tracking-tight">
        Beri nama Komunitas mu
      </label>

      <input
        id="community-name-input"
        name="name"
        type="text"
        value="{{ old('name') }}"
        placeholder="isi nama"
        autocomplete="off"
        required
        class="mt-4 w-full h-[48px] sm:h-[54px] px-4 rounded-lg bg-[#D6D6D3] text-[#162536] placeholder-[#8E8E8B] text-[15px] sm:text-base font-medium focus:outline-none focus:ring-2 focus:ring-[#C4F135] transition"
      />

      <!-- Deskripsi Singkat -->
      <div class="mt-5">
        <label for="community-desc-input" class="block text-white/90 text-sm sm:text-base font-bold">
          Deskripsi singkat (opsional)
        </label>
        <input
          id="community-desc-input"
          name="description"
          type="text"
          value="{{ old('description') }}"
          placeholder="Contoh: Main rutin tiap malam Jumat"
          class="mt-2 w-full h-[44px] sm:h-[48px] px-4 rounded-lg bg-[#D6D6D3] text-[#162536] placeholder-[#8E8E8B] text-sm sm:text-base font-medium focus:outline-none focus:ring-2 focus:ring-[#C4F135] transition"
        />
      </div>

      <!-- Pilihan Privat / Publik -->
      <div class="mt-7 space-y-5">
        <label class="inline-flex items-center gap-3.5 cursor-pointer select-none group">
          <input type="radio" name="privacy" value="Privat" class="privacy-radio peer sr-only" />
          <span
            class="w-6 h-6 rounded-[5px] border-2 border-white flex items-center justify-center text-transparent peer-checked:bg-[#C4F135] peer-checked:border-[#C4F135] peer-checked:text-[#162536] transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
              stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12" />
            </svg>
          </span>
          <span class="text-white text-[16px] sm:text-lg font-bold">Privat</span>
        </label>

        <br />

        <label class="inline-flex items-center gap-3.5 cursor-pointer select-none group">
          <input type="radio" name="privacy" value="Publik" class="privacy-radio peer sr-only" checked />
          <span
            class="w-6 h-6 rounded-[5px] border-2 border-white flex items-center justify-center text-transparent peer-checked:bg-[#C4F135] peer-checked:border-[#C4F135] peer-checked:text-[#162536] transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
              stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12" />
            </svg>
          </span>
          <span class="text-white text-[16px] sm:text-lg font-bold">Publik</span>
        </label>
      </div>
    </div>

    <!-- Tombol LANJUTKAN -->
    <div class="pt-8">
      <button
        type="submit"
        id="submit-community-btn"
        disabled
        class="w-full py-3.5 sm:py-4 px-6 rounded-xl bg-[#F4F5F0] text-[#9E9E9A] font-bold text-base sm:text-lg tracking-wide uppercase transition cursor-not-allowed"
      >
        LANJUTKAN
      </button>
    </div>
  </form>
@endsection

@push('scripts')
  <script>
    const nameInput = document.getElementById('community-name-input');
    const submitBtn = document.getElementById('submit-community-btn');

    document.getElementById('community-cover-input')?.addEventListener('change', function (e) {
      const file = e.target.files[0];
      const preview = document.getElementById('community-cover-preview');
      const placeholder = document.getElementById('community-cover-placeholder');

      if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
      }
    });

    function validateForm() {
      const valid = nameInput.value.trim().length > 0;
      submitBtn.disabled = !valid;

      if (valid) {
        submitBtn.className = 'w-full py-3.5 sm:py-4 px-6 rounded-xl bg-[#C4F135] hover:brightness-95 text-[#162536] font-bold text-base sm:text-lg tracking-wide uppercase shadow-[0_0_20px_rgba(196,241,53,0.3)] transition cursor-pointer';
      } else {
        submitBtn.className = 'w-full py-3.5 sm:py-4 px-6 rounded-xl bg-[#F4F5F0] text-[#9E9E9A] font-bold text-base sm:text-lg tracking-wide uppercase transition cursor-not-allowed';
      }
    }

    nameInput.addEventListener('input', validateForm);
    validateForm();
  </script>
@endpush