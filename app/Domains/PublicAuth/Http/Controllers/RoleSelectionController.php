<?php

namespace App\Domains\PublicAuth\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;

class RoleSelectionController extends Controller
{
    /**
     * Show the role selection page
     */
    public function show(): Response|RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        $userRoles = $user->getRoleNames();

        // If user has no roles, redirect to home with error
        if (empty($userRoles)) {
            return redirect()->route('home')
                ->with('error', 'No tienes roles asignados. Contacta al administrador.');
        }

        // If user has only one role, set it automatically and redirect
        if (count($userRoles) === 1) {
            $user->setCurrentRole($userRoles[0]);
            return $this->redirectToRoleDashboard($userRoles[0]);
        }

        // Show role selection page for users with multiple roles
        return Inertia::render('auth/RoleSelection', [
            'user' => $user,
            'roles' => $userRoles,
        ]);
    }

    /**
     * Handle role selection
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'role' => 'required|string',
        ]);

        $user = Auth::user();
        $selectedRole = $request->input('role');

        // Verify user has the selected role
        if (! $user->hasRole($selectedRole)) {
            return back()->withErrors([
                'role' => 'Rol no válido.',
            ]);
        }

        // Set the current role
        $user->setCurrentRole($selectedRole);

        // Redirect to appropriate dashboard
        return $this->redirectToRoleDashboard($selectedRole);
    }

    /**
     * Switch current role (for users with multiple roles)
     */
    public function switch(Request $request): RedirectResponse
    {
        $request->validate([
            'role' => 'required|string',
        ]);

        $user = Auth::user();
        $newRole = $request->input('role');

        // Verify user has the requested role
        if (!$user->hasRole($newRole)) {
            return back()->with('error', 'No tienes permisos para ese rol.');
        }

        // Set the new current role
        $user->setCurrentRole($newRole);

        // Redirect to appropriate dashboard
        return $this->redirectToRoleDashboard($newRole);
    }

    /**
     * Clear current role and return to role selection
     */
    public function clear(): RedirectResponse
    {
        $user = Auth::user();
        $user->clearCurrentRole();

        return redirect()->route('role.selection');
    }

    /**
     * Redirect to the appropriate dashboard based on role
     */
    private function redirectToRoleDashboard(string $role): RedirectResponse
    {
        return match ($role) {
            'superadmin' => redirect()->route('admin.dashboard'),
            'organizer' => redirect()->route('organizer.dashboard'),
            'participant' => redirect()->route('participant.dashboard'),
            default => redirect()->route('home'),
        };
    }
}