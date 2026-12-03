<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Http\Requests\StoreParticipantRequest;
use App\Http\Resources\ParticipantResource;
use App\Models\CommunityMember;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ParticipantController extends Controller
{
    public function store(StoreParticipantRequest $request)
    {
        $data = $request->validated();
        $event = Event::findOrFail($data['event_id']);
        $targetUserId = $data['user_id'] ?? Auth::id();

        // Memvalidasi status event (tidak completed/cancelled), bukan host, dan anggota komunitas
        Gate::authorize('apply', [$event, $targetUserId]);

        $participant = Participant::create([
            'event_id' => $event->id,
            'user_id'  => $targetUserId,
        ]);

        $participant->load('user');

        return new ParticipantResource($participant);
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

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $newPaidStatus ? 'Ditandai Lunas.' : 'Status lunas dibatalkan.',
                'is_paid' => $newPaidStatus,
            ]);
        }

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    public function attend(Request $request)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'integer', 'exists:events,id'],
        ]);

        $event = Event::with('community')->findOrFail($validated['event_id']);
        $userId = Auth::id();

        $statusValue = $event->status instanceof \BackedEnum
            ? $event->status->value
            : (string) $event->status;

        if (in_array($statusValue, ['completed', 'cancelled'], true)) {
            return response()->json([
                'message' => 'Acara sudah berakhir atau dibatalkan, absensi ditutup.',
            ], 422);
        }

        // Jika acara milik komunitas privat, pastikan user adalah anggota komunitas atau host
        if ($event->community_id && $event->community && ! $event->community->is_public) {
            $isMember = CommunityMember::where('community_id', $event->community_id)
                ->where('user_id', $userId)
                ->exists();

            if (! $isMember && (int) $event->host_id !== (int) $userId) {
                return response()->json([
                    'message' => 'Anda bukan anggota komunitas privat untuk acara ini.',
                ], 403);
            }
        }

        // Otomatis gabung ke komunitas publik jika belum terdaftar
        if ($event->community_id && $event->community?->is_public) {
            CommunityMember::firstOrCreate([
                'community_id' => $event->community_id,
                'user_id'      => $userId,
            ]);
        }

        // Cari peserta atau daftarkan baru, lalu langsung tandai hadir (attended_at)
        $participant = Participant::firstOrCreate(
            [
                'event_id' => $event->id,
                'user_id'  => $userId,
            ],
            [
                'is_paid'     => false,
                'attended_at' => now(),
            ]
        );

        if (is_null($participant->attended_at)) {
            $participant->update([
                'attended_at' => now(),
            ]);
        }

        $participant->loadMissing(['user', 'event']);

        return (new ParticipantResource($participant))->additional([
            'message' => 'Kehadiran berhasil dikonfirmasi!',
        ]);
    }
}