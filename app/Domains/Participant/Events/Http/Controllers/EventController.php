<?php

namespace App\Domains\Participant\Events\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

use App\Domains\Events\Models\Event;
use App\Http\Controllers\Controller;

class EventController extends Controller
{
    public function events(Request $request): Response
    {
        $search = $request->input('search', '');
        $sortBy = $request->input('sortBy', 'start_date');
        $sortDirection = $request->input('sortDirection', 'desc');
        $perPage = $request->input('perPage', 12);

        $events = Event::with(['eventType', 'eventCategories'])
            ->active()
            ->orderBy($sortBy, $sortDirection)
            ->filter($request)
            ->paginate($perPage);

        return Inertia::render('public/events/Events', [
            'events' => $events,
            'layout' => 'participant',
        ]);
    }

    public function event(string $slug): Response
    {
        $event = Event::with('eventType', 'eventCategories')
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        return Inertia::render('public/events/detail/Event', [
            'event' => $event,
            'layout' => 'participant',
        ]);
    }

    public function callForParticipation(string $slug): Response
    {
        $event = Event::with('eventType', 'eventCategories')
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        return Inertia::render('public/events/detail/CallForParticipation', [
            'event' => $event,
            'layout' => 'participant',
        ]);
    }
}
