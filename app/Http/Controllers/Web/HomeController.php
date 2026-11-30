<?php

namespace App\Http\Controllers\Web;

use App\Enum\EventStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Acara Mendatang: Hanya diisi jika user sudah login
        $upcomingEvents = collect();

        if ($user) {
            $upcomingEvents = Event::with(['community'])
                ->whereIn('status', [EventStatus::PLANNED, EventStatus::ONGOING])
                ->where(function ($query) use ($user) {
                    $query->where('host_id', $user->id)
                        ->orWhereHas('participants', fn ($q) => $q->where('user_id', $user->id));
                })
                ->orderBy('start_time')
                ->get();
        }

        // 2. Acara Publik: Tampilkan semua event publik (jika login, kecualikan yang sudah diikuti/dibuat sendiri)
        $publicEvents = Event::with(['community', 'items'])
            ->whereIn('status', [EventStatus::PLANNED, EventStatus::ONGOING])
            ->when($user, function ($query) use ($user) {
                $query->where('host_id', '!=', $user->id)
                    ->whereDoesntHave('participants', fn ($q) => $q->where('user_id', $user->id));
            })
            ->where(function ($query) {
                $query->whereNull('community_id')
                    ->orWhereHas('community', fn ($q) => $q->where('is_public', true));
            })
            ->orderBy('start_time')
            ->get();

        return view('home', compact('user', 'upcomingEvents', 'publicEvents'));
    }
}