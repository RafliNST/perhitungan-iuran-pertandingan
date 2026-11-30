<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\CommunityMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CommunityPageController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Komunitas yang dibuat user ATAU sudah diikuti user
        $myCommunities = Community::withCount('members')
            ->with(['owner', 'members'])
            ->where('owner_id', $user->id)
            ->orWhereHas('members', fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->get();

        // Komunitas publik lain yang belum diikuti user (untuk Modal Temukan Komunitas)
        $discoverCommunities = Community::withCount('members')
            ->with(['owner', 'members', 'events'])
            ->where('is_public', true)
            ->where('owner_id', '!=', $user->id)
            ->whereDoesntHave('members', fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->get();

        return view('communities.index', compact('myCommunities', 'discoverCommunities'));
    }

    public function create()
    {
        return view('communities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'privacy'     => ['required', 'in:Privat,Publik'],
        ]);

        $community = Community::create([
            'name'        => $validated['name'],
            'slug'        => Str::slug($validated['name']) . '-' . Str::random(5),
            'description' => $validated['description'] ?? 'Komunitas olahraga ' . $validated['name'],
            'is_public'   => $validated['privacy'] === 'Publik',
            'owner_id'    => Auth::id(),
        ]);

        return redirect()
            ->route('communities.index')
            ->with('community_created', $community->name);
    }

    public function join(Community $community)
    {
        Gate::authorize('join', $community);

        CommunityMember::firstOrCreate([
            'community_id' => $community->id,
            'user_id'      => Auth::id(),
        ]);

        return redirect()
            ->route('communities.index')
            ->with('join_success', 'Berhasil bergabung ke komunitas ' . $community->name . '!');
    }
}