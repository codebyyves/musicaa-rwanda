<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlaylistController extends Controller
{
    public function index(): View
    {
        $playlists = Playlist::with('user')
            ->withCount('tracks')
            ->where('is_public', true)
            ->latest()
            ->get();

        return view('playlists.index', compact('playlists'));
    }

    public function show(Playlist $playlist): View
    {
        abort_unless($playlist->is_public || (auth()->check() && auth()->id() === $playlist->user_id), 404);
        $playlist->load(['user', 'tracks.user']);
        return view('playlists.show', compact('playlist'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $request->user()->playlists()->create($validated);

        return back()->with('status', 'Playlist created.');
    }

    public function addTrack(Request $request, Playlist $playlist): RedirectResponse
    {
        abort_unless($request->user()->id === $playlist->user_id, 403);
        $validated = $request->validate(['track_id' => ['required', 'exists:tracks,id']]);
        $playlist->tracks()->syncWithoutDetaching([$validated['track_id']]);
        return back()->with('status', 'Track added to playlist.');
    }
}
