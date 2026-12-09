<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Str;

class StudioController extends Controller
{
    public function index(Request $request): View
    {
        $tracks = $request->user()->tracks()->latest()->get();
        $genres = ['Afrobeat', 'Gakondo', 'Kinyatrap', 'Gospel', 'R&B', 'Hip-Hop', 'Amapiano', 'Drill'];
        $playlists = $request->user()->playlists()->latest()->get();
        return view('studio.index', compact('tracks', 'genres', 'playlists'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'genre' => ['required', 'string', 'max:50'],
            'media_type' => ['required', 'in:audio,video'],
            'media' => ['required', 'file', 'max:102400', 'mimetypes:audio/mpeg,audio/mp3,audio/mp4,audio/x-m4a,audio/aac,audio/wav,video/mp4,video/quicktime,video/x-msvideo,video/webm'],
            'thumbnail' => ['nullable', 'image', 'max:5120'],
        ]);

        $mediaPath = $request->file('media')->store('tracks/media', 'public');
        $thumbPath = $request->file('thumbnail')?->store('tracks/thumbnails', 'public');

        $request->user()->tracks()->create([
            'title' => $validated['title'],
            'slug' => Track::makeUniqueSlug($validated['title']),
            'description' => $validated['description'] ?? null,
            'genre' => $validated['genre'],
            'media_type' => $validated['media_type'],
            'media_path' => $mediaPath,
            'thumbnail_path' => $thumbPath,
        ]);

        // Mark user as artist once they upload
        if (!$request->user()->is_artist) {
            $request->user()->update(['is_artist' => true, 'stage_name' => $request->user()->stage_name ?: $request->user()->name]);
        }

        return redirect()->route('studio.index')->with('status', 'Track uploaded successfully.');
    }

    public function destroy(Request $request, Track $track): RedirectResponse
    {
        abort_unless($track->user_id === $request->user()->id, 403);
        $track->delete();
        return back()->with('status', 'Track deleted.');
    }
}
