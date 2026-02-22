<?php

namespace App\Shared\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckCurrentRole
{
    /**
     * Handle an incoming request.
     * 
     * This middleware ensures the user has selected a current role
     * and redirects to role selection if not.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // If user doesn't have a current role set, redirect to role selection
        if (! $user->hasCurrentRole()) {
            return redirect()->route('role.selection');
        }

        // Verify the current role is still valid (user still has this role)
        if (! $user->hasRole($user->getCurrentRole())) {
            $user->clearCurrentRole();
            return redirect()->route('role.selection');
        }

        return $next($request);
    }
}