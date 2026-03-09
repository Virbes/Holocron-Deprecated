<?php

namespace App\Domains\Participant\Events\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

use App\Http\Controllers\Controller;

class EventController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('participant/events/index');
    }
}
