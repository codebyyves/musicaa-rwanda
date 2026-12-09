<x-app-layout>
    <x-slot name="title">{{ $track->title }}</x-slot>

    <div class="px-4 md:px-6 py-6">
        <div class="flex flex-col xl:flex-row gap-6">
            {{-- Primary --}}
            <div class="flex-1 min-w-0">
                <div class="rounded-xl overflow-hidden aspect-video" style="background:#000;">
                    @if($track->media_type === 'video')
                        <video controls autoplay class="w-full h-full" poster="{{ $track->thumbnail_url }}">
                            <source src="{{ $track->media_url }}">
                            Your browser does not support the video tag.
                        </video>
                    @else
                        <div class="w-full h-full relative flex flex-col justify-end"
                             style="background: linear-gradient(to top, rgba(0,0,0,0.92) 0%, rgba(0,0,0,0.35) 45%, rgba(0,0,0,0.2) 100%), url('{{ $track->thumbnail_url }}') center/cover no-repeat;">
                            <div class="absolute top-4 left-4">
                                <span class="inline-flex items-center gap-2 px-3 py-1 rounded text-xs font-medium text-white" style="background:rgba(0,0,0,0.7);">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9 3v10.56A2.5 2.5 0 1011 16V7h4V3H9z"/></svg>
                                    AUDIO
                                </span>
                            </div>
                            <div class="p-6 md:p-8">
                                <p class="text-sm mb-1" style="color:#d0d0d0;">{{ $track->user->display_name }}</p>
                                <h2 class="text-2xl md:text-3xl font-bold text-white mb-5">{{ $track->title }}</h2>
                                <audio controls autoplay class="w-full" style="height:44px; filter: invert(1) hue-rotate(180deg) contrast(0.9);">
                                    <source src="{{ $track->media_url }}">
                                </audio>
                            </div>
                        </div>
                    @endif
                </div>

                <h1 class="yt-title-watch mt-3">{{ $track->title }}</h1>

                <div class="mt-3 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <a href="{{ route('artists.show', $track->user) }}" class="shrink-0">
                            <img src="{{ $track->user->avatar_url }}" class="w-10 h-10 rounded-full object-cover" alt="{{ $track->user->display_name }}">
                        </a>
                        <div class="min-w-0">
                            <a href="{{ route('artists.show', $track->user) }}" class="font-medium text-[16px] block truncate" style="color:var(--yt-text-primary);">{{ $track->user->display_name }}</a>
                            <p class="yt-meta truncate">{{ $track->user->city ?? 'Kigali' }}, Rwanda · {{ $track->user->tracks()->count() }} tracks</p>
                        </div>
                        <a href="{{ route('artists.show', $track->user) }}" class="ml-2 inline-flex items-center h-9 px-4 rounded-full text-sm font-medium shrink-0" style="background:var(--yt-text-primary);color:var(--yt-chip-active-text);">View channel</a>
                    </div>

                    <div class="flex items-center gap-2 flex-wrap">
                        <form method="POST" action="{{ route('tracks.like', $track) }}">
                            @csrf
                            <button type="submit" class="yt-pill {{ $liked ? 'ring-1 ring-[#f1f1f1]' : '' }}">
                                <svg class="w-5 h-5" fill="{{ $liked ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/></svg>
                                <span>{{ number_format($track->likes_count) }}</span>
                            </button>
                        </form>
                        <button type="button" onclick="navigator.clipboard.writeText(window.location.href); this.querySelector('.share-label').textContent='Copied!'; setTimeout(()=>this.querySelector('.share-label').textContent='Share',1500)" class="yt-pill">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                            <span class="share-label">Share</span>
                        </button>
                        <a href="{{ route('playlists.index') }}" class="yt-pill">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 5h14M5 12h14M5 19h8m4-2l2 2 3-4"/></svg>
                            <span>Save</span>
                        </a>
                    </div>
                </div>

                {{-- Description box --}}
                <div class="mt-4 rounded-xl p-3" style="background:var(--yt-bg-surface);">
                    <div class="flex gap-3 text-sm font-medium" style="color:var(--yt-text-primary);">
                        <span>{{ number_format($track->views_count) }} views</span>
                        <span>{{ $track->created_at->format('M j, Y') }}</span>
                        <span style="color:var(--yt-text-secondary);">#{{ str_replace(['&',' ','/'], ['','', ''], $track->genre) }}</span>
                    </div>
                    <p class="mt-2 text-sm whitespace-pre-line leading-relaxed" style="color:var(--yt-text-primary);">{{ $track->description ?: 'No description provided.' }}</p>
                    <p class="mt-3 text-xs" style="color:var(--yt-text-secondary);">Genre: {{ $track->genre }} · {{ strtoupper($track->media_type) }} · Uploaded from Kigali, Rwanda on musicaRwanda</p>
                </div>

                {{-- Comments --}}
                <div class="mt-6">
                    <h2 class="text-xl font-bold mb-4" style="color:var(--yt-text-primary);">{{ $track->comments->count() }} {{ Str::plural('Comment', $track->comments->count()) }}</h2>

                    @auth
                        <form method="POST" action="{{ route('comments.store', $track) }}" class="flex gap-3 mb-6">
                            @csrf
                            <img src="{{ auth()->user()->avatar_url }}" class="w-10 h-10 rounded-full object-cover shrink-0" alt="me">
                            <div class="flex-1">
                                <input name="body" required maxlength="1000" value="{{ old('body') }}" placeholder="Add a comment..."
                                       class="w-full bg-transparent border-0 border-b pb-1 text-sm outline-none focus:ring-0"
                                       style="border-color:var(--yt-border-subtle);color:var(--yt-text-primary);" />
                                @error('body') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                                <div class="mt-2 flex justify-end gap-2">
                                    <button type="submit" class="yt-pill" style="background:var(--yt-text-primary);color:var(--yt-chip-active-text);">Comment</button>
                                </div>
                            </div>
                        </form>
                    @else
                        <p class="yt-meta mb-6"><a href="{{ route('login') }}" style="color:var(--yt-accent-blue);">Sign in</a> to add a comment.</p>
                    @endauth

                    <div class="space-y-5">
                        @forelse($track->comments as $comment)
                            <div class="flex gap-3">
                                <img src="{{ $comment->user->avatar_url }}" class="w-10 h-10 rounded-full object-cover shrink-0" alt="{{ $comment->user->display_name }}">
                                <div>
                                    <div class="flex items-baseline gap-2">
                                        <span class="text-[13px] font-medium" style="color:var(--yt-text-primary);">{{ '@' }}{{ Str::slug($comment->user->display_name, '') }}</span>
                                        <span class="yt-meta">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-sm mt-1 leading-relaxed" style="color:var(--yt-text-primary);">{{ $comment->body }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="yt-meta">No comments yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Up next --}}
            <aside class="w-full xl:w-[402px] shrink-0">
                <h2 class="text-base font-bold mb-3" style="color:var(--yt-text-primary);">Up next</h2>
                <div class="space-y-2">
                    @forelse($related as $rel)
                        <a href="{{ route('tracks.show', $rel) }}" class="flex gap-2 group">
                            <div class="relative w-[168px] shrink-0 aspect-video rounded-lg overflow-hidden" style="background:#1a1a1a;">
                                <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->title }}" class="w-full h-full object-cover" loading="lazy">
                                <span class="absolute bottom-1 right-1 px-1 rounded text-[11px] font-medium text-white" style="background:rgba(0,0,0,0.8);">{{ $rel->media_type === 'audio' ? 'AUDIO' : 'VIDEO' }}</span>
                            </div>
                            <div class="min-w-0 flex-1 py-0.5">
                                <h3 class="text-sm font-medium line-clamp-2 leading-5 group-hover:text-white" style="color:var(--yt-text-primary);">{{ $rel->title }}</h3>
                                <p class="yt-meta mt-1 truncate">{{ $rel->user->display_name }}</p>
                                <p class="yt-meta">{{ number_format($rel->views_count) }} views · {{ $rel->created_at->diffForHumans() }}</p>
                            </div>
                        </a>
                    @empty
                        <p class="yt-meta">More tracks coming soon.</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
