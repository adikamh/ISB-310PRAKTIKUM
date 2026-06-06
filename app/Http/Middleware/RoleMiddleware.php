<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $roles)
    {
        $user = $request->user();

        if (!$user) {
            abort(403);
        }

        $allowed = explode('|', $roles);

        if (!in_array($user->role, $allowed)) {
            abort(403);
        }

        return $next($request);
    }
}
