<?php

namespace App\Modules\Events\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

use App\Modules\Events\Models\Event;
use App\Http\Controllers\Controller;

class ParticipantEventController extends Controller
{
    public function events(Request $request): Response
    {
        $search = $request->input('search', '');
        $sortBy = $request->input('sortBy', 'start_date');
        $sortDirection = $request->input('sortDirection', 'desc');
        $perPage = $request->input('perPage', 12);

        $events = Event::with(['eventType', 'eventDistances'])
            ->active()
            ->orderBy($sortBy, $sortDirection)
            ->filter($request)
            ->paginate($perPage);

        return Inertia::render('events/Events', [
            'events' => $events,
            'layout' => 'participant',
        ]);
    }

    public function event(string $slug): Response
    {
        $event = Event::with('eventType', 'eventDistances')
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        return Inertia::render('events/detail/Event', [
            'event' => $event,
            'layout' => 'participant',
        ]);
    }

    public function callForParticipation(string $slug): Response
    {
        $event = Event::with('eventType', 'eventDistances')
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        return Inertia::render('events/detail/CallForParticipation', [
            'event' => $event,
            'layout' => 'participant',
        ]);
    }
}
