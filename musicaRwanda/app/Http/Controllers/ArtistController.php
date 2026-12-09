<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class ArtistController extends Controller
{
    public function show(User $artist): View
    {
        abort_unless($artist->is_artist, 404);

        $tracks = $artist->tracks()->latest()->paginate(12);
        $totalViews = $artist->tracks()->sum('views_count');
        $totalLikes = $artist->tracks()->sum('likes_count');

        return view('artists.show', compact('artist', 'tracks', 'totalViews', 'totalLikes'));
    }

    public function index(): View
    {
        $artists = User::where('is_artist', true)
            ->withCount('tracks')
            ->withSum('tracks as total_views', 'views_count')
            ->orderByDesc('total_views')
            ->get();

        return view('artists.index', compact('artists'));
    }
}
