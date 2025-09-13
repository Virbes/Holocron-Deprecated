<?php

namespace App\Http\Controllers\Public\Events;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

use App\Models\Event;
use App\Models\EventParticipant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Events\EventRegistrationRequest;

class RegisterController extends Controller
{
    public function register(string $slug): Response|RedirectResponse
    {
        $event = Event::with(['eventType', 'eventCategories' => function($query) {
            $query->where('is_active', true);
        }])->where('slug', $slug)->firstOrFail();

        // Verificar si el usuario está autenticado
        if (!Auth::check()) {
            // Guardar la URL de registro en la sesión para redirigir después del login
            session(['intended_url' => route('event.register', $slug)]);
            return redirect()->route('login');
        }

        // Verificar si el usuario ya está registrado
        $existingRegistration = EventParticipant::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->first();

        if ($existingRegistration) {
            return redirect()->route('event', $slug)
                ->with('error', 'Ya estás registrado en este evento.');
        }

        return Inertia::render('public/events/register/Register', [
            'event' => $event,
            'user' => Auth::user(),
        ]);
    }

    public function store(EventRegistrationRequest $request, string $slug): RedirectResponse
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        
        // Verificar si el usuario ya está registrado
        $existingRegistration = EventParticipant::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->first();

        if ($existingRegistration) {
            return redirect()->route('event', $slug)
                ->with('error', 'Ya estás registrado en este evento.');
        }

        // Crear el registro
        EventParticipant::create([
            'user_id' => Auth::id(),
            'event_id' => $event->id,
            'category_id' => $request->category_id,
            'registration_date' => now(),
            'registration_status' => \App\Enums\EventRegistrationStatus::PENDING,
            'extra_data' => [
                'emergency_contact' => $request->emergency_contact,
                'emergency_phone' => $request->emergency_phone,
                'medical_conditions' => $request->medical_conditions,
                'dietary_restrictions' => $request->dietary_restrictions,
                'shirt_size' => $request->shirt_size,
            ],
        ]);

        return redirect()->route('event', $slug)
            ->with('success', '¡Te has registrado exitosamente al evento!');
    }
}
