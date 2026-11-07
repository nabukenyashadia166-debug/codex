<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = strtolower((string) Auth::user()->role);

        if ($roles === [] || ! in_array($userRole, array_map('strtolower', $roles), true)) {
            abort(403, 'You are not allowed to access this page.');
        }

        return $next($request);
    }
}
