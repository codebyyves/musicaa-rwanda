@props(['track'])
<a href="{{ route('tracks.show', $track) }}" class="group block">
    <div class="relative aspect-video overflow-hidden rounded-xl" style="background:#1a1a1a;">
        <img src="{{ $track->thumbnail_url }}" alt="{{ $track->title }}" loading="lazy"
             class="w-full h-full object-cover transition-transform duration-200 group-hover:scale-[1.02]">
        <div class="absolute bottom-2 right-2 px-1.5 py-0.5 rounded text-[12px] font-medium text-white"
             style="background:rgba(0,0,0,0.8);">
            @if($track->media_type === 'audio')
                AUDIO
            @else
                VIDEO
            @endif
        </div>
    </div>
    <div class="flex gap-3 mt-3">
        <img src="{{ $track->user->avatar_url }}" alt="{{ $track->user->display_name }}" class="w-9 h-9 rounded-full object-cover shrink-0 mt-0.5" style="background:#333;">
        <div class="min-w-0 flex-1 pr-2">
            <h3 class="yt-title-card" title="{{ $track->title }}">{{ $track->title }}</h3>
            <div class="mt-1">
                <p class="yt-meta truncate hover:text-white">
                    <span>{{ $track->user->display_name }}</span>
                </p>
                <p class="yt-meta">
                    <span>{{ number_format($track->views_count) }} views</span>
                    <span class="mx-1">·</span>
                    <span>{{ $track->created_at->diffForHumans() }}</span>
                </p>
            </div>
        </div>
    </div>
</a>
