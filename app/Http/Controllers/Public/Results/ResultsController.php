<?php

namespace App\Http\Controllers\Public\Results;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

use App\Models\Event;
use App\Models\EventResult;
use App\Http\Controllers\Controller;

class ResultsController extends Controller
{
    public function results(Request $request): Response
    {
        $events = Event::completed()
            ->withResults()
            ->with(['eventCategories', 'files' => function($query) {
                $query->where('file_type', 'event_image');
            }])
            ->orderBy('end_date', 'desc')
            ->get();

        return Inertia::render('public/results/Results', [
            'events' => $events,
        ]);
    }

    public function result(string $slug): Response
    {
        $event = Event::where('slug', $slug)
            ->with([
                'eventCategories',
                'files' => function($query) {
                    $query->whereIn('file_type', ['event_image', 'logo', 'medal_design']);
                },
                'sponsors' => function($query) {
                    $query->where('is_active', true)->orderBy('sort_order');
                },
                'results' => function($query) {
                    $query->with(['participant.user', 'category'])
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
        ]);
    }
}
