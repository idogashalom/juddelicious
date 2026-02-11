<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserAuthMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated via standard Laravel Auth
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors(['email' => 'Please login to access this page.']);
        }

        return $next($request);
    }
}
