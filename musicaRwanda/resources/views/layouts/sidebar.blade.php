@php
    $nav = [
        ['label' => 'Home', 'route' => 'home', 'match' => 'home', 'icon' => 'home'],
        ['label' => 'Trending Rwanda', 'route' => 'home', 'params' => ['sort' => 'trending'], 'match' => null, 'icon' => 'fire'],
        ['label' => 'Artists', 'route' => 'artists.index', 'match' => 'artists.*', 'icon' => 'users'],
        ['label' => 'Playlists', 'route' => 'playlists.index', 'match' => 'playlists.*', 'icon' => 'playlist'],
        ['label' => 'Artist Studio', 'route' => 'studio.index', 'match' => 'studio.*', 'icon' => 'studio'],
    ];
    $isTrending = request()->routeIs('home') && request('sort') === 'trending';
@endphp
<nav class="py-2">
    @foreach($nav as $item)
        @php
            $active = $item['icon'] === 'fire' ? $isTrending : ($item['match'] ? request()->routeIs($item['match']) && !$isTrending : false);
            $url = route($item['route'], $item['params'] ?? []);
        @endphp
        <a href="{{ $url }}"
           class="flex items-center gap-5 mx-2 px-3 h-10 rounded-[10px] text-sm transition"
           :class="sidebarMini ? 'md:flex-col md:gap-1 md:h-16 md:justify-center md:px-0 md:mx-1 md:text-[10px]' : ''"
           style="background: {{ $active ? 'var(--yt-bg-surface)' : 'transparent' }}; color: var(--yt-text-primary); font-weight: {{ $active ? '500' : '400' }};"
           onmouseover="if('{{ $active }}'!=='1')this.style.background='var(--yt-bg-surface)'" onmouseout="this.style.background='{{ $active ? 'var(--yt-bg-surface)' : 'transparent' }}'">
            <span class="w-6 h-6 shrink-0 flex items-center justify-center">
                @if($item['icon']==='home')
                    <svg class="w-6 h-6" fill="{{ $active ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10.5L12 3l9 7.5V21a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1V10.5z"/></svg>
                @elseif($item['icon']==='fire')
                    <svg class="w-6 h-6" fill="{{ $active ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/></svg>
                @elseif($item['icon']==='users')
                    <svg class="w-6 h-6" fill="{{ $active ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20v-1a4 4 0 00-4-4H5a4 4 0 00-4 4v1M9 11a4 4 0 100-8 4 4 0 000 8zm12 9v-1a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
                @elseif($item['icon']==='playlist')
                    <svg class="w-6 h-6" fill="{{ $active ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h12M4 10h12M4 14h7m4 1l2 2 4-5"/></svg>
                @elseif($item['icon']==='studio')
                    <svg class="w-6 h-6" fill="{{ $active ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14v-4zM3 8a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/></svg>
                @endif
            </span>
            <span class="truncate" :class="sidebarMini ? 'md:text-[10px] md:text-center' : ''">{{ $item['label'] }}</span>
        </a>
    @endforeach

    <div class="my-3 mx-4 border-t" style="border-color:var(--yt-border-subtle);" x-show="!sidebarMini"></div>
    <div class="px-5 py-2" x-show="!sidebarMini">
        <p class="text-xs leading-relaxed" style="color:var(--yt-text-secondary);">Made by <span style="color:var(--yt-text-primary);">Yves Niyonshuti</span></p>
        <p class="text-[11px] mt-0.5" style="color:#717171;">Kigali, Rwanda</p>
    </div>
</nav>
