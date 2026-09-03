<?php

namespace App\Modules\Organizer\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Modules\Events\Models\Event;
use App\Modules\Events\Models\EventParticipant;

use App\Http\Controllers\Controller;


class DashboardController extends Controller
{
    /**
     * Show the organizer home
     */
    public function home(): Response
    {
        $nextEvents = Event::with(['eventType', 'eventDistances'])
            ->active()
            ->orderBy('start_date')
            ->limit(3)
            ->get();

        return Inertia::render('home/Home', [
            'nextEvents' => $nextEvents,
            'layout' => 'organizer',
        ]);
    }

    /**
     * Show the organizer dashboard
     */
    public function index(): Response
    {
        $user = Auth::user();
        
        // For now, show all events. In a real app, you'd filter by organizer
        $stats = [
            'my_events' => Event::count(), // Replace with actual user events
            'total_participants' => EventParticipant::count(),
            'upcoming_events' => Event::where('start_date', '>', now())->count(),
            'recent_events' => Event::with(['eventType', 'eventDistances'])
                ->latest()
                ->take(5)
                ->get(),
        ];

        return Inertia::render('organizer/Dashboard', [
            'stats' => $stats,
            'user' => $user,
        ]);
    }

    /**
     * Show organizer's events
     */
    public function events(Request $request): Response
    {
        // For now, show all events. In a real app, filter by organizer
        $events = Event::with(['eventType', 'eventDistances'])
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->paginate(15);

        return Inertia::render('organizer/Events', [
            'events' => $events,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Show event participants
     */
    public function participants(Request $request): Response
    {
        $participants = EventParticipant::with(['user', 'event', 'distance'])
            ->when($request->event_id, function ($query, $eventId) {
                $query->where('event_id', $eventId);
            })
            ->paginate(15);

        $events = Event::select('id', 'name')->get();

        return Inertia::render('organizer/Participants', [
            'participants' => $participants,
            'events' => $events,
            'filters' => $request->only(['event_id']),
        ]);
    }

    /**
     * Create new event (placeholder)
     */
    public function createEvent(): Response
    {
        return Inertia::render('organizer/CreateEvent');
    }
}