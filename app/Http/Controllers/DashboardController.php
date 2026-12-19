<?php

namespace App\Http\Controllers;

use Inertia\Response;

class DashboardController extends Controller
{
    public function home(): Response
    {
        return inertia('Home');
    }

    public function dashboard(): Response
    {
        return inertia('Dashboard');
    }
}
