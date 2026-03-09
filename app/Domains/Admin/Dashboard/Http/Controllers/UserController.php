<?php

namespace App\Domains\Admin\Dashboard\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\UserActivity;
use App\Domains\Events\Models\Event;
use App\Domains\Events\Models\EventParticipant;

use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function users(Request $request): Response
    {
        $query = User::with([
            'roles',
            'lastActivity',
            'lastLogin',
            'eventParticipations.event',
            'eventParticipations.category'
        ]);

        // Filtros de búsqueda
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('firstname', 'like', "%{$request->search}%")
                  ->orWhere('lastname', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        // Filtro por rol
        if ($request->role) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        // Filtro por estado de actividad
        if ($request->activity_status) {
            if ($request->activity_status === 'active') {
                $query->whereHas('lastActivity', function ($q) {
                    $q->where('created_at', '>=', now()->subDays(30));
                });
            } elseif ($request->activity_status === 'inactive') {
                $query->whereDoesntHave('lastActivity', function ($q) {
                    $q->where('created_at', '>=', now()->subDays(30));
                });
            }
        }

        // Filtro por eventos registrados
        if ($request->has_events) {
            if ($request->has_events === 'yes') {
                $query->whereHas('eventParticipations');
            } elseif ($request->has_events === 'no') {
                $query->whereDoesntHave('eventParticipations');
            }
        }

        // Ordenamiento
        $sortBy = $request->sort_by ?? 'created_at';
        $sortOrder = $request->sort_order ?? 'desc';
        
        if ($sortBy === 'last_activity') {
            $query->leftJoin('user_activities', function ($join) {
                $join->on('users.id', '=', 'user_activities.user_id')
                     ->whereRaw('user_activities.id = (SELECT MAX(id) FROM user_activities ua WHERE ua.user_id = users.id)');
            })->orderBy('user_activities.created_at', $sortOrder);
        } elseif ($sortBy === 'last_login') {
            $query->leftJoin('user_activities', function ($join) {
                $join->on('users.id', '=', 'user_activities.user_id')
                     ->where('user_activities.activity_type', 'login')
                     ->whereRaw('user_activities.id = (SELECT MAX(id) FROM user_activities ua WHERE ua.user_id = users.id AND ua.activity_type = "login")');
            })->orderBy('user_activities.created_at', $sortOrder);
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        $users = $query->paginate(20)->withQueryString();

        // Obtener estadísticas generales
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::whereHas('lastActivity', function ($q) {
                $q->where('created_at', '>=', now()->subDays(30));
            })->count(),
            'users_with_events' => User::whereHas('eventParticipations')->count(),
            'new_users_this_month' => User::where('created_at', '>=', now()->startOfMonth())->count(),
        ];

        // Obtener roles disponibles para filtros
        $roles = \Spatie\Permission\Models\Role::pluck('name', 'name');

        return Inertia::render('admin/users/Users', [
            'users' => $users,
            'stats' => $stats,
            'roles' => $roles,
            'filters' => $request->only(['search', 'role', 'activity_status', 'has_events', 'sort_by', 'sort_order']),
        ]);
    }

    public function show(User $user): Response
    {
        $user->load([
            'roles',
            'activities' => function ($query) {
                $query->latest()->limit(50);
            },
            'eventParticipations.event',
            'eventParticipations.category',
            'eventParticipations.event.eventType'
        ]);

        // Estadísticas del usuario
        $userStats = $user->getStats();

        // Eventos próximos
        $upcomingEvents = $user->upcomingEvents()->get();

        // Eventos completados
        $completedEvents = $user->completedEvents()->get();

        // Actividad reciente (últimos 30 días)
        $recentActivity = $user->activities()
            ->recent(30)
            ->orderBy('created_at', 'desc')
            ->get();

        // Gráfico de actividad por día (últimos 30 días)
        $activityChart = $this->getActivityChart($user->id);

        return Inertia::render('admin/users/UserDetail', [
            'user' => $user,
            'userStats' => $userStats,
            'upcomingEvents' => $upcomingEvents,
            'completedEvents' => $completedEvents,
            'recentActivity' => $recentActivity,
            'activityChart' => $activityChart,
        ]);
    }

    public function export(Request $request)
    {
        $query = User::with(['roles', 'lastActivity', 'lastLogin']);

        // Aplicar filtros similares a la vista
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('firstname', 'like', "%{$request->search}%")
                  ->orWhere('lastname', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        if ($request->role) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        $users = $query->get();

        $filename = 'users_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            
            // Headers del CSV
            fputcsv($file, [
                'ID', 'Nombre', 'Apellido', 'Email', 'Roles', 'Fecha de Registro',
                'Última Actividad', 'Último Login', 'Total Eventos', 'Eventos Completados',
                'Estado', 'Verificado'
            ]);

            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->firstname,
                    $user->lastname,
                    $user->email,
                    $user->roles->pluck('name')->implode(', '),
                    $user->created_at->format('Y-m-d H:i:s'),
                    $user->lastActivity ? $user->lastActivity->created_at->format('Y-m-d H:i:s') : 'Nunca',
                    $user->lastLogin ? $user->lastLogin->created_at->format('Y-m-d H:i:s') : 'Nunca',
                    $user->eventParticipations()->count(),
                    $user->eventParticipations()->where('completion_status', 'completed')->count(),
                    $user->isActive() ? 'Activo' : 'Inactivo',
                    $user->email_verified_at ? 'Sí' : 'No'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function getActivityChart($userId)
    {
        $days = collect();
        $activityCounts = collect();

        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $days->push($date->format('M d'));
            
            $count = UserActivity::where('user_id', $userId)
                ->whereDate('created_at', $date)
                ->count();
            
            $activityCounts->push($count);
        }

        return [
            'labels' => $days->toArray(),
            'data' => $activityCounts->toArray(),
        ];
    }
}
