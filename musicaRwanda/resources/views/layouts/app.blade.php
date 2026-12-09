<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' - ' : '' }}musicaRwanda</title>
    <meta name="theme-color" content="#0f0f0f">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=roboto:400,500,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        window.__MR_CONFIG__ = {
            demoMode: {{ config('musicarwanda.demo_mode') ? 'true' : 'false' }},
            mediaApiBase: @json(config('musicarwanda.media_api_base')),
            artistApiBase: @json(config('musicarwanda.artist_api_base')),
            owner: @json(config('musicarwanda.owner')),
        };
    </script>
</head>
<body class="min-h-screen antialiased" style="background:var(--yt-bg-base);color:var(--yt-text-primary);" 
      x-data="{ sidebarOpen: window.innerWidth >= 1024, sidebarMini: localStorage.getItem('mr_sidebar_mini') === '1', mobileSearch: false }"
      x-on:toggle-sidebar.window="if(window.innerWidth>=1024){ sidebarMini=!sidebarMini; localStorage.setItem('mr_sidebar_mini', sidebarMini?'1':'0'); } else { sidebarOpen=!sidebarOpen }"
      x-on:resize.window="if(window.innerWidth>=1024){ sidebarOpen=true }">
    <div class="min-h-screen">
        @include('layouts.navigation')

        <x-notification-toasts />
        <x-install-app-popup />
        <div class="pt-14 flex">
            {{-- Desktop sidebar --}}
            <aside class="hidden md:block fixed top-14 left-0 bottom-0 overflow-y-auto z-30 border-r" 
                   :class="sidebarMini ? 'w-[72px]' : 'w-[240px]'"
                   style="background:var(--yt-bg-base); border-color:transparent;">
                @include('layouts.sidebar')
            </aside>

            {{-- Mobile sidebar overlay --}}
            <div x-show="sidebarOpen && window.innerWidth < 768" x-cloak class="fixed inset-0 z-50 md:hidden">
                <div class="absolute inset-0 bg-black/60" @click="sidebarOpen=false"></div>
                <aside class="absolute top-0 left-0 bottom-0 w-[240px] overflow-y-auto" style="background:var(--yt-bg-base);">
                    <div class="h-14 flex items-center px-4 gap-4 border-b" style="border-color:var(--yt-border-subtle);">
                        <button class="yt-icon-btn" @click="sidebarOpen=false">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <a href="{{ route('home') }}" class="flex items-center gap-1">
                            <span class="inline-flex items-center justify-center w-8 h-6 rounded-md" style="background:var(--yt-accent-red);">
                                <svg class="w-3.5 h-3.5 text-white ml-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M6 4l10 6-10 6V4z"/></svg>
                            </span>
                            <span class="text-lg font-bold tracking-tight" style="color:var(--yt-text-primary);">musicaRwanda</span>
                        </a>
                    </div>
                    <div class="py-2">
                        @include('layouts.sidebar')
                    </div>
                </aside>
            </div>

            {{-- Main content --}}
            <div class="flex-1 min-w-0" :class="{'md:ml-[240px]': !sidebarMini, 'md:ml-[72px]': sidebarMini}">
                @if (session('status'))
                    <div class="px-4 md:px-6 pt-4">
                        <div class="rounded-lg px-4 py-3 text-sm border" style="background:#1a2e1a;border-color:#2e7d32;color:#b7e0b7;">
                            {{ session('status') }}
                        </div>
                    </div>
                @endif

                <main>
                    {{ $slot }}
                </main>

                <footer class="mt-12 px-4 md:px-6 py-8 border-t text-xs" style="border-color:var(--yt-border-subtle);color:var(--yt-text-secondary);">
                    <div class="flex flex-wrap gap-x-4 gap-y-2 mb-3">
                        <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                        <a href="{{ route('artists.index') }}" class="hover:text-white">Artists</a>
                        <a href="{{ route('playlists.index') }}" class="hover:text-white">Playlists</a>
                        <a href="{{ route('studio.index') }}" class="hover:text-white">Artist Studio</a>
                        <span style="color:#717171;">About</span>
                    </div>
                    <p>© {{ date('Y') }} musicaRwanda. Built & owned by <span style="color:var(--yt-text-primary);">Yves Niyonshuti</span> · Kigali, Rwanda.</p>
                    <p class="mt-1" style="color:#717171;">A platform dedicated to showcasing and promoting Rwandan artists.</p>
                </footer>
            </div>
        </div>
    </div>
</body>
</html>
