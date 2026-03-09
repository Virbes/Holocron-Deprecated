<?php

namespace App\Domains\Participant\Home\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

use App\Domains\Events\Models\Event;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function home(): Response
    {
        $nextEvents = Event::with(['eventType', 'eventCategories'])
            ->active()
            ->orderBy('start_date')
            ->limit(3)
            ->get();

        return Inertia::render('public/home/Home', [
            'nextEvents' => $nextEvents,
        ]);
    }

    public function terms(): Response
    {
        return Inertia::render('public/terms-and-conditions/Index');
    }
}
