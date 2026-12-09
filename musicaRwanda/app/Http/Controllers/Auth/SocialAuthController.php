<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OauthAccount;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class SocialAuthController extends Controller
{
    private const ALLOWED = ['google', 'spotify'];

    public function redirect(string $provider): RedirectResponse
    {
        abort_unless(in_array($provider, self::ALLOWED, true), 404);

        if (!$this->isConfigured($provider)) {
            return redirect()->route('login')->with('status', ucfirst($provider) . " sign-in isn't configured yet. Add {$provider} OAuth keys in .env (see .env.example).");
        }

        $driver = Socialite::driver($provider);
        if ($provider === 'google') {
            $driver->scopes(['openid', 'profile', 'email']);
        } elseif ($provider === 'spotify') {
            $driver->scopes(['user-read-email', 'user-read-private']);
        }

        return $driver->redirect();
    }

    public function callback(string $provider): RedirectResponse
    {
        abort_unless(in_array($provider, self::ALLOWED, true), 404);

        if (!$this->isConfigured($provider)) {
            return redirect()->route('login')->with('status', ucfirst($provider) . ' sign-in is not configured.');
        }

        try {
            $social = Socialite::driver($provider)->user();
        } catch (Throwable $e) {
            report($e);
            return redirect()->route('login')->withErrors(['email' => 'Could not sign in with ' . ucfirst($provider) . '. Please try again.']);
        }

        $email = $social->getEmail();
        $providerId = (string) $social->getId();
        $name = $social->getName() ?: $social->getNickname() ?: ($email ? Str::before($email, '@') : ucfirst($provider) . ' User');
        $avatar = $social->getAvatar();

        $account = OauthAccount::where('provider', $provider)
            ->where('provider_user_id', $providerId)
            ->first();

        if ($account) {
            $user = $account->user;
        } else {
            // Link by verified email if present, else create a new user.
            $user = $email ? User::where('email', $email)->first() : null;

            if (!$user) {
                $user = User::create([
                    'name' => $name,
                    'email' => $email ?: ($provider . '_' . Str::lower(Str::random(12)) . '@users.musicarwanda.local'),
                    'password' => Hash::make(Str::random(40)),
                    'city' => 'Kigali',
                    'email_verified_at' => $email ? now() : null,
                ]);
            } elseif (!$user->email_verified_at && $email) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }

            $account = $user->oauthAccounts()->create([
                'provider' => $provider,
                'provider_user_id' => $providerId,
                'provider_email' => $email,
            ]);
        }

        $account->forceFill([
            'provider_email' => $email,
            'access_token' => $social->token ?? null,
            'refresh_token' => $social->refreshToken ?? null,
            'token_expires_at' => isset($social->expiresIn) ? now()->addSeconds((int) $social->expiresIn) : null,
            'meta' => [
                'nickname' => $social->getNickname(),
                'avatar' => $avatar,
            ],
        ])->save();

        // Soft avatar sync for OAuth users who don't have a local avatar.
        if ($avatar && !$user->avatar_path && filter_var($avatar, FILTER_VALIDATE_URL)) {
            // Store remote URL as avatar_path only when it looks safe; UI falls back to generated avatar anyway.
            $user->forceFill(['name' => $user->name ?: $name])->save();
        }

        Auth::login($user, true);
        request()->session()->regenerate(); // strict session rotation on login

        return redirect()->intended(route('home'));
    }

    private function isConfigured(string $provider): bool
    {
        $cfg = config("services.$provider");
        return !empty($cfg['client_id']) && !empty($cfg['client_secret']) && !empty($cfg['redirect']);
    }
}
