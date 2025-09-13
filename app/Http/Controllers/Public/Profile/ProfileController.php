<?php

namespace App\Http\Controllers\Public\Profile;

use App\Http\Controllers\Controller;

use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('profile/MyProfile');
    }
}
