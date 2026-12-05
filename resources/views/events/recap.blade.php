@extends('layouts.app')

@section('title', 'Rekap Acara - ' . $event->name)

@push('styles')
  <style>
    @media print {
      .no-print {
        display: none !important;
      }

      @page {
        margin: 14mm;
      }

      body,
      main,
      section,
      div {
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #000000 !important;
        box-shadow: none !important;
      }

      body {
        margin: 0 !important;
        padding: 0 !important;
        font-size: 12px !important;
      }

      main {
        border: none !important;
        padding: 0 !important;
        border-radius: 0 !important;
      }

      .report-section,
      .report-card {
        break-inside: avoid;
        page-break-inside: avoid;
      }
    }
  </style>
@endpush

@section('content')
  <!-- Header Halaman (Tidak Ikut Tercetak) -->
  <header class="no-print px-5 pt-7 pb-5 sm:px-8 sm:pt-9 md:px-12 bg-white border-b border-black flex items-center justify-between gap-3">
    <div class="flex items-center gap-3 min-w-0">
      <a href="{{ route('events.show', $event->slug) }}" aria-label="Kembali ke Detail Acara"
        class="p-1.5 -ml-1.5 text-black hover:bg-neutral-100 rounded-full transition cursor-pointer shrink-0">
        <svg class="w-7 h-7 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
          stroke-linecap="round" stroke-linejoin="round">
          <polyline points="15 18 9 12 15 6" />
        </svg>
      </a>

      <div class="min-w-0">
        <span class="text-[11px] font-bold uppercase tracking-wider text-neutral-600">Laporan Akhir Acara</span>
        <h1 class="text-xl sm:text-3xl font-bold text-black leading-tight truncate">
          Rekap {{ $event->name }}
        </h1>
      </div>
    </div>

    <div class="flex items-center gap-2 shrink-0">
      <button type="button" onclick="copyRecapToClipboard()" id="btn-copy-recap"
        class="px-3.5 py-2 rounded-lg bg-white border border-black hover:bg-neutral-100 text-black text-xs sm:text-sm font-bold transition cursor-pointer">
        Salin Teks WA
      </button>
      <button type="button" onclick="window.print()"
        class="px-3.5 py-2 rounded-lg bg-black hover:bg-neutral-800 text-white text-xs sm:text-sm font-bold transition cursor-pointer">
        Cetak / PDF
      </button>
    </div>
  </header>

  <!-- Konten Utama Laporan (100% Monokrom Hitam Putih) -->
  <main class="flex-1 bg-white text-black px-5 pt-6 pb-12 sm:px-8 sm:pt-8 md:px-12 space-y-6">

    <!-- Kop / Informasi Umum Acara -->
    <section class="report-section p-4 sm:p-5 rounded-lg bg-white border border-black space-y-1.5">
      <div class="flex items-center justify-between gap-2 flex-wrap border-b border-neutral-300 pb-2 mb-2">
        <span class="text-xs font-extrabold uppercase tracking-widest text-black">
          LAPORAN REKAPITULASI KEGIATAN
        </span>
        <span class="px-2.5 py-0.5 rounded border border-black text-black text-[11px] font-bold uppercase">
          Status: Selesai
        </span>
      </div>

      <h2 class="text-lg sm:text-2xl font-bold text-black">{{ $event->name }}</h2>

      @if ($event->community)
        <p class="text-xs sm:text-sm text-neutral-800 font-semibold">
          Komunitas: {{ $event->community->name }}
        </p>
      @endif

      <p class="text-xs sm:text-sm text-neutral-800">
        Waktu: {{ $event->start_time?->translatedFormat('l, d F Y') }} •
        {{ $event->start_time?->format('H:i') }} - {{ $event->end_time?->format('H:i') ?? 'Selesai' }} WIB
      </p>
      <p class="text-xs sm:text-sm text-neutral-800">
        Lokasi: {{ $event->location }} • Penyelenggara (Host): <strong class="text-black">{{ $event->host?->name }}</strong>
      </p>
    </section>

    <!-- Ringkasan Angka (4 Region Kotak Monokrom) -->
    <section class="report-section grid grid-cols-2 sm:grid-cols-4 gap-3">
      <div class="p-3.5 rounded-lg bg-white border border-black">
        <p class="text-[11px] font-bold uppercase text-neutral-600">Peserta Hadir</p>
        <p class="mt-1 text-xl sm:text-2xl font-extrabold text-black">
          {{ $presentCount }} <span class="text-xs font-semibold text-neutral-600">/ {{ $attendanceList->count() }}</span>
        </p>
      </div>

      <div class="p-3.5 rounded-lg bg-white border border-black">
        <p class="text-[11px] font-bold uppercase text-neutral-600">Pertandingan</p>
        <p class="mt-1 text-xl sm:text-2xl font-extrabold text-black">
          {{ $matches->count() }} <span class="text-xs font-semibold text-neutral-600">Match</span>
        </p>
      </div>

      <div class="p-3.5 rounded-lg bg-white border border-black">
        <p class="text-[11px] font-bold uppercase text-neutral-600">Total Biaya</p>
        <p class="mt-1 text-lg sm:text-xl font-extrabold text-black">
          Rp{{ number_format($breakdown['grand_total'], 0, ',', '.') }}
        </p>
      </div>

      <div class="p-3.5 rounded-lg bg-white border border-black">
        <p class="text-[11px] font-bold uppercase text-neutral-600">Status Iuran</p>
        <p class="mt-1 text-xl sm:text-2xl font-extrabold text-black">
          {{ $paidCount }} <span class="text-xs font-semibold text-neutral-600">/ {{ $totalBillableCount }} Lunas</span>
        </p>
      </div>
    </section>

    <!-- Section 1: Hasil Pertandingan -->
    <section class="report-section p-4 sm:p-5 rounded-lg bg-white border border-black space-y-3">
      <div class="flex items-center justify-between border-b border-neutral-300 pb-2">
        <h3 class="text-sm sm:text-base font-bold text-black uppercase tracking-wide">
          1. Hasil Pertandingan
        </h3>
        <span class="text-xs font-semibold text-neutral-700">{{ $matches->count() }} Match</span>
      </div>

      <div class="space-y-2">
        @forelse ($matches as $idx => $match)
          <div class="report-card p-3 rounded border border-neutral-400 bg-white flex items-center justify-between gap-3 text-xs sm:text-sm">
            <div class="flex-1 min-w-0">
              <span class="text-[10px] font-bold text-neutral-600 uppercase block">Match #{{ $idx + 1 }} • Tim A</span>
              <p class="font-bold text-black truncate">{{ $match->team_a }}</p>
            </div>

            <div class="px-3 py-1 rounded border border-black bg-white font-extrabold text-black shrink-0">
              {{ $match->score_a }} - {{ $match->score_b }}
            </div>

            <div class="flex-1 min-w-0 text-right">
              <span class="text-[10px] font-bold text-neutral-600 uppercase block">Tim B</span>
              <p class="font-bold text-black truncate">{{ $match->team_b }}</p>
            </div>
          </div>
        @empty
          <p class="text-xs text-neutral-600 italic">Tidak ada pertandingan yang dicatat pada acara ini.</p>
        @endforelse
      </div>
    </section>

    <!-- Section 2: Rekap Kehadiran -->
    <section class="report-section p-4 sm:p-5 rounded-lg bg-white border border-black space-y-3">
      <div class="flex items-center justify-between border-b border-neutral-300 pb-2">
        <h3 class="text-sm sm:text-base font-bold text-black uppercase tracking-wide">
          2. Rekap Kehadiran Peserta
        </h3>
        <span class="text-xs font-semibold text-neutral-700">{{ $presentCount }} dari {{ $attendanceList->count() }} Hadir</span>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
        @foreach ($attendanceList as $att)
          <div class="report-card p-3 rounded border border-neutral-400 bg-white flex items-center justify-between gap-2 text-xs sm:text-sm">
            <div class="min-w-0">
              <p class="font-bold text-black truncate">
                {{ $att->user->name }} {{ $att->is_host ? '(Host)' : '' }}
              </p>
              <p class="text-[11px] text-neutral-600">
                @if ($att->is_host)
                  Penyelenggara Acara
                @elseif ($att->attended_at)
                  Check-in {{ \Carbon\Carbon::parse($att->attended_at)->format('H:i') }} WIB
                @else
                  Tidak melakukan scan kehadiran
                @endif
              </p>
            </div>

            <span class="px-2.5 py-0.5 rounded border {{ $att->is_present ? 'border-black font-extrabold text-black' : 'border-neutral-400 font-medium text-neutral-600' }} text-[10px] uppercase shrink-0">
              {{ $att->is_present ? 'Hadir' : 'Absen' }}
            </span>
          </div>
        @endforeach
      </div>
    </section>

    <!-- Section 3: Rincian Biaya & Iuran Per Peserta -->
    <section class="report-section p-4 sm:p-5 rounded-lg bg-white border border-black space-y-4">
      <div class="flex items-center justify-between border-b border-neutral-300 pb-2">
        <h3 class="text-sm sm:text-base font-bold text-black uppercase tracking-wide">
          3. Rincian Biaya & Iuran Peserta
        </h3>
      </div>

      <!-- Ringkasan Item Global -->
      @if ($globalItems->isNotEmpty())
        <div class="p-3 rounded border border-neutral-400 bg-white space-y-1.5 text-xs">
          <p class="font-bold text-black uppercase text-[11px]">Item Biaya Global (Dibagi Rata):</p>
          @foreach ($globalItems as $gItem)
            @php
              $gPrice = (int) ($gItem->price ?? $gItem->amount ?? 0);
              $gQty = (int) ($gItem->qty ?? 1);
            @endphp
            <div class="flex justify-between text-neutral-800">
              <span>• {{ $gItem->name }} ({{ $gQty }}x @ Rp{{ number_format($gPrice, 0, ',', '.') }})</span>
              <span class="font-bold text-black">Rp{{ number_format($gPrice * $gQty, 0, ',', '.') }}</span>
            </div>
          @endforeach
        </div>
      @endif

      <!-- Daftar Rincian Per Peserta -->
      <div class="space-y-3">
        @foreach ($breakdown['per_player'] as $row)
          @php
            $isCurrentUser = (int) $row['user']->id === (int) auth()->id();
          @endphp
          <div class="report-card p-3.5 rounded bg-white border {{ $isCurrentUser ? 'border-2 border-black' : 'border-neutral-400' }} space-y-2">
            <div class="flex items-start justify-between gap-3">
              <div class="min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                  <p class="font-bold text-sm sm:text-base text-black">
                    {{ $row['user']->name }} {{ $row['is_host'] ? '(Host)' : '' }}
                  </p>

                  @if ($isCurrentUser)
                    <span class="px-2 py-0.5 rounded border border-black bg-black text-white text-[10px] font-bold uppercase">
                      Tagihan Anda
                    </span>
                  @endif

                  @if (! $row['is_host'] && $row['total'] > 0)
                    <span class="px-2 py-0.5 rounded border {{ $row['is_paid'] ? 'border-black font-extrabold text-black' : 'border-neutral-400 font-semibold text-neutral-700' }} text-[10px] uppercase">
                      {{ $row['is_paid'] ? 'Lunas' : 'Belum Bayar' }}
                    </span>
                  @endif
                </div>

                <p class="text-[11px] text-neutral-600 mt-0.5">
                  Bagian Global: Rp{{ number_format($row['global_share'], 0, ',', '.') }} •
                  Item Perorangan: Rp{{ number_format($row['item_share'], 0, ',', '.') }}
                </p>
              </div>

              <span class="text-sm sm:text-base font-extrabold text-black shrink-0">
                Rp{{ number_format($row['total'], 0, ',', '.') }}
              </span>
            </div>

            <!-- Sub-daftar Item Perorangan di Bawah Nama Peserta -->
            <div class="pt-2 border-t border-neutral-300 text-xs">
              @if (! empty($row['personal_items']))
                <p class="text-[11px] font-semibold text-neutral-700 mb-1">Item perorangan yang digunakan:</p>
                <ul class="space-y-1 pl-3 border-l-2 border-black">
                  @foreach ($row['personal_items'] as $pItem)
                    <li class="flex items-center justify-between text-black">
                      <span>{{ $pItem['name'] }} ({{ $pItem['qty'] }}x @ Rp{{ number_format($pItem['unit_price'], 0, ',', '.') }})</span>
                      <span class="font-bold">Rp{{ number_format($pItem['subtotal'], 0, ',', '.') }}</span>
                    </li>
                  @endforeach
                </ul>
              @else
                <p class="text-[11px] text-neutral-500 italic">Tidak ada item perorangan.</p>
              @endif
            </div>
          </div>
        @endforeach
      </div>

      <!-- Total Keseluruhan -->
      <div class="pt-3 border-t-2 border-black flex items-center justify-between text-sm sm:text-base font-extrabold text-black">
        <span>TOTAL KESELURUHAN ACARA</span>
        <span>Rp{{ number_format($breakdown['grand_total'], 0, ',', '.') }}</span>
      </div>
    </section>

  </main>
