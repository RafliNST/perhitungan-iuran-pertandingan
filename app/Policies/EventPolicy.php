<?php

namespace App\Policies;

use App\Enum\EventStatus;
use App\Models\Community;
use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    // Jika event dibuat di bawah komunitas, pastikan user adalah owner atau member komunitas tsb
    public function create(User $user, ?Community $community = null): bool
    {
        // Jika acara dikaitkan ke komunitas, wajib pemilik (owner) komunitas tsb
        if ($community) {
            return (int) $user->id === (int) $community->owner_id;
        }

        // Jika acara mandiri (tanpa komunitas), semua user login boleh membuat
        return true;
    }

    // Hanya host yang boleh mengubah event (dan event belum dibatalkan)
    public function update(User $user, Event $event): bool
    {
        return (int) $user->id === (int) $event->host_id
            && $event->status !== EventStatus::CANCELLED;
    }

    // Delete hanya mengubah status -> hanya host yang boleh & belum cancelled
    public function delete(User $user, Event $event): bool
    {
        return (int) $user->id === (int) $event->host_id
            && $event->status !== EventStatus::CANCELLED;
    }

    // Aturan pendaftaran peserta (apply)
    public function apply(User $user, Event $event, ?int $targetUserId = null): bool
    {
        if (! $event->isOpenForRegistration()) {
            return false;
        }

        $applicantId = $targetUserId ?? $user->id;

        if ((int) $applicantId === (int) $event->host_id) {
            return false;
        }

        if ((int) $applicantId !== (int) $user->id && (int) $user->id !== (int) $event->host_id) {
            return false;
        }

        if ($event->community_id) {
            $community = $event->community;

            // Izinkan semua user login jika komunitas bersifat publik
            if ($community && (bool) $community->is_public) {
                return true;
            }

            // Jika komunitas privat, wajib owner atau member komunitas tersebut
            return $community && (
                (int) $applicantId === (int) $community->owner_id
                || $community->members()->where('user_id', $applicantId)->exists()
            );
        }

        return true;
    }
    public function manageDetails(User $user, Event $event): bool
    {
        return (int) $user->id === (int) $event->host_id
            && $event->status !== EventStatus::CANCELLED;
    }
}