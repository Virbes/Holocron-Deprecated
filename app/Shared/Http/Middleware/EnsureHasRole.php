<?php

namespace App\Shared\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureHasRole
{
    /**
     * Handle an incoming request.
     * 
     * This middleware ensures the user's current role matches the required role.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Check if user has the required role
        if (! $user->hasRole($role)) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }

        // Check if the current role matches the required role
        if ($user->getCurrentRole() !== $role) {
            // If user has the role but it's not their current role, set it
            if ($user->hasRole($role)) {
                $user->setCurrentRole($role);
            } else {
                abort(403, 'No tienes permisos para acceder a esta sección.');
            }
        }

        return $next($request);
    }
}