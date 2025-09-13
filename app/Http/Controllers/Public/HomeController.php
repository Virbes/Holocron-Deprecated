<?php

namespace App\Http\Controllers\Public;

use Inertia\Inertia;
use Inertia\Response;
use App\Http\Controllers\Controller;
use App\Models\Event;

class HomeController extends Controller
{
    public function home(): Response
    {
        $nextEvent = Event::with('eventType', 'eventCategories')->active()->orderBy('start_date')->first();

        return Inertia::render('public/home/Home', [
            'nextEvent' => $nextEvent,
        ]);
    }

    public function terms(): Response
    {
        return Inertia::render('public/terms-and-conditions/Index');
    }
}
