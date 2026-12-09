<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'musicaRwanda') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>body{font-family:'Manrope',ui-sans-serif,system-ui,sans-serif;}.brand-gradient{background:linear-gradient(135deg,#0f766e 0%,#1d4ed8 50%,#d97706 100%);}</style>
    </head>
    <body class="antialiased bg-stone-950 text-stone-100">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <a href="/" class="flex items-center gap-2">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl brand-gradient text-white font-extrabold">mR</span>
                <span class="text-2xl font-extrabold tracking-tight">musica<span class="text-amber-400">Rwanda</span></span>
            </a>
            <p class="mt-2 text-sm text-stone-400">Rwandan music & video streaming</p>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-stone-900 border border-stone-800 shadow-xl overflow-hidden sm:rounded-2xl">
                {{ $slot }}
            </div>
            <p class="mt-8 text-xs text-stone-500">&copy; {{ date('Y') }} musicaRwanda · Yves Niyonshuti, Kigali, Rwanda</p>
        </div>
    </body>
</html>
