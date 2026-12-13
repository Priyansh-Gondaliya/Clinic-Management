<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClinicAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! self::passes($request)) {
            $request->session()->forget('clinic_auth');

            return redirect()->guest(route('login'));
        }

        return $next($request);
    }

    /**
     * The session token is derived from the configured password hash, so
     * changing the password in .env ends every existing session.
     */
    public static function passes(Request $request): bool
    {
        $username = (string) config('auth.single.username');
        $hash = (string) config('auth.single.password_hash');

        if ($username === '' || $hash === '') {
            return false;
        }

        return hash_equals(
            hash_hmac('sha256', $username, $hash),
            (string) $request->session()->get('clinic_auth')
        );
    }
}
