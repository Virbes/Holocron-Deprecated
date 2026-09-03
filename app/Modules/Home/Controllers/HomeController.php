<?php

namespace App\Modules\Home\Controllers;

use Inertia\Inertia;
use Inertia\Response;

use App\Modules\Events\Models\Event;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function home(): Response
    {
        $nextEvents = Event::with(['eventType', 'eventDistances'])
            ->active()
            ->orderBy('start_date')
            ->limit(3)
            ->get();

        return Inertia::render('home/Home', [
            'nextEvents' => $nextEvents,
            'layout' => 'public',
        ]);
    }

    public function terms(): Response
    {
        return Inertia::render('home/terms-and-conditions/Index');
    }
}
