<x-app-layout>
    <x-slot name="title">Artist Studio</x-slot>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
            <div>
                <p class="text-amber-400 text-xs font-semibold uppercase tracking-wider mb-1">Creator space</p>
                <h1 class="text-3xl font-extrabold">Artist Studio</h1>
                <p class="text-stone-400 mt-2">Upload your Rwandan music or video and share it with the world.</p>
            </div>
            @if(auth()->user()->is_artist)
                <a href="{{ route('artists.show', auth()->user()) }}" class="inline-flex items-center px-4 py-2 rounded-full bg-stone-800 border border-stone-700 text-sm font-medium hover:bg-stone-700">View my channel</a>
            @endif
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-rose-950/40 border border-rose-800 text-rose-200 px-4 py-3 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Upload form --}}
            <div class="lg:col-span-1">
                <div class="rounded-2xl bg-stone-900 border border-stone-800 p-6">
                    <h2 class="text-lg font-bold mb-1">Upload new track</h2>
                    <p class="text-xs text-stone-400 mb-5">MP3/audio or MP4/video. Max 100MB.</p>
                    <form method="POST" action="{{ route('studio.tracks.store') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-stone-300 mb-1">Title *</label>
                            <input name="title" value="{{ old('title') }}" required maxlength="150" class="w-full rounded-lg bg-stone-950 border-stone-700 text-sm text-stone-100 focus:ring-amber-500 focus:border-amber-500" placeholder="e.g. Kigali Nights" />
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-stone-300 mb-1">Genre *</label>
                                <select name="genre" required class="w-full rounded-lg bg-stone-950 border-stone-700 text-sm text-stone-100 focus:ring-amber-500 focus:border-amber-500">
                                    @foreach($genres as $g)
                                        <option value="{{ $g }}" @selected(old('genre')===$g)>{{ $g }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-stone-300 mb-1">Type *</label>
                                <select name="media_type" required class="w-full rounded-lg bg-stone-950 border-stone-700 text-sm text-stone-100 focus:ring-amber-500 focus:border-amber-500">
                                    <option value="audio" @selected(old('media_type')==='audio')>Audio (MP3)</option>
                                    <option value="video" @selected(old('media_type')==='video')>Video (MP4)</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-stone-300 mb-1">Description</label>
                            <textarea name="description" rows="3" maxlength="5000" class="w-full rounded-lg bg-stone-950 border-stone-700 text-sm text-stone-100 focus:ring-amber-500 focus:border-amber-500" placeholder="Tell listeners about this track...">{{ old('description') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-stone-300 mb-1">Media file * (mp3/mp4)</label>
                            <input type="file" name="media" required accept=".mp3,.mp4,.m4a,.aac,.wav,.webm,.mov,.avi,audio/*,video/*" class="block w-full text-sm text-stone-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-stone-800 file:text-amber-400 hover:file:bg-stone-700" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-stone-300 mb-1">Cover thumbnail (optional)</label>
                            <input type="file" name="thumbnail" accept="image/*" class="block w-full text-sm text-stone-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-stone-800 file:text-amber-400 hover:file:bg-stone-700" />
                        </div>
                        <button type="submit" class="w-full px-4 py-3 rounded-lg bg-amber-500 hover:bg-amber-400 text-stone-950 font-bold text-sm">Publish track</button>
                    </form>
                </div>

                <div class="rounded-2xl bg-stone-900 border border-stone-800 p-6 mt-6">
                    <h2 class="text-lg font-bold mb-1">Your playlists</h2>
                    <p class="text-xs text-stone-400 mb-4">Organize your Rwandan music.</p>
                    <form method="POST" action="{{ route('playlists.store') }}" class="flex gap-2 mb-4">
                        @csrf
                        <input name="name" required maxlength="120" placeholder="New playlist name" class="flex-1 rounded-lg bg-stone-950 border-stone-700 text-sm text-stone-100 focus:ring-amber-500 focus:border-amber-500" />
                        <button class="px-3 py-2 rounded-lg bg-stone-800 border border-stone-700 hover:bg-stone-700 text-sm font-semibold">Add</button>
                    </form>
                    <ul class="space-y-2">
                        @forelse($playlists as $pl)
                            <li class="flex items-center justify-between text-sm">
                                <a href="{{ route('playlists.show', $pl) }}" class="text-stone-200 hover:text-amber-400 truncate">{{ $pl->name }}</a>
                                <span class="text-xs text-stone-500">{{ $pl->tracks()->count() }} tracks</span>
                            </li>
                        @empty
                            <li class="text-sm text-stone-500">No playlists yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- My uploads --}}
            <div class="lg:col-span-2">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold">My uploads</h2>
                    <span class="text-sm text-stone-400">{{ $tracks->count() }} tracks</span>
                </div>
                <div class="space-y-3">
                    @forelse($tracks as $track)
                        <div class="flex gap-4 p-3 rounded-xl bg-stone-900 border border-stone-800">
                            <a href="{{ route('tracks.show', $track) }}" class="w-40 shrink-0 aspect-video rounded-lg overflow-hidden bg-stone-800 block">
                                <img src="{{ $track->thumbnail_url }}" class="w-full h-full object-cover" alt="{{ $track->title }}">
                            </a>
                            <div class="min-w-0 flex-1 py-1">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <a href="{{ route('tracks.show', $track) }}" class="font-semibold text-white hover:text-amber-400 block truncate">{{ $track->title }}</a>
                                        <p class="text-xs text-stone-400 mt-1">{{ $track->genre }} · {{ strtoupper($track->media_type) }} · {{ $track->created_at->format('M j, Y') }}</p>
                                        <div class="flex gap-4 mt-2 text-xs text-stone-400">
                                            <span>{{ number_format($track->views_count) }} views</span>
                                            <span>{{ number_format($track->likes_count) }} likes</span>
                                            <span>{{ $track->comments()->count() }} comments</span>
                                        </div>
                                    </div>
                                    <form method="POST" action="{{ route('studio.tracks.destroy', $track) }}" onsubmit="return confirm('Delete this track?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-xs text-rose-400 hover:text-rose-300 px-2 py-1">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-16 text-stone-400 border border-dashed border-stone-800 rounded-2xl">
                            <p class="font-medium text-stone-200">No uploads yet</p>
                            <p class="text-sm mt-1">Use the form to publish your first Rwandan track.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
