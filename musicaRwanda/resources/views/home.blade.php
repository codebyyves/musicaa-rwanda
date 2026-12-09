<x-app-layout>
    <x-slot name="title">{{ $q ? "Search: $q" : 'Home' }}</x-slot>

    {{-- Sticky genre chips bar --}}
    <div class="sticky top-14 z-20" style="background:var(--yt-bg-base);">
        <div class="px-4 md:px-6 py-3 flex gap-3 overflow-x-auto scrollbar-hide">
            @foreach($genres as $g)
                @php
                    $active = ($genre ?: 'All') === $g;
                    $params = array_filter(['genre' => $g === 'All' ? null : $g, 'q' => $q ?: null, 'sort' => request('sort')]);
                @endphp
                <a href="{{ route('home', $params) }}" class="yt-chip {{ $active ? 'yt-chip-active' : '' }}">{{ $g }}</a>
            @endforeach
        </div>
    </div>

    <div class="px-4 md:px-6 pb-8">
        @if(request('sort') === 'trending')
            <div class="pt-4 pb-2">
                <h1 class="text-2xl font-bold" style="color:var(--yt-text-primary);">Trending in Rwanda</h1>
                <p class="yt-meta mt-1">What’s hot across Rwandan music and video right now.</p>
            </div>
        @elseif(!$q && (!$genre || $genre === 'All'))
            <div class="pt-4 pb-2 flex items-end justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold" style="color:var(--yt-text-primary);">Trending in Rwanda</h1>
                    <p class="yt-meta mt-1">Discover music and videos from Rwandan artists.</p>
                </div>
            </div>
            @if($trending->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-x-4 gap-y-8 mb-8">
                    @foreach($trending as $track)
                        <x-track-card :track="$track" />
                    @endforeach
                </div>
                <div class="border-t my-2" style="border-color:var(--yt-border-subtle);"></div>
                <h2 class="text-xl font-bold mt-6 mb-4" style="color:var(--yt-text-primary);">Latest uploads</h2>
            @endif
        @else
            <div class="pt-4 pb-2">
                <h1 class="text-xl font-bold" style="color:var(--yt-text-primary);">
                    @if($q) Results for "{{ $q }}" @else {{ $genre }} @endif
                </h1>
                @if($q)<p class="yt-meta mt-1">Search results across Rwandan songs, artists, and genres.</p>@endif
            </div>
        @endif

        @if($tracks->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-x-4 gap-y-8 mt-4">
                @foreach($tracks as $track)
                    <x-track-card :track="$track" />
                @endforeach
            </div>
            <div class="mt-10">{{ $tracks->links() }}</div>
        @else
            <div class="py-20 text-center">
                <div class="mx-auto w-16 h-16 rounded-full flex items-center justify-center mb-4" style="background:var(--yt-bg-surface);">
                    <svg class="w-8 h-8" style="color:var(--yt-text-secondary);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="1.8" d="M9 19V6l12-2v13M9 19a2 2 0 11-4 0 2 2 0 014 0zm12-2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <h3 class="text-lg font-medium" style="color:var(--yt-text-primary);">No tracks found</h3>
                <p class="yt-meta mt-2">Try a different search or genre, or upload the first Rwandan track.</p>
                @auth
                    <a href="{{ route('studio.index') }}" class="yt-pill mt-5" style="background:var(--yt-text-primary);color:var(--yt-chip-active-text);">Upload a track</a>
                @endauth
            </div>
        @endif
    </div>
</x-app-layout>
