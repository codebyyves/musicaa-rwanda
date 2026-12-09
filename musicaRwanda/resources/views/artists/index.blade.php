<x-app-layout>
    <x-slot name="title">Artists</x-slot>
    <div class="px-4 md:px-6 py-6">
        <h1 class="text-2xl font-bold" style="color:var(--yt-text-primary);">Rwandan Artists</h1>
        <p class="yt-meta mt-1 mb-6">Channels from creators across Rwanda.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @forelse($artists as $artist)
                <a href="{{ route('artists.show', $artist) }}" class="flex items-center gap-4 p-4 rounded-xl transition" style="background:var(--yt-bg-surface);" onmouseover="this.style.background='var(--yt-bg-surface-hover)'" onmouseout="this.style.background='var(--yt-bg-surface)'">
                    <img src="{{ $artist->avatar_url }}" class="w-16 h-16 rounded-full object-cover shrink-0" alt="{{ $artist->display_name }}">
                    <div class="min-w-0">
                        <h2 class="font-medium truncate" style="color:var(--yt-text-primary);">{{ $artist->display_name }}</h2>
                        <p class="yt-meta truncate">{{ $artist->city ?? 'Kigali' }}, Rwanda</p>
                        <p class="yt-meta mt-1">{{ $artist->tracks_count }} tracks · {{ number_format($artist->total_views ?? 0) }} views</p>
                    </div>
                </a>
            @empty
                <p class="yt-meta">No artists yet.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
