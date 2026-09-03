<?php

namespace App\Modules\Participant\Controllers;

use App\Http\Controllers\Controller;

use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('participant/profile/MyProfile');
    }
}
