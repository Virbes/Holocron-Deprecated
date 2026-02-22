<?php

namespace App\Events\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

use App\Events\Models\Event;
use App\Shared\Http\Controllers\Controller;

class PublicEventController extends Controller
{
    public function events(Request $request): Response
    {
        $sortBy = $request->input('sortBy', 'start_date');
        $sortDirection = $request->input('sortDirection', 'desc');

        $events = Event::with('eventType', 'eventCategories')
            ->active()
            ->orderBy($sortBy, $sortDirection)
            ->filter($request)
            ->paginate(10);

        return Inertia::render('public/events/Events', [
            'events' => $events,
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
        ]);
    }
}
