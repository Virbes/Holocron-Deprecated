<?php

namespace App\Modules\Events\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

use App\Modules\Events\Enums\EventCategory;
use App\Modules\Events\Enums\EventBranch;
use App\Modules\Events\Enums\EventModality;

use App\Modules\Events\Models\Event;
use App\Modules\Events\Models\EventType;

use App\Modules\Events\Services\EventService;
use App\Modules\Events\Requests\StoreEventFilesRequest;
use App\Modules\Events\Requests\StoreEventSponsorsRequest;
use App\Modules\Events\Requests\StoreEventDistancesRequest;
use App\Modules\Events\Requests\StoreEventGeneralInfoRequest;

use App\Http\Controllers\Controller;

class PrivateEventController extends Controller
{
    public function __construct(private readonly EventService $eventService) {}

    public function events(Request $request): Response
    {
        $events = Event::with(['eventType', 'eventDistances', 'sponsors', 'routes', 'files'])
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->paginate(15);

        return Inertia::render('events/admin/events-table/Events', [
            'events' => $events,
            'filters' => $request->only(['search']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('events/admin/create/CreateEvent', [
            'eventTypes' => EventType::where('is_active', true)->get(),
            'categories' => EventCategory::asArray(),
            'branches' => EventBranch::asArray(),
            'modalities' => EventModality::asArray(),
        ]);
    }

    public function edit(Event $event): Response
    {
        $event->load(['eventType', 'eventDistances', 'sponsors', 'routes', 'files', 'prizes']);
        $event->updateCompletionStatus();

        return Inertia::render('events/admin/create/CreateEvent', [
            'event' => $event,
            'eventTypes' => EventType::where('is_active', true)->get(),
            'categories' => EventCategory::asArray(),
            'branches' => EventBranch::asArray(),
            'modalities' => EventModality::asArray(),
        ]);
    }

    public function storeGeneralInfo(StoreEventGeneralInfoRequest $request): RedirectResponse
    {
        $event = $this->eventService->createEvent($request->validated());

        return redirect()->route('admin.events.edit', $event)
            ->with('success', 'Información general guardada correctamente.')
            ->with('tab', 'files');
    }

    public function updateGeneralInfo(StoreEventGeneralInfoRequest $request, Event $event): RedirectResponse
    {
        $this->eventService->updateEventGeneralInfo($event, $request->validated());

        return back()->with('success', 'Información general actualizada correctamente.');
    }

    public function storeFiles(StoreEventFilesRequest $request, Event $event): RedirectResponse
    {
        $this->eventService->updateEventFiles($event, $request->file());

        return back()
            ->with('success', 'Archivos guardados correctamente.')
            ->with('tab', 'description');
    }

    public function storeDescription(Request $request, Event $event): RedirectResponse
    {
        $request->validate([
            'detailed_description' => ['required', 'string', 'min:50'],
        ], [
            'detailed_description.required' => 'La descripción detallada es obligatoria.',
            'detailed_description.min' => 'La descripción debe tener al menos 50 caracteres.',
        ]);

        $event->update(['detailed_description' => $request->detailed_description]);
        $event->updateCompletionStatus();

        return back()
            ->with('success', 'Descripción guardada correctamente.')
            ->with('tab', 'prize');
    }

    public function storePrizeDescription(Request $request, Event $event): RedirectResponse
    {
        $request->validate([
            'prize_description' => ['required', 'string', 'min:20'],
        ], [
            'prize_description.required' => 'La descripción de premiación es obligatoria.',
            'prize_description.min' => 'La descripción debe tener al menos 20 caracteres.',
        ]);

        $event->update(['prize_description' => $request->prize_description]);
        $event->updateCompletionStatus();

        return back()
            ->with('success', 'Descripción de premiación guardada correctamente.')
            ->with('tab', 'sponsors');
    }

    public function storeSponsors(StoreEventSponsorsRequest $request, Event $event): RedirectResponse
    {
        $this->eventService->updateEventSponsors($event, $request->sponsors);

        return back()
            ->with('success', 'Patrocinadores guardados correctamente.')
            ->with('tab', 'categories');
    }

    public function storeCategories(StoreEventDistancesRequest $request, Event $event): RedirectResponse
    {
        $this->eventService->updateEventDistances($event, $request->distances);

        return back()
            ->with('success', 'Distancias guardadas correctamente.')
            ->with('tab', 'categories');
    }

    public function updateDistance(Request $request, Event $event, $distanceId): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'in:virtual,infantil,juvenil,libre,master,veterano,capacidades_diferentes,recreativa'],
            'branch' => ['required', 'string', 'in:varonil,femenil,mixto'],
            'distance' => ['required', 'numeric', 'min:0.1'],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'El nombre de la categoría es obligatorio.',
            'category.required' => 'La categoría es obligatoria.',
            'category.in' => 'La categoría seleccionada no es válida.',
            'branch.required' => 'La rama es obligatoria.',
            'branch.in' => 'La rama seleccionada no es válida.',
            'distance.required' => 'La distancia es obligatoria.',
            'distance.numeric' => 'La distancia debe ser un número.',
            'distance.min' => 'La distancia debe ser mayor a 0.',
        ]);

        // Buscar la distancia específica
        $distance = $event->eventDistances()->findOrFail($distanceId);

        // Actualizar la distancia
        $distance->update([
            'name' => $request->name,
            'category' => $request->category,
            'branch' => $request->branch,
            'distance' => $request->distance,
            'description' => $request->description,
        ]);

        $event->updateCompletionStatus();

        return back()
            ->with('success', 'Distancia actualizada correctamente.')
            ->with('tab', 'categories');
    }

    public function destroyDistance(Event $event, $distanceId): RedirectResponse
    {
        $distance = $event->eventDistances()->findOrFail($distanceId);
        $distance->delete();

        $event->updateCompletionStatus();

        return back()
            ->with('success', 'Distancia eliminada correctamente.')
            ->with('tab', 'categories');
    }

    public function storeRoutes(Request $request, Event $event): RedirectResponse
    {
        $request->validate([
            'routes' => ['required', 'array', 'min:1'],
            'routes.*.name' => ['required', 'string', 'max:255'],
            'routes.*.description' => ['nullable', 'string'],
            'routes.*.distance' => ['required', 'numeric', 'min:0.1'],
            'routes.*.image' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'routes.*.latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'routes.*.longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $this->eventService->updateEventRoutes($event, $request->routes);

        return back()
            ->with('success', 'Rutas guardadas correctamente.')
            ->with('tab', 'completion');
    }

    public function publishEvent(Event $event): RedirectResponse
    {
        if ($this->eventService->publishEvent($event)) {
            return back()->with('success', 'Evento publicado correctamente.');
        }

        return back()->with('error', 'El evento no está completo para ser publicado.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('admin.events')
            ->with('success', 'Evento eliminado correctamente.');
    }
}
