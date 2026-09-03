<?php

namespace App\Modules\Events\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

use App\Modules\Events\Models\Event;
use App\Modules\Events\Models\EventDistance;
use App\Modules\Events\Models\EventParticipant;
use App\Modules\Events\Enums\EventRegistrationStatus;

use App\Http\Controllers\Controller;

class PrivateParticipantController extends Controller
{
    public function participants(Request $request, Event $event): Response
    {
        $event->load([
            'participants',
            'eventDistances',
            'eventParticipants.distance',
            'eventParticipants.result'
        ]);

        // Get all available distances for this event
        $availableDistances = $event->eventDistances;

        // Get all events for participant transfer
        $availableEvents = Event::where('id', '!=', $event->id)
            ->where('start_date', '>', now())
            ->with(['eventDistances'])
            ->get();

        return Inertia::render('events/admin/participants/Participants', [
            'event' => $event,
            'availableDistances' => $availableDistances,
            'availableEvents' => $availableEvents,
            'registrationStatuses' => EventRegistrationStatus::all(),
        ]);
    }

    public function updateDistance(Request $request, Event $event, EventParticipant $participant): RedirectResponse
    {
        $request->validate([
            'distance_id' => 'required|exists:events__distances,id'
        ]);

        // Verify the distance belongs to this event
        $distance = EventDistance::where('id', $request->distance_id)
            ->where('event_id', $event->id)
            ->firstOrFail();

        $participant->update([
            'distance_id' => $request->distance_id
        ]);

        return back()->with('success', 'Distancia del participante actualizada correctamente.');
    }

    public function transferToEvent(Request $request, Event $event, EventParticipant $participant): RedirectResponse
    {
        $request->validate([
            'target_event_id' => 'required|exists:events,id',
            'target_distance_id' => 'required|exists:events__distances,id'
        ]);

        // Verify the target category belongs to the target event
        $targetDistance = EventDistance::where('id', $request->target_distance_id)
            ->where('event_id', $request->target_event_id)
            ->firstOrFail();

        // Create new participation in target event
        EventParticipant::create([
            'user_id' => $participant->user_id,
            'event_id' => $request->target_event_id,
            'distance_id' => $request->target_distance_id,
            'registration_date' => $participant->registration_date,
            'registration_status' => $participant->registration_status,
            'payment_required' => $participant->payment_required,
            'extra_data' => $participant->extra_data,
        ]);

        // Cancel the original participation
        $participant->update([
            'registration_status' => EventRegistrationStatus::CANCELLED
        ]);

        return back()->with('success', 'Participante transferido correctamente a la nueva carrera.');
    }

    public function cancelParticipation(Request $request, Event $event, EventParticipant $participant): RedirectResponse
    {
        $participant->update([
            'registration_status' => EventRegistrationStatus::CANCELLED
        ]);

        return back()->with('success', 'Participación cancelada correctamente.');
    }

    public function deleteParticipant(Request $request, Event $event, EventParticipant $participant): RedirectResponse
    {
        $participant->delete();

        return back()->with('success', 'Participante eliminado del evento correctamente.');
    }
}
