<?php

namespace App\Domains\Events\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

use App\Domains\Events\Models\Event;
use App\Domains\Events\Models\EventDistance;
use App\Domains\Events\Models\EventParticipant;
use App\Domains\Events\Enums\EventRegistrationStatus;

use App\Http\Controllers\Controller;

class PrivateParticipantController extends Controller
{
    public function participants(Request $request, Event $event): Response
    {
        $event->load([
            'participants',
            'eventCategories',
            'eventParticipants.category',
            'eventParticipants.result'
        ]);

        // Get all available categories for this event
        $availableCategories = $event->eventCategories;

        // Get all events for participant transfer
        $availableEvents = Event::where('id', '!=', $event->id)
            ->where('start_date', '>', now())
            ->with(['eventCategories'])
            ->get();

        return Inertia::render('admin/events/participants/Participants', [
            'event' => $event,
            'availableCategories' => $availableCategories,
            'availableEvents' => $availableEvents,
            'registrationStatuses' => EventRegistrationStatus::all(),
        ]);
    }

    public function updateCategory(Request $request, Event $event, EventParticipant $participant): RedirectResponse
    {
        $request->validate([
            'category_id' => 'required|exists:event__categories,id'
        ]);

        // Verify the category belongs to this event
        $category = EventDistance::where('id', $request->category_id)
            ->where('event_id', $event->id)
            ->firstOrFail();

        $participant->update([
            'category_id' => $request->category_id
        ]);

        return back()->with('success', 'Categoría del participante actualizada correctamente.');
    }

    public function transferToEvent(Request $request, Event $event, EventParticipant $participant): RedirectResponse
    {
        $request->validate([
            'target_event_id' => 'required|exists:events,id',
            'target_category_id' => 'required|exists:event__categories,id'
        ]);

        // Verify the target category belongs to the target event
        $targetCategory = EventDistance::where('id', $request->target_category_id)
            ->where('event_id', $request->target_event_id)
            ->firstOrFail();

        // Create new participation in target event
        EventParticipant::create([
            'user_id' => $participant->user_id,
            'event_id' => $request->target_event_id,
            'category_id' => $request->target_category_id,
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
