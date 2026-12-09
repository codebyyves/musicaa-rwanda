<x-app-layout>
    <x-slot name="title">Playlists</x-slot>
    <div class="px-4 md:px-6 py-6">
        <h1 class="text-2xl font-bold" style="color:var(--yt-text-primary);">Playlists</h1>
        <p class="yt-meta mt-1 mb-6">Rwandan music collections curated by the community.</p>

        @auth
        <div class="mb-6 p-4 rounded-xl" style="background:var(--yt-bg-surface);">
            <h2 class="font-medium mb-3" style="color:var(--yt-text-primary);">Create a playlist</h2>
            <form method="POST" action="{{ route('playlists.store') }}" class="flex flex-col sm:flex-row gap-3">
                @csrf
                <input name="name" required maxlength="120" placeholder="Playlist name" class="flex-1 h-10 px-4 rounded-lg text-sm outline-none" style="background:var(--yt-bg-input);border:1px solid var(--yt-border-subtle);color:var(--yt-text-primary);" />
                <input name="description" maxlength="1000" placeholder="Description (optional)" class="flex-1 h-10 px-4 rounded-lg text-sm outline-none" style="background:var(--yt-bg-input);border:1px solid var(--yt-border-subtle);color:var(--yt-text-primary);" />
                <button class="yt-pill justify-center" style="background:var(--yt-text-primary);color:var(--yt-chip-active-text);">Create</button>
            </form>
        </div>
        @endauth

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @forelse($playlists as $playlist)
                <a href="{{ route('playlists.show', $playlist) }}" class="block rounded-xl overflow-hidden transition" style="background:var(--yt-bg-surface);" onmouseover="this.style.background='var(--yt-bg-surface-hover)'" onmouseout="this.style.background='var(--yt-bg-surface)'">
                    <div class="aspect-video flex items-center justify-center" style="background:#1a1a1a;">
                        <div class="text-center">
                            <svg class="w-10 h-10 mx-auto" style="color:var(--yt-text-secondary);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 10h16M4 14h10m-2 4h8"/></svg>
                            <p class="yt-meta mt-2">{{ $playlist->tracks_count }} tracks</p>
                        </div>
                    </div>
                    <div class="p-3">
                        <h2 class="font-medium truncate" style="color:var(--yt-text-primary);">{{ $playlist->name }}</h2>
                        <p class="yt-meta mt-1">By {{ $playlist->user->display_name }}</p>
                    </div>
                </a>
            @empty
                <p class="yt-meta">No playlists yet.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
