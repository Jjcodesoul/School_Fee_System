<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. If not logged in, boot them out to login page
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // 2. Check if user's role is in the allowed array parameters
        if (in_array($request->user()->role, $roles)) {
            return $next($request);
        }

        // 3. Unauthorized access attempt handler
        abort(403, 'Unauthorized action. Your assigned role profile does not have access to this module.');
    }
}