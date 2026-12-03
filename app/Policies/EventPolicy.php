<?php

namespace App\Policies;

use App\Models\Community;
use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    /**
     * Owner maupun anggota terdaftar komunitas dapat membuat acara di komunitas tersebut.
     */
    public function create(User $user, ?Community $community = null): bool
    {
        if (! $community) {
            return true;
        }

        $isOwner = (int) $user->id === (int) $community->owner_id;
        $isMember = $community->members()->where('user_id', $user->id)->exists();

        return $isOwner || $isMember;
    }

    /**
     * Host acara berhak memperbarui detail acara.
     */
    public function update(User $user, Event $event): bool
    {
        return (int) $user->id === (int) $event->host_id;
    }

    /**
     * Host acara berhak menghapus acara.
     */
    public function delete(User $user, Event $event): bool
    {
        return (int) $user->id === (int) $event->host_id;
    }

    /**
     * Host acara berhak mengelola detail acara, pertandingan, absensi,
     * serta menambahkan item biaya/konsumsi & item expense.
     */
    public function manageDetails(User $user, Event $event): bool
    {
        return (int) $user->id === (int) $event->host_id;
    }

    /**
     * Peserta lain dapat mendaftar ke acara selama bukan Host.
     */
    public function apply(User $user, Event $event): bool
    {
        return (int) $user->id !== (int) $event->host_id;
    }

    public function markPaid(User $user, Event $event, $participant): bool
    {
        // Hanya host acara yang dapat menandai peserta lain sebagai sudah membayar
        return (int) $user->id === (int) $event->host_id;
    }
}