@endsection

@push('scripts')
  @php
    $waLines = [
        "*REKAP ACARA: " . strtoupper($event->name) . "*",
        "Tanggal: " . ($event->start_time?->translatedFormat('d M Y • H:i') ?? '-') . " WIB",
        "Lokasi: " . $event->location,
        "Hadir: {$presentCount}/{$attendanceList->count()} Peserta",
        "",
        "*HASIL PERTANDINGAN:*",
    ];

    if ($matches->isEmpty()) {
        $waLines[] = "- Belum ada pertandingan dicatat";
    } else {
        foreach ($matches as $i => $m) {
            $waLines[] = ($i + 1) . ". {$m->team_a} ({$m->score_a} - {$m->score_b}) {$m->team_b}";
        }
    }

    $waLines[] = "";
    $waLines[] = "*RINCIAN IURAN PER PESERTA:*";
    foreach ($breakdown['per_player'] as $row) {
        $statusText = $row['is_host'] ? 'Host' : ($row['is_paid'] ? 'LUNAS' : 'Belum Bayar');
        $totalFmt = number_format($row['total'], 0, ',', '.');
        $waLines[] = "• *{$row['user']->name}* ({$statusText}): Rp{$totalFmt}";

        if (! empty($row['personal_items'])) {
            foreach ($row['personal_items'] as $pi) {
                $subFmt = number_format($pi['subtotal'], 0, ',', '.');
                $waLines[] = "   - {$pi['name']} ({$pi['qty']}x): Rp{$subFmt}";
            }
        }
    }

    $waLines[] = "";
    $waLines[] = "*Total Biaya Acara: Rp" . number_format($breakdown['grand_total'], 0, ',', '.') . "*";
    $waText = implode("\n", $waLines);
  @endphp

  <script>
    const RECAP_WA_TEXT = {{ Js::from($waText) }};

    async function copyRecapToClipboard() {
      const btn = document.getElementById('btn-copy-recap');
      try {
        await navigator.clipboard.writeText(RECAP_WA_TEXT);
        const original = btn.textContent;
        btn.textContent = 'Tersalin!';
        btn.classList.remove('bg-white', 'text-black');
        btn.classList.add('bg-black', 'text-white');
        setTimeout(() => {
          btn.textContent = original;
          btn.classList.remove('bg-black', 'text-white');
          btn.classList.add('bg-white', 'text-black');
        }, 2000);
      } catch (err) {
        alert('Gagal menyalin teks ke clipboard.');
      }
    }
  </script>
@endpush