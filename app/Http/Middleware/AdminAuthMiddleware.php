<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if static admin session exists
        if (!session()->has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['email' => 'Admin access required.']);
        }

        return $next($request);
    }
}
