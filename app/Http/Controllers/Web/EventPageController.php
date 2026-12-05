<?php

namespace App\Http\Controllers\Web;

use App\Enum\EventStatus;
use App\Enum\ItemDistributionType;
use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\CommunityMember;
use App\Models\Event;
use App\Models\Item;
use App\Models\ItemExpense;
use App\Models\Participant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class EventPageController extends Controller
{
    public function show(Event $event)
    {
        $event->load(['host', 'community', 'participants.user']);

        $isHost = (int) Auth::id() === (int) $event->host_id;
        $isParticipant = $event->participants->contains('user_id', Auth::id());

        // Daftar seluruh pemain potensial (Host + Peserta terdaftar)
        $allPlayers = collect();
        if ($event->host) {
            $allPlayers->push($event->host);
        }
        foreach ($event->participants as $p) {
            if ($p->user && (int) $p->user->id !== (int) $event->host_id) {
                $allPlayers->push($p->user);
            }
        }

        // Ambil daftar Item & ItemExpense dari model asli Anda
        $items = Item::with('expenses.user')
            ->where('event_id', $event->id)
            ->orderBy('id')
            ->get();

        $globalItems = $items->filter(fn ($i) => $i->distribution_type === ItemDistributionType::GLOBAL)->values();
        $nonGlobalItems = $items->filter(fn ($i) => $i->distribution_type !== ItemDistributionType::GLOBAL)->values();

        // Ambil daftar pertandingan dari tabel games, kelompokkan per team_id lalu pasangkan 2 tim (Tim A vs Tim B)
        $gamesByTeam = \App\Models\Game::with('user')
            ->where('event_id', $event->id)
            ->orderBy('team_id')
            ->get()
            ->groupBy('team_id')
            ->values();

        $matches = $gamesByTeam->chunk(2)->map(function ($pair) {
            $pair = $pair->values();
            $teamAPlayers = $pair->get(0) ?? collect();
            $teamBPlayers = $pair->get(1) ?? collect();

            $teamAId = $teamAPlayers->first()?->team_id ?? '-';
            $teamBId = $teamBPlayers->first()?->team_id ?? '-';

            return (object) [
                'team_a_id' => $teamAId,
                'team_b_id' => $teamBId,
                'team_a'    => $teamAPlayers->pluck('user.name')->filter()->join(' / ') ?: "Team #{$teamAId}",
                'team_b'    => $teamBPlayers->pluck('user.name')->filter()->join(' / ') ?: "Team #{$teamBId}",
                'score_a'   => (int) ($teamAPlayers->first()?->score ?? 0),
                'score_b'   => (int) ($teamBPlayers->first()?->score ?? 0),
            ];
        })->values();

        // Hitung rincian pembagian biaya berdasarkan Item (Global) & ItemExpense (Non-Global)
        $breakdown = $this->computeDuesBreakdown($event, $allPlayers, $globalItems, $nonGlobalItems, true);

        // Sinkronkan status is_paid dan participant_id terbaru dari tabel participants
        $participantsByUser = $event->participants->keyBy('user_id');

        $breakdown['per_player'] = collect($breakdown['per_player'] ?? [])
            ->map(function (array $row) use ($participantsByUser) {
                $participant = $participantsByUser->get($row['user']->id);

                $row['participant_id'] = $participant?->id;
                $row['is_paid'] = (bool) ($participant?->is_paid ?? false);

                return $row;
            })
            ->all();

        return view('events.show', compact(
            'event',
            'isHost',
            'isParticipant',
            'allPlayers',
            'items',
            'globalItems',
            'nonGlobalItems',
            'matches',
            'breakdown'
        ));
    }
    public function create(Request $request)
    {
        $user = Auth::user();

        $communities = Community::where('owner_id', $user->id)
            ->orWhereHas('members', fn ($q) => $q->where('user_id', $user->id))
            ->get();

        $selectedCommunityId = $request->query('community_id');

        return view('events.create', compact('communities', 'selectedCommunityId'));
    }

    public function markUserPaid(Request $request, Event $event, User $user)
    {
        Gate::authorize('manageDetails', $event);

        $participant = Participant::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $newPaidStatus = ! (bool) $participant->is_paid;

        $participant->update([
            'is_paid'   => $newPaidStatus,
            'fee_total' => $request->input('amount', $participant->fee_total),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => $newPaidStatus ? 'Ditandai Lunas.' : 'Status lunas dibatalkan.',
                'is_paid' => $newPaidStatus,
            ]);
        }

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string'],
            'event_date'   => ['required', 'date'],
            'event_time'   => ['required', 'date_format:H:i'],
            'duration'     => ['required', 'integer', 'min:1', 'max:12'],
            'cover'        => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'banner_url'   => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'location'     => ['required', 'string', 'max:255'],
            'community_id' => ['nullable', 'integer', 'exists:communities,id'],
        ]);

        $community = ! empty($validated['community_id'])
            ? Community::findOrFail($validated['community_id'])
            : null;

        Gate::authorize('create', [Event::class, $community]);

        $bannerUrl = null;
        $uploadedFile = $request->file('cover') ?? $request->file('banner_url');
        if ($uploadedFile) {
            $path = $uploadedFile->store('events', 'public');
            $bannerUrl = asset('storage/' . $path);
        }

        $startTime = Carbon::parse($validated['event_date'] . ' ' . $validated['event_time']);
        $endTime = $startTime->copy()->addHours((int) $validated['duration']);

        $event = Event::create([
            'name'         => $validated['name'],
            'slug'         => Str::slug($validated['name']) . '-' . Str::random(5),
            'description'  => $validated['description'] ?? null,
            'location'     => $validated['location'],
            'banner_url'   => $bannerUrl,
            'start_time'   => $startTime,
            'end_time'     => $endTime,
            'community_id' => $community?->id,
            'host_id'      => Auth::id(),
            'status'       => EventStatus::PLANNED,
        ]);

        return redirect()
            ->route('events.show', $event->slug)
            ->with('success', 'Jadwal acara berhasil dibuat!');
    }

    public function join(Event $event)
    {
        Gate::authorize('apply', $event);

        if ($event->community_id && $event->community?->is_public) {
            CommunityMember::firstOrCreate([
                'community_id' => $event->community_id,
                'user_id'      => Auth::id(),
            ]);
        }

        Participant::firstOrCreate([
            'event_id' => $event->id,
            'user_id'  => Auth::id(),
        ]);

        return redirect()
            ->route('events.show', $event->slug)
            ->with('success', 'Berhasil bergabung ke acara ' . $event->name . '!');
    }

    /**
     * Buat Pertandingan & otomatis catat ItemExpense untuk peserta yang terlibat
     */
    public function storeMatch(Request $request, Event $event)
    {
        Gate::authorize('manageDetails', $event);

        $validated = $request->validate([
            'team_a'         => ['nullable', 'string', 'max:100'],
            'team_b'         => ['nullable', 'string', 'max:100'],
            'score_a'        => ['nullable', 'integer', 'min:0'],
            'score_b'        => ['nullable', 'integer', 'min:0'],
            'participants'   => ['required', 'array', 'min:1'],
            'participants.*' => ['integer', 'exists:users,id'],
            'item_qtys'      => ['nullable', 'array'],
            'item_qtys.*'    => ['nullable', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($event, $validated) {
            $playerIds = array_values(array_unique($validated['participants']));

            if (Schema::hasTable('matches')) {
                $matchNum = DB::table('matches')->where('event_id', $event->id)->count() + 1;
                $matchId = DB::table('matches')->insertGetId([
                    'event_id'   => $event->id,
                    'banner_url' => $validated['banner_url'] ?? null,
                    'team_a'     => $validated['team_a'] ?: 'Match #' . $matchNum . ' (Tim A)',
                    'team_b'     => $validated['team_b'] ?: 'Tim B',
                    'score_a'    => $validated['score_a'] ?? 0,
                    'score_b'    => $validated['score_b'] ?? 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if (Schema::hasTable('match_participants')) {
                    foreach ($playerIds as $uid) {
                        DB::table('match_participants')->insert([
                            'match_id'   => $matchId,
                            'user_id'    => $uid,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            // Catat pemakaian item non-global ke ItemExpense untuk peserta yang bermain
            if (! empty($validated['item_qtys'])) {
                foreach ($validated['item_qtys'] as $itemId => $qty) {
                    $qty = (int) $qty;
                    if ($qty <= 0) {
                        continue;
                    }

                    $item = Item::where('id', $itemId)->where('event_id', $event->id)->first();
                    if (! $item || $item->distribution_type === ItemDistributionType::GLOBAL) {
                        continue;
                    }

                    foreach ($playerIds as $uid) {
                        $existing = ItemExpense::where([
                            'event_id' => $event->id,
                            'item_id'  => $item->id,
                            'user_id'  => $uid,
                        ])->first();

                        ItemExpense::updateOrCreate(
                            [
                                'event_id' => $event->id,
                                'item_id'  => $item->id,
                                'user_id'  => $uid,
                            ],
                            [
                                'qty' => ($existing?->qty ?? 0) + $qty,
                            ]
                        );
                    }
                }
            }
        });

        return redirect()
            ->route('events.show', $event->slug)
            ->with('success', 'Pertandingan dan pemakaian item peserta berhasil disimpan!')
            ->with('active_tab', 'pertandingan');
    }

    /**
     * Terapkan & simpan perhitungan iuran akhir ke tabel participants
     */
    public function calculateDues(Request $request, Event $event)
    {
        Gate::authorize('manageDetails', $event);

        $includeHost = $request->boolean('include_host', true);
        $event->load(['host', 'participants.user']);

        $allPlayers = collect();
        if ($event->host) {
            $allPlayers->push($event->host);
        }
        foreach ($event->participants as $p) {
            if ($p->user && (int) $p->user->id !== (int) $event->host_id) {
                $allPlayers->push($p->user);
            }
        }

        $items = Item::with('expenses')->where('event_id', $event->id)->get();
        $globalItems = $items->filter(fn ($i) => $i->distribution_type === ItemDistributionType::GLOBAL)->values();
        $nonGlobalItems = $items->filter(fn ($i) => $i->distribution_type !== ItemDistributionType::GLOBAL)->values();

        $breakdown = $this->computeDuesBreakdown($event, $allPlayers, $globalItems, $nonGlobalItems, $includeHost);

        if (Schema::hasColumn('participants', 'fee_to_pay')) {
            foreach ($breakdown['per_player'] as $userId => $row) {
                if ((int) $userId === (int) $event->host_id && ! $includeHost && $row['total'] === 0) {
                    Participant::where('event_id', $event->id)->where('user_id', $userId)->delete();
                    continue;
                }

                Participant::updateOrCreate(
                    ['event_id' => $event->id, 'user_id' => $userId],
                    ['fee_to_pay' => $row['total']]
                );
            }
        }

        return redirect()
            ->route('events.show', $event->slug)
            ->with('success', 'Tagihan iuran akhir berhasil diterapkan ke Daftar Iuran!')
            ->with('active_tab', 'biaya');
    }

    public function complete(Event $event)
    {
        Gate::authorize('manageDetails', $event);

        $event->update([
            'status'   => EventStatus::COMPLETED,
            'end_time' => now(),
        ]);

        return redirect()
            ->route('events.show', $event->slug)
            ->with('success', 'Acara telah dinyatakan berakhir!');
    }

    private function computeDuesBreakdown(Event $event, $allPlayers, $globalItems, $nonGlobalItems, bool $includeHost): array
    {
        // Mendukung nama kolom 'price' atau 'amount' pada model Item
        $getItemPrice = fn ($item) => (int) ($item->price ?? $item->amount ?? 0);

        $totalGlobalCost = $globalItems->sum(fn ($i) => $getItemPrice($i) * (int) ($i->qty ?? 1));

        $globalBearers = $allPlayers->filter(function ($u) use ($event, $includeHost) {
            return (int) $u->id === (int) $event->host_id ? $includeHost : true;
        });

        $divider = max(1, $globalBearers->count());
        $globalSharePerPerson = $totalGlobalCost > 0 ? (int) ceil($totalGlobalCost / $divider) : 0;

        $perPlayer = [];
        foreach ($allPlayers as $player) {
            $isHostPlayer = (int) $player->id === (int) $event->host_id;
            $gShare = ($isHostPlayer && ! $includeHost) ? 0 : $globalSharePerPerson;

            $perPlayer[$player->id] = [
                'user'         => $player,
                'is_host'      => $isHostPlayer,
                'global_share' => $gShare,
                'is_paid'      => (bool) ($participantRecord->is_paid ?? false),
                'item_share'   => 0,
                'total'        => $gShare,
            ];
        }

        $totalPersonalItemCost = 0;
        foreach ($nonGlobalItems as $item) {
            $unitPrice = $getItemPrice($item);
            foreach ($item->expenses as $expense) {
                $cost = $unitPrice * (int) $expense->qty;
                $totalPersonalItemCost += $cost;

                if (isset($perPlayer[$expense->user_id])) {
                    $perPlayer[$expense->user_id]['item_share'] += $cost;
                    $perPlayer[$expense->user_id]['total'] += $cost;
                }
            }
        }

        return [
            'total_global'   => $totalGlobalCost,
            'total_personal' => $totalPersonalItemCost,
            'grand_total'    => $totalGlobalCost + $totalPersonalItemCost,
            'per_player'     => $perPlayer,
        ];
    }

    public function recap(Event $event)
    {
        $event->load(['host', 'community', 'participants.user']);

        $statusValue = $event->status instanceof \BackedEnum
            ? $event->status->value
            : (string) $event->status;

        if (! in_array($statusValue, ['completed', 'cancelled'], true)) {
            return redirect()
                ->route('events.show', $event->slug)
                ->with('success', 'Rekap acara tersedia setelah acara diakhiri.');
        }

        $allPlayers = $this->collectEventPlayers($event);
        $participantsByUser = $event->participants->keyBy('user_id');

        $attendanceList = $this->buildAttendanceRecap($event, $allPlayers, $participantsByUser);
        $presentCount = $attendanceList->where('is_present', true)->count();
        $matches = $this->buildMatchesRecap($event);

        $items = Item::with('expenses.user')
            ->where('event_id', $event->id)
            ->orderBy('id')
            ->get();

        $globalItems = $items->filter(fn (Item $i) => $i->distribution_type === ItemDistributionType::GLOBAL)->values();
        $nonGlobalItems = $items->filter(fn (Item $i) => $i->distribution_type !== ItemDistributionType::GLOBAL)->values();

        $includeHost = $participantsByUser->has($event->host_id) || $event->participants->isEmpty();
        $breakdown = $this->buildDuesRecap($event, $allPlayers, $globalItems, $nonGlobalItems, $participantsByUser, $includeHost);

        $billablePlayers = collect($breakdown['per_player'])->filter(fn (array $r) => ! $r['is_host'] && $r['total'] > 0);
        $paidCount = $billablePlayers->where('is_paid', true)->count();
        $totalBillableCount = $billablePlayers->count();

        return view('events.recap', compact(
            'event',
            'attendanceList',
            'presentCount',
            'matches',
            'globalItems',
            'nonGlobalItems',
            'breakdown',
            'paidCount',
            'totalBillableCount'
        ));
    }

    private function collectEventPlayers(Event $event): \Illuminate\Support\Collection
    {
        $players = collect();
        if ($event->host) {
            $players->push($event->host);
        }

        foreach ($event->participants as $participant) {
            if ($participant->user && (int) $participant->user->id !== (int) $event->host_id) {
                $players->push($participant->user);
            }
        }

        return $players;
    }

    private function buildAttendanceRecap(Event $event, \Illuminate\Support\Collection $allPlayers, \Illuminate\Support\Collection $participantsByUser): \Illuminate\Support\Collection
    {
        return $allPlayers->map(function (User $player) use ($event, $participantsByUser) {
            $isHostPlayer = (int) $player->id === (int) $event->host_id;
            $record = $participantsByUser->get($player->id);

            return (object) [
                'user'        => $player,
                'is_host'     => $isHostPlayer,
                'is_present'  => $isHostPlayer || ! empty($record?->attended_at),
                'attended_at' => $record?->attended_at,
            ];
        })->values();
    }

    private function buildMatchesRecap(Event $event): \Illuminate\Support\Collection
    {
        $gamesByTeam = \App\Models\Game::with('user')
            ->where('event_id', $event->id)
            ->orderBy('team_id')
            ->get()
            ->groupBy('team_id')
            ->values();

        return $gamesByTeam->chunk(2)->map(function (\Illuminate\Support\Collection $pair) {
            $pair = $pair->values();
            $teamAPlayers = $pair->get(0) ?? collect();
            $teamBPlayers = $pair->get(1) ?? collect();

            $teamAId = $teamAPlayers->first()?->team_id ?? '-';
            $teamBId = $teamBPlayers->first()?->team_id ?? '-';

            return (object) [
                'team_a_id' => $teamAId,
                'team_b_id' => $teamBId,
                'team_a'    => $teamAPlayers->pluck('user.name')->filter()->join(' / ') ?: "Team #{$teamAId}",
                'team_b'    => $teamBPlayers->pluck('user.name')->filter()->join(' / ') ?: "Team #{$teamBId}",
                'score_a'   => (int) ($teamAPlayers->first()?->score ?? 0),
                'score_b'   => (int) ($teamBPlayers->first()?->score ?? 0),
            ];
        })->values();
    }

    private function buildDuesRecap(
        Event $event,
        \Illuminate\Support\Collection $allPlayers,
        \Illuminate\Support\Collection $globalItems,
        \Illuminate\Support\Collection $nonGlobalItems,
        \Illuminate\Support\Collection $participantsByUser,
        bool $includeHost
    ): array {
        $breakdown = $this->computeDuesBreakdown($event, $allPlayers, $globalItems, $nonGlobalItems, $includeHost);

        $personalItemsByUser = [];
        foreach ($nonGlobalItems as $item) {
            $unitPrice = (int) ($item->price ?? $item->amount ?? 0);
            foreach ($item->expenses as $exp) {
                $personalItemsByUser[$exp->user_id][] = [
                    'name'       => $item->name,
                    'qty'        => (int) $exp->qty,
                    'unit_price' => $unitPrice,
                    'subtotal'   => $unitPrice * (int) $exp->qty,
                ];
            }
        }

        $breakdown['per_player'] = collect($breakdown['per_player'] ?? [])
            ->map(function (array $row) use ($participantsByUser, $personalItemsByUser) {
                $uid = $row['user']->id;
                $participant = $participantsByUser->get($uid);

                $row['is_paid'] = (bool) ($participant?->is_paid ?? false);
                $row['personal_items'] = $personalItemsByUser[$uid] ?? [];

                return $row;
            })
            ->values()
            ->all();

        return $breakdown;
    }
}