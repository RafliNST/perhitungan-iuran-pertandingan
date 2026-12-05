@extends('layouts.app')

@section('title', 'Profil - Manajemen Komunitas Olahraga')

@php
  $currentAvatar = $user->profile_url
      ? (str_starts_with($user->profile_url, 'http') ? $user->profile_url : asset('storage/' . ltrim($user->profile_url, '/')))
      : null;

  $initials = collect(explode(' ', trim((string) $user->name)))
      ->filter()
      ->take(2)
      ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
      ->join('') ?: 'U';
@endphp

@section('content')
  <!-- Header Minimalis -->
  <header class="px-5 pt-7 pb-5 sm:px-8 sm:pt-9 md:px-12 flex items-center gap-3">
    <a href="{{ route('home') }}" aria-label="Kembali ke Beranda"
      class="p-1.5 -ml-1.5 text-[#162536] hover:bg-black/5 rounded-full transition cursor-pointer shrink-0">
      <svg class="w-7 h-7 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
        stroke-linecap="round" stroke-linejoin="round">
        <polyline points="15 18 9 12 15 6" />
      </svg>
    </a>
    <h1 class="text-[26px] sm:text-3xl font-bold text-[#374B61] tracking-tight">Profil</h1>
  </header>

  <!-- Konten Utama -->
  <main class="flex-1 bg-[#22364A] rounded-t-[28px] sm:rounded-t-[36px] px-5 pt-8 pb-24 sm:px-8 md:px-12 flex flex-col items-center">
    <div class="w-full max-w-md space-y-6">

      <div id="profile-toast" class="hidden p-3 rounded-xl text-xs sm:text-sm font-semibold text-center"></div>

      <!-- Kartu Profil Terpusat -->
      <section class="p-6 sm:p-8 rounded-3xl bg-[#162536] border border-white/10 flex flex-col items-center text-center">
        <div class="relative">
          <div id="page-avatar-wrapper"
            class="w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-[#192838] border-[3px] border-[#C4F135] overflow-hidden flex items-center justify-center shadow-md">
            @if ($currentAvatar)
              <img src="{{ $currentAvatar }}" alt="{{ $user->name }}" class="w-full h-full object-cover object-center" />
            @else
              <span class="text-2xl sm:text-3xl font-extrabold text-[#C4F135] select-none">
                {{ $initials }}
              </span>
            @endif
          </div>

          <button type="button" onclick="openEditProfileModal()" aria-label="Edit Profil"
            class="absolute -bottom-1 -right-1 w-8 h-8 rounded-full bg-[#C4F135] hover:brightness-95 text-[#162536] border-2 border-[#162536] flex items-center justify-center transition cursor-pointer">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
              stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 20h9" />
              <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
            </svg>
          </button>
        </div>

        <h2 id="page-user-name" class="mt-4 text-xl sm:text-2xl font-bold text-white truncate max-w-full">
          {{ $user->name }}
        </h2>
        <p class="mt-0.5 text-xs sm:text-sm text-white/65 truncate max-w-full">
          {{ $user->email }}
        </p>
        <p class="mt-3 text-[11px] text-white/45">
          Bergabung {{ $user->created_at?->translatedFormat('d M Y') ?? '-' }}
        </p>

        <button type="button" onclick="openEditProfileModal()"
          class="mt-5 w-full py-2.5 px-4 rounded-xl bg-white/10 hover:bg-white/15 text-[#C4F135] text-xs sm:text-sm font-bold transition cursor-pointer">
          Edit Nama & Foto
        </button>
      </section>

      <!-- Keluar -->
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
          class="w-full py-3 px-4 rounded-xl border border-red-400/40 text-red-300 hover:bg-red-500/15 font-bold text-xs sm:text-sm transition cursor-pointer">
          Keluar dari Akun
        </button>
      </form>

    </div>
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
        class="flex flex-col items-center justify-center gap-1 text-[#8E969E] hover:text-[#374B61] w-16 sm:w-20 cursor-pointer">
        <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
          stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="9" />
          <polyline points="12 7 12 12 15 15" />
        </svg>
        <span class="text-[11px] sm:text-xs font-medium">Riwayat</span>
      </a>

      <a href="{{ route('profile.show') }}"
        class="flex flex-col items-center justify-center gap-1 text-[#1E293B] w-16 sm:w-20 cursor-pointer">
        <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"
          stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="8" r="4" />
          <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
        </svg>
        <span class="text-[11px] sm:text-xs font-semibold">Profil</span>
      </a>
    </div>
  </nav>

  <!-- MODAL UPDATE PROFIL (TANPA PRESET - PAKAI INISIAL JIKA TIDAK ADA FOTO) -->
  <div id="edit-profile-modal" class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center">
    <div id="edit-profile-backdrop" class="fixed inset-0 bg-black/65 backdrop-blur-[1px]"></div>

    <div class="relative z-10 w-full sm:max-w-md bg-[#22364A] border border-white/15 rounded-t-[28px] sm:rounded-[28px] p-6 text-white shadow-2xl max-h-[90dvh] overflow-y-auto">
      <div class="flex items-center justify-between pb-3.5 border-b border-white/10">
        <h2 class="text-base sm:text-lg font-bold">Edit Profil</h2>
        <button type="button" onclick="closeEditProfileModal()" aria-label="Tutup"
          class="p-1 text-white/70 hover:text-white rounded-full cursor-pointer">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
            <line x1="18" y1="6" x2="6" y2="18" />
            <line x1="6" y1="6" x2="18" y2="18" />
          </svg>
        </button>
      </div>

      <form id="update-profile-form" class="mt-4 space-y-4">
        <div id="modal-error-box" class="hidden p-3 rounded-xl bg-red-500/20 border border-red-400/40 text-red-200 text-xs font-semibold"></div>

        <!-- Pratinjau Foto / Inisial -->
        <div class="flex flex-col items-center gap-2">
          <div id="modal-avatar-wrapper"
            class="w-20 h-20 rounded-full bg-[#162536] border-2 border-[#C4F135] overflow-hidden flex items-center justify-center">
            @if ($currentAvatar)
              <img src="{{ $currentAvatar }}" alt="{{ $user->name }}" class="w-full h-full object-cover object-center" />
            @else
              <span id="modal-avatar-initials" class="text-xl font-extrabold text-[#C4F135] select-none">
                {{ $initials }}
              </span>
            @endif
          </div>
          <span id="avatar-source-label" class="text-[11px] text-white/60">
            {{ $currentAvatar ? 'Foto profil aktif' : 'Menggunakan inisial nama' }}
          </span>
        </div>

        <!-- Input Nama -->
        <div>
          <label for="profile-name-input" class="block text-xs font-bold text-white/85 mb-1">Nama</label>
          <input id="profile-name-input" name="name" type="text" value="{{ $user->name }}" required maxlength="255"
            class="w-full h-10 px-3.5 rounded-xl bg-[#D6D6D3] text-[#162536] text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C4F135]" />
        </div>

        <!-- Upload Foto Mandiri -->
        <div>
          <label for="avatar-file-input"
            class="flex items-center justify-center gap-2 w-full py-3 px-3 rounded-xl bg-[#192838] border border-dashed border-white/30 hover:border-[#C4F135] text-xs font-semibold text-white/80 hover:text-[#C4F135] transition cursor-pointer">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
              <polyline points="17 8 12 3 7 8" />
              <line x1="12" y1="3" x2="12" y2="15" />
            </svg>
            <span id="upload-file-name" class="truncate">Unggah Foto Profil (JPG, PNG, WEBP)</span>
          </label>
          <input id="avatar-file-input" name="profile_picture" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" />
        </div>

        <!-- Tombol Simpan -->
        <div class="pt-1 grid grid-cols-2 gap-2.5">
          <button type="button" onclick="closeEditProfileModal()"
            class="py-2.5 px-4 rounded-xl bg-white/10 hover:bg-white/15 text-white font-bold text-xs sm:text-sm transition cursor-pointer">
            Batal
          </button>
          <button type="submit" id="save-profile-btn"
            class="py-2.5 px-4 rounded-xl bg-[#C4F135] hover:brightness-95 text-[#162536] font-bold text-xs sm:text-sm transition cursor-pointer">
            Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    const API_TOKEN = {{ Js::from(session('api_token') ?? auth()->user()?->createToken('web-session')->plainTextToken) }};
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const UPDATE_USER_API_URL = {{ Js::from(route('api.users.put')) }};

    const editModal = document.getElementById('edit-profile-modal');
    const modalAvatarWrapper = document.getElementById('modal-avatar-wrapper');
    const fileInput = document.getElementById('avatar-file-input');
    const nameInput = document.getElementById('profile-name-input');
    const sourceLabel = document.getElementById('avatar-source-label');
    const uploadFileNameEl = document.getElementById('upload-file-name');
    const modalErrorBox = document.getElementById('modal-error-box');

    let preparedProfilePictureFile = null;
    let hasExistingAvatar = {{ Js::from((bool) $currentAvatar) }};

    function getInitialsFromName(name) {
      return name
        .trim()
        .split(/\s+/)
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0].toUpperCase())
        .join('') || 'U';
    }

    function openEditProfileModal() {
      modalErrorBox.classList.add('hidden');
      editModal.classList.remove('hidden');
      editModal.classList.add('flex');
    }

    function closeEditProfileModal() {
      editModal.classList.add('hidden');
      editModal.classList.remove('flex');
    }

    document.getElementById('edit-profile-backdrop')?.addEventListener('click', closeEditProfileModal);

    // Perbarui inisial secara langsung saat nama diketik jika belum ada foto profil
    nameInput?.addEventListener('input', function () {
      if (!hasExistingAvatar && !preparedProfilePictureFile) {
        const initialsEl = document.getElementById('modal-avatar-initials');
        if (initialsEl) {
          initialsEl.textContent = getInitialsFromName(this.value);
        }
      }
    });

    function renderImageToSquareBlob(img, size = 512) {
      return new Promise((resolve) => {
        const canvas = document.createElement('canvas');
        canvas.width = size;
        canvas.height = size;
        const ctx = canvas.getContext('2d');
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';

        const minSide = Math.min(img.width, img.height);
        const sx = (img.width - minSide) / 2;
        const sy = (img.height - minSide) / 2;

        ctx.drawImage(img, sx, sy, minSide, minSide, 0, 0, size, size);
        canvas.toBlob((blob) => resolve(blob), 'image/webp', 0.94);
      });
    }

    fileInput?.addEventListener('change', function (e) {
      const file = e.target.files[0];
      if (!file) return;

      const reader = new FileReader();
      reader.onload = function (event) {
        const img = new Image();
        img.onload = async function () {
          const blob = await renderImageToSquareBlob(img, 512);
          if (!blob) return;

          preparedProfilePictureFile = new File([blob], 'profile-picture.webp', { type: 'image/webp' });
          const previewUrl = URL.createObjectURL(preparedProfilePictureFile);
          modalAvatarWrapper.innerHTML = `<img src="${previewUrl}" alt="Preview" class="w-full h-full object-cover object-center" />`;
          uploadFileNameEl.textContent = file.name;
          sourceLabel.textContent = 'Foto siap disimpan';
        };
        img.src = event.target.result;
      };
      reader.readAsDataURL(file);
    });

    document.getElementById('update-profile-form')?.addEventListener('submit', async function (e) {
      e.preventDefault();

      const saveBtn = document.getElementById('save-profile-btn');
      const originalText = saveBtn.textContent.trim();
      const nameValue = nameInput.value.trim();

      if (!nameValue) return;

      saveBtn.disabled = true;
      saveBtn.textContent = 'Menyimpan...';
      modalErrorBox.classList.add('hidden');

      try {
        const formData = new FormData();
        formData.append('_method', 'PATCH');
        formData.append('name', nameValue);

        if (preparedProfilePictureFile) {
          formData.append('profile_picture', preparedProfilePictureFile);
        }

        const response = await fetch(UPDATE_USER_API_URL, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'Authorization': `Bearer ${API_TOKEN}`,
            'X-CSRF-TOKEN': CSRF_TOKEN,
            'X-Requested-With': 'XMLHttpRequest',
          },
          credentials: 'same-origin',
          body: formData,
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
          const firstError = result.errors
            ? Object.values(result.errors).flat()[0]
            : (result.message || 'Gagal memperbarui profil.');
          throw new Error(firstError);
        }

        const updatedUser = result.data ?? result;
        const newName = updatedUser.name || nameValue;
        document.getElementById('page-user-name').textContent = newName;

        const pageAvatarWrapper = document.getElementById('page-avatar-wrapper');

        if (updatedUser.profile_url || preparedProfilePictureFile) {
          hasExistingAvatar = true;
          const newAvatarSrc = updatedUser.profile_url
            ? (updatedUser.profile_url.startsWith('http')
                ? updatedUser.profile_url
                : `/storage/${updatedUser.profile_url.replace(/^\/+/, '')}`)
            : URL.createObjectURL(preparedProfilePictureFile);

          pageAvatarWrapper.innerHTML =
            `<img src="${newAvatarSrc}?t=${Date.now()}" alt="${newName}" class="w-full h-full object-cover object-center" />`;
        } else if (!hasExistingAvatar) {
          pageAvatarWrapper.innerHTML =
            `<span class="text-2xl sm:text-3xl font-extrabold text-[#C4F135] select-none">${getInitialsFromName(newName)}</span>`;
        }

        preparedProfilePictureFile = null;
        closeEditProfileModal();

        const toast = document.getElementById('profile-toast');
        toast.textContent = 'Profil berhasil diperbarui!';
        toast.className = 'p-3 rounded-xl bg-[#C4F135]/15 border border-[#C4F135]/50 text-[#C4F135] text-xs sm:text-sm font-semibold text-center';
        toast.classList.remove('hidden');
      } catch (err) {
        modalErrorBox.textContent = err.message;
        modalErrorBox.classList.remove('hidden');
      } finally {
        saveBtn.disabled = false;
        saveBtn.textContent = originalText;
      }
    });
  </script>
@endpush