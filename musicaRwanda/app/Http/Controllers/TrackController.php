<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackController extends Controller
{
    public function show(Track $track): View
    {
        $track->load(['user', 'comments.user']);
        $track->increment('views_count');

        $related = Track::with('user')
            ->where('id', '!=', $track->id)
            ->where(function ($q) use ($track) {
                $q->where('genre', $track->genre)->orWhere('user_id', $track->user_id);
            })
            ->latest()
            ->take(8)
            ->get();

        $liked = in_array($track->id, session('liked_tracks', []), true);

        return view('tracks.show', compact('track', 'related', 'liked'));
    }

    public function like(Request $request, Track $track): RedirectResponse
    {
        $liked = session('liked_tracks', []);
        if (in_array($track->id, $liked, true)) {
            $liked = array_values(array_diff($liked, [$track->id]));
            $track->decrement('likes_count');
        } else {
            $liked[] = $track->id;
            $track->increment('likes_count');
        }
        session(['liked_tracks' => $liked]);

        return back();
    }
}
