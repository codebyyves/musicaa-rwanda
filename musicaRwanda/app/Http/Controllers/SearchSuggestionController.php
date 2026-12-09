<?php

namespace App\Http\Controllers;

use App\Models\Track;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchSuggestionController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 1) {
            $top = Track::query()->orderByDesc('views_count')->limit(5)->pluck('title');
            return response()->json(['suggestions' => $top->values()]);
        }

        $like = '%' . str_replace(['%', '_'], ['\%', '\_'], $q) . '%';

        $tracks = Track::query()
            ->where('title', 'like', $like)
            ->orderByDesc('views_count')
            ->limit(5)
            ->pluck('title');

        $artists = User::query()
            ->where('is_artist', true)
            ->where(function ($qq) use ($like) {
                $qq->where('stage_name', 'like', $like)->orWhere('name', 'like', $like);
            })
            ->limit(4)
            ->get()
            ->map(fn ($u) => $u->display_name);

        $genres = collect(['Afrobeat','Gakondo','Kinyatrap','Gospel','R&B','Hip-Hop','Amapiano','Drill'])
            ->filter(fn ($g) => str_contains(mb_strtolower($g), mb_strtolower($q)));

        $suggestions = $tracks->merge($artists)->merge($genres)
            ->map(fn ($v) => trim((string) $v))
            ->filter()
            ->unique()
            ->take(8)
            ->values();

        return response()->json(['suggestions' => $suggestions]);
    }
}
