<x-app-layout>
    <x-slot name="title">{{ $artist->display_name }}</x-slot>
    <div class="px-4 md:px-6 py-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5 pb-6 border-b" style="border-color:var(--yt-border-subtle);">
            <img src="{{ $artist->avatar_url }}" class="w-24 h-24 md:w-32 md:h-32 rounded-full object-cover" alt="{{ $artist->display_name }}">
            <div class="flex-1 min-w-0">
                <h1 class="text-3xl font-bold" style="color:var(--yt-text-primary);">{{ $artist->display_name }}</h1>
                <p class="yt-meta mt-1">{{ '@' }}{{ Str::slug($artist->display_name,'') }} · {{ $tracks->total() }} tracks · {{ number_format($totalViews) }} views</p>
                <p class="yt-meta mt-1">{{ $artist->city ?? 'Kigali' }}, Rwanda</p>
                @if($artist->bio)<p class="text-sm mt-3 max-w-2xl" style="color:var(--yt-text-secondary);">{{ $artist->bio }}</p>@endif
            </div>
        </div>
        <h2 class="text-xl font-bold mt-6 mb-4" style="color:var(--yt-text-primary);">Uploads</h2>
        @if($tracks->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-x-4 gap-y-8">
                @foreach($tracks as $track)
                    <x-track-card :track="$track" />
                @endforeach
            </div>
            <div class="mt-10">{{ $tracks->links() }}</div>
        @else
            <p class="yt-meta py-10">This artist hasn't uploaded any tracks yet.</p>
        @endif
    </div>
</x-app-layout>
