<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckEmailTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // If the user is logged in AND has a pending 2FA code in the database
        if (auth()->check() && $user->two_factor_code) {
            
            // Allow them to visit the verify page and the logout route
            if ($request->is('verify-2fa') || $request->is('logout')) {
                return $next($request);
            }

            // Otherwise, kick them to the verification screen
            return redirect()->route('2fa.verify');
        }

        return $next($request);
    }
}