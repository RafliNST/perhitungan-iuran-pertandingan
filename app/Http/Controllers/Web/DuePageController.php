<?php

namespace App\Http\Controllers\Web;

use App\Enum\ItemDistributionType;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Item;
use App\Models\Participant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DuePageController extends Controller
{
    public function index()
    {
        $userId = (int) Auth::id();

        // Ambil semua acara di mana user menjadi peserta ATAU host
        $events = Event::with(['host', 'participants'])
            ->where('host_id', $userId)
            ->orWhereHas('participants', fn ($q) => $q->where('user_id', $userId))
            ->latest()
            ->get();

        $dues = $events->map(function (Event $event) use ($userId) {
            $participant = $event->participants->firstWhere('user_id', $userId);
            $savedFee = (int) ($participant->fee_to_pay ?? $participant->amount ?? $participant->fee ?? 0);

            // Jika sudah tersimpan di participants (> 0), pakai nilai tersebut.
            // Jika belum/0, hitung otomatis dari tabel items & item_expenses.
            $calculatedFee = $savedFee > 0
                ? $savedFee
                : $this->calculateUserDueForEvent($event, $userId);

            return (object) [
                'id'         => $participant?->id,
                'event'      => $event,
                'fee_to_pay' => $calculatedFee,
                'is_paid'    => (bool) ($participant->is_paid ?? false),
            ];
        })->filter(fn ($row) => $row->fee_to_pay > 0 || $row->id !== null)->values();

        return view('dues.index', compact('dues'));
    }

    public function markPaid(Participant $participant)
    {
        abort_unless((int) $participant->user_id === (int) Auth::id(), 403);

        if (Schema::hasColumn('participants', 'is_paid')) {
            $participant->update(['is_paid' => true]);
        }

        return redirect()
            ->route('dues.index')
            ->with('success', 'Status pembayaran diperbarui menjadi Lunas.');
    }

    /**
     * Menghitung bagian iuran user pada suatu event dari Item (Global) & ItemExpense (Personal)
     */
    private function calculateUserDueForEvent(Event $event, int $userId): int
    {
        $items = Item::with('expenses')->where('event_id', $event->id)->get();
        if ($items->isEmpty()) {
            return 0;
        }

        $getItemPrice = fn ($item) => (int) ($item->price ?? $item->amount ?? 0);

        // Total pembagi biaya global: seluruh peserta unik + Host (jika belum masuk participants)
        $playerIds = $event->participants->pluck('user_id')->map(fn ($id) => (int) $id);
        if ($event->host_id && ! $playerIds->contains((int) $event->host_id)) {
            $playerIds->push((int) $event->host_id);
        }

        $totalPeople = max(1, $playerIds->unique()->count());

        // 1. Bagian Item Global
        $totalGlobalCost = $items
            ->filter(fn ($i) => $i->distribution_type === ItemDistributionType::GLOBAL)
            ->sum(fn ($i) => $getItemPrice($i) * (int) ($i->qty ?? 1));

        $globalShare = $totalGlobalCost > 0 ? (int) ceil($totalGlobalCost / $totalPeople) : 0;

        // 2. Bagian Item Non-Global (berdasarkan pemakaian user di item_expenses)
        $personalShare = 0;
        foreach ($items->filter(fn ($i) => $i->distribution_type !== ItemDistributionType::GLOBAL) as $item) {
            $unitPrice = $getItemPrice($item);
            $userQty = $item->expenses
                ->where('user_id', $userId)
                ->sum(fn ($e) => (int) $e->qty);

            $personalShare += $unitPrice * $userQty;
        }

        return $globalShare + $personalShare;
    }
}