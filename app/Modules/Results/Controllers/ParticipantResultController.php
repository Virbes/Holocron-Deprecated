<?php

namespace App\Modules\Results\Controllers;

use Inertia\Inertia;
use Inertia\Response;

use App\Modules\Events\Models\Event;
use App\Http\Controllers\Controller;

class ParticipantResultController extends Controller
{
    public function index(): Response
    {
        $events = Event::completed()->get();
        
        return Inertia::render('results/participant/Results', [
            'events' => $events,
        ]);
    }
}