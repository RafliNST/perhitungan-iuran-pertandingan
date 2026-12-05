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

        $myCommunities = $user
            ? Community::with(['owner', 'members', 'events'])
                ->withCount('members')
                ->where('owner_id', $user->id)
                ->orWhereHas('members', fn ($q) => $q->where('user_id', $user->id))
                ->latest()
                ->get()
            : collect();

        $discoverCommunities = Community::with(['owner', 'members', 'events'])
            ->withCount('members')
            ->where('is_public', true)
            ->when($user, fn ($q) => $q->whereNotIn('id', $myCommunities->pluck('id')))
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
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'privacy'     => ['required', 'in:Privat,Publik'],
            // Validasi
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            // Simpan file jika diunggah
        ]);

        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('community_banners', 'public');
            $data['banner_url'] = asset('storage/' . $path); // Sesuaikan nama kolom DB Anda (banner_url / banner_url)
        }

        

        $community = Community::create([
            'name'        => $data['name'],
            'slug'        => Str::slug($data['name']) . '-' . Str::random(5),
            'description' => $data['description'] ?? 'Komunitas olahraga ' . $data['name'],
            'is_public'   => $data['privacy'] === 'Publik',
            'owner_id'    => Auth::id(),
            'banner_url'   => $data['banner_url'] ?? null,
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