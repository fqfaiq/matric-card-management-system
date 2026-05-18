<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Support\LegacyPassword;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $email = $request->validated('email');
        $key = 'login:'.Str::lower($email);

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => "Too many failed login attempts. Please try again in {$seconds} seconds.",
                ]);
        }

        $user = User::query()->where('email', $email)->first();
        $plainPassword = $request->validated('password');

        if ($user === null || ! LegacyPassword::check($user, $plainPassword)) {
            RateLimiter::hit($key, 30);

            $remaining = max(0, 3 - RateLimiter::attempts($key));

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => $remaining > 0
                        ? "Invalid email or password. Remaining attempts: {$remaining}."
                        : 'Invalid email or password.',
                ]);
        }

        LegacyPassword::rehashIfNeeded($user, $plainPassword);

        Auth::login($user, $request->boolean('remember'));

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $request->session()->put('welcome_shown', false);

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
