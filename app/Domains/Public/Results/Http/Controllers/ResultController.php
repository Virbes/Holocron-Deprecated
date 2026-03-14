<?php

namespace App\Domains\Public\Results\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

use App\Models\Event;
use App\Http\Controllers\Controller;

class ResultController extends Controller
{
    public function results(Request $request): Response
    {
        $events = Event::completed()
            ->withResults()
            ->with(['eventDistances', 'files' => function($query) {
                $query->where('file_type', 'event_image');
            }])
            ->latest()
            ->get();

        return Inertia::render('public/results/Results', [
            'events' => $events,
            'layout' => 'public',
        ]);
    }

    public function result(string $slug): Response
    {
        $event = Event::where('slug', $slug)
            ->with([
                'eventDistances',
                'files' => function($query) {
                    $query->whereIn('file_type', ['event_image', 'logo', 'medal_design']);
                },
                'sponsors' => function($query) {
                    $query->where('is_active', true)->orderBy('sort_order');
                },
                'results' => function($query) {
                    $query->with(['participant.user', 'distance'])
                          ->final()
                          ->finished()
                          ->orderBy('overall_position');
                }
            ])
            ->firstOrFail();

        $resultsByCategory = $event->getResultsByCategory();
        $overallResults = $event->getOverallResults();

        return Inertia::render('public/results/Result', [
            'event' => $event,
            'resultsByCategory' => $resultsByCategory,
            'overallResults' => $overallResults,
            'layout' => 'public',
        ]);
    }
}
