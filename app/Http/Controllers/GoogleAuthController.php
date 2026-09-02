<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    /**
     * Redirect the user to Google's OAuth consent screen.
     *
     * An optional ?account_type=advertiser|publisher is remembered so a
     * brand-new user gets the role they picked on the sign-up screen.
     */
    public function redirect(Request $request)
    {
        if (! $this->configured()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google sign-in is not configured yet. Add GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET to your .env file.',
            ]);
        }

        $accountType = $request->query('account_type');
        if (in_array($accountType, ['advertiser', 'publisher'], true)) {
            $request->session()->put('oauth_account_type', $accountType);
        }

        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle the callback from Google and sign the user in.
     */
    public function callback(Request $request)
    {
        if (! $this->configured()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google sign-in is not configured yet.',
            ]);
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            return redirect()->route('login')->withErrors([
                'email' => 'We could not sign you in with Google. Please try again.',
            ]);
        }

        // Match an existing account by google_id first, then by email so a
        // user who registered with a password can also use Google later.
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            $user->forceFill([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
            ])->save();
        } else {
            $user = User::create([
                'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: 'Oova User',
                'email' => $googleUser->getEmail(),
                'account_type' => $request->session()->pull('oauth_account_type', 'advertiser'),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => now(),
                'password' => bcrypt(Str::random(32)),
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended($user->homeRoute());
    }

    /**
     * Whether Google OAuth credentials are present.
     */
    private function configured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }
}
