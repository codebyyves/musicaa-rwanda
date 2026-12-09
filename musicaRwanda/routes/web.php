<?php

use App\Http\Controllers\ArtistController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudioController;
use App\Http\Controllers\TrackController;
use App\Http\Controllers\SearchSuggestionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotificationController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/tracks/{track}', [TrackController::class, 'show'])->name('tracks.show');
Route::post('/tracks/{track}/like', [TrackController::class, 'like'])->name('tracks.like');

Route::get('/artists', [ArtistController::class, 'index'])->name('artists.index');
Route::get('/artists/{artist}', [ArtistController::class, 'show'])->name('artists.show');

Route::get('/playlists', [PlaylistController::class, 'index'])->name('playlists.index');
Route::get('/playlists/{playlist}', [PlaylistController::class, 'show'])->name('playlists.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('studio.index'))->name('dashboard');

    Route::get('/studio', [StudioController::class, 'index'])->name('studio.index');
    Route::post('/studio/tracks', [StudioController::class, 'store'])->name('studio.tracks.store');
    Route::delete('/studio/tracks/{track}', [StudioController::class, 'destroy'])->name('studio.tracks.destroy');

    Route::post('/tracks/{track}/comments', [CommentController::class, 'store'])->name('comments.store');

    Route::post('/playlists', [PlaylistController::class, 'store'])->name('playlists.store');
    Route::post('/playlists/{playlist}/tracks', [PlaylistController::class, 'addTrack'])->name('playlists.tracks.add');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/preferences', [NotificationController::class, 'preferences'])->name('notifications.preferences');
    Route::post('/notifications/push-subscribe', [NotificationController::class, 'pushSubscribe'])->name('notifications.pushSubscribe');
});

Route::get('/search/suggestions', SearchSuggestionController::class)->name('search.suggestions');
Route::get('/notifications/feed', [NotificationController::class, 'feed'])->name('notifications.feed');

require __DIR__.'/auth.php';
