<?php

namespace App\Admin\Dashboard\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

use App\Shared\Models\User;
use App\Events\Models\Event;
use App\Shared\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard
     */
    public function index(): Response
    {
        $stats = [
            'total_users' => User::count(),
            'total_events' => Event::count(),
            'total_roles' => Role::count(),
            'recent_users' => User::latest()->take(5)->get(),
            'recent_events' => Event::with(['eventType', 'eventCategories'])
                ->latest()
                ->take(5)
                ->get(),
        ];

        return Inertia::render('admin/Dashboard', [
            'stats' => $stats,
        ]);
    }
}
