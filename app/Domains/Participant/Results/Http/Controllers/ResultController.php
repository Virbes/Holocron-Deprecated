<?php

namespace App\Domains\Participant\Results\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

use App\Models\Event;
use App\Http\Controllers\Controller;

class ResultController extends Controller
{
    public function index(): Response
    {
        $events = Event::completed()->get();
        
        return Inertia::render('participant/results/Results', [
            'events' => $events,
        ]);
    }
}