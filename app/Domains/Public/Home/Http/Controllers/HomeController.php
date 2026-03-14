<?php

namespace App\Domains\Public\Home\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

use App\Models\Event;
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

        return Inertia::render('public/home/Home', [
            'nextEvents' => $nextEvents,
            'layout' => 'public',
        ]);
    }

    public function terms(): Response
    {
        return Inertia::render('public/terms-and-conditions/Index');
    }
}
