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

        if ($user) {
            // Acara mendatang milik user (sebagai host atau peserta)
            $upcomingEvents = Event::with(['community', 'host'])
                ->where('status', '!=', EventStatus::COMPLETED)
                ->where(function ($q) use ($user) {
                    $q->where('host_id', $user->id)
                      ->orWhereHas('participants', fn ($p) => $p->where('user_id', $user->id));
                })
                ->orderBy('start_time')
                ->get();

            // Acara publik lain yang belum diikuti user
            $publicEvents = Event::with(['community', 'host'])
                ->where('status', '!=', EventStatus::COMPLETED)
                ->where('host_id', '!=', $user->id)
                ->whereDoesntHave('participants', fn ($p) => $p->where('user_id', $user->id))
                ->where(function ($q) {
                    $q->whereNull('community_id')
                      ->orWhereHas('community', fn ($c) => $c->where('is_public', true));
                })
                ->orderBy('start_time')
                ->get();
        } else {
            $upcomingEvents = collect();
            $publicEvents = Event::with(['community', 'host'])
                ->where('status', '!=', EventStatus::COMPLETED)
                ->where(function ($q) {
                    $q->whereNull('community_id')
                      ->orWhereHas('community', fn ($c) => $c->where('is_public', true));
                })
                ->orderBy('start_time')
                ->get();
        }

        return view('home', compact('upcomingEvents', 'publicEvents'));
    }
}