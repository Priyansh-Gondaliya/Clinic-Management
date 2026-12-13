<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureClinicAuthenticated;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    public function create(Request $request): View|RedirectResponse
    {
        if (EnsureClinicAuthenticated::passes($request)) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $key = 'clinic-login:'.$request->ip();

        // shortcut: 5 attempts/min per IP is the brute-force ceiling; upgrade to a WAF if the app is targeted from many IPs.
        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            throw ValidationException::withMessages([
                'username' => 'Too many attempts. Try again in '.RateLimiter::availableIn($key).' seconds.',
            ]);
        }

        $username = (string) config('auth.single.username');
        $hash = (string) config('auth.single.password_hash');

        if ($username === '' || $hash === '') {
            abort(503, 'Login is not configured.');
        }

        // Always run the hash check, so a wrong username costs the same time as a wrong password.
        $validUser = hash_equals($username, $credentials['username']);
        $validPassword = Hash::check($credentials['password'], $hash);

        if (! $validUser || ! $validPassword) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'username' => 'Invalid username or password.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $request->session()->regenerateToken();
        $request->session()->put('clinic_auth', hash_hmac('sha256', $username, $hash));

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
