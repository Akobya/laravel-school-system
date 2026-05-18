<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Not logged in
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Check role
        if (in_array(Auth::user()->role, $roles)) {
            return $next($request);
        }

        // Unauthorized
        abort(403, 'Unauthorized Access');
    }
}