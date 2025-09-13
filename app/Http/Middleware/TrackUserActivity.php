<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\UserActivity;

class TrackUserActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Solo rastrear si el usuario está autenticado
        if ($request->user()) {
            $user = $request->user();
            $routeName = $request->route()->getName();
            
            // Determinar el tipo de actividad basado en la ruta
            $activityType = $this->determineActivityType($routeName, $request);
            $description = $this->generateDescription($routeName, $request);
            
            if ($activityType) {
                UserActivity::log($user->id, $activityType, $description, [
                    'route' => $routeName,
                    'method' => $request->method(),
                    'url' => $request->fullUrl(),
                ]);
            }
        }

        return $response;
    }

    /**
     * Determinar el tipo de actividad basado en la ruta
     */
    private function determineActivityType(string $routeName, Request $request): ?string
    {
        // Login
        if (str_contains($routeName, 'login') || $request->is('login')) {
            return UserActivity::TYPE_LOGIN;
        }

        // Logout
        if (str_contains($routeName, 'logout') || $request->is('logout')) {
            return UserActivity::TYPE_LOGOUT;
        }

        // Registro a eventos
        if (str_contains($routeName, 'event') && str_contains($routeName, 'register')) {
            return UserActivity::TYPE_EVENT_REGISTRATION;
        }

        // Actualización de perfil
        if (str_contains($routeName, 'profile') && $request->isMethod('PUT')) {
            return UserActivity::TYPE_PROFILE_UPDATE;
        }

        // Cambio de contraseña
        if (str_contains($routeName, 'password') && $request->isMethod('PUT')) {
            return UserActivity::TYPE_PASSWORD_CHANGE;
        }

        // Verificación de email
        if (str_contains($routeName, 'verify')) {
            return UserActivity::TYPE_EMAIL_VERIFICATION;
        }

        // Por defecto, no rastrear
        return null;
    }

    /**
     * Generar descripción de la actividad
     */
    private function generateDescription(string $routeName, Request $request): string
    {
        if (str_contains($routeName, 'login')) {
            return 'Inicio de sesión exitoso';
        }

        if (str_contains($routeName, 'logout')) {
            return 'Cierre de sesión';
        }

        if (str_contains($routeName, 'event') && str_contains($routeName, 'register')) {
            return 'Registro a evento deportivo';
        }

        if (str_contains($routeName, 'profile')) {
            return 'Actualización de perfil de usuario';
        }

        if (str_contains($routeName, 'password')) {
            return 'Cambio de contraseña';
        }

        if (str_contains($routeName, 'verify')) {
            return 'Verificación de email';
        }

        return 'Actividad del usuario';
    }
}
