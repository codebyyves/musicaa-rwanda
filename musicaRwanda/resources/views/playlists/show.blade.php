<x-app-layout>
    <x-slot name="title">{{ $playlist->name }}</x-slot>
    <div class="px-4 md:px-6 py-6">
        <h1 class="text-2xl font-bold" style="color:var(--yt-text-primary);">{{ $playlist->name }}</h1>
        <p class="yt-meta mt-1">By {{ $playlist->user->display_name }} · {{ $playlist->tracks->count() }} tracks</p>
        @if($playlist->description)<p class="text-sm mt-3 max-w-2xl" style="color:var(--yt-text-secondary);">{{ $playlist->description }}</p>@endif

        <div class="mt-6 space-y-2">
            @forelse($playlist->tracks as $i => $track)
                <a href="{{ route('tracks.show', $track) }}" class="flex items-center gap-3 p-2 rounded-xl transition hover:bg-[#272727]">
                    <span class="w-6 text-center yt-meta">{{ $i + 1 }}</span>
                    <div class="w-40 aspect-video rounded-lg overflow-hidden shrink-0" style="background:#1a1a1a;">
                        <img src="{{ $track->thumbnail_url }}" class="w-full h-full object-cover" alt="{{ $track->title }}">
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-sm font-medium line-clamp-2" style="color:var(--yt-text-primary);">{{ $track->title }}</h3>
                        <p class="yt-meta mt-1 truncate">{{ $track->user->display_name }} · {{ number_format($track->views_count) }} views</p>
                    </div>
                </a>
            @empty
                <p class="yt-meta py-10">This playlist is empty.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
