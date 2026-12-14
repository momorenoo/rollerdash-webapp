<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Socialite\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        $intended = $request->query('intended');

        if (is_string($intended) && $intended !== '') {
            $isSafeRelative = str_starts_with($intended, '/')
                && ! str_starts_with($intended, '//')
                && ! str_starts_with($intended, '/\\');

            $appParts = parse_url(url('/'));
            $targetParts = parse_url($intended);

            $isSameOrigin = isset($targetParts['scheme'], $targetParts['host'])
                && ($targetParts['scheme'] ?? null) === ($appParts['scheme'] ?? null)
                && ($targetParts['host'] ?? null) === ($appParts['host'] ?? null)
                && ($targetParts['port'] ?? null) === ($appParts['port'] ?? null);

            if ($isSafeRelative || $isSameOrigin) {
                session(['url.intended' => $intended]);
            }
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        $googleUser = Socialite::driver('google')->user();
        $email = $googleUser->getEmail();
        $name = $googleUser->getName();

        if (! is_string($email) || $email === '' || ! is_string($name) || $name === '') {
            abort(422, 'Google did not return a valid name and email address.');
        }

        abort_if(
            User::query()->where('email', $email)->where('is_admin', true)->exists(),
            403,
            'Admin accounts must use email and password sign-in.',
        );

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
            ],
        );

        auth()->login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('storefront.index'));
    }
}