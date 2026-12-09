<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->toString();
        $genre = $request->string('genre')->toString();
        $sort = $request->string('sort')->toString();

        $query = Track::with('user')->search($q);

        // "Audio Tracks" / "Music Videos" chips map to media_type; others map to genre.
        if ($genre === 'Audio Tracks' || $genre === 'Audio') {
            $query->where('media_type', 'audio');
        } elseif ($genre === 'Music Videos') {
            $query->where('media_type', 'video');
        } else {
            $query->genre($genre);
        }

        if ($sort === 'trending') {
            $query->orderByDesc('views_count')->orderByDesc('likes_count');
        } else {
            $query->latest();
        }

        $tracks = $query->paginate(12)->withQueryString();

        $trending = Track::with('user')
            ->orderByDesc('views_count')
            ->orderByDesc('likes_count')
            ->take(8)
            ->get();

        $genres = ['All', 'Afrobeat', 'Gakondo', 'Kinyatrap', 'Gospel', 'R&B', 'Hip-Hop', 'Audio Tracks', 'Music Videos'];

        return view('home', compact('tracks', 'trending', 'genres', 'q', 'genre', 'sort'));
    }
}
