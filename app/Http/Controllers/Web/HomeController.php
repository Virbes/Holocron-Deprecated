<?php

namespace App\Http\Controllers\Web;

use Inertia\Inertia;
use Inertia\Response;
use App\Http\Controllers\Controller;


class HomeController extends Controller
{
    public function home(): Response
    {
        return Inertia::render('home/Home');
    }

    public function terms(): Response
    {
        return Inertia::render('terms-and-conditions/Index');
    }
}
