<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Track;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function feed(Request $request): JsonResponse
    {
        $user = $request->user();

        // Daily info / new releases / top playing derived from real tracks (Laravel source for demo/local).
        $newReleases = Track::with('user')->latest()->take(5)->get()->map(fn ($t) => $this->trackPayload($t, 'new_release'));
        $topPlaying = Track::with('user')->orderByDesc('views_count')->take(5)->get()->map(fn ($t) => $this->trackPayload($t, 'top_playing'));
        $featuredArtist = User::where('is_artist', true)->withCount('tracks')->inRandomOrder()->first();
        $dailyDigest = [[
            'id' => 'digest-' . now()->toDateString(),
            'type' => 'daily_digest',
            'title' => 'Daily Rwanda Music Digest',
            'body' => ($featuredArtist ? ('Featured artist: ' . $featuredArtist->display_name . '. ') : '') . 'Fresh drops and top chart movers are ready for you today.',
            'url' => route('home'),
            'time' => now()->diffForHumans(),
            'read' => false,
        ]];

        $personal = $user
            ? Notification::where('user_id', $user->id)->latest()->take(20)->get()->map(fn ($n) => [
                'id' => $n->id,
                'type' => $n->type,
                'title' => $n->title,
                'body' => $n->body,
                'url' => $n->data['url'] ?? route('home'),
                'time' => $n->created_at->diffForHumans(),
                'read' => (bool) $n->read_at,
            ])
            : collect();

        $unread = $user ? Notification::where('user_id', $user->id)->whereNull('read_at')->count() : 0;
        $prefs = $user ? DB::table('notification_preferences')->where('user_id', $user->id)->first() : null;

        return response()->json([
            'unread' => $unread,
            'preferences' => [
                'new_releases' => (bool) ($prefs->new_releases ?? true),
                'top_playing' => (bool) ($prefs->top_playing ?? true),
                'daily_digest' => (bool) ($prefs->daily_digest ?? true),
                'push_enabled' => (bool) ($prefs->push_enabled ?? false),
            ],
            'personal' => $personal,
            'newReleases' => $newReleases,
            'topPlayingSongs' => $topPlaying,
            'dailyDigest' => $dailyDigest,
        ]);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        Notification::where('user_id', $request->user()->id)->whereNull('read_at')->update(['read_at' => now()]);
        return response()->json(['ok' => true]);
    }

    public function markRead(Request $request, Notification $notification): JsonResponse
    {
        abort_unless($notification->user_id === $request->user()->id, 403);
        $notification->forceFill(['read_at' => now()])->save();
        return response()->json(['ok' => true]);
    }

    public function preferences(Request $request): JsonResponse
    {
        $data = $request->validate([
            'new_releases' => ['sometimes', 'boolean'],
            'top_playing' => ['sometimes', 'boolean'],
            'daily_digest' => ['sometimes', 'boolean'],
            'push_enabled' => ['sometimes', 'boolean'],
        ]);
        $userId = $request->user()->id;
        $existing = DB::table('notification_preferences')->where('user_id', $userId)->first();
        $payload = array_merge([
            'new_releases' => (bool) ($existing->new_releases ?? true),
            'top_playing' => (bool) ($existing->top_playing ?? true),
            'daily_digest' => (bool) ($existing->daily_digest ?? true),
            'push_enabled' => (bool) ($existing->push_enabled ?? false),
        ], $data);
        DB::table('notification_preferences')->updateOrInsert(
            ['user_id' => $userId],
            array_merge($payload, ['updated_at' => now(), 'created_at' => $existing->created_at ?? now()])
        );
        return response()->json(['ok' => true, 'preferences' => $payload]);
    }

    public function pushSubscribe(Request $request): JsonResponse
    {
        $data = $request->validate([
            'endpoint' => ['required', 'string', 'max:2048'],
            'keys.p256dh' => ['nullable', 'string'],
            'keys.auth' => ['nullable', 'string'],
            'contentEncoding' => ['nullable', 'string', 'max:50'],
        ]);
        DB::table('push_subscriptions')->updateOrInsert(
            ['endpoint' => $data['endpoint']],
            [
                'user_id' => $request->user()->id,
                'public_key' => $data['keys']['p256dh'] ?? null,
                'auth_token' => $data['keys']['auth'] ?? null,
                'content_encoding' => $data['contentEncoding'] ?? 'aesgcm',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
        DB::table('notification_preferences')->updateOrInsert(
            ['user_id' => $request->user()->id],
            ['push_enabled' => true, 'new_releases' => true, 'top_playing' => true, 'daily_digest' => true, 'updated_at' => now(), 'created_at' => now()]
        );
        return response()->json(['ok' => true]);
    }

    private function trackPayload(Track $t, string $type): array
    {
        return [
            'id' => $type . '-' . $t->id,
            'type' => $type,
            'title' => $type === 'new_release' ? ('New release: ' . $t->title) : ('Top playing: ' . $t->title),
            'body' => $t->user->display_name . ' · ' . number_format($t->views_count) . ' plays · ' . $t->genre,
            'url' => route('tracks.show', $t),
            'thumb' => $t->thumbnail_url,
            'time' => $t->created_at->diffForHumans(),
            'read' => false,
        ];
    }
}
