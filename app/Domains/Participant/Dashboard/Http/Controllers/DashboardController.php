<?php

namespace App\Domains\Participant\Dashboard\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Domains\Events\Models\Event;
use App\Domains\Events\Models\EventParticipant;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Show the participant dashboard
     */
    public function index(): Response
    {
        $user = Auth::user();
        
        $stats = [
            'my_registrations' => $user->eventParticipations()->count(),
            'upcoming_events' => $user->eventParticipations()
                ->whereHas('event', function ($query) {
                    $query->where('start_date', '>', now());
                })
                ->count(),
            'completed_events' => $user->eventParticipations()
                ->whereHas('event', function ($query) {
                    $query->where('end_date', '<', now());
                })
                ->count(),
        ];

        $recentRegistrations = $user->eventParticipations()
            ->with(['event.eventType', 'event.eventCategories', 'category'])
            ->latest()
            ->take(5)
            ->get();

        return Inertia::render('participant/Dashboard', [
            'stats' => $stats,
            'recentRegistrations' => $recentRegistrations,
            'user' => $user,
        ]);
    }

    /**
     * Show available events for registration
     */
    public function availableEvents(Request $request): Response
    {
        $user = Auth::user();
        
        // Get events the user is not registered for
        $registeredEventIds = $user->eventParticipations()->pluck('event_id');
        
        $events = Event::with(['eventType', 'eventCategories'])
            ->active()
            ->whereNotIn('id', $registeredEventIds)
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->paginate(12);

        return Inertia::render('participant/AvailableEvents', [
            'events' => $events,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Show user's event registrations
     */
    public function myRegistrations(Request $request): Response
    {
        $user = Auth::user();
        
        $registrations = $user->eventParticipations()
            ->with(['event.eventType', 'event.eventCategories', 'category'])
            ->when($request->status, function ($query, $status) {
                $query->where('registration_status', $status);
            })
            ->latest()
            ->paginate(10);

        return Inertia::render('participant/MyRegistrations', [
            'registrations' => $registrations,
            'filters' => $request->only(['status']),
        ]);
    }

    /**
     * Show user profile
     */
    public function profile(): Response
    {
        return Inertia::render('participant/Profile', [
            'user' => Auth::user(),
        ]);
    }
}