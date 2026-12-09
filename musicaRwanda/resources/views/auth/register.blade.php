<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold" style="color:var(--yt-text-primary,#f1f1f1);">Create your account</h1>
        <p class="mt-2 text-sm" style="color:var(--yt-text-secondary,#aaaaaa);">Join musicaRwanda and follow Rwandan artists</p>
    </div>

    <div class="space-y-3">
        <a href="{{ route('social.redirect', 'google') }}" class="w-full h-11 inline-flex items-center justify-center gap-3 rounded-full border text-sm font-medium transition" style="background:#121212;border-color:#303030;color:#f1f1f1;">
            <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC5E" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
            </svg>
            Continue with Google / YouTube
        </a>
        <a href="{{ route('social.redirect', 'spotify') }}" class="w-full h-11 inline-flex items-center justify-center gap-3 rounded-full border text-sm font-medium transition" style="background:#121212;border-color:#303030;color:#f1f1f1;">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#1DB954" aria-hidden="true"><path d="M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.66 0 12 0zm5.521 17.34c-.24.359-.66.48-1.021.24-2.82-1.74-6.36-2.101-10.561-1.141-.418.122-.779-.179-.899-.539-.12-.421.18-.78.54-.9 4.56-1.021 8.52-.6 11.64 1.32.42.18.479.659.301 1.02zm1.44-3.3c-.301.42-.841.6-1.262.3-3.239-1.98-8.159-2.58-11.939-1.38-.479.12-1.02-.12-1.14-.6-.12-.48.12-1.021.6-1.141C9.6 9.9 15 10.561 18.72 12.84c.361.181.54.78.241 1.2zm.12-3.36C15.24 8.4 8.82 8.16 5.16 9.301c-.6.179-1.2-.181-1.38-.721-.18-.601.18-1.2.72-1.381 4.26-1.26 11.28-1.02 15.721 1.621.539.3.719 1.02.419 1.56-.299.421-1.02.599-1.559.3z"/></svg>
            Continue with Spotify
        </a>
    </div>

    <div class="flex items-center gap-4 my-6">
        <div class="h-px flex-1" style="background:#303030;"></div>
        <span class="text-xs uppercase tracking-wider" style="color:#717171;">or use email</span>
        <div class="h-px flex-1" style="background:#303030;"></div>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Full name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="p-4 rounded-xl border" style="background:#1a1a1a;border-color:#303030;">
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input id="is_artist" type="checkbox" name="is_artist" value="1" class="rounded border-gray-600 bg-transparent text-red-600 focus:ring-red-500" {{ old('is_artist') ? 'checked' : '' }} onchange="document.getElementById('artist-fields').classList.toggle('hidden', !this.checked)">
                <span class="text-sm font-medium" style="color:#f1f1f1;">I am a Rwandan artist / creator</span>
            </label>
            <div id="artist-fields" class="mt-3 space-y-3 {{ old('is_artist') ? '' : 'hidden' }}">
                <div>
                    <x-input-label for="stage_name" :value="__('Stage name (optional)')" />
                    <x-text-input id="stage_name" class="block mt-1 w-full" type="text" name="stage_name" :value="old('stage_name')" placeholder="e.g. Bruce Melodie" />
                    <x-input-error :messages="$errors->get('stage_name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="city" :value="__('City')" />
                    <x-text-input id="city" class="block mt-1 w-full" type="text" name="city" :value="old('city', 'Kigali')" />
                    <x-input-error :messages="$errors->get('city')" class="mt-2" />
                </div>
            </div>
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="w-full h-10 rounded-full text-sm font-semibold transition" style="background:#f1f1f1;color:#0f0f0f;">Create account</button>
    </form>

    <p class="mt-6 text-sm text-center" style="color:#aaaaaa;">
        Already have an account?
        <a href="{{ route('login') }}" style="color:#3ea6ff;" class="hover:underline">Sign in</a>
    </p>
</x-guest-layout>
